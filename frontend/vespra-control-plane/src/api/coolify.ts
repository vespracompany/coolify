export type CoolifyApplication = {
  uuid: string;
  name: string;
  description?: string | null;
  fqdn?: string | null;
  status?: string | null;
};

const apiBase = (import.meta.env.VITE_COOLIFY_API_BASE as string | undefined) ?? '/api/v1';

export async function fetchApplications(token: string): Promise<CoolifyApplication[]> {
  const response = await fetch(`${apiBase}/applications`, {
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  });

  if (!response.ok) {
    const body = await response.text();
    throw new Error(`GET /applications failed (${response.status}): ${body || response.statusText}`);
  }

  return (await response.json()) as CoolifyApplication[];
}
