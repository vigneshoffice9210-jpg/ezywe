import { useEffect, useRef, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { prefetch } from '../lib/api.js';
import Icon from './Icon.jsx';
import { themeOf } from './Visuals.jsx';

/**
 * A header menu item with a dropdown. The style is chosen per item in WP Admin →
 * Appearance → Menus → "Dropdown style":
 *   mega "courses"  course categories + their courses (automatic)
 *   mega "custom"   sub-items are column headings, their sub-items are links
 *   no mega         sub-items as a simple dropdown
 * Desktop opens on hover or with the arrow button; on mobile it folds open in the menu.
 */

/** A menu link: internal (router), external, or a heading with no link. */
function MenuLink({ item, className = '', children, onClick }) {
  const body = children || item.title;
  if (!item.path) return <span className={className}>{body}</span>;
  if (item.external) {
    return <a href={item.path} className={className} target={item.newTab ? '_blank' : undefined} rel={item.newTab ? 'noopener noreferrer' : undefined} onClick={onClick}>{body}</a>;
  }
  return <Link to={item.path} className={className} onClick={onClick}>{body}</Link>;
}

const Badge = ({ text }) => (text ? <span className="menu-badge">{text}</span> : null);

/* ---------- Panels ---------- */

function CoursePanel({ item, onDone }) {
  const { openEnquiry } = useSite();
  const cats = item.courses || [];
  const [active, setActive] = useState(cats[0]?.slug || '');
  const current = cats.find((c) => c.slug === active) || cats[0];
  const total = cats.reduce((n, c) => n + c.courses.length, 0);
  return (
    <div className="container mega__inner">
      <nav className="mega__cats" aria-label="Course categories">
        <p className="mega__label">Categories</p>
        <ul>
          {cats.map((c) => (
            <li key={c.slug}>
              <Link to={c.path} className={`mega__cat ${themeOf(c.slug)}${current?.slug === c.slug ? ' is-on' : ''}`} onMouseEnter={() => setActive(c.slug)} onFocus={() => setActive(c.slug)}>
                <span className="mega__cic"><Icon name={c.icon || 'book'} size={18} /></span>
                <span className="mega__cname">{c.name}</span>
                <em>{c.courses.length}</em>
                <Icon name="chevron" className="mega__go" />
              </Link>
            </li>
          ))}
        </ul>
        {item.path && <MenuLink item={item} className="mega__allbtn">View all {total} courses <Icon name="arrow" /></MenuLink>}
      </nav>
      {current && (
        <div className={`mega__list ${themeOf(current.slug)}`}>
          <div className="mega__list-head">
            <div>
              <p className="mega__label">{current.name}</p>
              {current.text && <p className="mega__desc">{current.text}</p>}
            </div>
            <Link to={current.path} className="link-arrow">View category <Icon name="arrow" /></Link>
          </div>
          <ul className="mega__courses">
            {current.courses.map((k) => (
              <li key={k.path}>
                <Link to={k.path} className="mega__course">
                  <span className="mega__kic"><Icon name={k.icon || 'book'} size={20} /></span>
                  <span>
                    <strong>{k.title}</strong>
                    {(k.duration || k.level) && <small>{[k.duration, k.level].filter(Boolean).join(' · ')}</small>}
                  </span>
                </Link>
              </li>
            ))}
          </ul>
          <div className="mega__help">
            <Icon name="users" size={18} />
            <span>Not sure which course fits you? Get free 1:1 career counselling.</span>
            <button type="button" className="btn btn--accent btn--sm" onClick={() => { onDone(); openEnquiry(''); }}>Talk to a counsellor</button>
          </div>
        </div>
      )}
    </div>
  );
}

function CustomPanel({ item }) {
  const cols = item.children || [];
  return (
    <div className="container">
      {item.desc && <p className="mega__intro">{item.desc}</p>}
      <div className="mega__cols" style={{ '--cols': Math.min(Math.max(cols.length, 1), 4) }}>
        {cols.map((col, i) => (
          <div key={col.id} className={`mega__col th-${(i % 5) + 1}`}>
            {col.children?.length ? (
              <>
                <MenuLink item={col} className="mega__colhead">
                  {col.icon && <span className="mega__cic"><Icon name={col.icon} size={16} /></span>}
                  <span>{col.title}</span><Badge text={col.badge} />
                </MenuLink>
                {col.desc && <p className="mega__coldesc">{col.desc}</p>}
                <ul>
                  {col.children.map((l) => (
                    <li key={l.id}>
                      <MenuLink item={l} className="mega__link">
                        {l.icon && <Icon name={l.icon} size={16} />}
                        <span><strong>{l.title}<Badge text={l.badge} /></strong>{l.desc && <small>{l.desc}</small>}</span>
                      </MenuLink>
                    </li>
                  ))}
                </ul>
              </>
            ) : (
              // A sub-item without its own links becomes a feature card.
              <MenuLink item={col} className="mega__course mega__feature">
                <span className="mega__kic"><Icon name={col.icon || 'arrow'} size={20} /></span>
                <span><strong>{col.title}<Badge text={col.badge} /></strong>{col.desc && <small>{col.desc}</small>}</span>
              </MenuLink>
            )}
          </div>
        ))}
      </div>
    </div>
  );
}

function DropdownPanel({ item }) {
  return (
    <ul className="dropdown__list">
      {item.children.map((c) => (
        <li key={c.id}>
          <MenuLink item={c} className="dropdown__link">
            {c.icon && <Icon name={c.icon} size={16} />}
            <span><strong>{c.title}<Badge text={c.badge} /></strong>{c.desc && <small>{c.desc}</small>}</span>
          </MenuLink>
          {c.children?.length > 0 && (
            <ul className="dropdown__sub">
              {c.children.map((g) => <li key={g.id}><MenuLink item={g} className="dropdown__link dropdown__link--sub">{g.title}<Badge text={g.badge} /></MenuLink></li>)}
            </ul>
          )}
        </li>
      ))}
    </ul>
  );
}

/* ---------- Mobile: everything folds open inside the menu ---------- */

function MobileList({ item }) {
  const [openCat, setOpenCat] = useState('');
  if (item.mega === 'courses') {
    return (
      <ul className="mega-m__cats">
        {(item.courses || []).map((c) => (
          <li key={c.slug} className={themeOf(c.slug)}>
            <button type="button" aria-expanded={openCat === c.slug} onClick={() => setOpenCat((s) => (s === c.slug ? '' : c.slug))}>
              <span className="mega__cic"><Icon name={c.icon || 'book'} size={16} /></span>
              <span>{c.name}</span>
              <em>{c.courses.length}</em>
              <Icon name="chevron" className={`mega__chev${openCat === c.slug ? ' is-up' : ''}`} />
            </button>
            {openCat === c.slug && (
              <ul className="mega-m__courses">
                {c.courses.map((k) => <li key={k.path}><Link to={k.path}>{k.title}</Link></li>)}
                <li><Link to={c.path} className="mega-m__all">All {c.name} courses <Icon name="arrow" /></Link></li>
              </ul>
            )}
          </li>
        ))}
      </ul>
    );
  }
  return (
    <ul className="mega-m__cats">
      {(item.children || []).map((c, i) => (
        <li key={c.id} className={`th-${(i % 5) + 1}`}>
          {c.children?.length ? (
            <>
              <button type="button" aria-expanded={openCat === c.id} onClick={() => setOpenCat((s) => (s === c.id ? '' : c.id))}>
                {c.icon && <span className="mega__cic"><Icon name={c.icon} size={16} /></span>}
                <span>{c.title}</span><Badge text={c.badge} />
                <Icon name="chevron" className={`mega__chev${openCat === c.id ? ' is-up' : ''}`} />
              </button>
              {openCat === c.id && (
                <ul className="mega-m__courses">
                  {c.children.map((g) => <li key={g.id}><MenuLink item={g}>{g.title}<Badge text={g.badge} /></MenuLink></li>)}
                  {c.path && <li><MenuLink item={c} className="mega-m__all">{c.title} <Icon name="arrow" /></MenuLink></li>}
                </ul>
              )}
            </>
          ) : (
            <MenuLink item={c} className="mega-m__link">
              {c.icon && <span className="mega__cic"><Icon name={c.icon} size={16} /></span>}
              <span>{c.title}</span><Badge text={c.badge} />
            </MenuLink>
          )}
        </li>
      ))}
    </ul>
  );
}

/* ---------- The menu item ---------- */

export default function MegaMenu({ item, mobile }) {
  const [open, setOpen] = useState(false);
  const timer = useRef();
  const wrap = useRef(null);
  const location = useLocation();
  const kind = item.mega === 'courses' ? 'courses' : item.mega === 'custom' ? 'custom' : 'dropdown';
  const panelId = `menu-panel-${item.id || item.title.replace(/\W+/g, '-')}`;

  useEffect(() => { setOpen(false); }, [location.pathname]);
  useEffect(() => {
    if (!open || mobile) return undefined;
    const esc = (e) => { if (e.key === 'Escape') { setOpen(false); wrap.current?.querySelector('.mega__toggle')?.focus(); } };
    const out = (e) => { if (wrap.current && !wrap.current.contains(e.target)) setOpen(false); };
    document.addEventListener('keydown', esc);
    document.addEventListener('mousedown', out);
    return () => { document.removeEventListener('keydown', esc); document.removeEventListener('mousedown', out); };
  }, [open, mobile]);

  const enter = () => { if (mobile) return; clearTimeout(timer.current); timer.current = setTimeout(() => setOpen(true), 90); };
  const leave = () => { if (mobile) return; clearTimeout(timer.current); timer.current = setTimeout(() => setOpen(false), 160); };

  const trigger = item.path && !item.external ? (
    <NavLink to={item.path} onMouseEnter={() => prefetch(item.path)} onFocus={() => prefetch(item.path)}>
      {item.title}<Badge text={item.badge} />
    </NavLink>
  ) : item.path ? (
    <MenuLink item={item}>{item.title}<Badge text={item.badge} /></MenuLink>
  ) : (
    // No link of its own: the title itself opens the menu.
    <button type="button" className="menu-heading" aria-expanded={open} aria-controls={panelId} onClick={() => setOpen((o) => !o)}>
      {item.title}<Badge text={item.badge} />
    </button>
  );
  const toggle = (
    <button type="button" className="mega__toggle" aria-expanded={open} aria-controls={panelId} onClick={() => setOpen((o) => !o)}>
      <span className="sr-only">{open ? 'Close' : 'Open'} {item.title} menu</span>
      <Icon name="chevron" className={`mega__chev${open ? ' is-up' : ''}`} />
    </button>
  );

  if (mobile) {
    return (
      <div className="mega-m">
        <div className="mega-m__head">{trigger}{toggle}</div>
        {open && <div id={panelId}><MobileList item={item} /></div>}
      </div>
    );
  }

  return (
    <div className={`mega mega--${kind}${open ? ' is-open' : ''}`} ref={wrap} onMouseEnter={enter} onMouseLeave={leave}>
      <div className="mega__trigger">{trigger}{toggle}</div>
      <div id={panelId} className={kind === 'dropdown' ? 'dropdown__panel' : 'mega__panel'} hidden={!open}>
        {kind === 'courses' && <CoursePanel item={item} onDone={() => setOpen(false)} />}
        {kind === 'custom' && <CustomPanel item={item} />}
        {kind === 'dropdown' && <DropdownPanel item={item} />}
      </div>
    </div>
  );
}
