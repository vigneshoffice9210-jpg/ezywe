import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { boot } from '../lib/api.js';
import Brand from './Brand.jsx';
import Icon from './Icon.jsx';

const SOCIAL_LABEL = { instagram: 'Instagram', linkedin: 'LinkedIn', youtube: 'YouTube', facebook: 'Facebook', x: 'X (Twitter)' };

export default function Footer() {
  const { site, openEnquiry } = useSite();
  const c = site.contact || {};
  // All networks are always shown; ones without a URL in Site Settings are placeholders.
  const social = Object.keys(SOCIAL_LABEL).map((k) => [k, (site.social || {})[k] || '']);
  const year = new Date().getFullYear();

  return (
    <footer className="site-footer">
      <div className="container site-footer__grid">
        <div className="site-footer__about">
          <Brand name={site.brand || 'EzyWe'} variant="light" />
          <p>{site.footerAbout}</p>
          <div className="site-footer__follow">
            <h2 className="site-footer__title">Follow us</h2>
            <ul className="socials" aria-label="Social media">
              {social.map(([k, url]) => (
                <li key={k}>
                  {url ? (
                    <a href={url} target="_blank" rel="noopener noreferrer" aria-label={`${site.brand || 'EzyWe'} on ${SOCIAL_LABEL[k]}`} className={`socials__${k}`}>
                      <Icon name={k} size={18} />
                    </a>
                  ) : (
                    <span className={`socials__${k} is-soon`} title={`${SOCIAL_LABEL[k]} — coming soon`} aria-label={`${SOCIAL_LABEL[k]} (coming soon)`} role="img">
                      <Icon name={k} size={18} />
                    </span>
                  )}
                </li>
              ))}
            </ul>
          </div>
        </div>

        <nav aria-label="Footer">
          <h2 className="site-footer__title">Explore</h2>
          <ul>
            {(site.footerNav || []).map((n) => (
              <li key={n.path + n.title}>{n.external ? <a href={n.path}>{n.title}</a> : <Link to={n.path}>{n.title}</Link>}</li>
            ))}
          </ul>
        </nav>

        <div>
          <h2 className="site-footer__title">Talk to a counsellor</h2>
          <ul className="contact-list">
            {c.phone && <li><Icon name="phone" /><a href={`tel:${c.phone.replace(/[^0-9+]/g, '')}`}>{c.phone}</a></li>}
            {c.email && <li><Icon name="mail" /><a href={`mailto:${c.email}`}>{c.email}</a></li>}
            {c.address && <li><Icon name="pin" /><span>{c.address}</span></li>}
            {c.hours && <li><Icon name="clock" /><span>{c.hours}</span></li>}
          </ul>
          <button type="button" className="btn btn--accent btn--sm site-footer__cta" onClick={() => openEnquiry('')}>
            Book a free demo <Icon name="arrow" />
          </button>
        </div>
      </div>
      <div className="container site-footer__bottom">
        <p>© {year} {site.brand || 'EzyWe'}. All rights reserved.</p>
        <p><a href={`${boot.base || ''}/sitemap_index.xml`}>Sitemap</a></p>
      </div>
      {c.whatsapp && (
        <a className="wa-float" href={`https://wa.me/${c.whatsapp}`} target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
          <Icon name="whatsapp" size={28} />
        </a>
      )}
    </footer>
  );
}
