<?php

namespace Webkul\CybrRm\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\CybrRm\Enums\FactBand;
use Webkul\CybrRm\Enums\FactStatus;
use Webkul\CybrRm\Models\Fact;
use Webkul\CybrRm\Repositories\EvidenceRepository;
use Webkul\CybrRm\Repositories\FactRepository;

class FactRecorder
{
    public function __construct(
        protected EvidenceScorer $evidenceScorer,
        protected FactRepository $factRepository,
        protected EvidenceRepository $evidenceRepository,
    ) {}

    /**
     * Store a proposed fact and every observation used to derive it.
     *
     * @param  array<string, mixed>  $input
     */
    public function record(array $input): Fact
    {
        $scored = $this->evidenceScorer->score($input['evidence']);

        return DB::transaction(function () use ($input, $scored) {
            /** @var Fact $fact */
            $fact = $this->factRepository->create([
                'subject_type' => $input['subject_type'],
                'subject_id' => $input['subject_id'],
                'field' => $input['field'],
                'value' => $this->normalizeValue($input['value']),
                'score' => $scored['score'],
                'band' => $scored['band']?->value,
                'rationale' => $scored['rationale'],
                'method' => $input['method'],
                'source_url' => $input['source_url'] ?? null,
                'session_id' => $input['session_id'] ?? null,
                'status' => FactStatus::PROPOSED->value,
                'auto_apply_eligible' => $scored['band'] === FactBand::VERIFIED
                    && $scored['has_primary']
                    && ! $scored['contradicted'],
                'research_task_id' => $input['research_task_id'] ?? null,
                'observed_at' => $input['observed_at'] ?? now(),
            ]);

            $kinds = config('cybr-rm-evidence.kinds');

            foreach ($input['evidence'] as $item) {
                $weighting = $kinds[$item['kind']];

                $this->evidenceRepository->create([
                    'fact_id' => $fact->id,
                    'research_task_id' => $input['research_task_id'] ?? null,
                    'kind' => $item['kind'],
                    'detail' => $item['detail'],
                    'source_url' => $item['source_url'] ?? null,
                    'weight' => $weighting['weight'],
                    'is_primary' => $weighting['primary'],
                    'metadata' => $item['metadata'] ?? null,
                    'observed_at' => $item['observed_at'] ?? ($input['observed_at'] ?? now()),
                ]);
            }

            Event::dispatch('cybr-rm.fact.recorded', $fact);

            return $fact->load('evidence');
        });
    }

    /**
     * Keep JSON values predictable for scalar and structured claims.
     *
     * @return array<string, mixed>|array<int, mixed>
     */
    protected function normalizeValue(mixed $value): array
    {
        return is_array($value) ? $value : ['raw' => $value];
    }
}
