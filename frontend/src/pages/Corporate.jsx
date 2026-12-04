import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Crumbs, Faq, Html, SectionHead } from '../components/Bits.jsx';
import { Partners, Testimonials, Trainers } from '../components/Trust.jsx';
import { themeOf } from '../components/Visuals.jsx';

const BENEFIT_ICONS = ['target', 'users', 'laptop', 'chart', 'calendar', 'shield'];
const MODE_ICONS = ['video', 'building', 'laptop', 'layers'];

/** Hero visual: uploaded photo, or a "programme plan" card drawn in code. */
function CorpVisual({ image }) {
  if (image) {
    return <div className="cv cv--photo"><img src={image} alt="Corporate team training session" width="640" height="480" /></div>;
  }
  const rows = [['Week 1', 'Skill-gap assessment', 'chart'], ['Weeks 2–5', 'Live sessions + labs', 'video'], ['Week 6', 'Capstone on your use case', 'rocket'], ['Week 7', 'Skills report', 'award']];
  return (
    <div className="cv" aria-hidden="true">
      <div className="cv__card">
        <div className="cv__head"><span className="cv__dot" /><strong>Your team’s programme</strong><small>Custom plan</small></div>
        <ol className="cv__rows">
          {rows.map(([w, t, ic], i) => (
            <li key={w} className={`cv__row cv__row--${i}`}>
              <span className="cv__ic"><Icon name={ic} size={18} /></span>
              <span><small>{w}</small><strong>{t}</strong></span>
              <Icon name="check" className="cv__ok" />
            </li>
          ))}
        </ol>
      </div>
      <div className="cv__chip cv__chip--a"><Icon name="users" /> Teams of any size</div>
      <div className="cv__chip cv__chip--b"><Icon name="building" /> Online · On-site · Hybrid</div>
    </div>
  );
}

