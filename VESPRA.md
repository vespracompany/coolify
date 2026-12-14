# Vespra × Coolify

Coolify is an open-source, self-hostable PaaS (Apache-2.0). Vespra forks it at commit `3d00c4a8e9f1c7c64412f47bf504544a97a142d8` to own features, UI, and later stack splits. This file indexes the map. **Do not edit upstream app code for documentation work** — add under `docs/vespra/`.

## Run it

See [docs/vespra/00-run-it.md](docs/vespra/00-run-it.md).

Short path: copy `.env.development.example` → `.env`, set `APP_KEY` and `APP_URL=http://localhost:8000`, then:

```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
# if needed: composer install + npm run build on the host; REDIS_HOST=host.docker.internal
docker exec coolify php artisan migrate:fresh --seed --force
```

Open `http://localhost:8000` — `test@example.com` / `password`.

## Map index

| Doc | Contents |
|-----|----------|
| [docs/vespra/00-run-it.md](docs/vespra/00-run-it.md) | Clean machine runbook, ports, reset, test baseline |
| [docs/vespra/01-inventory.md](docs/vespra/01-inventory.md) | Stack, compose, routes, schema, models, jobs, API gap |
| [docs/vespra/schema.sql](docs/vespra/schema.sql) | Postgres schema-only dump |
| [docs/vespra/02-architecture.md](docs/vespra/02-architecture.md) | Layers, tenancy, auth, config key names |
| [docs/vespra/flows/](docs/vespra/flows/) | Nine end-to-end flows |
| [docs/vespra/04-seams.md](docs/vespra/04-seams.md) | UI/API gaps, DB, peel plan, upstream hotspots |
| [docs/vespra/05-change-guide.md](docs/vespra/05-change-guide.md) | How to change fields, screens, API, templates |
| [docs/vespra/06-security.md](docs/vespra/06-security.md) | Secrets, isolation, webhook review areas |
| [docs/vespra/07-change-scorecard.md](docs/vespra/07-change-scorecard.md) | Full change brainstorm scores + PR batches |
| [docs/vespra/08-architecture-decision.md](docs/vespra/08-architecture-decision.md) | Modular monolith (not microservices) |
| [docs/vespra/09-fork-hygiene.md](docs/vespra/09-fork-hygiene.md) | Upstream pin + sync cadence |
| [docs/vespra/10-deploy-mechanics.md](docs/vespra/10-deploy-mechanics.md) | Digests, healthchecks, rollback, CI |
| [docs/vespra/11-api-gap-tracker.md](docs/vespra/11-api-gap-tracker.md) | Seams gap status + Applications parity |
| [docs/vespra/12-security-defaults.md](docs/vespra/12-security-defaults.md) | Registration-off and hardening defaults |
| [docs/vespra/13-terminal-ws-contract.md](docs/vespra/13-terminal-ws-contract.md) | Terminal WS `:6002` contract |
| [docs/vespra/14-react-control-plane.md](docs/vespra/14-react-control-plane.md) | React peel shell |
| [docs/vespra/workloads/](docs/vespra/workloads/) | Declared staging workloads |
| [frontend/vespra-control-plane/](frontend/vespra-control-plane/) | React control plane (Applications list) |
| [docs/vespra/GLOSSARY.md](docs/vespra/GLOSSARY.md) | Terms |
| [docs/vespra/15-telemetry-strip.md](docs/vespra/15-telemetry-strip.md) | Coollabs phone-home / Plausible removed |
| [docs/vespra/16-cdn-cutover.md](docs/vespra/16-cdn-cutover.md) | CDN/registry cutover plan + forbidden-host guard |
| [docs/vespra/17-oracle-contracts.md](docs/vespra/17-oracle-contracts.md) | OpenAPI strangler surfaces + path index |
| [docs/vespra/18-branding-pass.md](docs/vespra/18-branding-pass.md) | Oracle meta/footer branding defaults |
| [docs/vespra/19-gcp-provisioner-spike.md](docs/vespra/19-gcp-provisioner-spike.md) | GCP CloudProvisioner spike (no apply) |
| [docs/vespra/20-docs-url-defaults.md](docs/vespra/20-docs-url-defaults.md) | Docs/contact URL env defaults |
| [docs/vespra/control-plane-scaffold/](docs/vespra/control-plane-scaffold/) | Mirrored Go+React CP scaffold until remote exists |
| [docs/vespra/generated/](docs/vespra/generated/) | Tool dumps (routes, models, Livewire actions) |

## Top 10 files to read first

1. [AGENTS.md](AGENTS.md) — project conventions (override with Vespra rules when they conflict)
2. [DEVELOPMENT.md](DEVELOPMENT.md) — local Docker
3. [routes/web.php](routes/web.php) — UI entry
4. [routes/api.php](routes/api.php) — REST
5. [app/Jobs/ApplicationDeploymentJob.php](app/Jobs/ApplicationDeploymentJob.php) — deploy
6. [bootstrap/helpers/docker.php](bootstrap/helpers/docker.php) — proxy labels
7. [app/Models/Server.php](app/Models/Server.php) — SSH hosts
8. [app/Models/Application.php](app/Models/Application.php) — apps
9. [app/Providers/AuthServiceProvider.php](app/Providers/AuthServiceProvider.php) — policies
10. [SECURITY.md](SECURITY.md) — threat model

## Agents

Cursor: [.cursor/rules/vespra-fork.mdc](.cursor/rules/vespra-fork.mdc)  
Claude: [CLAUDE.md](CLAUDE.md)
