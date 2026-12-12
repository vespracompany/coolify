# Phase 1: Inventory (pin `3d00c4a8`)

Generated from tools and source at commit `3d00c4a8e9f1c7c64412f47bf504544a97a142d8`. Companion dumps live under [generated/](generated/).

## Stack and versions

| Piece | Version / pin | Source |
|-------|---------------|--------|
| PHP | `^8.4` (image `8.4-fpm-nginx-alpine-v5.2.2`) | [composer.json](../../composer.json), [docker/development/Dockerfile:2-3](../../docker/development/Dockerfile), [docker/production/Dockerfile:2-3](../../docker/production/Dockerfile) |
| Laravel | `v12.74.0` | `composer.lock` / runtime `php artisan --version` |
| Livewire | `v3.8.12` | `composer.lock` |
| Horizon | `v5.52.0` | `composer.lock` |
| Sanctum | `v4.5.0` | `composer.lock` |
| Fortify | `v1.44.0` | `composer.lock` |
| Reverb | `v1.14.0` | `composer.lock` |
| Tailwind CSS | `4.3.5` | [package.json](../../package.json) |
| Vite | `8.3.8` | [package.json](../../package.json) |
| Svelte | `5.59.1` | [package.json](../../package.json) |
| Postgres (dev/prod server) | `15-alpine` image | [docker-compose.yml](../../docker-compose.yml) |
| Redis | `7-alpine` | [docker-compose.yml](../../docker-compose.yml) |
| Nginx (in app image) | `1.31.10-r1` ARG | [docker/production/Dockerfile:10](../../docker/production/Dockerfile) |
| Managed-server proxy | Traefik **or** Caddy (`ProxyTypes`) | [app/Enums/ProxyTypes.php](../../app/Enums/ProxyTypes.php), [bootstrap/helpers/docker.php:1397-1514](../../bootstrap/helpers/docker.php) |

## Compose services (who talks to whom)

```mermaid
flowchart LR
  Browser --> Coolify
  Browser --> Vite
  Browser --> MailpitUI
  Coolify --> Postgres
  Coolify --> Redis
  Coolify --> Minio
  Coolify --> TestingHost
  Coolify --> MailpitSMTP
  MinioInit --> Minio
  Coolify -.helper image.-> Helper
```

| Service | Does | Talks to |
|---------|------|----------|
| `coolify` | Laravel app, PHP-FPM, Nginx, Horizon, Reverb, terminal WS | postgres, redis, minio, testing-host, mailpit, host Docker via testing-host |
| `postgres` | Primary DB | coolify (TCP 5432) |
| `redis` | Cache + Horizon queues | coolify (TCP 6379) |
| `vite` | `npm run dev` HMR | browser; mounts repo |
| `mailpit` | Catch SMTP | coolify mailer → `:1025`; UI `:8025` |
| `minio` / `minio-init` | Local S3 + create bucket `local` | coolify S3 client |
| `testing-host` | SSH target with Docker socket | coolify SSH; Docker daemon |
| `coolify-helper` | Builds helper image; exits | used as image for remote builds |

Citations: [docker-compose.dev.yml:1-158](../../docker-compose.dev.yml), [docker-compose.yml:1-40](../../docker-compose.yml).

## Routes

- Captured: [generated/routes.json](generated/routes.json) via `php artisan route:list --json` (**715** routes).
- Groups (by URI heuristic):

| Group | Count | Auth / middleware pattern |
|-------|------:|---------------------------|
| web | 341 | Session stack; Fortify login; Livewire full-page components |
| api | 349 | Mostly `/api/v1/*` |
| webhooks | 17 | Git provider / Stripe style paths under webhook URIs |
| livewire | 6 | Livewire update endpoints |
| health | 2 | e.g. `/api/health` |

Sample API middleware for `GET api/v1/applications`: `api`, `Authenticate:sanctum`, `EnsureTokenBelongsToCurrentTeamMember`, `ApiAllowed`, `ApiSensitiveData`, `ApiAbility:read` (from route list dump).

Route sources: [routes/web.php](../../routes/web.php), [routes/api.php](../../routes/api.php), [routes/webhooks.php](../../routes/webhooks.php).

## Data model

- Schema dump: [schema.sql](schema.sql) (`pg_dump --schema-only` from Postgres 15.20 after migrate/seed).
- Tables: **90** listed in [generated/tables.txt](generated/tables.txt).

```mermaid
erDiagram
  teams ||--o{ team_user : has
  users ||--o{ team_user : belongs
  teams ||--o{ servers : owns
  teams ||--o{ projects : owns
  projects ||--o{ environments : has
  environments ||--o{ applications : has
  environments ||--o{ services : has
  servers ||--o{ standalone_dockers : destinations
  applications ||--o{ application_deployment_queues : deployments
  applications ||--o{ application_settings : settings
  private_keys ||--o{ servers : used_by
  teams ||--o{ private_keys : owns
  teams ||--o{ s3_storages : owns
  instance_settings ||--|| instance_settings : singleton_id0
```

