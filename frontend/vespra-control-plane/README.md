# Vespra Deploy — React control plane (shell)

Batch D peel: Applications list against Coolify `GET /api/v1/applications`.

## Run

```bash
cd frontend/vespra-control-plane
pnpm install   # or npm install
pnpm dev
```

Set `VITE_COOLIFY_TOKEN` (Sanctum personal access token with `read`) and optionally `VITE_COOLIFY_API_BASE` (default `/api/v1`, proxied to `http://localhost:8000`).

## Peel order

1. Applications list (this shell)
2. Application detail + Deploy
3. Projects CRUD

Jobs, SSH, and orchestration stay in Laravel.
