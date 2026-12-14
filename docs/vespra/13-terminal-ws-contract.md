# Terminal WebSocket contract (`:6002`)

High-level contract for a future React/terminal client. Auth and team checks live in `TerminalSessionService` — do not bypass.

## Endpoint

| Item | Value |
|------|--------|
| Port (prod compose) | `6002` published from coolify container |
| Transport | WebSocket (Coolify terminal server s6 service) |
| REST substitute | None — interactive PTY |

## Client expectations (stable surface)

1. Authenticate with a session or token the terminal server accepts (same team membership as the target server).
2. Open a session scoped to a **server** (and optional container) owned by the current team.
3. Stream stdin/stdout; handle resize events.
4. Tear down on disconnect; server must not leave orphaned root shells across teams.

Exact frame schema remains defined by the upstream terminal server implementation; Vespra clients should treat this doc as the **placement** contract and add OpenAPI/AsyncAPI when frames are frozen for the React control plane.

## Security notes

- Treat terminal access as root-equivalent on managed servers (`06-security.md`).
- API tokens used for terminal must be team-scoped; reject cross-team server UUIDs.