Core tables (names from dump): `users`, `teams`, `team_user`, `servers`, `server_settings`, `projects`, `environments`, `applications`, `application_settings`, `application_deployment_queues`, `services`, `private_keys`, `environment_variables`, `scheduled_database_backups`, `s3_storages`, `instance_settings`, plus standalone DB tables (`standalone_postgresqls`, …).

## Models

- Count: **80** Eloquent model classes under `app/Models` ([generated/models.json](generated/models.json), [generated/models.txt](generated/models.txt)).
- Encrypted cast fields appear on ~30 models (Laravel `encrypted` cast). High-value examples:

| Model | Encrypted fields (sample) | File |
|-------|---------------------------|------|
| `PrivateKey` | `private_key` | [app/Models/PrivateKey.php](../../app/Models/PrivateKey.php) |
| `EnvironmentVariable` | `value` | [app/Models/EnvironmentVariable.php](../../app/Models/EnvironmentVariable.php) |
| `S3Storage` | `key`, `secret` | [app/Models/S3Storage.php](../../app/Models/S3Storage.php) |
| `Application` | git HTTPS password, webhook secrets, basic auth | [app/Models/Application.php](../../app/Models/Application.php) |
| `InstanceSettings` | SMTP/Resend/sentinel/domain-connect | [app/Models/InstanceSettings.php](../../app/Models/InstanceSettings.php) |
| DB standalones | `*_password` | e.g. [StandalonePostgresql.php](../../app/Models/StandalonePostgresql.php) |

Full relation lists: regenerate from [generated/models.json](generated/models.json).

## Background work

### Queued jobs

- **85** job classes under `app/Jobs` ([generated/jobs.json](generated/jobs.json)).
- Notable: `ApplicationDeploymentJob`, `DatabaseBackupJob`, `ServerManagerJob`, `UpdateCoolifyJob`, `CheckForUpdatesJob`, `ScheduledJobManager`, webhook/sentinel related jobs.

### Horizon queues

Self-hosted default: `HORIZON_QUEUES` → `high,default` ([config/horizon.php:28](../../config/horizon.php)).  
Cloud pools named: `deployments`, `crons`, `high`, `default`, `maintenance`, `webhooks`, `sentinel` ([config/horizon.php](../../config/horizon.php) `$cloudQueues`).

### Schedule (triggers)

From [app/Console/Kernel.php:41-119](../../app/Console/Kernel.php):

| Cadence | What |
|---------|------|
| every minute (dev) | `horizon:snapshot`, `CleanupInstanceStuffsJob`, `ServerManagerJob` |
| every minute | `ReconcileGithubRunnersJob` |
| every 10–15 min | helper image check (dev), livewire tmp cleanup |
| hourly | SSH key cleanup, mux cleanup, Sanctum prune, API token warnings, missing backup checks, S3 revalidate, DNS orphan release |
| daily / twice daily | stucked resources, unreachable servers (prod), SSL regenerate |
| cron from settings | `PullTemplatesFromCDN`, `PullChangelog`, update checks / `UpdateCoolifyJob` via `scheduleUpdates()` |

Also [routes/console.php](../../routes/console.php) for Artisan closures.

## Outside connections

| Target | How | Entry points |
|--------|-----|--------------|
| Managed servers | SSH (phpseclib / multiplex) | remote process helpers; `Server` model |
| Docker on servers | SSH-wrapped `docker` / compose | deployment jobs, proxy helpers |
| GitHub/GitLab/Gitea/Bitbucket | OAuth apps + webhooks | `GithubApp`/`GitlabApp`/`GiteaApp`; [routes/webhooks.php](../../routes/webhooks.php) |
| Notifications | Email, Discord, Slack, Telegram, Pushover, webhook | `*NotificationSettings` models + notification jobs |
| S3 backups | Flysystem AWS S3 | `S3Storage`, backup jobs |
| Let's Encrypt / TLS | Traefik/Caddy certificate resolvers | proxy label helpers (`certificate_resolver` default `letsencrypt` in [bootstrap/helpers/docker.php:1095](../../bootstrap/helpers/docker.php)) |
| CDN | Templates/changelog pull | `PullTemplatesFromCDN`, `PullChangelog` |

## API vs OpenAPI

Compare [openapi.json](../../openapi.json) paths (prefixed with `/api/v1` when missing) to `route:list` URIs under `api/`.

| Metric | Count |
|--------|------:|
| OpenAPI paths | 234 |
| `api/*` routes | 238 |
| Match (normalized `{param}`) | 233 |
| Only in OpenAPI | 1 — `/api/v1/applications/{}/secret-manager` |
| Only in routes | 5 — `/api/feedback`, `/api/health`, `/api/v1/sentinel/push`, `/api/v1/teams/current`, `/api/{}` |

Details: [generated/api-gap.json](generated/api-gap.json).

OpenAPI is the published contract for most `/api/v1` resources; health, feedback, sentinel push, and `teams/current` are live routes not fully mirrored in that OpenAPI set (or use different naming).
