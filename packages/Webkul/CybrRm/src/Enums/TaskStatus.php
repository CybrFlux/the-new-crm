<?php

namespace Webkul\CybrRm\Enums;

enum TaskStatus: string
{
    case SCHEDULED = 'scheduled';
    case RUNNING = 'running';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';

    public function isTerminal(): bool
    {
        return in_array($this, [self::COMPLETED, self::FAILED, self::CANCELLED], true);
    }
}
