# Phase 2: Architecture (pin `3d00c4a8`)

## Layers

```mermaid
flowchart TD
  Browser --> WebRoutes
  ApiClient --> ApiRoutes
  WebRoutes --> Livewire
  WebRoutes --> Fortify
  ApiRoutes --> ApiControllers
  Livewire --> Actions
  ApiControllers --> Actions
  Actions --> Models
  Actions --> Jobs
  Jobs --> Horizon
  Horizon --> RemoteSSH
  RemoteSSH --> DockerOnServer
  Models --> Postgres
  Jobs --> Redis
```

| Layer | Where | Role |
|-------|-------|------|
| Routes | [routes/web.php](../../routes/web.php), [routes/api.php](../../routes/api.php), [routes/webhooks.php](../../routes/webhooks.php) | HTTP entry |
| UI | [app/Livewire](../../app/Livewire) (~292 components) + Blade under `resources/views` | Screens + mutations |
| Auth UI/API | Fortify ([config/fortify.php](../../config/fortify.php)), Sanctum ([config/sanctum.php](../../config/sanctum.php)) | Sessions + tokens |
| Controllers | [app/Http/Controllers/Api](../../app/Http/Controllers/Api) | REST handlers (inline `Validator`) |
| Actions | [app/Actions](../../app/Actions) (~110) via `lorisleiva/laravel-actions` | Domain operations |
| Jobs | [app/Jobs](../../app/Jobs) (~85) + Horizon | Async deploy/backup/server mgmt |
| Models | [app/Models](../../app/Models) (~80) | Persistence + `ownedByCurrentTeam*` |
| Helpers | [bootstrap/helpers](../../bootstrap/helpers) | Docker labels, SSH, constants |
| Remote | SSH + Docker on managed hosts | Actual containers / proxy |

Business logic **mostly** lives in Actions and Jobs, not in controllers. Livewire components still call models/actions directly for many screens — that is the main UI/backend coupling (see [04-seams.md](04-seams.md)).

## Multi-tenancy (teams)

- Top-level tenant is a **Team** (`teams` table; root/instance team is `id = 0` — see [AGENTS.md](../../AGENTS.md) instance sentinels).
- Session “current team” via `User::currentTeam()` (cached). Lists use `Model::ownedByCurrentTeam()` (example: [app/Models/Server.php:652](../../app/Models/Server.php), [app/Models/Application.php:575](../../app/Models/Application.php)).
- Policies authorize with **resource team** helpers like `isAdminOfTeam($resource->team_id)`, not only the session team ([app/Policies/PrivateKeyPolicy.php:63](../../app/Policies/PrivateKeyPolicy.php), [AuthServiceProvider.php:79+](../../app/Providers/AuthServiceProvider.php)).
- GET pages with resource UUIDs in the route can switch session team via [app/Http/Middleware/SwitchToResourceTeam.php](../../app/Http/Middleware/SwitchToResourceTeam.php) (wired in the HTTP kernel middleware stack).
- API tokens are team-scoped (`EnsureTokenBelongsToCurrentTeamMember`, `ApiAbility:*` on routes).

Isolation rule of thumb: query by `team_id` of the resource; never trust a client-supplied id without a team check.

## Auth

| Mode | Mechanism | Notes |
|------|-----------|-------|
| Browser session | Fortify `web` guard ([config/fortify.php:20](../../config/fortify.php)) | Registration, passwords, 2FA, passkeys enabled ([config/fortify.php:154-163](../../config/fortify.php)) |
| API | Sanctum personal access tokens | Abilities: read / write / deploy / root (see seeders + `ApiAbility` middleware) |
| Roles | `Role` enum MEMBER < ADMIN < OWNER | Team pivot `team_user` |
| Gates | e.g. `createAnyResource`, `canAccessTerminal` | Registered in AuthServiceProvider |

Middleware of note: `DecideWhatToDoWithUser`, `CheckForcePasswordReset`, `RequireTeamTwoFactor`, `ApiAllowed`, `ApiSensitiveData`.

## Config (`.env` key names only)

Do not commit values. Names from [.env.development.example](../../.env.development.example) and `config/*.php` (`env()`):

**Always needed for local:** `APP_ENV`, `APP_KEY`, `APP_URL`, `APP_PORT`, `APP_DEBUG`, `DB_*`, `REDIS_HOST` / `REDIS_PORT` (set Redis host if bridge networking fails), `VITE_HOST`, `VITE_PORT`, `SSH_MUX_ENABLED`, `COOLIFY_CONTAINER_ROLE`.

**Broader set (215+ names in config):** see [generated/env-keys.txt](generated/env-keys.txt) — includes `PUSHER_*` / Reverb, `AWS_*`, OAuth provider keys (`GITHUB_*`, `GITLAB_*`, `AUTHENTIK_*`, …), `HORIZON_*`, `CDN_URL`, `SELF_HOSTED`, mail drivers, etc.

Config files directory: [config/](../../config/) (`horizon.php`, `reverb.php`, `sanctum.php`, `fortify.php`, `constants.php`, …).

## Real-time

- Laravel Reverb for status broadcasts (ports 6001).
- Separate Node terminal WebSocket server (port 6002) mounted from [docker/coolify-terminal](../../docker/coolify-terminal).
- Livewire listeners subscribe to private team channels for status events (`ApplicationStatusChanged`, etc. — see AGENTS.md Event Broadcasting).

## Instance vs customer data

Sentinel primary keys `id = 0`: Root Team, localhost `Server`, `InstanceSettings`, instance Postgres `coolify-db`, local `StandaloneDocker` destination. Do not resequence these ([AGENTS.md](../../AGENTS.md)).