export default function Corporate({ data }) {
  const hd = (k) => (data.heads || {})[k] || {};
  const { site } = useSite();
  const { title, excerpt, content } = data;
  const c = data.corporate || {};
  const { stats = [], benefits = [], modes = [], process = [], industries = [], faqs = [], heroPoints = [], programs = [], trainers = [], testimonials = [], partners = [] } = c;

  const scrollToForm = () => document.getElementById('corp-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });

  return (
    <>
      {/* HERO */}
      <header className="page-hero corp-hero">
        <div className="container corp-hero__grid">
          <div>
            <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
            {hd('hero').eyebrow && <span className="eyebrow eyebrow--light">{hd('hero').eyebrow}</span>}
            <h1>{title}</h1>
            {excerpt && <p className="page-hero__lead">{excerpt}</p>}
            {heroPoints.length > 0 && <ul className="checks checks--light corp-hero__checks">{heroPoints.map((p) => <li key={p}><Icon name="check" />{p}</li>)}</ul>}
            <div className="hero__actions">
              <button type="button" className="btn btn--accent btn--lg" onClick={scrollToForm}>Request a proposal <Icon name="arrow" /></button>
              <a href="#corp-programs" className="btn btn--ghost-light btn--lg">See programmes</a>
            </div>
          </div>
          <CorpVisual image={c.image} />
        </div>
      </header>

      {stats.length > 0 && (
        <section className="stats-band" aria-label="Corporate training at a glance">
          <div className="container">
            <dl className="stats">{stats.map(([v, l]) => <div key={l} className="stat"><dt>{l}</dt><dd>{v}</dd></div>)}</dl>
          </div>
        </section>
      )}

      {/* INTRO + FORM */}
      <section className="section" aria-labelledby="corp-intro">
        <div className="container corp-intro">
          <div>
            {hd('intro').eyebrow && <span className="eyebrow">{hd('intro').eyebrow}</span>}
            <h2 id="corp-intro">{hd('intro').title}</h2>
            {hd('intro').text && <p className="lead">{hd('intro').text}</p>}
            <Html html={content} />
            {industries.length > 0 && (
              <>
                <h3 className="h5 corp-intro__sub">Teams we train</h3>
                <ul className="ind-chips">{industries.map((i) => <li key={i}><Icon name="building" />{i}</li>)}</ul>
              </>
            )}
          </div>
          <div className="form-card corp-form" id="corp-form">
            <div className="form-card__head"><h3 className="h4">{hd('form').title}</h3>{hd('form').text && <p>{hd('form').text}</p>}</div>
            <EnquiryForm corporate submitLabel="Request a proposal" />
          </div>
        </div>
      </section>

      {/* BENEFITS */}
      {benefits.length > 0 && (
        <section className="section section--dark" aria-labelledby="corp-why">
          <div className="container">
            <SectionHead eyebrow={hd('why').eyebrow} title={hd('why').title} id="corp-why" text={hd('why').text} />
            <div className="features">
              {benefits.map(([t, d], i) => (
                <article key={t} className="feature">
                  <span className="feature__icon"><Icon name={BENEFIT_ICONS[i % BENEFIT_ICONS.length]} size={22} /></span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* PROGRAMMES */}
      {programs.length > 0 && (
        <section className="section" id="corp-programs" aria-labelledby="corp-prog">
          <div className="container">
            <SectionHead eyebrow={hd('programs').eyebrow} title={hd('programs').title} id="corp-prog" text={hd('programs').text} />
            <div className="prog-grid">
              {programs.map((p, i) => (
                <article key={p.slug} className={`prog ${themeOf(p.slug, i)}`}>
                  <div className="prog__head">
                    <h3>{p.name}</h3>
                    <span className="prog__count">{p.count} {p.count === 1 ? 'course' : 'courses'}</span>
                  </div>
                  {p.description && <p>{p.description}</p>}
                  <ul className="prog__list">
                    {(p.courses || []).map((co) => (
                      <li key={co.path}>
                        <Link to={co.path}><span className="prog__ic"><Icon name={co.icon || 'code'} size={18} /></span><span>{co.title}</span>{co.duration && <small>{co.duration}</small>}</Link>
                      </li>
                    ))}
                  </ul>
                </article>
              ))}
              <article className="prog prog--custom">
                <span className="prog__ic prog__ic--lg"><Icon name="spark" size={26} /></span>
                <h3>{hd('custom').title}</h3>
                {hd('custom').text && <p>{hd('custom').text}</p>}
                <button type="button" className="btn btn--primary" onClick={scrollToForm}>{hd('custom').eyebrow || 'Ask for a custom programme'}</button>
              </article>
            </div>
          </div>
        </section>
      )}

      {/* DELIVERY MODES */}
      {modes.length > 0 && (
        <section className="section section--tint" aria-labelledby="corp-modes">
          <div className="container">
            <SectionHead eyebrow={hd('modes').eyebrow} title={hd('modes').title} id="corp-modes" text={hd('modes').text} />
            <div className="mode-grid">
              {modes.map(([t, d], i) => (
                <article key={t} className={`mode-card mode-card--${i % 4}`}>
                  <span className="mode-card__icon"><Icon name={MODE_ICONS[i % MODE_ICONS.length]} size={24} /></span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* PROCESS */}
      {process.length > 0 && (
        <section className="section" aria-labelledby="corp-proc">
          <div className="container">
            <SectionHead eyebrow={hd('process').eyebrow} title={hd('process').title} id="corp-proc" text={hd('process').text} />
            <ol className="journey">
              {process.map(([t, d], i) => <li key={t}><span className="journey__num">{i + 1}</span><h3>{t}</h3><p>{d}</p></li>)}
            </ol>
          </div>
        </section>
      )}

      {trainers.length > 0 && <section className="section section--tint"><div className="container"><Trainers items={trainers} id="corp-trainers" /></div></section>}
      {testimonials.length > 0 && (
        <section className="section" aria-labelledby="corp-rev">
          <div className="container"><SectionHead eyebrow={hd('reviews').eyebrow} title={hd('reviews').title} id="corp-rev" text={hd('reviews').text} /><Testimonials items={testimonials} /></div>
        </section>
      )}
      <Partners items={partners} />

      {/* FAQ */}
      {faqs.length > 0 && (
        <section className="section section--tint" aria-labelledby="corp-faq">
          <div className="container faq-split">
            <div>
              {hd('faq').eyebrow && <span className="eyebrow">{hd('faq').eyebrow}</span>}
              <h2 id="corp-faq">{hd('faq').title}</h2>
              {hd('faq').text && <p className="lead">{hd('faq').text}</p>}
              <button type="button" className="btn btn--primary" onClick={scrollToForm}>Talk to our team</button>
            </div>
            <Faq items={faqs} />
          </div>
        </section>
      )}

      {/* CTA */}
      <section className="cta-form cta-form--slim" aria-labelledby="corp-cta">
        <div className="container cta-form__band">
          <div>
            {hd('cta').eyebrow && <span className="eyebrow eyebrow--light">{hd('cta').eyebrow}</span>}
            <h2 id="corp-cta">{hd('cta').title}</h2>
            {hd('cta').text && <p>{hd('cta').text}</p>}
          </div>
          <button type="button" className="btn btn--accent btn--lg" onClick={scrollToForm}>Request a proposal <Icon name="arrow" /></button>
        </div>
      </section>
    </>
  );
}
