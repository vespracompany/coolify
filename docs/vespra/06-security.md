# Phase 6: Security notes (fork review)

Pin: `3d00c4a8`. High-level only. Suspected issues for Austin go in the **draft PR body**, not in public issues. Threat model: [SECURITY.md](../../SECURITY.md).

## Where secrets live

| Secret | Storage | Protection |
|--------|---------|------------|
| SSH private keys | `private_keys.private_key` | Laravel `encrypted` cast ([PrivateKey](../../app/Models/PrivateKey.php)) |
| App / service env values | `environment_variables.value` | `encrypted` |
| S3 key/secret | `s3_storages` | `encrypted` |
| Git app client secrets / tokens | `github_apps`, `gitlab_apps`, `gitea_apps` | `encrypted` + `$hidden` |
| DB passwords | standalone_* tables | `encrypted` |
| Instance SMTP / Resend / Sentinel | `instance_settings` | `encrypted` |
| API tokens | `personal_access_tokens` (Sanctum) | hashed token at rest (Sanctum default) |
| `APP_KEY` | `.env` on Coolify host | **never commit**; encrypts the above |

Dev seed prints bearer strings like `root` / `write` — **dev only** ([00-run-it.md](00-run-it.md)).

## What runs as root on managed servers

- Team admin/owner (and write-capable API tokens) can open a terminal, deploy Compose with host mounts, and run scheduled commands — treated as **root-equivalent** on that team’s servers ([SECURITY.md](../../SECURITY.md), AGENTS threat model).
- Server validation/install runs remote install scripts via SSH ([InstallDocker](../../app/Actions/Server/InstallDocker.php), `ValidateAndInstall`).
- Localhost server (`Server` id 0) is the Coolify host — instance admins control upgrades there.

## Team isolation

- List/query helpers: `ownedByCurrentTeam()` on models (e.g. [Server.php:652](../../app/Models/Server.php)).
- Policies check `isAdminOfTeam($resource->team_id)` for sensitive ops.
- API: Sanctum + `EnsureTokenBelongsToCurrentTeamMember` + `ApiAbility`.
- Session team switch middleware: [SwitchToResourceTeam](../../app/Http/Middleware/SwitchToResourceTeam.php) on GET resource links.

**Review before customers:** any new Livewire action that loads by UUID without policy; any API route missing `api.ability`; any use of session `isAdmin()` instead of resource-team `isAdminOfTeam` after mount (called out in [AGENTS.md](../../AGENTS.md)).

## Webhooks

- Provider webhooks live under [routes/webhooks.php](../../routes/webhooks.php).
- Applications store manual webhook secrets as encrypted fields ([Application](../../app/Models/Application.php) casts).
- Verify signature validation on each provider path before exposing a fork to the internet. Wrong-signature rejection should be covered by Feature tests (project testing rules).

## Risky areas checklist (pre-customer)

1. SSH key export/download UI and API redaction (`ApiSensitiveData`).
2. Terminal WebSocket auth ([TerminalSessionService](../../app/Services/TerminalSessionService.php) team checks).
3. Compose `content:` bind volumes (admin-trusted; injection validation tests exist — note Alpine PHP may lack `GLOB_BRACE` and skip a template dataset test).
4. Cross-team IDOR on UUID routes.
5. Instance settings / registration toggle / OAuth secrets.
6. Backup download URLs and S3 credentials.
7. Proxy/ACME and wildcard domains pointing at wrong apps.
8. Dev tokens and `APP_DEBUG` left on in production images.

No exploit steps or payloads are documented here.
