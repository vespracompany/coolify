# Handoff: Cloudflare Containers research (Redis/Postgres, control plane ideas)

Written 2026-12-13 at the end of a research session. Nothing in the Coolify code was changed. This file is the only addition.

## Goal
Find a proper way to run **Redis and Postgres on Cloudflare Containers**, and find an innovative tool to build around that (Vespra is a fork of Coolify).

## Key facts learned
- **Cloudflare Containers** are managed by a Durable Object class (`ctx.container`). The Worker calls `container.start()`, polls a `/health` endpoint, then reaches the container with `container.getTcpPort(port).fetch(...)`. Route per instance with `getByName(id)`. Instances stop after an inactivity timeout. Source: https://developers.cloudflare.com/containers/
- **Disk is ephemeral** (my understanding; the overview page I fetched does not state it). Data on the container disk is lost when the instance stops, restarts, or is replaced by a deploy. **Verify on https://developers.cloudflare.com/containers/platform/limits/ before designing around it.**
- **No public inbound TCP.** Reach containers through a Worker or Durable Object, not a public `postgres://` socket.
- **Snapshots may exist.** The Armada repo (below) talks about environment snapshots with an account-level limit. This could change the persistence design. **Unverified. Check the current Containers docs first.**
- **Artifacts** (Cloudflare Git-compatible storage, beta) limits: 1 GB per repo for repos created on/after 2026-09-29 (10 GB for older), 64 MiB per push, 2,000 git requests per 10 s per repo, 1 TB per account on Paid. It stores Git only: no PRs, CI, review, search or LFS. Source: https://developers.cloudflare.com/artifacts/platform/limits/
- **Kubernetes cannot run on Cloudflare** (isolates and managed VMs, no kernel access). Its *ideas* (declarative state, reconcile loops) can be rebuilt on Workers, Durable Objects, Queues, Containers and R2.

## Recommended design (not yet built)
**Redis**
- Use a thin Dockerfile on the official `redis` image, or on Valkey (`valkey-io/valkey`, BSD).
- Entrypoint: restore the latest RDB from R2 on boot, snapshot to R2 on a schedule and on shutdown, expose `/health`.
- For small use cases, Durable Object SQLite or KV may be simpler than Redis.

**Postgres**
- Run it in a container owned by one Durable Object per database.
- Restore from R2 on start (base backup plus WAL, or `pg_dump` for small data). Archive WAL continuously to R2. Snapshot before sleep.
- Expect cold starts of seconds. This fits per-tenant, per-preview or per-branch databases, not one large always-on primary.
- For production-grade state, consider Hyperdrive in front of an external Postgres, or D1 / Durable Object SQLite.

**Redis licensing:** Redis moved from BSD to RSALv2/SSPL after 7.2, and Redis 8 added AGPLv3 as an option. Read the repo `LICENSE` files before offering Redis as a hosted product. Valkey avoids the problem. (My summary of this may be out of date.)

## Product ideas, ranked
1. Database branching plus a control plane in one product (Postgres per PR or agent run, R2 snapshots, scale to zero). Best fit for Vespra and Coolify.
2. Coolify-style control plane for Cloudflare Containers (templates, env and secrets, rollbacks, previews, logs).
3. Multi-service orchestration in one file (app + Postgres + Redis + worker).
4. Portability layer (same config on Cloudflare, VPS, or k3s).
5. A deploy-focused "GitHub-lite" on top of Artifacts (push, build in a Container, preview, review UI).
6. Agent sandboxes: crowded (E2B, Daytona, Vercel, Modal, Cloudflare Sandbox). Low priority.

**Risk:** anything built on Containers or Durable Objects can be undercut by Cloudflare shipping it. Check their changelog first. **Prototype snapshot and restore first**, since it decides whether the database ideas are viable.

## Repos and links reviewed

| Repo | What it is | Use for us |
|---|---|---|
| github.com/AshishKumar4/armada | Fast, mappable compute and CI on Cloudflare Containers (Worker + Durable Objects + Containers). MIT, one maintainer, 135 stars, no releases | Best reference for a container-fleet control plane. Read the code |
| github.com/cloudflare/serverless-registry | Docker/OCI registry on Workers + R2 (Apache-2.0, 1.6k stars, JWT auth, experimental GC) | Private image registry. Use latest main (JWT audience fix) |
| github.com/cloudflare/containers (our fork below) | Helper package for the `Container` class | Base layer for any Containers tooling |
| github.com/morluto (296 repos) | Mostly forks and awesome-lists. Originals: `rea`, `leantoken`, `flameox`, `jacobian`, `gitcontribute`, `smokinggun`, `internalcot` | No Postgres/Redis/Cloudflare infra. Possibly useful: `AgentENV`, `crabbox`, `executor`, `incur`, `flameox` (profiling), `leantoken` (code navigation over MCP) |
| github.com/e2b-dev/e2b | Open-source agent sandboxes (Firecrawl microVMs) | Alternatives: Daytona, Vercel Sandbox, Modal, Cloudflare Sandbox SDK |
| github.com/semgrep/semgrep | Pattern-based SAST (supports PHP) | Possible CI check. CodeQL has no PHP support |
| github.com/microsoft/vscode-vsce | VS Code extension packaging CLI | Not related to this project |

## Clones available in this session
Both are shallow, read-only clones, so they may be gone in a new session:
- `/home/user/vespra-company/gitea` (Vespra-Company/gitea, fork of Gitea, `main` at `9cf23ed`)
- `/home/user/vespra-company/containers` (Vespra-Company/containers, fork of cloudflare/containers, `main` at `a17055c`)

I could not push to either (anonymous read access only). Attach with push access via `add_repo` (`access: "push"`) if needed. Neither has been read in depth.

## Suggested next steps
1. Read the Containers **limits** page and confirm: disk persistence, snapshot support, instance limits.
2. Read `Vespra-Company/containers` (`src/`, `examples/`, `docs/`) to see how start, sleep, ports and lifecycle work.
3. Read Armada's source for scheduling, snapshots and draining patterns.
4. Prototype: a Valkey container with R2 restore and snapshot, driven by a Durable Object. Then repeat for Postgres with WAL archiving.
5. Write a design doc for the database-branching control plane. Keep it separate from Coolify code to protect upstream mergeability.
6. Check the Cloudflare changelog for overlap before committing to a product direction.

## Open questions
- Does Cloudflare offer snapshots or persistent volumes for Containers today?
- Which Postgres size and recovery-time targets are acceptable (cold start seconds, RPO)?
- Will this be a Coolify driver, or a separate service?
- Is the `Vespra-Company/gitea` fork part of this plan, or unrelated?

## Constraints for this repo
`CLAUDE.md`: read `VESPRA.md` and `docs/vespra/` first, keep upstream Coolify changes minimal for mergeability, put Vespra docs in `docs/vespra/`, no secrets in commits, keep `LICENSE` as Apache-2.0.

## Caveats on this research
- Most findings come from search excerpts and summaries, not full docs.
- Several claims (disk ephemerality, snapshots, Redis licensing, Cloudflare org repo names) are from memory and unverified.
- Vendor-written comparisons (Vercel, Blaxel, Fly) were used for the sandbox landscape. Check them against each provider's docs.
