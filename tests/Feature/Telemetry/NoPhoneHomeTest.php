<?php

use App\Models\InstanceSettings;
use Illuminate\Console\Command;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

beforeEach(function () {
    Http::fake([
        config('constants.services.official') => Http::response(file_get_contents(service_templates_path())),
        '*' => Http::response('ok', 200),
    ]);
    Process::fake();
    Queue::fake();

    foreach (['optimize', 'optimize:clear'] as $commandName) {
        app(Kernel::class)->registerCommand(new class($commandName) extends Command
        {
            public function __construct(string $commandName)
            {
                $this->signature = $commandName;

                parent::__construct();
            }

            public function handle(): int
            {
                return self::SUCCESS;
            }
        });
    }
});

test('app:init never phones home to undead.coolify.io even when do_not_track is false', function () {
    InstanceSettings::forceCreate([
        'id' => 0,
        'do_not_track' => false,
        'is_sponsorship_popup_enabled' => true,
    ]);

    Artisan::call('app:init');

    Http::assertNotSent(function ($request) {
        return str_contains($request->url(), 'undead.coolify.io');
    });
});

test('base layout does not load coollabs Plausible analytics', function () {
    InstanceSettings::forceCreate(['id' => 0, 'do_not_track' => true]);

    config(['app.name' => 'Coolify Cloud']);

    $html = view('layouts.base')->render();

    expect($html)
        ->not->toContain('analytics.coollabs.io')
        ->not->toContain('plausible.js');
});
