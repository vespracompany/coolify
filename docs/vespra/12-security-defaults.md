# Security hardening defaults (Batch A)

Threat model: upstream `SECURITY.md` + `docs/vespra/06-security.md`. This file records **Vespra defaults**, not exploit steps.

## Defaults

| Setting | Vespra default | Why |
|---------|----------------|-----|
| `is_registration_enabled` | `false` | No open signup on fresh instances |
| `instance_name` | `Vespra Deploy` | Product branding without deep renames |
| `smtp_from_name` | `Vespra Deploy` | Match product name on mail |
| Root user path | Disables registration after create | Already in `RootUserSeeder` |
| Dev API tokens in seed | Dev-only | Never ship `APP_DEBUG` / seed bearers to prod |

## Pre-customer checklist (from 06-security)

1. SSH key export/download redaction
2. Terminal WebSocket team checks
3. Compose bind-volume trust boundary
4. Cross-team IDOR on UUID routes
5. Instance settings / registration / OAuth secrets
6. Backup download URLs and S3 credentials
7. Proxy/ACME domain binding
8. Dev tokens and debug flags off in production images

## Webhooks

Provider webhooks: `routes/webhooks.php`. Before internet exposure, ensure each provider path has signature verification covered by Feature tests. Do not document bypass payloads.
