<?php

namespace Webkul\CybrRm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\CybrRm\Contracts\ResearchTask as ResearchTaskContract;
use Webkul\CybrRm\Enums\TaskStatus;

class ResearchTask extends Model implements ResearchTaskContract
{
    /**
     * Database table used by the durable agent queue.
     *
     * @var string
     */
    protected $table = 'cybr_rm_research_tasks';

    /**
     * Attributes that may be written through the repository.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject_type',
        'subject_id',
        'kind',
        'dedupe_key',
        'reason',
        'status',
        'priority',
        'budget',
        'spent',
        'attempts',
        'due_at',
        'leased_until',
        'session_id',
        'started_at',
        'finished_at',
        'outcome',
        'last_error',
        'created_by_id',
    ];

    /**
     * Native attribute casts.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => TaskStatus::class,
        'due_at' => 'datetime',
        'leased_until' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'priority' => 'integer',
        'budget' => 'integer',
        'spent' => 'integer',
        'attempts' => 'integer',
    ];

    public function facts(): HasMany
    {
        return $this->hasMany(FactProxy::modelClass(), 'research_task_id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(EvidenceProxy::modelClass(), 'research_task_id');
    }
}
