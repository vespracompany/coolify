# Architecture decision — modular monolith (not microservices)

**Status:** Accepted for Vespra Deploy v1 (Coolify fork).  
**Date:** 2026-12-14  
**Pin:** `3d00c4a8e9f1c7c64412f47bf504544a97a142d8`

## Decision

**Do not** break the Laravel Coolify monolith into network microservices before (or for) first deployment.

Keep **one Laravel codebase / production image**, separate by **process** where useful:

```mermaid
flowchart LR
    subgraph monolith [Modular monolith - one Laravel codebase]
        Web[Web and API]
        DeployWorker[Horizon deployments worker]
        Scheduler[Scheduler]
        Realtime[Reverb and terminal WS]
    end
    Web --> Postgres[(Postgres 15)]
    Web --> Cache[(Redis / Valkey)]
    DeployWorker --> SSH[SSH to managed servers]
    ReactUI[React control plane - new] -->|API v1| Web
    PulumiRunner[Pulumi runner - new separate service] --> Web
```

## Why (validated against inventory)

| Factor | Evidence | Implication |
|--------|----------|-------------|
| Shared tenancy | Team / server / application ownership + policies | One transactional domain |
| Encrypted casts | ~30 models; `APP_KEY` | Splitting stores multiplies key/rotation risk |
| Stateful deploys | `ApplicationDeploymentJob`, SSH, Horizon | Network service split adds distributed-transaction pain |
| Upstream merge | Hot paths in Livewire, Jobs, templates | More repos = more conflict surfaces |
| API already large | ~349 `/api/v1` routes | Headless peel is cheaper than rewrite |

## Extract as true separate services only when…

| Candidate | When | Why isolated |
|-----------|------|--------------|
| React control plane | Now (Batch D shell) | New UI; consumes API v1 |
| Pulumi Automation runner | After first Docker VPS path | New TS; long-running IaC; not Coolify’s PHP domain |
| MCP / API gateway | If multi-product auth needs it | Edge concern |
| Log / realtime streaming | If load proves Reverb/WS bottleneck | Scale evidence required |

## Process separation (same image)

Verified layout: `docker/production/etc/s6-overlay/s6-rc.d/` runs `horizon`, `scheduler-worker`, `reverb`, `terminal-server`, and web **inside one container** via s6. Same-image process split (horizon-only container) needs an entrypoint/s6 mode that starts a subset of services — not enabled yet; prefer documenting before claiming independent replicas.

| Process | Role | Scale independently? |
|---------|------|----------------------|
| Web/API (PHP-FPM + Nginx) | Control plane HTTP | Yes |
| Horizon worker | Deployments / queues | Yes (same image) |
| Scheduler | Cron | Usually one |
| Reverb + terminal WS | Realtime | Yes if load needs |

## Rejected alternative

Full NestJS/TS rewrite of Coolify remains a **parallel long-term option** (separate plan), not a prerequisite for first deployment. Do not run both as production engines simultaneously.

## Revisit criteria

Reconsider network microservices only with **load or team evidence**: e.g. deploy queue saturation that process scaling cannot fix, or a dedicated team owning only orchestration with a clear API boundary and dual-write strategy.

## Austin sign-off items

- [x] Modular monolith + process separation (this doc) — **recommended accept**
- [ ] Valkey swap timing
- [ ] First deploy target: Docker VPS only vs GKE
- [ ] Pulumi runner priority vs React peel depth
