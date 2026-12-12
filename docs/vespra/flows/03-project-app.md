# Flow 3: Project, environment, application from git

Pin: `3d00c4a8`. Code-traced. UI create click-through: **UNVERIFIED**.

## Steps

1. **Empty project** — [Project/AddEmpty.php:31-48](../../../app/Livewire/Project/AddEmpty.php) → `Project::create`.
2. **Default environment** — [Project.php:66-74](../../../app/Models/Project.php) creates `production` + `ProjectSetting`.
3. **Extra environments** — [CreatesEnvironments.php:32-46](../../../app/Livewire/Concerns/CreatesEnvironments.php).
4. **Pick resource type** — [Project/New/Select.php:163-170](../../../app/Livewire/Project/New/Select.php) (public git).
5. **Public git app** — [PublicGitRepository.php:278-374](../../../app/Livewire/Project/New/PublicGitRepository.php): create `Application`, settings via model `created` hook ([Application.php:444-447](../../../app/Models/Application.php)), generate FQDN, queue DNS helpers.

```mermaid
sequenceDiagram
  participant U as User
  participant P as AddEmpty
  participant S as Select
  participant G as PublicGitRepository
  participant A as Application
  U->>P: create project
  P->>P: production env
  U->>S: choose public git
  U->>G: repo URL submit
  G->>A: save Application+Settings
```

## DB writes

`projects`, `project_settings`, `environments`, `applications`, `application_settings` (+ optional DNS tables).

## Jobs

DNS automatic records queue if enabled (`ResourceDnsRecords` — see create path).

## Remote commands

None until deploy.
