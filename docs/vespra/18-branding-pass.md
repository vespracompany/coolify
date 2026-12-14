# Oracle branding pass (Phase 1 slice)

Product UI for Vespra DevOps is greenfield React. This fork only needs **defaults** that stop advertising Coolify/coollabs on first paint.

## Changed

| Surface | Before | After |
|---------|--------|-------|
| HTML title / apple-web-app | Hardcoded `Coolify` | `InstanceSettings` display name, fallback `Vespra Deploy` |
| OG / Twitter meta | `cdn.coollabs.io/og-images/*`, coolify.io | Local logo asset + `config('app.url')` |
| Proxy error footer | “Served by Coolify” → coolify.io | Omitted |
| Seeder | Already `Vespra Deploy` | Unchanged |

## Not in this pass

- Full Blade string inventory  
- CSS token rename of every `--coollabs-*` class  
- Theme swatch named `Coolify` in the theme picker (cosmetic)  
- Helper image / CDN defaults (see [16-cdn-cutover.md](./16-cdn-cutover.md))

## Tests

`tests/Feature/VespraBrandingDefaultsTest.php`
