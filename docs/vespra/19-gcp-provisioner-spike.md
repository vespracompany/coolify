# GCP CloudProvisioner spike (no apply)

Pulumi Automation API spike plan for the **greenfield** control plane. Coolify/`vespra-devops` stays oracle — this doc only records the interface and non-apply checklist.

## Locked choices

| Item | Value |
|------|-------|
| First hyperscaler | GCP |
| Tooling | Pulumi Automation API (Go later in `vespra-control-plane`) |
| Runtime vs provision | Provisioner returns a DeployTarget SSH host record; deploy stays docker-ssh |
| This PR | Docs + stub shape only — **no** `pulumi up`, **no** OpenTofu apply, **no** destroys |

## Interface (target)

```text
CloudProvisioner
  Plan(ctx, req) -> Plan
  Apply(ctx, plan) -> DeployTarget   // NOT run in this spike
  Destroy(ctx, target) -> error      // NOT run; document only
```

`DeployTarget` v1 fields (parity with Coolify server create):

- `uuid`, `name`, `ip`, `port`, `user`, `private_key_ref`
- `provider` = `gcp`
- `labels` / `region` / `machine_type`

## Spike checklist (local only)

1. Scaffold `provisioner/gcp` in `vespra-control-plane` (blocked until GitHub repo create works).
2. Use ADC / workload identity — never commit SA JSON.
3. Create VPC + firewall + one Compute Engine VM in a **dev** project when Austin enables apply.
4. Return SSH host record; do not wire Coolify Hetzner paths into GCP.

## Oracle note

Existing Coolify cloud tokens (Hetzner/DO/…) remain as-is. GCP tokens land in greenfield first; optional later importer maps them into oracle `cloud-tokens` only if needed.

## Bootstrap remote (human)

Agents cannot create `Vespra-Company/vespra-control-plane` (GitHub App rate-limit / missing create). From a laptop logged in as vespracompany:

```bash
./scripts/vespra-bootstrap-control-plane-remote.sh docs/vespra/control-plane-scaffold
```
