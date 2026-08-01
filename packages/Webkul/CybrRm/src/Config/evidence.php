<?php

return [
    'ceiling' => 0.99,
    'contradiction_cap' => 0.45,

    'bands' => [
        'verified' => 0.85,
        'probable' => 0.55,
        'possible' => 0.30,
    ],

    'kinds' => [
        'profile.email_match' => [
            'weight' => 0.95,
            'primary' => true,
            'label' => 'their email address is published on the profile',
        ],
        'linkedin.employer_and_name' => [
            'weight' => 0.85,
            'primary' => true,
            'label' => 'LinkedIn shows the same name and employer',
        ],
        'crm.thread_reply' => [
            'weight' => 0.85,
            'primary' => true,
            'label' => 'they replied from their own address',
        ],
        'crm.signature_block' => [
            'weight' => 0.80,
            'primary' => true,
            'label' => 'their email signature states it',
        ],
        'github.account_identity' => [
            'weight' => 0.80,
            'primary' => true,
            'label' => 'their GitHub account identifies them',
        ],
        'crm.meeting_attendance' => [
            'weight' => 0.70,
            'primary' => true,
            'label' => 'they attended a meeting on our calendar',
        ],
        'web.cited_claim' => [
            'weight' => 0.40,
            'primary' => false,
            'label' => 'a cited web source states it',
        ],
        'handle.name_form' => [
            'weight' => 0.35,
            'primary' => false,
            'label' => 'the handle resembles their name',
        ],
        'search.cites_profile' => [
            'weight' => 0.35,
            'primary' => false,
            'label' => 'search results cite the profile',
        ],
        'employer_only' => [
            'weight' => 0.20,
            'primary' => false,
            'label' => 'only the employer matches',
        ],
        'contradiction' => [
            'weight' => 0.00,
            'primary' => false,
            'label' => 'another source disagrees',
        ],
    ],
];
