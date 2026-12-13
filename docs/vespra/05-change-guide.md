# Phase 5: Change guide (worked examples)

Pin: `3d00c4a8`. Examples are recipes for the fork — do not apply them in the mapping PR.

## 1. Add a field to applications

| Touch | Where |
|-------|-------|
| Migration | `php artisan make:migration add_X_to_applications_table` under [database/migrations](../../database/migrations) |
| Model | `$fillable` / `casts()` on [app/Models/Application.php](../../app/Models/Application.php) |
| UI | Livewire + Blade under [app/Livewire/Project/Application](../../app/Livewire/Project/Application) |
| API | [ApplicationsController](../../app/Http/Controllers/Api/ApplicationsController.php) + OpenAPI attributes; regenerate docs |
| Transfer | If server-owned: update ServerTransfer exporter lists ([AGENTS.md](../../AGENTS.md)) |
| Test | Feature HTTP test: create/update app with token; assert DB + JSON field. Prefer `/api/v1` boundary. |

## 2. Add a new screen

| Touch | Where |
|-------|-------|
| Livewire | `php artisan make:livewire Project/MyScreen --no-interaction` |
| Route | [routes/web.php](../../routes/web.php) full-page component route |
| Nav | layout / sidebar Blade |
| Authorize | `$this->authorize(...)` + policy if new model |
| Test | `Livewire::test(...)` asserting DB/job/redirect — not HTML snapshots ([AGENTS.md](../../AGENTS.md)) |

## 3. Change theme and brand

| Touch | Where |
|-------|-------|
| Design tokens | [DESIGN.md](../../DESIGN.md), CSS under `resources/css`, Tailwind v4 |
| Layout | `resources/views/layouts/base.blade.php` |
| Assets | `npm run build` → `public/build` |
| Copy | avoid recommending Nixpacks ([AGENTS.md](../../AGENTS.md)) |
| Test | Browser test in `tests/v4/Browser` only if behavior changes; pure CSS needs no PHP test |

## 4. Add an API endpoint

| Touch | Where |
|-------|-------|
| Route | [routes/api.php](../../routes/api.php) with `api.ability:*` |
| Controller | [app/Http/Controllers/Api](../../app/Http/Controllers/Api) + inline `Validator` |
| OpenAPI | attributes / [openapi.json](../../openapi.json) |
| Authz matrix | row in [tests/Fixtures/authz/matrix.yaml](../../tests/Fixtures/authz/matrix.yaml) |
| Test | `withToken()` Feature test: 200/401/403/404/422 |

## 5. Add a service template

| Touch | Where |
|-------|-------|
| Compose | `templates/compose/my-service.yaml` |
| Catalog | regenerate / edit `templates/service-templates-latest.json` (see Coolify docs “Adding a New Service”) |
| Parser | covered by [ServiceParserReferenceTest](../../tests/Feature/ServiceParserReferenceTest.php) |
| Test | ensure template parses; optional Feature create via Livewire/API |

## 6. Add a notification channel

| Touch | Where |
|-------|-------|
| Model + migration | mirror [DiscordNotificationSettings](../../app/Models/DiscordNotificationSettings.php) (encrypted webhook fields) |
| Livewire settings | under [app/Livewire](../../app/Livewire) notifications |
| Notifier | [app/Notifications](../../app/Notifications) + send sites in jobs/events |
| Policy | [NotificationPolicy](../../app/Policies/NotificationPolicy.php) |
| Test | Feature: member cannot change; admin can; fake HTTP to provider |

## Change files for user-visible work

Use [scripts/change.sh](../../scripts/change.sh) for `.changes/` entries when shipping user-visible fork releases (upstream convention).
