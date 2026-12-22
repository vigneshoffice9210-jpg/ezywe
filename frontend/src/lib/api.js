// Helpers used across components. Data loading itself lives in the Redux store
// (src/store): one shared cache for every page, search and enquiry request.
import { store, prefetchRoute } from '../store/index.js';
import { api } from '../store/api.js';

export { boot, normalise } from './boot.js';

/** Preload a page into the Redux cache so clicking it opens instantly. */
export function prefetch(path) {
  prefetchRoute(path);
}

/** Search courses, students, articles and pages (cached per search term). */
export async function searchSite(q) {
  const sub = store.dispatch(api.endpoints.search.initiate(q));
  try {
    return await sub.unwrap();
  } finally {
    sub.unsubscribe();
  }
}

/** Send the enquiry form. Returns { ok, status, ...server reply }. */
export async function sendEnquiry(payload) {
  const r = await store.dispatch(api.endpoints.sendEnquiry.initiate(payload));
  if ('data' in r) return { ok: !!r.data?.ok, status: 200, ...r.data };
  const e = r.error || {};
  return { ok: false, status: e.status, ...(typeof e.data === 'object' ? e.data : {}) };
}
