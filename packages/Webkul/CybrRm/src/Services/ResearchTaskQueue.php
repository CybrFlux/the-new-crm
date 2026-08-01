<?php

namespace Webkul\CybrRm\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use RuntimeException;
use Webkul\CybrRm\Enums\TaskStatus;
use Webkul\CybrRm\Models\ResearchTask;
use Webkul\CybrRm\Repositories\ResearchTaskRepository;

class ResearchTaskQueue
{
    public function __construct(protected ResearchTaskRepository $researchTaskRepository) {}

    /**
     * Schedule one outstanding task per subject and kind.
     *
     * @param  array<string, mixed>  $input
     */
    public function schedule(array $input): ResearchTask
    {
        return DB::transaction(function () use ($input) {
            $dedupeKey = hash('sha256', implode(':', [
                $input['subject_type'] ?? 'global',
                $input['subject_id'] ?? 'global',
                $input['kind'],
            ]));

            $query = $this->researchTaskRepository->getModel()
                ->newQuery()
                ->where('dedupe_key', $dedupeKey)
                ->lockForUpdate();

            /** @var ResearchTask|null $task */
            $task = $query->first();

            $attributes = [
                'reason' => $input['reason'],
                'due_at' => $input['due_at'],
                'priority' => $input['priority'] ?? 0,
                'budget' => $input['budget'] ?? config('cybr-rm.agent.default_budget', 4),
            ];

            if ($task) {
                $task->fill($attributes)->save();

                Event::dispatch('cybr-rm.agent.task.rescheduled', $task);

                return $task->refresh();
            }

            /** @var ResearchTask $task */
            $task = $this->researchTaskRepository->create(array_merge($attributes, [
                'subject_type' => $input['subject_type'] ?? null,
                'subject_id' => $input['subject_id'] ?? null,
                'kind' => $input['kind'],
                'dedupe_key' => $dedupeKey,
                'status' => TaskStatus::SCHEDULED->value,
                'created_by_id' => $input['created_by_id'] ?? null,
            ]));

            Event::dispatch('cybr-rm.agent.task.scheduled', $task);

            return $task;
        });
    }

    /**
     * Atomically lease due tasks to an agent worker.
     *
     * @return Collection<int, ResearchTask>
     */
    public function claimDue(?int $limit = null): Collection
    {
        $limit ??= (int) config('cybr-rm.agent.claim_limit', 10);
        $limit = max(1, min($limit, 100));
        $now = now();
        $leaseEnds = $now->copy()->addMinutes((int) config('cybr-rm.agent.lease_minutes', 10));
        $maxAttempts = (int) config('cybr-rm.agent.max_attempts', 3);

        return DB::transaction(function () use ($limit, $now, $leaseEnds, $maxAttempts) {
            $query = $this->researchTaskRepository->getModel()
                ->newQuery()
                ->where('status', TaskStatus::SCHEDULED->value)
                ->where('due_at', '<=', $now)
                ->where('attempts', '<', $maxAttempts)
                ->where(function ($query) use ($now) {
                    $query->whereNull('leased_until')->orWhere('leased_until', '<', $now);
                })
                ->orderByDesc('priority')
                ->orderBy('due_at')
                ->limit($limit);

            $driver = DB::connection()->getDriverName();

            if (in_array($driver, ['mysql', 'pgsql'], true)) {
                $query->lock('for update skip locked');
            } else {
                $query->lockForUpdate();
            }

            /** @var Collection<int, ResearchTask> $tasks */
            $tasks = $query->get();

            foreach ($tasks as $task) {
                $task->forceFill([
                    'status' => TaskStatus::RUNNING,
                    'leased_until' => $leaseEnds,
                    'started_at' => $task->started_at ?? $now,
                    'attempts' => $task->attempts + 1,
                    'last_error' => null,
                ])->save();

                Event::dispatch('cybr-rm.agent.task.claimed', $task);
            }

            return $tasks;
        });
    }

