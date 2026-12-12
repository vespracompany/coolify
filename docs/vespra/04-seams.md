# Phase 4: Seams (where to cut)

Pin: `3d00c4a8`.

## UI from backend (Livewire ↔ API)

- Inventory: **278** Livewire PHP classes scanned ([generated/livewire-actions.json](generated/livewire-actions.json)); **229** expose public action methods beyond mount/render.
- Screens are Blade views returned from `render()` (often `livewire.*` under `resources/views/livewire`).
- REST surface: **346** `/api/v1/*` routes. Heaviest areas: services (61), applications (57), databases (48), servers (47), projects (18) — from [generated/routes.json](generated/routes.json).

### Coverage heuristic

| Screen area (Livewire folder) | Typical actions | API already covers? |
|-------------------------------|-----------------|---------------------|
| `Project/Application/*` | deploy, env, domains, advanced | Mostly yes (`/applications`, deploy) |
| `Server/*` | validate, proxy, keys | Partial (`/servers`); validation/install still UI-heavy |
| `Project/Resource/Create`, `New/Select` | create resources | Partial create endpoints exist; one-click template UX is UI |
| `Boarding/*`, `Dashboard` | onboarding | No dedicated public API for boarding |
| `Settings/*`, `Upgrade` | instance settings, self-update | Limited / admin-only; not a clean external API |
| `Terminal`, fleet metrics UIs | interactive | Terminal is WebSocket, not REST |
| `Security/ApiTokens`, profile 2FA | tokens, 2FA | Token create is UI; 2FA is Fortify/session |
| `Notifications/*` | channel settings | Some `/notifications` API; many Livewire forms |

Full per-component action lists: [generated/livewire-actions.json](generated/livewire-actions.json). Mapping every action to an OpenAPI operation was **not** automated end-to-end; treat the table as a seam map, not a proof of parity.

### Gap list before a separate frontend can replace screens

Must exist (or be added) as stable HTTP/WebSocket APIs:

1. Server validate + Docker install progress (today Livewire `ValidateAndInstall` + SSH).
2. Boarding / first-run wizard state machine.
3. Instance settings + Coolify self-upgrade triggers.
4. Interactive terminal (already separate WS on `:6002` — document contract).
5. Live deployment log streaming (queue logs + Reverb events).
6. One-click service catalog browse + create (templates JSON + parse).
7. Profile/2FA/passkeys (Fortify) without Blade.
8. Team invite/switch UX beyond raw team CRUD.
9. Proxy/domain certificate status reads.
10. Any Livewire-only mutation found in `livewire-actions.json` with no matching `/api/v1` verb — audit before peel.

## Database

| Coupling | Evidence | Worth changing? |
|----------|----------|-----------------|
| Postgres as primary | compose `postgres:15-alpine`; production clients | Keep for production |
| SQLite for tests | [phpunit.xml](../../phpunit.xml) `DB_CONNECTION=testing` | Keep; already dual |
| JSON / schemaless | Spatie schemaless on proxy etc. | Fine on both engines |
| Raw / Postgres-specific SQL | Some migrations & queries; suite tracks `known-failures-pgsql.txt` | Change only if leaving Postgres; **not worth** early |
| Encrypted casts | many models | Independent of engine |

**Verdict:** Do not swap the database early. Prefer API/UI split first.

## Framework peel plan (keep app working)

1. **First screen to move:** read-only **Applications list** (API `GET /api/v1/applications` already exists with Sanctum). Prove auth + team scoping in React (or other) against running Coolify.
2. **Second:** Application detail read + **Deploy** button via deploy API.
3. **Third:** Projects/environments CRUD via API.
4. **Stay in Laravel long-term:** Jobs, SSH/Docker orchestration, Horizon, webhook receivers, encrypted model casts, policies.
5. **Livewire remains** for admin/terminal/boarding until those APIs exist.

## Upstream sync

Hot paths by `git log` file frequency (this clone’s history; shallow clones under-count — treat as directional):

| Area | Why conflicts |
|------|----------------|
| `resources/views`, `app/Livewire` | UI churn |
| `tests/Feature`, `tests/Unit` | constant |
| `templates/compose` | one-click catalog |
| `app/Models`, `app/Jobs`, `app/Actions` | core behavior |
| `bootstrap/helpers`, `app/Http` | deploy/proxy/API |

**Vespra placement to avoid conflicts:** keep fork docs and agent rules in `docs/vespra/`, `VESPRA.md`, `.cursor/rules/vespra-fork.mdc`, `CLAUDE.md` only. Prefer additive API routes and new Livewire namespaces over editing hot upstream files when possible. Rebase often onto pinned upstream tags; never rewrite `LICENSE`.
