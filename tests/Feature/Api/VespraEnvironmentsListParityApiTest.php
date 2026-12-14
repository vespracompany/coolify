<?php

use App\Models\Environment;
use App\Models\InstanceSettings;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    InstanceSettings::forceCreate(['id' => 0, 'is_api_enabled' => true]);

    $this->team = Team::factory()->create();
    $this->user = User::factory()->create();
    $this->team->members()->attach($this->user->id, ['role' => 'owner']);
    session(['currentTeam' => $this->team]);

    $this->bearerToken = $this->user->createToken('vespra-environments-list', ['read'])->plainTextToken;
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'name' => 'vespra-env-project']);
    $this->environment = Environment::factory()->create([
        'project_id' => $this->project->id,
        'name' => 'vespra-list-env',
    ]);
});

function vespraEnvironmentsListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/projects/{uuid}/environments returns project environments for a read token', function () {
    $response = $this->withHeaders(vespraEnvironmentsListHeaders($this->bearerToken))
        ->getJson('/api/v1/projects/'.$this->project->uuid.'/environments');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->environment->uuid);
});

test('GET /api/v1/projects/{uuid}/environments does not leak other team project environments', function () {
    $otherTeam = Team::factory()->create();
    $otherProject = Project::factory()->create(['team_id' => $otherTeam->id, 'name' => 'secret-other-project']);
    $otherEnvironment = Environment::factory()->create([
        'project_id' => $otherProject->id,
        'name' => 'secret-other-env',
    ]);

    $this->withHeaders(vespraEnvironmentsListHeaders($this->bearerToken))
        ->getJson('/api/v1/projects/'.$otherProject->uuid.'/environments')
        ->assertNotFound();

    // Ensure the foreign environment was created (isolation is by project UUID, not empty DB).
    expect(Environment::query()->whereKey($otherEnvironment->id)->exists())->toBeTrue();
});

test('GET /api/v1/projects/{uuid}/environments rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/projects/'.$this->project->uuid.'/environments')->assertUnauthorized();
});
