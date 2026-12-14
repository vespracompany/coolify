# Oracle contract fixtures

- `surfaces.yaml` — which `/api/v1` areas the strangler must match  
- `openapi-path-index.json` — generated from repo-root `openapi.yaml`

Regenerate the index:

```bash
./scripts/vespra-openapi-path-index
```

Do not commit a full copy of `openapi.yaml` here — keep one living file at the repo root.
