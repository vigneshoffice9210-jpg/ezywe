// Data printed into the page by WordPress (window.EZYWE): API URL, site settings and
// the current page's data, so the first screen renders with no extra request.
const fallbackBoot = { base: '', api: '/wp-json/ezywe/v1/', site: {}, initial: null };
export const boot = (typeof window !== 'undefined' && window.EZYWE) || fallbackBoot;

export function normalise(path) {
  let p = (path || '/').split('?')[0].split('#')[0];
  if (!p.startsWith('/')) p = '/' + p;
  if (!p.endsWith('/')) p += '/';
  return p;
}
