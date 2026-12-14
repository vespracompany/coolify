# Vespra Deploy — React control plane (transitional shell)

**Canonical greenfield:** `Vespra-Company/vespra-control-plane` (Go API + React).  
This tree is a Batch D peel against Coolify oracle `GET /api/v1/applications` until that remote exists.

## Run

```bash
cd frontend/vespra-control-plane
pnpm install   # or npm install
pnpm dev
```

Set `VITE_COOLIFY_TOKEN` (Sanctum personal access token with `read`) and optionally `VITE_COOLIFY_API_BASE` (default `/api/v1`, proxied to `http://localhost:8000`).

## Peel order

1. Applications list (this shell)
2. Application detail + Deploy — prefer the separate control-plane repo
3. Projects CRUD — prefer the separate control-plane repo

Oracle contracts: [`docs/vespra/17-oracle-contracts.md`](../../docs/vespra/17-oracle-contracts.md).  
Jobs, SSH, and orchestration stay in Laravel on this fork.
