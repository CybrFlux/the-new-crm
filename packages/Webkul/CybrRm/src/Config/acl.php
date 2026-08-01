<?php

return [
    [
        'key' => 'cybr-rm',
        'name' => 'cybr-rm::app.acl.title',
        'route' => 'admin.cybr-rm.dashboard',
        'sort' => 2.5,
    ],
    [
        'key' => 'cybr-rm.view',
        'name' => 'cybr-rm::app.acl.view',
        'route' => 'admin.cybr-rm.dashboard',
        'sort' => 1,
    ],
    [
        'key' => 'cybr-rm.tasks.create',
        'name' => 'cybr-rm::app.acl.create-task',
        'route' => 'admin.cybr-rm.tasks.store',
        'sort' => 2,
    ],
];
