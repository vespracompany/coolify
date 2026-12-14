# Telemetry and branding strip (Phase 0)

Vespra keeps Coolify as an oracle but does not phone home to coollabs.

## Removed / disabled

| Item | Change |
|------|--------|
| `undead.coolify.io` alive ping | Deleted from `app:init` |
| Plausible (`analytics.coollabs.io`) | Removed from `layouts/base.blade.php` |
| Anonymous telemetry toggle | Removed from Advanced settings; `do_not_track` always saved `true` |
| Sponsorship popup | Off by default; UI controls removed; no longer shown just because `isDev()` |
| Migration | Sets existing rows to `do_not_track=true`, `is_sponsorship_popup_enabled=false` |

## Kept on purpose

- In-product **traffic analytics** (Sentinel / dashboard) — first-party product feature, not coollabs telemetry.
- CDN update checks to `cdn.coollabs.io` — still used until Vespra hosts its own `versions.json` (see [16-cdn-cutover.md](./16-cdn-cutover.md)).

## Tests / guards

- `tests/Feature/Telemetry/NoPhoneHomeTest.php`
- `scripts/vespra-check-forbidden-hosts` + [`forbidden-hosts.yaml`](./forbidden-hosts.yaml)
