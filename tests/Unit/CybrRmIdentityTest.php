<?php

it('does not advertise a free or self-host CRM in the README', function () {
    $readme = file_get_contents(dirname(__DIR__, 2).'/README.md');

    expect($readme)
        ->toContain('CybrRM')
        ->toContain('paid hosted CRM')
        ->toContain('https://crm.srv998131.hstgr.cloud')
        ->toContain('Krayin CRM')
        ->toContain('Webkul')
        ->not->toContain('Free & Opensource Laravel CRM')
        ->not->toContain('demo.krayincrm.com');
});

it('defaults the application name to CybrRM', function () {
    $envExample = file_get_contents(dirname(__DIR__, 2).'/.env.example');
    $composer = json_decode(file_get_contents(dirname(__DIR__, 2).'/composer.json'), true);

    expect($envExample)->toContain("APP_NAME='CybrRM'");
    expect($composer['description'])->toContain('CybrRM');
    expect($composer['description'])->toContain('paid hosted CRM');
    expect($composer['license'])->toBe('MIT');
});

it('points help resources at CybrRM instead of the Krayin marketplace', function () {
    $support = require dirname(__DIR__, 2).'/packages/Webkul/Admin/src/Config/support.php';

    expect($support['contact_url'])->toBe('https://cybrflux.online');
    expect($support['services'][0]['url'])->toBe('https://crm.srv998131.hstgr.cloud');

    $urls = array_merge(
        array_column($support['services'], 'url'),
        array_column($support['resources'], 'url'),
        array_column($support['community'], 'url'),
        [$support['contact_url']]
    );

    foreach ($urls as $url) {
        expect($url)
            ->not->toContain('krayincrm.com')
            ->not->toContain('youtube.com/@krayincrm');
    }
});
