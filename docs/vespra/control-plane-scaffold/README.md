# Vespra Control Plane

Greenfield **Go API + React SPA** for Vespra DevOps. Coolify (`vespracompany/vespra-devops`) remains the behavior oracle and import source — this repo does not inherit Laravel/Livewire.

## Locked decisions

- Go control plane, React UI  
- Separate from Coolify  
- **GCP-first** CloudProvisioner (Pulumi); docker-ssh DeployTarget for BYO servers  
- **No** coollabs telemetry / phone-home  
- Valkey + Postgres  

## Layout

| Path | Role |
|------|------|
| `api/` | Go HTTP API |
| `web/` | React + Vite |
| `agent/` | Edge agent (later) |
| `provisioner/gcp/` | GCP provisioner stub |
| `contracts/` | OpenAPI / oracle notes |
| `deploy/` | Bifrost / Cloudflare hints |

## Quick start (API)

```bash
cd api && go run ./cmd/api
# GET http://127.0.0.1:8080/healthz
```

## Status

Phase 0 scaffold. Remote exists: [`Vespra-Company/vespra-control-plane`](https://github.com/Vespra-Company/vespra-control-plane) (private, empty until bootstrap).

From a laptop authenticated to that org:

```bash
./scripts/vespra-bootstrap-control-plane-remote.sh docs/vespra/control-plane-scaffold
```

Cloud agents cannot push until the Cursor GitHub App is installed on `Vespra-Company` (or the App installation includes this repo).
