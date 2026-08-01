<?php

use Webkul\CybrRm\Enums\FactBand;
use Webkul\CybrRm\Services\EvidenceScorer;

beforeEach(function () {
    $configuration = require dirname(__DIR__, 3).'/packages/Webkul/CybrRm/src/Config/evidence.php';

    $this->scorer = new EvidenceScorer($configuration);
});

it('does not score a claim with no evidence', function () {
    $result = $this->scorer->score([]);

    expect($result)
        ->score->toBe(0.0)
        ->band->toBeNull()
        ->has_primary->toBeFalse()
        ->rationale->toBe('No evidence.');
});

it('requires primary evidence before a fact can be verified', function () {
    $result = $this->scorer->score([
        ['kind' => 'web.cited_claim', 'detail' => 'A company biography states it.'],
        ['kind' => 'search.cites_profile', 'detail' => 'Search results point to the same profile.'],
    ]);

    expect($result)
        ->score->toBe(0.61)
        ->band->toBe(FactBand::PROBABLE)
        ->has_primary->toBeFalse()
        ->rationale->toContain('nothing identifies the subject directly');
});

it('verifies a claim backed by a direct thread reply', function () {
    $result = $this->scorer->score([
        ['kind' => 'crm.thread_reply', 'detail' => 'They replied from their own address.'],
    ]);

    expect($result)
        ->score->toBe(0.85)
        ->band->toBe(FactBand::VERIFIED)
        ->has_primary->toBeTrue()
        ->contradicted->toBeFalse();
});

it('never averages away a contradiction', function () {
    $result = $this->scorer->score([
        ['kind' => 'profile.email_match', 'detail' => 'The profile publishes their email.'],
        ['kind' => 'contradiction', 'detail' => 'The company directory names a different employer'],
    ]);

    expect($result)
        ->score->toBe(0.45)
        ->band->toBe(FactBand::POSSIBLE)
        ->contradicted->toBeTrue()
        ->rationale->toBe('Held: The company directory names a different employer.');
});

it('rejects evidence kinds that are not configured', function () {
    $this->scorer->score([
        ['kind' => 'model.says_so', 'detail' => 'The model asserted it.'],
    ]);
})->throws(InvalidArgumentException::class, 'Unsupported evidence kind');
