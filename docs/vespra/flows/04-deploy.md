# Flow 4: Deploy (button → queue → build → proxy)

Pin: `3d00c4a8`. Code-traced. Full deploy to a running container: **UNVERIFIED** in UI (needs validated server + git app).

## Steps

1. **UI deploy** — [Project/Application/Heading.php:225-287](../../../app/Livewire/Project/Application/Heading.php) (`deploy` / force without cache).
2. **Queue row** — [bootstrap/helpers/applications.php:27-177](../../../bootstrap/helpers/applications.php) creates `ApplicationDeploymentQueue` (~85-108) and may `ApplicationDeploymentJob::dispatch` (~163-165).
3. **Job** — [ApplicationDeploymentJob.php:482-754](../../../app/Jobs/ApplicationDeploymentJob.php): mark in progress, ensure SSH key on disk, pick build server, BuildKit detect, `decide_what_to_do` (dockerfile / compose / image / nixpacks / railpack / static / PR), `post_deployment`.
4. **Proxy labels** — during deploy [ApplicationDeploymentJob.php:5176-5190](../../../app/Jobs/ApplicationDeploymentJob.php) → `generateLabelsApplication` [docker.php:1373+](../../../bootstrap/helpers/docker.php) → Traefik/Caddy FQDN labels.

```mermaid
sequenceDiagram
  participant U as User
  participant H as Heading
  participant Q as ApplicationDeploymentQueue
  participant J as ApplicationDeploymentJob
  participant S as BuildServer
  participant P as ProxyLabels
  U->>H: Deploy
  H->>Q: queue_application_deployment
  Q->>J: dispatch
  J->>S: build/pull/start
  J->>P: write labels
  J->>Q: finished status
```

## DB writes

`application_deployment_queues` (status, logs); app image/commit metadata updates.

## Jobs

`ApplicationDeploymentJob`; optional cancel/supersede and GitHub deployment sync jobs.

## Remote commands

Docker build/compose/run, git clone/fetch, label apply — via `instant_remote_process` / CoolifyTask throughout the job (**UNVERIFIED** exact command list without a live deploy transcript).
