import { FormEvent, useState } from 'react';
import { CoolifyApplication, fetchApplications } from '../api/coolify';

const envToken = (import.meta.env.VITE_COOLIFY_TOKEN as string | undefined) ?? '';

export function ApplicationsList() {
  const [token, setToken] = useState(envToken);
  const [apps, setApps] = useState<CoolifyApplication[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [loaded, setLoaded] = useState(false);

  async function onSubmit(event: FormEvent) {
    event.preventDefault();
    setLoading(true);
    setError(null);
    try {
      const list = await fetchApplications(token.trim());
      setApps(list);
      setLoaded(true);
    } catch (err) {
      setApps([]);
      setLoaded(false);
      setError(err instanceof Error ? err.message : 'Unknown error');
    } finally {
      setLoading(false);
    }
  }

  return (
    <div className="shell">
      <header className="brand">
        <h1>Vespra Deploy</h1>
        <p>Applications list over Coolify API v1 — first React peel screen.</p>
      </header>

      <form className="toolbar" onSubmit={onSubmit}>
        <label>
          Sanctum token (read)
          <input
            type="password"
            name="token"
            autoComplete="off"
            value={token}
            onChange={(e) => setToken(e.target.value)}
            placeholder="Personal access token"
            required
          />
        </label>
        <button type="submit" disabled={loading || token.trim().length === 0}>
          {loading ? 'Loading…' : 'Load applications'}
        </button>
      </form>

      <div className="status">GET {import.meta.env.VITE_COOLIFY_API_BASE ?? '/api/v1'}/applications</div>

      {error ? <div className="error">{error}</div> : null}

      {loaded && apps.length === 0 ? <p className="empty">No applications for this team token.</p> : null}

      {apps.length > 0 ? (
        <ul className="app-list">
          {apps.map((app) => (
            <li key={app.uuid}>
              <div>
                <strong>{app.name}</strong>
                {app.fqdn ? (
                  <>
                    {' '}
                    · <a href={app.fqdn.startsWith('http') ? app.fqdn : `https://${app.fqdn}`}>{app.fqdn}</a>
                  </>
                ) : null}
              </div>
              <code>{app.uuid}</code>
            </li>
          ))}
        </ul>
      ) : null}
    </div>
  );
}
