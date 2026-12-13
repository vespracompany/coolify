# Phase 0: Run Coolify locally (pin `3d00c4a8`)

Pinned commit: `3d00c4a8e9f1c7c64412f47bf504544a97a142d8` (2026-12-11).  
Branch used for this map: `cursor/coolify-map-60b5` on `vespracompany/coolify`.

Sources: [DEVELOPMENT.md](../../DEVELOPMENT.md), [docker-compose.yml](../../docker-compose.yml), [docker-compose.dev.yml](../../docker-compose.dev.yml), [.env.development.example](../../.env.development.example).

## Exact commands (clean Linux machine)

Times below are from this mapping VM (2026-12-12). Yours will differ.

| Step | Command | Time here |
|------|---------|-----------|
| 1. Install Docker Engine + Compose plugin | Official Docker CE apt install for Ubuntu | ~20 s |
| 2. Copy env | `cp .env.development.example .env` | <1 s |
| 3. Set `APP_KEY` | Generate a `base64:…` value into `APP_KEY=` (never commit `.env`) | <1 s |
| 4. Set `APP_URL` | `APP_URL=http://localhost:8000` | <1 s |
| 5. Compose up | `docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build` | ~61 s first build |
| 6. Composer deps | Prefer host: `composer install --ignore-platform-reqs` if the container cannot reach `api.github.com` in 10 s | ~7 s (host, warm cache) / many minutes (container timeouts) |
| 7. Frontend assets | Prefer host: `npm install && npm run build` if the vite container cannot reach `registry.npmjs.org` | ~4 s |
| 8. Redis host workaround (this VM only) | Set `REDIS_HOST=host.docker.internal` when coolify→coolify-redis on the bridge network times out | <1 s |
| 9. Restart app | `docker restart coolify` then wait for `/api/health` → `OK` | ~15 s |
| 10. Fresh DB | `docker exec coolify php artisan migrate:fresh --seed --force` | ~24 s |
| 11. Open UI | Browser: `http://localhost:8000` · login `test@example.com` / `password` ([DEVELOPMENT.md:127-129](../../DEVELOPMENT.md)) | verified |

Optional after start (docs): `docker exec -it coolify php artisan migrate` ([DEVELOPMENT.md:157](../../DEVELOPMENT.md)).

## Ports and services

From [docker-compose.dev.yml](../../docker-compose.dev.yml) + [DEVELOPMENT.md](../../DEVELOPMENT.md):

| Service | Container | Host port | Role |
|---------|-----------|-----------|------|
| coolify | `coolify` | `8000`→8080, `6001` Reverb, `6002` terminal | App, Horizon, Reverb, terminal WS ([docker-compose.dev.yml:11-14](../../docker-compose.dev.yml)) |
| postgres | `coolify-db` | `5432` | App DB (`postgres:15-alpine`) ([docker-compose.yml](../../docker-compose.yml)) |
| redis | `coolify-redis` | `6379` | Cache/queues (`redis:7-alpine`) |
| vite | `coolify-vite` | `5173` | Dev assets (`node:24-alpine`); production build also works via `npm run build` |
| mailpit | `coolify-mail` | `8025` UI, `1025` SMTP | Dev mail ([DEVELOPMENT.md:136](../../DEVELOPMENT.md)) |
| minio | `coolify-minio` | `9000` API, `9001` console | Local S3 (`coollabsio/maxio`) |
| minio-init | `coolify-minio-init` | — | Creates bucket `local` then exits |
| testing-host | `coolify-testing-host` | SSH on Docker network | Local “add a server” target (sshd) |
| coolify-helper | `…-helper-1` | — | Build helper image; command `true` then exits |

Health check: `curl http://127.0.0.1:8000/api/health` → `OK` ([docker-compose.dev.yml:28-29](../../docker-compose.dev.yml)).

Horizon UI: `http://localhost:8000/horizon` when logged in as root ([DEVELOPMENT.md:135](../../DEVELOPMENT.md)).

## Docs gaps found on this machine

