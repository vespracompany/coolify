# Control plane bootstrap (`Vespra-Company/vespra-control-plane`)

## Remote

Austin created the empty private repo: https://github.com/Vespra-Company/vespra-control-plane

Scaffold source of truth in the oracle fork: `docs/vespra/control-plane-scaffold/`

## Push from a laptop (works today)

Authenticate as an org member (`gh auth status`), then from `vespra-devops` main:

```bash
./scripts/vespra-bootstrap-control-plane-remote.sh docs/vespra/control-plane-scaffold
```

Artifacts (same tree): `vespra-control-plane-scaffold.bundle` / `.tgz` from the agent run when available.

## Why cloud agents cannot push yet

The Cursor GitHub App installation on this worker only sees:

- `vespracompany/vespra-devops`
- `vespracompany/bifrost`
- `vespracompany/vespra-git`
- `vespracompany/omniauth`
- `vespracompany/omnicode`

It does **not** include `Vespra-Company/*`. Clone/API as the App returns 404 for the private control-plane repo. User OAuth (`cursor-github`, tryvespra/vespracompany) can *see* the repo with push permission, but agents cannot use that token for git write.

## Unblock

1. Install the **Cursor** GitHub App on the `Vespra-Company` organization and grant `vespra-control-plane` (or all repos), **or**
2. Push once with the laptop one-liner above.

No OpenTofu apply. No destroys.
