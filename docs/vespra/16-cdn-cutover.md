# CDN / registry cutover (Phase 1 plan)

Stop depending on `cdn.coollabs.io` and `coollabsio/*` images for Vespra-operated instances. **No apply in this PR** — plan + guard only.

## Current defaults (oracle)

| Config key | Default today | Env override |
|------------|---------------|--------------|
| `coolify.cdn_url` | `https://cdn.coollabs.io` | `CDN_URL` |
| `coolify.versions_url` | `{CDN}/coolify/versions.json` | `VERSIONS_URL` |
| `coolify.upgrade_script_url` | `{CDN}/coolify/upgrade.sh` | `UPGRADE_SCRIPT_URL` |
| `coolify.releases_url` | `https://cdn.coollabs.io/coolify/releases.json` | `RELEASES_URL` |
| `services.official` | `https://cdn.coollabs.io/coolify/service-templates-latest.json` | (hardcoded URL today) |
| `coolify.helper_image` | `docker.io/coollabsio/coolify-helper` | `HELPER_IMAGE` / `REGISTRY_URL` |
| Docs / contact URLs | `coolify.io/docs` | `config/constants.php` `urls.*` |

UI OG images still point at `cdn.coollabs.io/og-images/coolify.png` until branding assets move.

## Target (Vespra)

| Concern | Target |
|---------|--------|
| Versions / releases / upgrade script | Vespra CDN (or disable auto-update on oracle-only hosts) |
| Service templates JSON | Host under Vespra CDN or ship from the fork tree |
| Helper / Sentinel / Traefik pins | `upstream.json` + Vespra registry tags |
| OG / marketing assets | Vespra CDN — never `cdn.coollabs.io` |
| Docs links | `https://www.vespra.cloud/docs` (placeholder until live) |

## Cutover steps (when Austin schedules)

1. Stand up Vespra CDN paths mirroring `versions.json`, `releases.json`, `upgrade.sh`, `service-templates-latest.json`.
2. Rebuild/retag helper images under the Vespra registry; set `REGISTRY_URL` / `HELPER_IMAGE`.
3. Point staging `.env` at Vespra URLs; run upgrade + template pull against the new host.
4. Change code defaults (or seed env in installers) only after staging proves green.
5. Shrink the allowlist in [`forbidden-hosts.yaml`](./forbidden-hosts.yaml) until `cdn.coollabs.io` is gone from runtime paths (README sponsor badges may remain historical).

## Guard

- Data: [`forbidden-hosts.yaml`](./forbidden-hosts.yaml)
- Script: [`scripts/vespra-check-forbidden-hosts`](../../scripts/vespra-check-forbidden-hosts)

Forbidden always: `undead.coolify.io`, `analytics.coollabs.io`.  
Transition allowlist: `cdn.coollabs.io` (documented above) until cutover completes.

## Explicit non-goals here

- Changing production defaults in this PR
- OpenTofu / Pulumi apply
- Destroying any CDN or registry resources