    public function attachSession(ResearchTask $task, string $sessionId): ResearchTask
    {
        $this->researchTaskRepository->getModel()
            ->newQuery()
            ->whereKey($task->id)
            ->whereNotIn('status', $this->terminalStatuses())
            ->update([
                'session_id' => $sessionId,
                'updated_at' => now(),
            ]);

        return $task->refresh();
    }

    public function chargeBudget(ResearchTask $task, int $units = 1): ResearchTask
    {
        if ($units < 1) {
            throw new RuntimeException('Budget units must be positive.');
        }

        return DB::transaction(function () use ($task, $units) {
            /** @var ResearchTask $locked */
            $locked = $this->researchTaskRepository->getModel()
                ->newQuery()
                ->lockForUpdate()
                ->findOrFail($task->id);

            if ($locked->spent + $units > $locked->budget) {
                throw new RuntimeException("Research budget exhausted ({$locked->spent}/{$locked->budget}).");
            }

            $locked->increment('spent', $units);

            return $locked->refresh();
        });
    }

    public function complete(ResearchTask $task, string $outcome): ResearchTask
    {
        $updated = $this->researchTaskRepository->getModel()
            ->newQuery()
            ->whereKey($task->id)
            ->whereNotIn('status', $this->terminalStatuses())
            ->update([
                'status' => TaskStatus::COMPLETED->value,
                'dedupe_key' => null,
                'finished_at' => now(),
                'leased_until' => null,
                'outcome' => Str::limit($outcome, 2000, ''),
                'last_error' => null,
                'updated_at' => now(),
            ]);

        if ($updated) {
            Event::dispatch('cybr-rm.agent.task.completed', $task->refresh());
        }

        return $task->refresh();
    }

    public function fail(ResearchTask $task, string $error, bool $retry = true): ResearchTask
    {
        $task->refresh();

        $exhausted = $task->attempts >= (int) config('cybr-rm.agent.max_attempts', 3);
        $willRetry = $retry && ! $exhausted;

        $updated = $this->researchTaskRepository->getModel()
            ->newQuery()
            ->whereKey($task->id)
            ->whereNotIn('status', $this->terminalStatuses())
            ->update([
                'status' => $willRetry ? TaskStatus::SCHEDULED->value : TaskStatus::FAILED->value,
                'dedupe_key' => $willRetry ? $task->dedupe_key : null,
                'due_at' => $willRetry
                    ? now()->addMinutes((int) config('cybr-rm.agent.retry_minutes', 15))
                    : $task->due_at,
                'leased_until' => null,
                'finished_at' => $willRetry ? null : now(),
                'last_error' => Str::limit($error, 2000, ''),
                'updated_at' => now(),
            ]);

        if ($updated) {
            Event::dispatch(
                $willRetry ? 'cybr-rm.agent.task.retrying' : 'cybr-rm.agent.task.failed',
                $task->refresh(),
            );
        }

        return $task->refresh();
    }

    public function retireExhausted(): int
    {
        $now = now();
        $maxAttempts = (int) config('cybr-rm.agent.max_attempts', 3);

        return $this->researchTaskRepository->getModel()
            ->newQuery()
            ->whereIn('status', [TaskStatus::SCHEDULED->value, TaskStatus::RUNNING->value])
            ->where('attempts', '>=', $maxAttempts)
            ->where(function ($query) use ($now) {
                $query->whereNull('leased_until')->orWhere('leased_until', '<', $now);
            })
            ->update([
                'status' => TaskStatus::FAILED->value,
                'dedupe_key' => null,
                'finished_at' => $now,
                'leased_until' => null,
                'last_error' => "Gave up after {$maxAttempts} attempts.",
                'updated_at' => $now,
            ]);
    }

    /** @return array<int, string> */
    protected function terminalStatuses(): array
    {
        return [
            TaskStatus::COMPLETED->value,
            TaskStatus::FAILED->value,
            TaskStatus::CANCELLED->value,
        ];
    }
}
