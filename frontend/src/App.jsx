import { useCallback, useEffect, useMemo, useReducer, useRef } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useLocation, useNavigate } from 'react-router-dom';
import { boot, normalise } from './lib/boot.js';
import { useGetRouteQuery, ROUTE_FRESH } from './store/api.js';
import { openEnquiry as openEnquiryAction, closeEnquiry } from './store/siteSlice.js';
import { applySeo } from './lib/seo.js';
import Header from './components/Header.jsx';
import Footer from './components/Footer.jsx';
import EnquiryModal from './components/EnquiryModal.jsx';
import { getView, loadView } from './views.js';

/** Site settings and the enquiry popup, from the Redux store. Same shape as before: { site, openEnquiry }. */
export function useSite() {
  const site = useSelector((s) => s.site.data);
  const dispatch = useDispatch();
  const openEnquiry = useCallback((course = '') => dispatch(openEnquiryAction(course)), [dispatch]);
  return useMemo(() => ({ site, openEnquiry }), [site, openEnquiry]);
}


export default function App() {
  const location = useLocation();
  const navigate = useNavigate();
  const path = normalise(location.pathname);
  const dispatch = useDispatch();
  const enquiry = useSelector((s) => s.site.enquiry);
  // Page data from the Redux cache. While a new page loads, the previous one stays on screen
  // (`data`) under the progress bar; `currentData` is the page for this exact path.
  const { data, currentData, error, isFetching } = useGetRouteQuery(path, { refetchOnMountOrArgChange: ROUTE_FRESH });
  const res = currentData || data || null;
  const loading = isFetching && !currentData;
  // The layout for this page type is loaded on demand; until it arrives the last page stays shown.
  const [, rerender] = useReducer((x) => x + 1, 0);
  const ReadyView = res ? getView(res.type) : null;
  const shown = useRef(null);
  if (res && ReadyView) shown.current = { View: ReadyView, res };
  useEffect(() => {
    if (res && !ReadyView) loadView(res.type).then(rerender, rerender);
  }, [res, ReadyView]);
  const first = useRef(true);
  const seoFor = useRef(path);

  // Title and meta tags follow the page that is actually shown.
  useEffect(() => {
    if (!currentData) return;
    if (!first.current || seoFor.current !== path) applySeo(currentData.seo);
    seoFor.current = path;
  }, [currentData, path]);

  // New page: back to the top (unless a #hash is targeted).
  useEffect(() => {
    if (!first.current && !location.hash) window.scrollTo({ top: 0, behavior: 'instant' });
    first.current = false;
  }, [path]); // eslint-disable-line react-hooks/exhaustive-deps

  // Scroll to #hash targets after render.
  useEffect(() => {
    if (!location.hash) return;
    const t = setTimeout(() => {
      const el = document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 60);
    return () => clearTimeout(t);
  }, [location.hash, res]);

  // Intercept internal links inside CMS content so they navigate without reloads.
  useEffect(() => {
    const base = boot.base || '';
    const onClick = (e) => {
      if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const a = e.target.closest('a');
      if (!a || !a.closest('.ez-html') || a.target === '_blank' || a.hasAttribute('download')) return;
      const url = new URL(a.href, window.location.href);
      if (url.origin !== window.location.origin || !url.pathname.startsWith(base + '/')) return;
      if (/\/(wp-admin|wp-json|wp-content|wp-login)/.test(url.pathname) || /\.[a-z0-9]{2,5}$/i.test(url.pathname)) return;
      e.preventDefault();
      navigate(url.pathname.slice(base.length) + url.search + url.hash);
    };
    document.addEventListener('click', onClick);
    return () => document.removeEventListener('click', onClick);
  }, [navigate]);


  return (
    <>
      <a className="skip-link" href="#main">Skip to content</a>
      <div className={`ez-progress${loading || (res && !ReadyView) ? ' is-active' : ''}`} aria-hidden="true" />
      <Header />
      <main id="main" className="ez-main" aria-busy={loading}>
        {error && !res ? (
          <div className="container ez-error">
            <h1>We couldn’t load this page</h1>
            <p>Check your internet connection and try again.</p>
            <button className="btn btn--primary" type="button" onClick={() => window.location.reload()}>Reload page</button>
          </div>
        ) : shown.current ? (
          <shown.current.View key={shown.current.res.path} data={shown.current.res.data} />
        ) : (
          <div className="ez-skeleton container" aria-label="Loading" />
        )}
      </main>
      <Footer />
      {enquiry && <EnquiryModal course={enquiry.course} onClose={() => dispatch(closeEnquiry())} />}
    </>
  );
}
