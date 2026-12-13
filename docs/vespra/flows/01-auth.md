# Flow 1: Sign up, sign in, 2FA, switch team

Pin: `3d00c4a8`. Browser verified: login at `/login` with `test@example.com` reaches Dashboard (Projects + Servers). Registration/2FA enable UI: code-traced only (**UNVERIFIED** click-through).

## Steps

1. **Register** — Fortify feature on ([config/fortify.php:154](../../../config/fortify.php)); view wired in [FortifyServiceProvider.php:44-58](../../../app/Providers/FortifyServiceProvider.php); user created by [CreateNewUser.php:32-98](../../../app/Actions/Fortify/CreateNewUser.php).
2. **Personal team** — [User.php:107-135](../../../app/Models/User.php) creates `Team` + owner pivot; may set `show_boarding`.
3. **Login** — [FortifyServiceProvider.php:61-105](../../../app/Providers/FortifyServiceProvider.php) authenticates and sets `session(['currentTeam' => …])`.
4. **Post-login gate** — [DecideWhatToDoWithUser.php:13-81](../../../app/Http/Middleware/DecideWhatToDoWithUser.php) (registered [Http/Kernel.php:89](../../../app/Http/Kernel.php)): team select, email verify, boarding, etc.
5. **Boarding** — route [web.php:288](../../../routes/web.php) → [Boarding/Index.php](../../../app/Livewire/Boarding/Index.php) (`skipBoarding` ~175-186).
6. **2FA enable** — [Profile/Index.php:374-410](../../../app/Livewire/Profile/Index.php) uses Fortify enable/disable. Challenge view [FortifyServiceProvider.php:123-125](../../../app/Providers/FortifyServiceProvider.php). Team-required: [RequireTeamTwoFactor.php](../../../app/Http/Middleware/RequireTeamTwoFactor.php), [TwoFactorRequired.php](../../../app/Livewire/TwoFactorRequired.php), [web.php:205-218](../../../routes/web.php).
7. **Switch team** — [SwitchTeam.php:27-38](../../../app/Livewire/SwitchTeam.php); ambiguous login [SelectTeam.php:14-41](../../../app/Livewire/SelectTeam.php).

```mermaid
sequenceDiagram
  participant U as User
  participant F as Fortify
  participant M as DecideWhatToDoWithUser
  participant B as Boarding
  participant T as SwitchTeam
  U->>F: register/login
  F->>M: authenticated request
  M->>B: show_boarding
  U->>T: pick other team
  T->>U: refresh session dashboard
```

## DB writes

| Step | Rows |
|------|------|
| Register | `users`, `teams`, `team_user` |
| First user | may update `instance_settings` (registration off) |
| 2FA | `users` two-factor columns |
| Team switch | session only (not a new team row) |

## Jobs

- Cloud signup may queue `SendVerificationEmailJob` ([CreateNewUser.php:90](../../../app/Actions/Fortify/CreateNewUser.php)).

## Remote commands

None for auth itself.
