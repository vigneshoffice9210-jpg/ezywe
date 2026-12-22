// The Redux store for the whole website.
//
// Why pages open fast:
// 1. The page WordPress rendered is put in the cache before React starts (no first request).
// 2. Any internal link is preloaded when the visitor points at it, focuses it or touches it.
// 3. When the browser is idle, the header menu pages are preloaded too.
// 4. Pages already visited open instantly from the cache; a cached page older than
//    ROUTE_FRESH seconds is shown at once and refreshed in the background.
import { configureStore } from '@reduxjs/toolkit';
import { api, ROUTE_FRESH } from './api.js';
import site from './siteSlice.js';
import { boot, normalise } from '../lib/boot.js';
import { loadView } from '../views.js';

export const store = configureStore({
  reducer: { [api.reducerPath]: api.reducer, site },
  middleware: (getDefault) => getDefault({ serializableCheck: false, immutableCheck: false }).concat(api.middleware),
});

// 1. Seed the cache with the server-rendered page.
if (boot.initial && boot.initial.path) {
  const path = normalise(boot.initial.path);
  store.dispatch(api.util.upsertQueryData('getRoute', path, { ...boot.initial, path }));
}

/** Preload a page and its layout code (skipped if the page was loaded recently). */
const preloading = new Set();
export function prefetchRoute(path) {
  if (!path) return;
  const key = normalise(path);
  if (preloading.has(key)) return;
  preloading.add(key);
  store
    .dispatch(api.endpoints.getRoute.initiate(key, { subscribe: false, forceRefetch: ROUTE_FRESH }))
    .then((r) => r.data && loadView(r.data.type))
    .catch(() => {})
    .finally(() => preloading.delete(key));
}

// Internal page links only: same site, not WordPress admin/files/feeds.
function internalPath(a) {
  if (!a || !a.href || a.target === '_blank' || a.hasAttribute('download')) return null;
  const url = new URL(a.href, window.location.href);
  const base = boot.base || '';
  if (url.origin !== window.location.origin || !url.pathname.startsWith(base + '/')) return null;
  if (/\/(wp-admin|wp-json|wp-content|wp-login|feed)\b/.test(url.pathname) || /\.[a-z0-9]{2,5}$/i.test(url.pathname)) return null;
  return url.pathname.slice(base.length) || '/';
}

// 2. Preload on intent: hover (after a short pause), keyboard focus or touch.
export function startPrefetching() {
  if (typeof window === 'undefined' || window.__ezPrefetch) return;
  window.__ezPrefetch = true;
  const slow = navigator.connection && (navigator.connection.saveData || /2g/.test(navigator.connection.effectiveType || ''));
  if (slow) return; // respect data-saver and very slow connections
  let timer;
  const now = (e) => prefetchRoute(internalPath(e.target.closest && e.target.closest('a')));
  document.addEventListener('mouseover', (e) => {
    const a = e.target.closest && e.target.closest('a');
    clearTimeout(timer);
    if (a) timer = setTimeout(() => prefetchRoute(internalPath(a)), 65);
  }, { passive: true });
  document.addEventListener('touchstart', now, { passive: true });
  document.addEventListener('focusin', now);

  // 3. Idle: preload the header menu pages.
  const idle = window.requestIdleCallback || ((fn) => setTimeout(fn, 1500));
  idle(() => (boot.site?.nav || []).slice(0, 6).forEach((n) => !n.external && prefetchRoute(n.path)), { timeout: 4000 });
}
