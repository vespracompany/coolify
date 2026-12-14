<?php

use App\Models\InstanceSettings;
use App\Models\Server;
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

    $this->bearerToken = $this->user->createToken('vespra-servers-list', ['read'])->plainTextToken;
    $this->server = Server::factory()->create(['team_id' => $this->team->id, 'name' => 'vespra-list-server']);
});

function vespraServersListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/servers returns team servers for a read token', function () {
    $response = $this->withHeaders(vespraServersListHeaders($this->bearerToken))
        ->getJson('/api/v1/servers');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->server->uuid);
});

test('GET /api/v1/servers does not leak other team servers', function () {
    $otherTeam = Team::factory()->create();
    $otherServer = Server::factory()->create(['team_id' => $otherTeam->id, 'name' => 'secret-other-team-server']);

    $response = $this->withHeaders(vespraServersListHeaders($this->bearerToken))
        ->getJson('/api/v1/servers');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->server->uuid)
        ->and($uuids)->not->toContain($otherServer->uuid);
});

test('GET /api/v1/servers rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/servers')->assertUnauthorized();
});

test('GET /api/v1/servers rejects a token without read ability', function () {
    $writeOnly = $this->user->createToken('vespra-servers-write', ['write'])->plainTextToken;

    $this->withHeaders(vespraServersListHeaders($writeOnly))
        ->getJson('/api/v1/servers')
        ->assertForbidden();
});
