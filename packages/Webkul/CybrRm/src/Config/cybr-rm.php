<?php

return [
    'agent' => [
        'default_budget' => (int) env('CYBR_RM_AGENT_DEFAULT_BUDGET', 4),
        'lease_minutes' => (int) env('CYBR_RM_AGENT_LEASE_MINUTES', 10),
        'max_attempts' => (int) env('CYBR_RM_AGENT_MAX_ATTEMPTS', 3),
        'retry_minutes' => (int) env('CYBR_RM_AGENT_RETRY_MINUTES', 15),
        'claim_limit' => (int) env('CYBR_RM_AGENT_CLAIM_LIMIT', 10),
    ],

    'subjects' => [
        'persons',
        'organizations',
        'leads',
    ],
];
