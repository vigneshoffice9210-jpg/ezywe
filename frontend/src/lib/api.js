// Data access for the WordPress backend (EzyWe LMS REST API).

const fallbackBoot = { base: '', api: '/wp-json/ezywe/v1/', site: {}, initial: null };
export const boot = (typeof window !== 'undefined' && window.EZYWE) || fallbackBoot;

const cache = new Map();

// Seed the cache with the server-rendered route so the first paint needs no request.
if (boot.initial && boot.initial.path) {
  cache.set(normalise(boot.initial.path), boot.initial);
}

export function normalise(path) {
  let p = (path || '/').split('?')[0].split('#')[0];
  if (!p.startsWith('/')) p = '/' + p;
  if (!p.endsWith('/')) p += '/';
  return p;
}

export function getCached(path) {
  return cache.get(normalise(path));
}

export async function getRoute(path) {
  const key = normalise(path);
  if (cache.has(key)) return cache.get(key);
  const res = await fetch(`${boot.api}route?path=${encodeURIComponent(key)}`, { headers: { Accept: 'application/json' } });
  if (!res.ok) throw new Error(`Request failed (${res.status})`);
  const json = await res.json();
  cache.set(key, json);
  return json;
}

export function prefetch(path) {
  getRoute(path).catch(() => {});
}

export async function sendEnquiry(payload) {
  const res = await fetch(`${boot.api}enquiry`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify(payload),
  });
  let json = {};
  try { json = await res.json(); } catch { /* ignore */ }
  return { ok: res.ok && json.ok, status: res.status, ...json };
}
