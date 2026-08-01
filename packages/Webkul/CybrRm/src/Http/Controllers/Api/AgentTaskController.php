<?php

namespace Webkul\CybrRm\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\CybrRm\Http\Requests\CompleteResearchTaskRequest;
use Webkul\CybrRm\Http\Requests\FailResearchTaskRequest;
use Webkul\CybrRm\Http\Requests\StoreResearchTaskRequest;
use Webkul\CybrRm\Models\ResearchTask;
use Webkul\CybrRm\Repositories\ResearchTaskRepository;
use Webkul\CybrRm\Services\ResearchTaskQueue;

class AgentTaskController extends Controller
{
    public function __construct(
        protected ResearchTaskQueue $researchTaskQueue,
        protected ResearchTaskRepository $researchTaskRepository,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = $this->researchTaskRepository->getModel()->newQuery()->latest('created_at');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->string('status'));
        }

        if ($request->filled('subject_type')) {
            $query->where('subject_type', (string) $request->string('subject_type'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        return response()->json($query->paginate(min($request->integer('per_page', 25), 100)));
    }

    public function store(StoreResearchTaskRequest $request): JsonResponse
    {
        $task = $this->researchTaskQueue->schedule(array_merge($request->validated(), [
            'due_at' => $request->date('due_at') ?? now(),
            'created_by_id' => $request->user()?->id,
        ]));

        return response()->json(['data' => $task], 201);
    }

    public function claim(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'limit' => ['sometimes', 'integer', 'between:1,100'],
            'session_id' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $tasks = $this->researchTaskQueue->claimDue($validated['limit'] ?? null);

        if (! empty($validated['session_id'])) {
            $tasks->transform(fn (ResearchTask $task) => $this->researchTaskQueue->attachSession(
                $task,
                $validated['session_id'],
            ));
        }

        return response()->json(['data' => $tasks]);
    }

    public function complete(
        CompleteResearchTaskRequest $request,
        ResearchTask $task,
    ): JsonResponse {
        if ($request->filled('session_id')) {
            $task = $this->researchTaskQueue->attachSession($task, (string) $request->string('session_id'));
        }

        return response()->json([
            'data' => $this->researchTaskQueue->complete($task, (string) $request->string('outcome')),
        ]);
    }

    public function fail(FailResearchTaskRequest $request, ResearchTask $task): JsonResponse
    {
        if ($request->filled('session_id')) {
            $task = $this->researchTaskQueue->attachSession($task, (string) $request->string('session_id'));
        }

        return response()->json([
            'data' => $this->researchTaskQueue->fail(
                $task,
                (string) $request->string('error'),
                $request->boolean('retry', true),
            ),
        ]);
    }
}
