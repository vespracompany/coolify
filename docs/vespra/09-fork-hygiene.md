# Fork hygiene

## Upstream pin

| Field | Value |
|-------|--------|
| Upstream | `coollabsio/coolify` |
| Fork | `vespracompany/coolify` |
| Pin commit | `3d00c4a8e9f1c7c64412f47bf504544a97a142d8` |
| Pin file | [`docs/vespra/upstream-pin.json`](upstream-pin.json) |

## Sync cadence

1. Weekly (or before each Batch PR): `git fetch upstream` and inspect commits since pin.
2. Prefer **rebase onto** tagged upstream releases when Austin bumps the pin; update `upstream-pin.json` in the same PR.
3. Never rewrite `LICENSE` (Apache-2.0).
4. Do not push to `coollabsio/coolify`.

## Placement to reduce conflicts

| Put Vespra work here | Avoid editing when possible |
|----------------------|-----------------------------|
| `docs/vespra/**`, `VESPRA.md` | `resources/views/**` (except one thin CSS link) |
| `frontend/vespra-control-plane/**` | `app/Livewire/**` |
| Additive `/api/v1` routes + controllers | `templates/compose/**` (additive only) |
| `.cursor/rules/vespra-fork.mdc` | Broad renames in Jobs/Models |

## Hot-path conflict zones

`app/Livewire`, `resources/views`, `templates/compose`, `app/Jobs`, `tests/Feature`, `bootstrap/helpers`, `app/Http` — see scorecard `07-change-scorecard.md`.
