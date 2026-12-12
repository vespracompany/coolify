# Flow 7: Database + scheduled backup to S3

Pin: `3d00c4a8`. Code-traced. Live backup to MinIO: **UNVERIFIED**.

## Steps

1. **Create Postgres** — [Resource/Create.php:94-100](../../../app/Livewire/Project/Resource/Create.php) → `create_standalone_postgresql` [databases.php:32-50](../../../bootstrap/helpers/databases.php) → `StandalonePostgresql`.
2. **Schedule backup** — [CreateScheduledBackup.php:38-91](../../../app/Livewire/Project/Database/CreateScheduledBackup.php) → `ScheduledDatabaseBackup::create`.
3. **Attach S3** — [BackupEdit.php:133-160](../../../app/Livewire/Project/Database/BackupEdit.php) (`save_s3`, sync storages) using team `S3Storage` (local MinIO in dev).
4. **Run now** — [ManagesDatabaseBackup.php:40-51](../../../app/Livewire/Concerns/ManagesDatabaseBackup.php) → `DatabaseBackupJob::dispatch`.
5. **Job** — [DatabaseBackupJob.php:133+](../../../app/Jobs/DatabaseBackupJob.php): `docker exec` dump; optional `uploadToS3Destinations` when `save_s3` (~496-498); writes `ScheduledDatabaseBackupExecution`.

```mermaid
sequenceDiagram
  participant U as User
  participant C as CreateDB
  participant B as BackupUI
  participant J as DatabaseBackupJob
  participant D as DockerOnServer
  participant S3 as S3Storage
  U->>C: create postgres
  U->>B: schedule + S3
  B->>J: dispatch
  J->>D: pg_dump via docker exec
  J->>S3: upload
```

## DB writes

`standalone_postgresqls`, `scheduled_database_backups`, executions, `s3_storages` (if new).

## Jobs

`DatabaseBackupJob` (also from scheduler via missing-backup checks / cron paths).

## Remote commands

`docker exec … pg_dump` (and equivalents for other engines).
