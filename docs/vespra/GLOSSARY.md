# Coolify glossary (Vespra)

Pin: `3d00c4a8`. One line each.

| Term | Meaning |
|------|---------|
| Application | Deployable app from git or image, owned by an environment |
| Boarding | First-run wizard after signup |
| Build server | Server role that only builds images |
| Coolify helper | Helper container/image used during remote builds |
| Destination | Docker (or swarm) target on a server where resources land (`StandaloneDocker`, …) |
| Environment | Slice of a project (e.g. production/staging) holding resources |
| FQDN | Fully qualified domain name attached to a resource for the proxy |
| Horizon | Laravel queue dashboard/workers for Coolify jobs |
| Instance settings | Singleton row (`id=0`) for the Coolify installation |
| Localhost server | Built-in server `id=0` — the machine running Coolify |
| One-click service | Prefab stack from `templates/` + service-templates JSON |
| Preview | Pull-request / preview deployment of an application |
| Private key | Encrypted SSH key used to reach servers |
| Project | Team-owned folder of environments |
| Proxy | Traefik or Caddy on a server that routes domains/TLS |
| Resource | Generic name for apps, services, databases on a server |
| Root team | Team `id=0` — instance/root team |
| S3 storage | Backup/object-storage credentials for a team |
| Sentinel | Agent/side process reporting server metrics/status |
| Server | SSH-managed host registered in Coolify |
| Service | Multi-container stack from Compose templates or custom Compose |
| Standalone database | Single DB resource (Postgres, MySQL, Redis, …) |
| Team | Multi-tenant boundary for users and resources |
| Validation | SSH/OS/Docker checks when adding or repairing a server |
| Webhook | HTTP callback from git/billing into Coolify |
