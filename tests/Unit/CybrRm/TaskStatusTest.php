<?php

use Webkul\CybrRm\Enums\TaskStatus;

it('distinguishes terminal agent task states', function (TaskStatus $status, bool $terminal) {
    expect($status->isTerminal())->toBe($terminal);
})->with([
    'scheduled' => [TaskStatus::SCHEDULED, false],
    'running' => [TaskStatus::RUNNING, false],
    'completed' => [TaskStatus::COMPLETED, true],
    'failed' => [TaskStatus::FAILED, true],
    'cancelled' => [TaskStatus::CANCELLED, true],
]);