1. **Composer inside the coolify container** can hang on `api.github.com` zipball downloads (10 s curl timeouts). Host `composer install` worked. Not documented in DEVELOPMENT.md.
2. **Vite container `npm install`** can hit `registry.npmjs.org` timeouts. Host `npm install && npm run build` unblocked the UI (`ViteManifestNotFoundException` otherwise at [resources/views/layouts/base.blade.php](../../resources/views/layouts/base.blade.php) via Vite).
3. **Bridge DNS to Redis** resolved (`coolify-redis`) but TCP from `coolify` timed out; published port via `host.docker.internal` worked. DB already uses `DB_HOST=host.docker.internal` in [.env.development.example:20](../../.env.development.example). Documented pattern helps Redis too.
4. Empty `APP_KEY` in the example must be filled before Laravel boots cleanly.
5. Seed creates API bearer tokens named `root`, `read`, `write`, `deploy`, etc. (printed by `PersonalAccessTokenSeeder` — treat as **dev-only**, never production secrets).

## Reset

From [DEVELOPMENT.md:170-199](../../DEVELOPMENT.md):

```bash
# stop compose (Ctrl+C if foreground), then:
npm run clean
docker volume rm coolify_dev_backups_data coolify_dev_postgres_data coolify_dev_redis_data coolify_dev_coolify_data coolify_dev_minio_data
docker image prune -a
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
docker exec coolify php artisan migrate:fresh --seed --force
```

Volume names may lack the `coolify_` prefix on some machines ([DEVELOPMENT.md:182](../../DEVELOPMENT.md)).

## Test baseline (recorded)

Commands attempted at pin `3d00c4a8`:

| Suite | Command | Result |
|-------|---------|--------|
| Default (`phpunit.xml`) | `docker exec coolify php artisan test --compact` | **Aborted** before run: Pest `DatasetMissing` for `composeTemplatesWithContentVolumes()` in [tests/Unit/ComposeContentVolumeSourceValidationTest.php:106-108](../../tests/Unit/ComposeContentVolumeSourceValidationTest.php) when `GLOB_BRACE` returns empty / or memory exhaustion loading suites (`Allowed memory size of 268435456 bytes exhausted`). |
| Feature / Unit together | `php artisan test --compact tests/Feature tests/Unit` | **Aborted**: PHP memory limit 256 MB exhausted while building Pest cases. |
| Sharded CI suites | `php -d memory_limit=1024M artisan test --compact --testsuite=Shard1` (then Shard2/3) | Started with raised memory; see run log under `/tmp/vespra-tests-shard*.log` on the mapping machine. Update counts below when shards finish. |
| Postgres (`phpunit.pgsql.xml`) | `php artisan test -c phpunit.pgsql.xml --compact` | **UNVERIFIED** at first write of this file — requires raised memory + dedicated DB `coolify_testing` ([AGENTS.md](../../AGENTS.md)). |

**Recorded pass counts on this VM:**

| Batch | Result |
|-------|--------|
| `tests/Feature/AuthorizationMatrixTest.php` | **581 passed** (~34 s) |
| `AuthorizationMatrixTest` + `tests/Feature/Api` | **1649 passed** (4311 assertions, ~85 s) |
| `--testsuite=Shard2` with `memory_limit=2048M` | **5295 passed**, **56 failed**, **4 skipped** (~356 s). Failures include e.g. `ProxyRestartImagePullTest` (assert successful restart script). Treat as environment baseline, not a product regression analysis. |
| Full `php artisan test` / Shard1 (includes Unit) | **Blocked at load** — Alpine PHP in `coolify:dev` has **no `GLOB_BRACE`**, so [ComposeContentVolumeSourceValidationTest.php:94-108](../../tests/Unit/ComposeContentVolumeSourceValidationTest.php) throws Pest `DatasetMissing`. Default CLI memory often **256M** unless `PHP_MEMORY_LIMIT` / conf.d override. |
| `phpunit.pgsql.xml` full suite | **UNVERIFIED** (not completed in this map run) |

Known ratchet helper: [scripts/test-ratchet](../../scripts/test-ratchet) (CI Feature+Unit+Golden vs `tests/known-failures.txt`).

## Sign-in check (verified)

- `GET /login` → 200 after `public/build/manifest.json` exists.
- `POST /login` with seeded `test@example.com` / `password` → home dashboard HTML containing `Dashboard`, `Projects`, `Servers`.
- Browser UI: login form → Dashboard (Projects + Servers tables); `/servers` lists `localhost` with “Validation required” (seeded localhost; not yet validated).
- `GET /api/health` → `200` body `OK`.
- `GET /api/v1/teams` with `Authorization: Bearer root` → JSON including Root Team (`id` 0).

Do **not** add Austin’s real VPS or cloud accounts. Use `coolify-testing-host` for server flows.
