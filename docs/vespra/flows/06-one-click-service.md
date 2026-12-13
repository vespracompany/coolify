# Flow 6: One-click service from templates

Pin: `3d00c4a8`. Code-traced. UI pick+create: **UNVERIFIED**.

## Steps

1. **Load templates** — `get_service_templates()` [shared.php:1764-1803](../../../bootstrap/helpers/shared.php) from `templates/service-templates-latest.json` (constant [config/constants.php:45-46](../../../config/constants.php)); compose bodies under `templates/compose/{name}.yaml` ([Select.php:371-377](../../../app/Livewire/Project/New/Select.php)).
2. **Select type** — `one-click-service-*` [Select.php:400-437](../../../app/Livewire/Project/New/Select.php).
3. **Create** — [Project/Resource/Create.php:80-177](../../../app/Livewire/Project/Resource/Create.php): decode compose → `Service` save → env vars → `$service->parse(isNew: true)` → DNS queue → redirect configuration.

```mermaid
sequenceDiagram
  participant U as User
  participant Sel as Select
  participant T as templates_json
  participant C as ResourceCreate
  participant S as Service
  U->>Sel: pick one-click
  Sel->>T: get_service_templates
  U->>C: create
  C->>S: save+parse
```

## DB writes

`services`, related `service_applications` / `service_databases` via parse, `environment_variables`.

## Jobs

Optional DNS; deploy/start may follow as separate user action.

## Remote commands

On deploy/start of the service (not in create alone).
