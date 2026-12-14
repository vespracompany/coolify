# React control plane (Batch D)

## Locked home

Greenfield Go API + React SPA lives in **`Vespra-Company/vespra-control-plane`** (separate repo). This Coolify/`vespra-devops` fork stays the **oracle** — see [17-oracle-contracts.md](./17-oracle-contracts.md).

## Transitional peel shell (this fork)

[`frontend/vespra-control-plane/`](../../frontend/vespra-control-plane/) is a short-lived Vite shell that dogfoods oracle `/api/v1` until the separate repo is pushed.

| Screen | Status |
|--------|--------|
| Applications list (`GET /api/v1/applications`) | Shell implemented |
| Application detail + Deploy | Next (prefer control-plane repo) |
| Projects CRUD | Next (prefer control-plane repo) |

Auth: Sanctum bearer token (read). Dev proxy: Vite → Coolify `:8000`.

Stay in Laravel (oracle): Jobs, SSH/Docker orchestration, Horizon, webhooks, encrypted casts, policies.

## Remote (2026-12-14)

Canonical greenfield repo: [`Vespra-Company/vespra-control-plane`](https://github.com/Vespra-Company/vespra-control-plane).  
Oracle scaffold mirror remains at [`control-plane-scaffold/`](./control-plane-scaffold/) until the remote is the source of truth.
