<?php

use App\Models\InstanceSettings;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    InstanceSettings::forceCreate(['id' => 0, 'is_api_enabled' => true]);

    $this->team = Team::factory()->create(['name' => 'vespra-list-team']);
    $this->user = User::factory()->create();
    $this->team->members()->attach($this->user->id, ['role' => 'owner']);
    session(['currentTeam' => $this->team]);

    $this->bearerToken = $this->user->createToken('vespra-teams-list', ['read'])->plainTextToken;
});

function vespraTeamsListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/teams returns teams for the authenticated user', function () {
    $response = $this->withHeaders(vespraTeamsListHeaders($this->bearerToken))
        ->getJson('/api/v1/teams');

    $response->assertOk();
    $ids = collect($response->json())->pluck('id');
    expect($ids)->toContain($this->team->id);
});

test('GET /api/v1/teams does not include teams the user is not a member of', function () {
    $otherTeam = Team::factory()->create(['name' => 'secret-other-team']);

    $response = $this->withHeaders(vespraTeamsListHeaders($this->bearerToken))
        ->getJson('/api/v1/teams');

    $response->assertOk();
    $ids = collect($response->json())->pluck('id');
    expect($ids)->toContain($this->team->id)
        ->and($ids)->not->toContain($otherTeam->id);
});

test('GET /api/v1/teams rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/teams')->assertUnauthorized();
});
