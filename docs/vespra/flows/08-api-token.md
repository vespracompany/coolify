# Flow 8: API call with token (list applications, deploy)

Pin: `3d00c4a8`. **Verified**: `GET /api/v1/teams` with seeded `Authorization: Bearer root` returned Root Team JSON. List applications / deploy API: code-traced; deploy execution **UNVERIFIED** without an app.

## Steps

1. **Create token (UI)** — [Security/ApiTokens.php:185-200](../../../app/Livewire/Security/ApiTokens.php); abilities allowlist ~273 (`read`, `write`, `deploy`, `root`, …); [User::createToken](../../../app/Models/User.php) (~304-316).
2. **API middleware** — [routes/api.php:69-72](../../../routes/api.php): `auth:sanctum`, team token check, `ApiAllowed`, sensitive masking; [ApiAbility.php:30-52](../../../app/Http/Middleware/ApiAbility.php).
3. **List applications** — [routes/api.php:263](../../../routes/api.php) → [ApplicationsController::applications](../../../app/Http/Controllers/Api/ApplicationsController.php) (~351-375); ability `read`.
4. **Deploy** — [routes/api.php:162](../../../routes/api.php) `DeployController::deploy` (ability `deploy`) ~[DeployController.php:383+](../../../app/Http/Controllers/Api/DeployController.php); or `POST /applications/{uuid}/start` → `action_deploy` [ApplicationsController.php:4895-4921](../../../app/Http/Controllers/Api/ApplicationsController.php) → `queue_application_deployment(..., is_api: true)`.

```mermaid
sequenceDiagram
  participant C as Client
  participant API as ApiV1
  participant A as ApplicationsController
  participant Q as queue_application_deployment
  participant J as ApplicationDeploymentJob
  C->>API: Bearer token
  API->>A: GET applications
  A-->>C: JSON list
  C->>API: POST deploy
  API->>Q: queue
  Q->>J: dispatch
```

## DB writes

`personal_access_tokens` on create; deploy writes `application_deployment_queues`.

## Jobs

`ApplicationDeploymentJob` on deploy.

## Remote commands

Same as deploy flow once queued.
