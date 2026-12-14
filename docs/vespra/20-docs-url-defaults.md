# Docs / contact URL defaults

| Config | Env | Default |
|--------|-----|---------|
| `constants.urls.docs` | `DOCS_URL` | `https://www.vespra.cloud/docs` |
| `constants.urls.contact` | `CONTACT_URL` | `https://www.vespra.cloud/docs/contact` |

API 404 JSON now returns `config('constants.urls.docs')`.

Many Blade/Livewire strings still hardcode `coolify.io/docs/...` — tracked for a later inventory pass (Phase 1 optional branding). Prefer `config('constants.urls.docs')` in new code.

## Tests

`tests/Feature/VespraDocsUrlDefaultsTest.php`
