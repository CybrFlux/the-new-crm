<?php

namespace Webkul\CybrRm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\CybrRm\Contracts\Fact as FactContract;
use Webkul\CybrRm\Enums\FactBand;
use Webkul\CybrRm\Enums\FactStatus;

class Fact extends Model implements FactContract
{
    /** @var string */
    protected $table = 'cybr_rm_facts';

    /** @var array<int, string> */
    protected $fillable = [
        'subject_type',
        'subject_id',
        'field',
        'value',
        'score',
        'band',
        'rationale',
        'method',
        'source_url',
        'session_id',
        'status',
        'auto_apply_eligible',
        'research_task_id',
        'decided_by_id',
        'decided_at',
        'observed_at',
        'superseded_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'value' => 'array',
        'score' => 'float',
        'band' => FactBand::class,
        'status' => FactStatus::class,
        'auto_apply_eligible' => 'boolean',
        'decided_at' => 'datetime',
        'observed_at' => 'datetime',
        'superseded_at' => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(ResearchTaskProxy::modelClass(), 'research_task_id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(EvidenceProxy::modelClass(), 'fact_id');
    }
}
