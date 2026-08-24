<?php

it('shows the help page to an authenticated admin', function () {
    $admin = getDefaultAdmin();

    test()->actingAs($admin)
        ->get(route('admin.help.index'))
        ->assertOk()
        ->assertSee('Help & Resources')
        ->assertSee('Hosted CRM')
        ->assertSee('CybrRM')
        ->assertSee('CybrFlux')
        ->assertSee('crm.srv998131.hstgr.cloud')
        ->assertSee('cybrflux.online')
        ->assertSee('github.com/CybrFlux/cybr-rm')
        ->assertDontSee('krayincrm.com/cloud-hosting')
        ->assertDontSee('forums.krayincrm.com')
        ->assertSee('Still need a hand?')
        ->assertSee('GitHub Issues')
        ->assertSee('Application Source');
});
