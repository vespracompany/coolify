<?php

use App\Models\CloudProviderToken;
use App\Models\InstanceSettings;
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

    $this->bearerToken = $this->user->createToken('vespra-cloud-tokens-list', ['read'])->plainTextToken;
    $this->cloudToken = CloudProviderToken::factory()->create([
        'team_id' => $this->team->id,
        'name' => 'vespra-list-cloud-token',
        'provider' => 'hetzner',
    ]);
});

function vespraCloudTokensListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/cloud-tokens returns team tokens for an admin read token without raw secrets', function () {
    $response = $this->withHeaders(vespraCloudTokensListHeaders($this->bearerToken))
        ->getJson('/api/v1/cloud-tokens');

    $response->assertOk();
    $payload = collect($response->json());
    $uuids = $payload->pluck('uuid');
    expect($uuids)->toContain($this->cloudToken->uuid);

    $row = $payload->firstWhere('uuid', $this->cloudToken->uuid);
    expect($row)->not->toHaveKey('token')
        ->and($row['name'] ?? null)->toBe('vespra-list-cloud-token');
});

test('GET /api/v1/cloud-tokens does not leak other team tokens', function () {
    $otherTeam = Team::factory()->create();
    $otherToken = CloudProviderToken::factory()->create([
        'team_id' => $otherTeam->id,
        'name' => 'secret-other-team-cloud-token',
    ]);

    $response = $this->withHeaders(vespraCloudTokensListHeaders($this->bearerToken))
        ->getJson('/api/v1/cloud-tokens');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('uuid');
    expect($uuids)->toContain($this->cloudToken->uuid)
        ->and($uuids)->not->toContain($otherToken->uuid);
});

test('GET /api/v1/cloud-tokens rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/cloud-tokens')->assertUnauthorized();
});

test('GET /api/v1/cloud-tokens forbids team members without admin role', function () {
    $member = User::factory()->create();
    $this->team->members()->attach($member->id, ['role' => 'member']);
    $memberToken = $member->createToken('vespra-cloud-tokens-member', ['read'])->plainTextToken;

    $this->withHeaders(vespraCloudTokensListHeaders($memberToken))
        ->getJson('/api/v1/cloud-tokens')
        ->assertForbidden();
});
