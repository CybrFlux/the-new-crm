<?php

namespace Webkul\CybrRm\Services;

use InvalidArgumentException;
use Webkul\CybrRm\Enums\FactBand;

class EvidenceScorer
{
    /**
     * @param  array<string, mixed>|null  $configuration
     */
    public function __construct(protected ?array $configuration = null)
    {
        $this->configuration ??= config('cybr-rm-evidence');
    }

    /**
     * Derive a score from observations. Agents never supply their own score.
     *
     * @param  array<int, array<string, mixed>>  $evidence
     * @return array{score: float, band: FactBand|null, has_primary: bool, contradicted: bool, rationale: string}
     */
    public function score(array $evidence): array
    {
        if ($evidence === []) {
            return [
                'score' => 0.0,
                'band' => null,
                'has_primary' => false,
                'contradicted' => false,
                'rationale' => 'No evidence.',
            ];
        }

        $remaining = 1.0;
        $hasPrimary = false;
        $contradicted = false;
        $labels = [];

        foreach ($evidence as $item) {
            $kind = $item['kind'] ?? null;
            $weighting = $this->configuration['kinds'][$kind] ?? null;

            if (! $weighting) {
                throw new InvalidArgumentException("Unsupported evidence kind [{$kind}].");
            }

            $remaining *= 1 - (float) $weighting['weight'];
            $hasPrimary = $hasPrimary || (bool) $weighting['primary'];
            $contradicted = $contradicted || $kind === 'contradiction';

            if ($kind !== 'contradiction') {
                $labels[] = $weighting['label'];
            }
        }

        $score = min((float) $this->configuration['ceiling'], 1 - $remaining);

        if ($contradicted) {
            $score = min($score, (float) $this->configuration['contradiction_cap']);
        }

        return [
            'score' => round($score, 4),
            'band' => $this->bandFor($score, $hasPrimary),
            'has_primary' => $hasPrimary,
            'contradicted' => $contradicted,
            'rationale' => $this->rationaleFor($evidence, $labels, $hasPrimary, $contradicted),
        ];
    }

    protected function bandFor(float $score, bool $hasPrimary): ?FactBand
    {
        $bands = $this->configuration['bands'];

        if ($score >= (float) $bands['verified'] && $hasPrimary) {
            return FactBand::VERIFIED;
        }

        if ($score >= (float) $bands['probable']) {
            return FactBand::PROBABLE;
        }

        if ($score >= (float) $bands['possible']) {
            return FactBand::POSSIBLE;
        }

        return null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $evidence
     * @param  array<int, string>  $labels
     */
    protected function rationaleFor(
        array $evidence,
        array $labels,
        bool $hasPrimary,
        bool $contradicted,
    ): string {
        if ($contradicted) {
            $conflict = collect($evidence)->firstWhere('kind', 'contradiction');

            return 'Held: '.($conflict['detail'] ?? 'sources disagree').'.';
        }

        if ($labels === []) {
            return 'No supporting evidence.';
        }

        $last = array_pop($labels);
        $reason = $labels === [] ? $last : implode(', ', $labels).' and '.$last;
        $reason = ucfirst($reason);

        return $hasPrimary
            ? $reason.'.'
            : $reason.' — but nothing identifies the subject directly.';
    }
}
