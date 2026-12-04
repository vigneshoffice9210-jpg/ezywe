import { useEffect, useState } from 'react';
import { NavLink, useLocation } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { prefetch } from '../lib/api.js';
import Brand from './Brand.jsx';
import Icon from './Icon.jsx';
import Search from './Search.jsx';

export default function Header() {
  const { site, openEnquiry } = useSite();
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();

  useEffect(() => setOpen(false), [location.pathname]);
  useEffect(() => {
    const on = () => setScrolled(window.scrollY > 10);
    on();
    window.addEventListener('scroll', on, { passive: true });
    return () => window.removeEventListener('scroll', on);
  }, []);
  useEffect(() => {
    document.documentElement.classList.toggle('nav-open', open);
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
        <Brand name={site.brand || 'EzyWe'} id="hdr" />
        <Search />
        <nav id="site-nav" className={`site-nav${open ? ' is-open' : ''}`} aria-label="Primary">
          <ul>
            {nav.map((n) => (
              <li key={n.path + n.title}>
                {n.external ? (
                  <a href={n.path}>{n.title}</a>
                ) : (
                  <NavLink to={n.path} end={n.path === '/'} onMouseEnter={() => prefetch(n.path)} onFocus={() => prefetch(n.path)}>
                    {n.title}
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
