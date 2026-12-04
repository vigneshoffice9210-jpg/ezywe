import { useEffect, useId, useRef, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { boot, prefetch } from '../lib/api.js';
import Icon from './Icon.jsx';

const LABELS = { course: 'Courses', category: 'Categories', student: 'Placed students', post: 'Blog', page: 'Pages' };
const ORDER = ['course', 'category', 'student', 'post', 'page'];
const SUGGEST = ['Python', 'Java', 'Data Science', 'AWS', 'Selenium', 'Digital Marketing'];
const memo = new Map();

/** Global site search (combobox): courses, categories, placed students, blog posts and pages. */
export default function Search() {
  const uid = useId();
  const navigate = useNavigate();
  const location = useLocation();
  const inputRef = useRef(null);
  const boxRef = useRef(null);
  const pendingEnter = useRef(false);
  const [q, setQ] = useState('');
  const [open, setOpen] = useState(false);
  const [loading, setLoading] = useState(false);
  const [results, setResults] = useState([]);
  const [active, setActive] = useState(-1);

  // Close on route change.
  useEffect(() => { setOpen(false); setQ(''); inputRef.current?.blur(); }, [location.pathname]);

  // Ctrl/Cmd + K or "/" focuses search.
  useEffect(() => {
    const onKey = (e) => {
      const typing = /input|textarea|select/i.test(document.activeElement?.tagName || '');
      if ((e.key === 'k' && (e.ctrlKey || e.metaKey)) || (e.key === '/' && !typing)) {
        e.preventDefault();
        inputRef.current?.focus();
        setOpen(true);
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  // Close when clicking outside.
  useEffect(() => {
    const onDown = (e) => { if (!boxRef.current?.contains(e.target)) setOpen(false); };
    document.addEventListener('mousedown', onDown);
    return () => document.removeEventListener('mousedown', onDown);
  }, []);

  // Debounced fetch.
  useEffect(() => {
    const term = q.trim();
    setActive(-1);
    pendingEnter.current = false;
    if (term.length < 2) { setResults([]); setLoading(false); return undefined; }
    if (memo.has(term)) { setResults(memo.get(term)); setLoading(false); return undefined; }
    setLoading(true);
    const ctrl = new AbortController();
    const t = setTimeout(() => {
      fetch(`${boot.api}search?q=${encodeURIComponent(term)}`, { signal: ctrl.signal, headers: { Accept: 'application/json' } })
        .then((r) => r.json())
        .then((j) => {
          const list = j.results || [];
          memo.set(term, list);
          setResults(list);
          if (pendingEnter.current) {
            pendingEnter.current = false;
            const first = ORDER.flatMap((type) => list.filter((r) => r.type === type))[0];
            if (first) { setOpen(false); navigate(first.path); }
          }
        })
        .catch(() => {})
        .finally(() => setLoading(false));
    }, 220);
    return () => { clearTimeout(t); ctrl.abort(); };
  }, [q]); // eslint-disable-line react-hooks/exhaustive-deps

  const sorted = ORDER.flatMap((type) => results.filter((r) => r.type === type));
  const go = (r) => { setOpen(false); navigate(r.path); };

  const onKeyDown = (e) => {
    if (e.key === 'ArrowDown') { e.preventDefault(); setOpen(true); setActive((a) => Math.min(a + 1, sorted.length - 1)); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); setActive((a) => Math.max(a - 1, -1)); }
    else if (e.key === 'Enter') {
      e.preventDefault();
      const pick = sorted[active] || sorted[0];
      if (pick) go(pick);
      else if (loading) pendingEnter.current = true; // open the top result once it arrives
      else setOpen(true);
    } else if (e.key === 'Escape') { setOpen(false); inputRef.current?.blur(); }
  };

  const term = q.trim();
  const showPanel = open && (term.length < 2 || loading || sorted.length > 0 || term.length >= 2);
  let idx = -1;

  return (
    <div className={`gsearch${open ? ' is-open' : ''}`} ref={boxRef}>
      <label htmlFor={`${uid}-q`} className="sr-only">Search courses, blog and more</label>
      <Icon name="search" className="gsearch__icon" />
      <input
        ref={inputRef}
        id={`${uid}-q`}
        type="search"
        role="combobox"
        aria-expanded={showPanel}
        aria-controls={`${uid}-list`}
        aria-autocomplete="list"
        aria-activedescendant={active >= 0 ? `${uid}-o${active}` : undefined}
        placeholder="Search courses, skills…"
        autoComplete="off"
        value={q}
        onChange={(e) => { setQ(e.target.value); setOpen(true); }}
        onFocus={() => setOpen(true)}
        onKeyDown={onKeyDown}
      />
      <kbd className="gsearch__kbd" aria-hidden="true">Ctrl K</kbd>
      {showPanel && (
        <div className="gsearch__panel" id={`${uid}-list`} role="listbox" aria-label="Search results">
          {term.length < 2 && (
            <div className="gsearch__suggest">
              <p>Popular searches</p>
              <div>{SUGGEST.map((s) => <button key={s} type="button" onMouseDown={(e) => e.preventDefault()} onClick={() => { setQ(s); inputRef.current?.focus(); }}>{s}</button>)}</div>
            </div>
          )}
          {term.length >= 2 && loading && sorted.length === 0 && <p className="gsearch__state">Searching…</p>}
          {term.length >= 2 && !loading && sorted.length === 0 && (
            <p className="gsearch__state">No results for “{term}”. Try a course name or a skill like “Python”.</p>
          )}
          {ORDER.map((type) => {
            const group = sorted.filter((r) => r.type === type);
            if (!group.length) return null;
            return (
              <div key={type} className="gsearch__group" role="group" aria-label={LABELS[type]}>
                <p className="gsearch__label">{LABELS[type]}</p>
                {group.map((r) => {
                  idx += 1;
                  const i = idx;
                  return (
                    <a
                      key={r.type + r.path}
                      id={`${uid}-o${i}`}
                      role="option"
                      aria-selected={active === i}
                      href={(boot.base || '') + r.path}
                      className={`gsearch__item${active === i ? ' is-active' : ''}`}
                      onMouseEnter={() => { setActive(i); prefetch(r.path.split('?')[0]); }}
                      onClick={(e) => { e.preventDefault(); go(r); }}
                    >
                      <span className={`gsearch__ic gsearch__ic--${r.type}`}><Icon name={r.icon || 'arrow'} /></span>
                      <span className="gsearch__text"><strong>{r.title}</strong>{r.meta && <small>{r.meta}</small>}</span>
                      <Icon name="arrow" className="gsearch__go" />
                    </a>
                  );
                })}
              </div>
            );
          })}
        </div>
      )}
    </div>
  );
}
