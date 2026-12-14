<?php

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

    $this->bearerToken = $this->user->createToken('vespra-projects-list', ['read'])->plainTextToken;
    $this->project = Project::factory()->create(['team_id' => $this->team->id, 'name' => 'vespra-list-project']);
});

function vespraProjectsListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/projects returns team projects for a read token', function () {
    $response = $this->withHeaders(vespraProjectsListHeaders($this->bearerToken))
        ->getJson('/api/v1/projects');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->project->uuid);
});

test('GET /api/v1/projects does not leak other team projects', function () {
    $otherTeam = Team::factory()->create();
    $otherProject = Project::factory()->create(['team_id' => $otherTeam->id, 'name' => 'secret-other-team-project']);

    $response = $this->withHeaders(vespraProjectsListHeaders($this->bearerToken))
        ->getJson('/api/v1/projects');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->project->uuid)
        ->and($uuids)->not->toContain($otherProject->uuid);
});

test('GET /api/v1/projects rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/projects')->assertUnauthorized();
});
