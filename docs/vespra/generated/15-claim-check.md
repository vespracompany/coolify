# 15-claim self-check

All claims re-checked against the tree / running container at pin `3d00c4a8`.

1. PASS: App host port 8000→8080 — `docker-compose.dev.yml`
2. PASS: PHP `^8.4` — `composer.json`
3. PASS: `route:list` JSON count 715 — `docs/vespra/generated/routes.json`
4. PASS: 80 Eloquent models — `docs/vespra/generated/models.json`
5. PASS: 85 job PHP files — `app/Jobs`
6. PASS: `PrivateKey` encrypts `private_key` — `app/Models/PrivateKey.php`
7. PASS: `ApplicationDeploymentJob` exists — `app/Jobs/ApplicationDeploymentJob.php`
8. PASS: `ByIp::submit` calls `createServerWithinLimit` — `app/Livewire/Server/New/ByIp.php`
9. PASS: Fortify `twoFactorAuthentication` — `config/fortify.php`
10. PASS: `ProxyTypes` Traefik + Caddy — `app/Enums/ProxyTypes.php`
11. PASS: `api/v1/applications` middleware includes Sanctum team + ApiAbility read
12. PASS: `InstanceSettings` model exists
13. PASS: `bootstrap/helpers/applications.php` references `ApplicationDeploymentJob`
14. PASS: OpenAPI↔routes normalized both=233 — `docs/vespra/generated/api-gap.json`
15. PASS: Container PHP has no `GLOB_BRACE` — `docker exec coolify php -r '…'`

Result: **15/15 PASS**
