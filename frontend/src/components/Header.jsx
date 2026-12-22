import { useEffect, useState } from 'react';
import { NavLink, useLocation } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { prefetch } from '../lib/api.js';
import Brand from './Brand.jsx';
import Icon from './Icon.jsx';
import Search from './Search.jsx';
import MegaMenu from './MegaMenu.jsx';

// Items with a mega menu or sub-items open a dropdown (set in Appearance → Menus).
const hasDropdown = (n) => !!n.mega || (n.children || []).length > 0;
const MOBILE = '(max-width: 1180px)';

export default function Header() {
  const { site, openEnquiry } = useSite();
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();
  const [mobile, setMobile] = useState(() => typeof window !== 'undefined' && window.matchMedia(MOBILE).matches);
  useEffect(() => {
    const mq = window.matchMedia(MOBILE);
    const on = () => setMobile(mq.matches);
    mq.addEventListener('change', on);
    return () => mq.removeEventListener('change', on);
  }, []);

  useEffect(() => setOpen(false), [location.pathname]);
  useEffect(() => {
    const on = () => setScrolled(window.scrollY > 10);
    on();
    window.addEventListener('scroll', on, { passive: true });
    return () => window.removeEventListener('scroll', on);
  }, []);
  useEffect(() => {
    document.documentElement.classList.toggle('nav-open', open);
    // Start the mobile menu right under the header, wherever the header is on screen.
    const h = document.querySelector('.site-header');
    if (open && h) document.documentElement.style.setProperty('--nav-top', `${Math.max(0, h.getBoundingClientRect().bottom)}px`);
    const esc = (e) => e.key === 'Escape' && setOpen(false);
    window.addEventListener('keydown', esc);
    return () => window.removeEventListener('keydown', esc);
  }, [open]);

  const nav = site.nav || [];
  const ct = site.contact || {};

  return (
    <>
    <div className="topbar">
      <div className="container topbar__inner">
        <p className="topbar__note"><Icon name="calendar" /> Admissions open · New batches every month</p>
        <ul className="topbar__contact">
          {ct.hours && <li className="topbar__hours"><Icon name="clock" />{ct.hours}</li>}
          {ct.phone && <li><a href={`tel:${ct.phone.replace(/[^\d+]/g, '')}`}><Icon name="phone" />{ct.phone}</a></li>}
          {ct.email && <li><a href={`mailto:${ct.email}`}><Icon name="mail" />{ct.email}</a></li>}
        </ul>
      </div>
    </div>
    <header className={`site-header${scrolled ? ' is-scrolled' : ''}`}>
      <div className="container site-header__inner">
        <Brand name={site.brand || 'EzyWe'} />
        <Search />
        <nav id="site-nav" className={`site-nav${open ? ' is-open' : ''}`} aria-label="Primary">
          <ul>
            {nav.map((n) => (
              <li key={n.id || n.path + n.title}>
                {hasDropdown(n) ? (
                  <MegaMenu item={n} mobile={mobile} />
                ) : n.external ? (
                  <a href={n.path} target={n.newTab ? '_blank' : undefined} rel={n.newTab ? 'noopener noreferrer' : undefined}>{n.title}{n.badge && <span className="menu-badge">{n.badge}</span>}</a>
                ) : (
                  <NavLink to={n.path} end={n.path === '/'} onMouseEnter={() => prefetch(n.path)} onFocus={() => prefetch(n.path)}>
                    {n.title}{n.badge && <span className="menu-badge">{n.badge}</span>}
                  </NavLink>
                )}
              </li>
            ))}
          </ul>
          <button type="button" className="btn btn--primary btn--sm site-nav__cta" onClick={() => openEnquiry('')}>
            Book a free demo
          </button>
        </nav>
        <button
          type="button"
          className="nav-toggle"
          aria-controls="site-nav"
          aria-expanded={open}
          aria-label={open ? 'Close menu' : 'Open menu'}
          onClick={() => setOpen((o) => !o)}
        >
          <Icon name={open ? 'close' : 'menu'} size={26} />
        </button>
      </div>
    </header>
    </>
  );
}
