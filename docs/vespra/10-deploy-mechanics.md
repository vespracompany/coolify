# Deploy mechanics (Batch B)

No production deploy in this batch — declarations and runbooks only.

## Digest pinning

| Rule | Detail |
|------|--------|
| Prefer digest | `image@sha256:…` over mutable tags for Coolify self-image and declared workloads |
| GHCR | Publish fork images to GHCR; record digest in release notes / `workloads/*.yaml` |
| Compose | Staging overlays pin digests; `:latest` forbidden in staging/prod overlays |

## Healthcheck-gated deploys

Upstream `docker-compose.prod.yml` already gates `coolify` on `postgres` + `redis` health, and coolify’s own check hits `/api/health` + Reverb `/up`.

Vespra staging rule: **do not cut traffic** until the new revision’s healthcheck is healthy for the configured `start_period` + N successful intervals. Record N in the promote checklist.

## Rollback

1. Keep previous image digest recorded before promote.
2. `docker compose` (or orchestrator) retarget to previous digest.
3. Re-run healthcheck gate.
4. Do not auto-migrate destructive schema without a backup restore drill (see L21).

## CI webhooks

| Environment | Auto deploy from CI |
|-------------|---------------------|
| Staging | Allowed (GHCR push → staging webhook) |
| Production | **Manual / Austin-approved only** |

## Horizon as separate container (open verification)

s6 under `docker/production/etc/s6-overlay/s6-rc.d/` runs web + horizon + realtime **inside one container** today. Architecture decision allows same-image process split; verify whether entrypoint can start a single s6 service (e.g. horizon-only) before claiming independent worker replicas. Until verified, scale vertically or run additional full containers with queue affinity carefully.

## Workloads

Declared staging intents: [`workloads/`](workloads/).
