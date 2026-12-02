import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { boot } from '../lib/api.js';
import Brand from './Brand.jsx';
import Icon from './Icon.jsx';

const SOCIAL_LABEL = { instagram: 'Instagram', linkedin: 'LinkedIn', youtube: 'YouTube', facebook: 'Facebook', x: 'X' };

export default function Footer() {
  const { site } = useSite();
  const c = site.contact || {};
  const year = new Date().getFullYear();

  return (
    <footer className="site-footer">
      <div className="container site-footer__grid">
        <div className="site-footer__about">
          <Brand name={site.brand || 'EzyWe'} id="ftr" />
          <p>{site.footerAbout}</p>
          {site.social && Object.keys(site.social).length > 0 && (
            <div className="socials">
              {Object.entries(site.social).map(([k, url]) => (
                <a key={k} href={url} target="_blank" rel="noopener noreferrer" aria-label={SOCIAL_LABEL[k] || k}>
                  <Icon name={k} size={18} />
                </a>
              ))}
            </div>
          )}
        </div>

        <div>
          <h2 className="site-footer__title">Courses</h2>
          <ul>
            {(site.courses || []).slice(0, 10).map((co) => (
              <li key={co.path}><Link to={co.path}>{co.title}</Link></li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="site-footer__title">Explore</h2>
          <ul>
            {(site.categories || []).map((cat) => (
              <li key={cat.path}><Link to={cat.path}>{cat.name}</Link></li>
            ))}
            {(site.footerNav || []).map((n) => (
              <li key={n.path + n.title}>{n.external ? <a href={n.path}>{n.title}</a> : <Link to={n.path}>{n.title}</Link>}</li>
            ))}
          </ul>
        </div>

        <div>
          <h2 className="site-footer__title">Talk to a counsellor</h2>
          <ul className="contact-list">
            {c.phone && <li><Icon name="phone" /><a href={`tel:${c.phone.replace(/[^0-9+]/g, '')}`}>{c.phone}</a></li>}
            {c.email && <li><Icon name="mail" /><a href={`mailto:${c.email}`}>{c.email}</a></li>}
            {c.address && <li><Icon name="pin" /><span>{c.address}</span></li>}
            {c.hours && <li><Icon name="clock" /><span>{c.hours}</span></li>}
          </ul>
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
