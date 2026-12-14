# API gap tracker (Batch C)

Source: `04-seams.md` gap list. Close in peel order; prove Applications list first.

| # | Gap | Status | Proof / contract |
|---|-----|--------|------------------|
| 0 | Applications list parity (auth + team scope) | **Done (test)** | `tests/Feature/Api/VespraApplicationsListParityApiTest.php` |
| 0b | Application detail by UUID | **Done (test)** | `tests/Feature/Api/VespraApplicationDetailParityApiTest.php` |
| 0c | Project environments list | **Done (test)** | `tests/Feature/Api/VespraEnvironmentsListParityApiTest.php` |
| 0d | Cloud tokens list (admin + no raw secret) | **Done (test)** | `tests/Feature/Api/VespraCloudTokensListParityApiTest.php` |
| 1 | Server validate + Docker install progress | Open | Livewire `ValidateAndInstall`; partial `/servers` |
| 2 | Boarding / first-run wizard | Open | No public API |
| 3 | Instance settings + self-upgrade | Open | Limited admin; not clean external API |
| 4 | Terminal WS (`:6002`) | Contract documented | [`13-terminal-ws-contract.md`](13-terminal-ws-contract.md) |
| 5 | Live deploy log streaming | Open | Queue logs + Reverb |
| 6 | Service catalog browse + create | Open | `templates/compose` hotspot |
| 7 | Fortify / 2FA / passkeys without Blade | Open | Session/Fortify |
| 8 | Team invite / switch UX | Open | Beyond raw team CRUD |
| 9 | Proxy / cert status reads | Open | Partial proxy APIs |
| 10 | Livewire-only mutation audit | Open | `generated/livewire-actions.json` |

## Peel order (unchanged)

1. Applications list (React Batch D)
2. Application detail + Deploy
3. Projects / environments CRUD
4. Jobs / SSH / orchestration stay in Laravel
