# Flow 9: Instance settings and updating Coolify

Pin: `3d00c4a8`. Code-traced. Live self-upgrade: **UNVERIFIED** (destructive on localhost server).

## Steps

1. **Routes** — [web.php:294-296](../../../routes/web.php) `settings.index` / `advanced` / `updates`.
2. **Settings UI** — [Settings/Index.php](../../../app/Livewire/Settings/Index.php), [Settings/Advanced.php](../../../app/Livewire/Settings/Advanced.php), [Settings/Updates.php:58-100](../../../app/Livewire/Settings/Updates.php) saves `InstanceSettings` (auto-update, channel, registry); may sync `.env` on localhost via SSH (~110, ~126-138).
3. **Manual check** — [Updates.php:180](../../../app/Livewire/Settings/Updates.php) → [CheckForUpdatesJob.php:29-46](../../../app/Jobs/CheckForUpdatesJob.php) sets `new_version_available`.
4. **Manual upgrade UI** — [Upgrade.php:75-96](../../../app/Livewire/Upgrade.php) → `UpdateCoolify::run(manual_update: true)`.
5. **Scheduled** — [Kernel.php:177-188](../../../app/Console/Kernel.php): `CheckForUpdatesJob` cron; optional [UpdateCoolifyJob.php:29-48](../../../app/Jobs/UpdateCoolifyJob.php) when auto-update on → `UpdateCoolify` against `Server::findOrFail(0)`.

```mermaid
sequenceDiagram
  participant U as InstanceAdmin
  participant S as SettingsUpdates
  participant C as CheckForUpdatesJob
  participant Up as UpdateCoolify
  participant L as LocalhostServer
  U->>S: save channel/auto-update
  U->>C: check now
  C-->>S: new_version_available
  U->>Up: Upgrade
  Up->>L: upgrade script on id=0
```

## DB writes

`instance_settings` (`id = 0`).

## Jobs

`CheckForUpdatesJob`, `UpdateCoolifyJob`; check may also trigger Traefik version check job.

## Remote commands

Edit `.env` / run upgrade on the Coolify host (`Server` id 0). Exact script content: see `UpdateCoolify` action (**UNVERIFIED** full script body in this file).
