<?php

use App\Enums\ApplicationDeploymentStatus;
use App\Models\Application;
use App\Models\ApplicationDeploymentQueue;
use App\Models\Environment;
use App\Models\InstanceSettings;
use App\Models\Project;
use App\Models\Server;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    InstanceSettings::forceCreate(['id' => 0, 'is_api_enabled' => true]);

    $this->team = Team::factory()->create();
    $this->user = User::factory()->create();
    $this->team->members()->attach($this->user->id, ['role' => 'owner']);

    $plainTextToken = Str::random(40);
    $token = $this->user->tokens()->create([
        'name' => 'vespra-deployments-list',
        'token' => hash('sha256', $plainTextToken),
        'abilities' => ['read'],
        'team_id' => $this->team->id,
    ]);
    $this->bearerToken = $token->getKey().'|'.$plainTextToken;

    $this->server = Server::factory()->create(['team_id' => $this->team->id]);
    $this->project = Project::factory()->create(['team_id' => $this->team->id]);
    $this->environment = Environment::factory()->create(['project_id' => $this->project->id]);
    $this->application = Application::factory()->create([
        'environment_id' => $this->environment->id,
    ]);

    $this->deployment = ApplicationDeploymentQueue::create([
        'deployment_uuid' => 'vespra-list-deploy',
        'application_id' => $this->application->id,
        'server_id' => $this->server->id,
        'status' => ApplicationDeploymentStatus::IN_PROGRESS->value,
    ]);
});

function vespraDeploymentsListHeaders(string $bearerToken): array
{
    return [
        'Authorization' => 'Bearer '.$bearerToken,
        'Accept' => 'application/json',
    ];
}

test('GET /api/v1/deployments returns in-progress team deployments for a read token', function () {
    $response = $this->withHeaders(vespraDeploymentsListHeaders($this->bearerToken))
        ->getJson('/api/v1/deployments');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('deployment_uuid');
    expect($uuids)->toContain('vespra-list-deploy');
});

test('GET /api/v1/deployments does not leak other team deployments', function () {
    $otherTeam = Team::factory()->create();
    $otherServer = Server::factory()->create(['team_id' => $otherTeam->id]);
    $otherProject = Project::factory()->create(['team_id' => $otherTeam->id]);
    $otherEnvironment = Environment::factory()->create(['project_id' => $otherProject->id]);
    $otherApplication = Application::factory()->create([
        'environment_id' => $otherEnvironment->id,
    ]);
    ApplicationDeploymentQueue::create([
        'deployment_uuid' => 'secret-other-team-deploy',
        'application_id' => $otherApplication->id,
        'server_id' => $otherServer->id,
        'status' => ApplicationDeploymentStatus::IN_PROGRESS->value,
    ]);

    $response = $this->withHeaders(vespraDeploymentsListHeaders($this->bearerToken))
        ->getJson('/api/v1/deployments');

    $response->assertOk();
    $uuids = collect($response->json())->pluck('deployment_uuid');
    expect($uuids)->toContain('vespra-list-deploy')
        ->and($uuids)->not->toContain('secret-other-team-deploy');
});

test('GET /api/v1/deployments rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/deployments')->assertUnauthorized();
});
