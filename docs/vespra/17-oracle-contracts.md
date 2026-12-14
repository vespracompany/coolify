# Oracle OpenAPI contracts (strangler)

Coolify/`vespra-devops` is the **behavior oracle**. The greenfield Go control plane must match `/api/v1` semantics for the surfaces below — not Livewire UI.

## Artifacts in this fork

| Path | Role |
|------|------|
| [`openapi.yaml`](../../openapi.yaml) | Living OpenAPI 3 contract |
| [`contracts/openapi-path-index.json`](./contracts/openapi-path-index.json) | Compact path/method index for harnesses |
| [`contracts/surfaces.yaml`](./contracts/surfaces.yaml) | Minimum surfaces for importer + parity |
| [`contracts/README.md`](./contracts/README.md) | How to regenerate / run checks |
| `tests/Feature/Api/Vespra*ParityApiTest.php` | Oracle list/detail parity (apps, servers, projects, envs, …) |

## Greenfield harness (separate repo)

Target: `Vespra-Company/vespra-control-plane` → `contracts/`  

1. Point `ORACLE_BASE_URL` at a running oracle (`APP_URL` + Sanctum token with `read`).  
2. Assert status + schema for each path in `surfaces.yaml` (start with Applications + Servers).  
3. Golden HTTP fixtures may live in the control-plane repo; do not duplicate Laravel Feature tests there.

Until the control-plane remote exists, keep improving oracle Feature tests here and refresh the path index with `scripts/vespra-openapi-path-index`.

## Out of scope

- Rewriting Coolify endpoints in this PR  
- OpenTofu apply / destroys  
- Full Livewire branding rename  
