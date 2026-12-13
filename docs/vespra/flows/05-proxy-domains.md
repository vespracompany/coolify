# Flow 5: Proxy and domains (FQDN + HTTPS)

Pin: `3d00c4a8`. Code-traced. Live ACME issuance: **UNVERIFIED** (needs public DNS).

## Steps

1. **Save FQDN** — Domains UI [Project/Application/Domains.php:2071-2153](../../../app/Livewire/Project/Application/Domains.php) writes `application.fqdn` / compose domain map. Auto FQDN on create [PublicGitRepository.php:363-365](../../../app/Livewire/Project/New/PublicGitRepository.php).
2. **Generate labels** — [fqdnLabelsForCaddy](../../../bootstrap/helpers/docker.php) (~937); [fqdnLabelsForTraefik](../../../bootstrap/helpers/docker.php) (~1095) with default `$certificate_resolver = 'letsencrypt'`; certresolver label ~1271-1272.
3. **Resolver choice** — server proxy UI [Server/Proxy.php:34-79](../../../app/Livewire/Server/Proxy.php); per-app override [Application/Advanced.php:374-415](../../../app/Livewire/Project/Application/Advanced.php); resolve on server [Server.php:1642-1646](../../../app/Models/Server.php).
4. **Traefik ACME boot** — [bootstrap/helpers/proxy.php:818-820](../../../bootstrap/helpers/proxy.php) certificatesresolvers → `/traefik/acme.json`.

```mermaid
sequenceDiagram
  participant U as User
  participant D as DomainsLivewire
  participant A as Application
  participant L as LabelHelpers
  participant PX as TraefikOrCaddy
  U->>D: set domain
  D->>A: save fqdn
  Note over L: on deploy/proxy sync
  L->>PX: Host rules + certresolver
  PX->>PX: ACME/letsencrypt
```

## DB writes

`applications.fqdn`, compose domain JSON, `server_settings` / proxy config fields.

## Jobs

Proxy start/restart jobs when server proxy is (re)configured; deploy job rewrites labels.

## Remote commands

Write proxy config / docker labels on the server; Traefik/Caddy obtain certs (**UNVERIFIED** without public hostname).
