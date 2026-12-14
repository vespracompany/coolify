# Coolify fork — full change scorecard

Workshop output from `01-inventory.md`, `04-seams.md`, `05-change-guide.md`, `06-security.md`. Scores are 1–5 (higher = more). **Must-before** = required before first customer-facing staging deploy of Vespra Deploy.

Legend: **UV** user value · **EF** effort · **UM** upstream-merge risk · **SR** security risk.

## Must-before first deployment

| ID | Change | Bucket | UV | EF | UM | SR | Notes | PR group |
|----|--------|--------|----|----|----|----|-------|----------|
| M1 | Upstream pin file + sync cadence doc | Fork hygiene | 4 | 1 | 1 | 1 | Document pin `3d00c4a8…`; never rewrite LICENSE | A |
| M2 | Additive placement rule (docs/vespra, new namespaces) | Fork hygiene | 5 | 1 | 1 | 1 | Avoid `app/Livewire`, hot views | A |
| M3 | Registration **off** by default (seed + root path) | Branding / Security | 5 | 1 | 2 | 5 | RootUserSeeder already disables; seed must match | A |
| M4 | Thin branding: instance name + Relay CSS tokens | Branding | 4 | 2 | 2 | 1 | Defer deep Coolify→Vespra renames | A |
| M5 | API enabled intentionally; no open registration | Security | 5 | 1 | 1 | 5 | Harden seed/prod defaults | A |
| M6 | Webhook signature review checklist in CI/docs | Security | 5 | 2 | 1 | 5 | No payload docs; Feature tests required | A |
| M7 | Digest pinning for self / declared images | Deploy | 5 | 3 | 2 | 4 | Pin by digest in compose / CI | B |
| M8 | Healthcheck-gated deploy + rollback runbook | Deploy | 5 | 4 | 3 | 3 | Use existing healthchecks; document rollback | B |
| M9 | Staging-only CI deploy webhooks; GHCR | Deploy | 4 | 3 | 2 | 4 | Production promote is manual/approved | B |
| M10 | Declare staging workloads (Postgres, Valkey, Gitea) | Deploy / Data | 5 | 3 | 1 | 3 | Declarative manifests under docs/vespra | B |
| M11 | Applications list API parity proof (auth + team scope) | API / Frontend | 5 | 2 | 1 | 3 | First peel gate | C |
| M12 | Keep Postgres 15 (no early swap) | Data | 3 | 1 | 1 | 2 | Seams verdict | B |

## After first deployment (ordered)

| ID | Change | Bucket | UV | EF | UM | SR | Notes | PR group |
|----|--------|--------|----|----|----|----|-------|----------|
| L1 | Valkey swap for `redis:7-alpine` | Data | 3 | 2 | 2 | 2 | Drop-in protocol; time after M10 | B→later |
| L2 | External vs bundled DB for Coolify itself | Data / Ops | 4 | 3 | 2 | 3 | Prefer external for staging+ | later |
| L3 | Server validate + Docker install progress API | API | 5 | 4 | 3 | 4 | Gap #1 | C |
| L4 | Boarding / first-run wizard API | API | 4 | 4 | 3 | 2 | Gap #2 | C |
| L5 | Instance settings + self-upgrade API | API | 4 | 3 | 3 | 4 | Gap #3 | C |
| L6 | Terminal WS contract documented + client | API | 4 | 3 | 2 | 5 | Gap #4 (`:6002`) | C |
| L7 | Live deploy log streaming (Reverb contract) | API | 5 | 4 | 3 | 2 | Gap #5 | C |
| L8 | Service catalog browse/create API | API | 4 | 4 | 4 | 2 | Gap #6; `templates/compose` hotspot | C |
| L9 | Fortify/2FA/passkeys without Blade | API / Security | 5 | 4 | 3 | 5 | Gap #7 | C |
| L10 | Team invite/switch beyond raw CRUD | API | 4 | 3 | 2 | 3 | Gap #8 | C |
| L11 | Proxy / cert status reads | API | 3 | 2 | 2 | 2 | Gap #9 | C |
| L12 | Livewire-only mutation audit → API | API | 5 | 5 | 4 | 4 | Gap #10 | C |
| L13 | React control plane: Applications list | Frontend | 5 | 4 | 1 | 2 | Peel order step 1 | D |
| L14 | React: App detail + Deploy | Frontend | 5 | 4 | 1 | 3 | Peel order step 2 | D |
| L15 | React: Projects CRUD | Frontend | 4 | 3 | 1 | 2 | Peel order step 3 | D |
| L16 | Pulumi Automation runner (separate service) | New | 5 | 5 | 1 | 3 | New TS code; not Laravel split | later |
| L17 | Deploy targets: Docker VPS → GKE → Cloudflare | New | 5 | 5 | 2 | 4 | Plugin model after runner | later |
| L18 | Secrets/vault backend (Infisical-shaped) | New / Security | 5 | 5 | 2 | 5 | After headless core | later |
| L19 | Vespra Auth SSO | New / Security | 5 | 5 | 2 | 5 | Replace ad-hoc OAuth later | later |
| L20 | Self-update channel for fork images | Ops | 4 | 3 | 3 | 4 | After digest pinning | later |
| L21 | Backups/restore drills | Ops | 5 | 3 | 1 | 3 | Staging first | later |
| L22 | Observability (structured logs, traces) | Ops | 4 | 3 | 2 | 2 | | later |
| L23 | Cost guardrails | Ops | 3 | 3 | 1 | 1 | | later |
| L24 | Deep rename Coolify→Vespra Deploy in UI strings | Branding | 2 | 5 | 5 | 1 | **Defer** — conflict magnet | deferred |
| L25 | Split Laravel into network microservices | Architecture | 1 | 5 | 5 | 4 | **Reject for now** — see `08-architecture-decision.md` | rejected |

## Hot-path conflict zones (merge risk)

| Path | Risk | Vespra rule |
|------|------|-------------|
| `app/Livewire`, `resources/views` | Very high | Prefer React peel + additive APIs |
| `templates/compose` | High | Additive templates only |
| `app/Jobs` | High | Wrap / config; avoid rewrite |
| `tests/*` | High | Extend; don’t weaken |
| `docs/vespra`, `VESPRA.md`, frontend app | Low | Preferred home for fork work |

## First reviewable batch cut (this PR series)

1. **Batch A** — M1–M6 (hygiene, branding tokens, registration-off, security defaults docs)
2. **Batch B** — M7–M12 + workload declarations (mechanics docs + staging manifests; Valkey swap optional follow-up)
3. **Batch C** — M11 + gap tracker + Applications parity test; stub contracts for L3–L12
4. **Batch D** — L13 shell (Applications list against API v1); L14–L15 follow

Austin open decisions (not blocking Batch A/C/D docs+shell): Valkey swap timing, first deploy target (VPS Docker only vs GKE), Pulumi runner priority.
