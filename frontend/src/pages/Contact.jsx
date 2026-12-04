import { useSite } from '../App.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Crumbs, Html } from '../components/Bits.jsx';

export default function Contact({ data }) {
  const hd = (k) => (data.heads || {})[k] || {};
  const { site } = useSite();
  const c = site.contact || {};
  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: data.title }]} />
          <h1>{data.title}</h1>
          <p className="page-hero__lead">{data.excerpt || 'Questions about a course, fees or batches? Our counsellors are happy to help.'}</p>
        </div>
      </header>
      <section className="section">
        <div className="container contact">
          <div className="contact__info">
            <Html html={data.content} />
            <ul className="contact-cards">
              {c.phone && <li><Icon name="phone" /><div><small>Call us</small><a href={`tel:${c.phone.replace(/[^0-9+]/g, '')}`}>{c.phone}</a></div></li>}
              {c.whatsapp && <li><Icon name="whatsapp" /><div><small>WhatsApp</small><a href={`https://wa.me/${c.whatsapp}`} target="_blank" rel="noopener noreferrer">Chat with a counsellor</a></div></li>}
              {c.email && <li><Icon name="mail" /><div><small>Email</small><a href={`mailto:${c.email}`}>{c.email}</a></div></li>}
              {c.address && <li><Icon name="pin" /><div><small>Visit us</small><span>{c.address}</span></div></li>}
              {c.hours && <li><Icon name="clock" /><div><small>Hours</small><span>{c.hours}</span></div></li>}
            </ul>
          </div>
          <div className="contact__form panel">
            <h2 className="h4">{hd('form').title || 'Send us a message'}</h2>
            {hd('form').text && <p>{hd('form').text}</p>}
            <EnquiryForm submitLabel="Send message" />
          </div>
        </div>
      </section>
    </>
  );
}
