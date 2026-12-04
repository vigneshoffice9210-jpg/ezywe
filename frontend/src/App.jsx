import { createContext, useCallback, useContext, useEffect, useRef, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { boot, getCached, getRoute, normalise } from './lib/api.js';
import { applySeo } from './lib/seo.js';
import Header from './components/Header.jsx';
import Footer from './components/Footer.jsx';
import EnquiryModal from './components/EnquiryModal.jsx';
import Home from './pages/Home.jsx';
import Courses from './pages/Courses.jsx';
import Course from './pages/Course.jsx';
import Blog from './pages/Blog.jsx';
import Post from './pages/Post.jsx';
import Page from './pages/Page.jsx';
import About from './pages/About.jsx';
import Contact from './pages/Contact.jsx';
import Corporate from './pages/Corporate.jsx';
import Placements from './pages/Placements.jsx';
import NotFound from './pages/NotFound.jsx';

const SiteContext = createContext({ site: {}, openEnquiry: () => {} });
export const useSite = () => useContext(SiteContext);

const VIEWS = {
  home: Home,
  courses: Courses,
  category: Courses,
  course: Course,
  blog: Blog,
  post: Post,
  page: Page,
  about: About,
  contact: Contact,
  corporate: Corporate,
  placements: Placements,
  404: NotFound,
};

export default function App() {
  const location = useLocation();
  const navigate = useNavigate();
  const path = normalise(location.pathname);
  const [res, setRes] = useState(() => getCached(path) || null);
  const [loading, setLoading] = useState(!getCached(path));
  const [error, setError] = useState(null);
  const [enquiry, setEnquiry] = useState(null); // { course } when open
  const first = useRef(true);

  // Load route data whenever the path changes.
  useEffect(() => {
    let alive = true;
    const cached = getCached(path);
    if (cached) {
      setRes(cached);
      setLoading(false);
      if (!first.current) applySeo(cached.seo);
    } else {
      setLoading(true);
      getRoute(path)
        .then((json) => {
          if (!alive) return;
          setRes(json);
          setError(null);
          applySeo(json.seo);
        })
        .catch((e) => alive && setError(e))
        .finally(() => alive && setLoading(false));
    }
    if (!first.current && !location.hash) window.scrollTo({ top: 0, behavior: 'instant' });
    first.current = false;
    return () => { alive = false; };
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

  const openEnquiry = useCallback((course = '') => setEnquiry({ course }), []);
  const View = res ? VIEWS[res.type] || Page : null;

  return (
    <SiteContext.Provider value={{ site: boot.site || {}, openEnquiry }}>
      <a className="skip-link" href="#main">Skip to content</a>
      <div className={`ez-progress${loading ? ' is-active' : ''}`} aria-hidden="true" />
      <Header />
      <main id="main" className="ez-main" aria-busy={loading}>
        {error && !res ? (
          <div className="container ez-error">
            <h1>We couldn’t load this page</h1>
            <p>Check your internet connection and try again.</p>
            <button className="btn btn--primary" type="button" onClick={() => window.location.reload()}>Reload page</button>
          </div>
        ) : View ? (
          <View key={path} data={res.data} />
        ) : (
          <div className="ez-skeleton container" aria-label="Loading" />
        )}
      </main>
      <Footer />
      {enquiry && <EnquiryModal course={enquiry.course} onClose={() => setEnquiry(null)} />}
    </SiteContext.Provider>
  );
}
