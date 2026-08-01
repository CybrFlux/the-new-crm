<?php

namespace Webkul\CybrRm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\CybrRm\Contracts\Evidence as EvidenceContract;

class Evidence extends Model implements EvidenceContract
{
    /** @var string */
    protected $table = 'cybr_rm_evidence';

    /** @var array<int, string> */
    protected $fillable = [
        'fact_id',
        'research_task_id',
        'kind',
        'detail',
        'source_url',
        'weight',
        'is_primary',
        'metadata',
        'observed_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'weight' => 'float',
        'is_primary' => 'boolean',
        'metadata' => 'array',
        'observed_at' => 'datetime',
    ];

    public function fact(): BelongsTo
    {
        return $this->belongsTo(FactProxy::modelClass(), 'fact_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(ResearchTaskProxy::modelClass(), 'research_task_id');
    }
}
