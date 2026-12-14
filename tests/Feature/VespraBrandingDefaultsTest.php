<?php

use App\Models\InstanceSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    InstanceSettings::forceCreate([
        'id' => 0,
        'instance_name' => 'Vespra Deploy',
        'do_not_track' => true,
    ]);
});

test('base layout uses Vespra product meta and not coollabs OG CDN', function () {
    $html = view('layouts.base')->render();

    expect($html)
        ->toContain('Vespra Deploy')
        ->not->toContain('cdn.coollabs.io/og-images')
        ->not->toContain('twitter:site" content="@coolifyio')
        ->not->toContain('og:url" content="https://coolify.io"');
});

test('proxy layout does not advertise Coolify', function () {
    $html = view('proxy.layout')->render();

    expect($html)
        ->not->toContain('Served by')
        ->not->toContain('coolify.io');
});
