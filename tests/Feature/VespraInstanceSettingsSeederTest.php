<?php

use App\Models\InstanceSettings;
use Database\Seeders\InstanceSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds Vespra Deploy defaults with registration disabled', function () {
    (new InstanceSettingsSeeder)->run();

    $settings = InstanceSettings::find(0);

    expect($settings)->not->toBeNull()
        ->and((bool) $settings->is_registration_enabled)->toBeFalse()
        ->and($settings->instance_name)->toBe('Vespra Deploy')
        ->and($settings->smtp_from_name)->toBe('Vespra Deploy');
});
