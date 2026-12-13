# Flow 2: Add a server (SSH key, validate, Docker install)

Pin: `3d00c4a8`. Use **only** `coolify-testing-host` on the Docker network — never a real VPS. UI click-through against testing-host: **UNVERIFIED** in this map run (code-traced). Localhost server `id=0` already exists after seed.

## Steps

1. **Optional key gen** — [Server/New/ByIp.php:105-128](../../../app/Livewire/Server/New/ByIp.php) → [PrivateKey::createAndStore](../../../app/Models/PrivateKey.php) (~249-262); encrypts `private_key`.
2. **Submit server** — [ByIp.php:143-180](../../../app/Livewire/Server/New/ByIp.php): authorize `create` Server; [Team::createServerWithinLimit](../../../app/Models/Team.php) (~190-196); set Traefik proxy defaults; save `ServerSetting` role; redirect `server.show`.
3. **Validate** — [Server/Show.php:380-411](../../../app/Livewire/Server/Show.php) `validateServer` → Livewire event `init` → [ValidateAndInstall.php:58-88](../../../app/Livewire/Server/ValidateAndInstall.php).
4. **Check chain** — connection → OS → prerequisites → Docker engine → Docker version ([ValidateAndInstall.php:115-363](../../../app/Livewire/Server/ValidateAndInstall.php)).
5. **Install Docker** — [Server::installDocker](../../../app/Models/Server.php) (~2722-2739) → [InstallDocker.php](../../../app/Actions/Server/InstallDocker.php) via `remote_process`.
6. **After success** — may dispatch Sentinel start / `StartProxy`; ensure proxy networks ([ValidateAndInstall.php:332-349](../../../app/Livewire/Server/ValidateAndInstall.php)).

```mermaid
sequenceDiagram
  participant U as Admin
  participant ByIp as ByIpLivewire
  participant PK as PrivateKey
  participant S as Server
  participant V as ValidateAndInstall
  participant R as RemoteSSH
  U->>ByIp: submit IP+key
  ByIp->>PK: createAndStore
  ByIp->>S: createServerWithinLimit
  U->>V: validateServer
  V->>R: ls / OS docker checks
  V->>R: installDocker script
  V->>S: mark validated
```

## DB writes

`private_keys`, `servers`, `server_settings`, proxy schemaless JSON on server; possibly SSL CA / destination rows during install.

## Jobs

`CheckAndStartSentinelJob`, proxy start action/job after validation.

## Remote commands

SSH: `ls /`, OS/prerequisite probes, Docker install script, `docker` version checks ([Server.php](../../../app/Models/Server.php) validation helpers ~2642+).
