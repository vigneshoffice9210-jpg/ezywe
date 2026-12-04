import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Mark } from '../components/Brand.jsx';
import { Crumbs, Html, SectionHead } from '../components/Bits.jsx';
import { Partners, Rating, Testimonials, Trainers, TrustPoints } from '../components/Trust.jsx';

const WHY_ICONS = ['laptop', 'users', 'bot', 'briefcase', 'calendar', 'award'];
const WHO_ICONS = ['book', 'rocket', 'briefcase', 'target'];

/** Hero collage: uploaded photo, or colourful tiles that summarise how EzyWe teaches. */
function AboutVisual({ image, courses }) {
  const badge = (
    <div className="av__badge">
      <span className="av__badge-mark"><Mark id="av-mk" /></span>
      <span><strong>{courses}+ career courses</strong><small>Online &amp; classroom</small></span>
    </div>
  );
  if (image) {
    return (
      <div className="av av--photo">
        <img src={image} alt="EzyWe learners and trainers" width="640" height="480" />
        {badge}
      </div>
    );
  }
  const tiles = [
    ['video', 'Live classes', 'Ask questions in real time'],
    ['rocket', 'Real projects', 'Build a portfolio'],
    ['users', 'Industry mentors', 'Learn from practitioners'],
    ['briefcase', 'Career support', 'Interviews & referrals'],
  ];
  return (
    <div className="av" aria-hidden="true">
      <div className="av__grid">
        {tiles.map(([ic, t, d], i) => (
          <div key={t} className={`av__tile av__tile--${i}`}>
            <span className="av__icon"><Icon name={ic} size={26} /></span>
            <strong>{t}</strong>
            <small>{d}</small>
          </div>
        ))}
      </div>
      {badge}
    </div>
  );
}

export default function About({ data }) {
  const hd = (k) => (data.heads || {})[k] || {};
  const { site, openEnquiry } = useSite();
  const { title, excerpt, content, stats = [], why = [], about = {} } = data;
  const trust = site.trust || {};
  const { audience = [], values = [], journey = [], trainers = [], testimonials = [], partners = [] } = about;
  const credentials = trust.credentials || [];

  return (
    <>
      {/* HERO */}
      <header className="page-hero about-hero">
        <div className="container about-hero__grid">
          <div>
            <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
            {hd('hero').eyebrow && <span className="eyebrow eyebrow--light">{hd('hero').eyebrow}</span>}
            <h1>{title}</h1>
            {excerpt && <p className="page-hero__lead">{excerpt}</p>}
            <Rating trust={trust} />
            <div className="hero__actions">
              <Link to="/courses/" className="btn btn--accent btn--lg">Explore courses <Icon name="arrow" /></Link>
              <button type="button" className="btn btn--ghost-light btn--lg" onClick={() => openEnquiry('')}>Talk to a counsellor</button>
            </div>
          </div>
          <AboutVisual image={about.image} courses={about.courses || 10} />
        </div>
      </header>

      {/* STATS */}
      {stats.length > 0 && (
        <section className="stats-band" aria-label={`${site.brand} at a glance`}>
          <div className="container">
            <dl className="stats">
              {stats.map(([v, l]) => <div key={l} className="stat"><dt>{l}</dt><dd>{v}</dd></div>)}
            </dl>
          </div>
        </section>
      )}

      {/* STORY */}
      <section className="section" aria-labelledby="story-title">
        <div className="container story">
          <div className="story__card" aria-hidden="true">
            <span className="story__quote"><Icon name="quote" size={34} /></span>
            <p>{about.quote}</p>
            <span className="story__by"><Mark id="story-mk" /> How we design every {site.brand} course</span>
          </div>
          <div>
            {hd('story').eyebrow && <span className="eyebrow">{hd('story').eyebrow}</span>}
            <h2 id="story-title">{hd('story').title}</h2>
            {hd('story').text && <p className="lead">{hd('story').text}</p>}
            <Html html={content} />
            <TrustPoints points={trust.points} variant="grid" />
          </div>
        </div>
      </section>

      {/* MISSION + VISION */}
      {(about.mission || about.vision) && (
        <section className="section section--glow" aria-label="Mission and vision">
          <div className="container mv">
            {about.mission && (
              <article className="mv__card mv__card--mission">
                <span className="mv__icon"><Icon name="target" size={28} /></span>
                <h2>Our mission</h2>
                <p>{about.mission}</p>
              </article>
            )}
            {about.vision && (
              <article className="mv__card mv__card--vision">
                <span className="mv__icon"><Icon name="rocket" size={28} /></span>
                <h2>Our vision</h2>
                <p>{about.vision}</p>
              </article>
            )}
          </div>
        </section>
      )}

      {/* HOW WE TEACH */}
      {why.length > 0 && (
        <section className="section section--dark" aria-labelledby="teach-title">
          <div className="container">
            <SectionHead eyebrow={hd('teach').eyebrow} title={hd('teach').title} id="teach-title" text={hd('teach').text} />
            <div className="features">
              {why.map(([t, d], i) => (
                <article key={t} className="feature">
                  <span className="feature__icon"><Icon name={WHY_ICONS[i % WHY_ICONS.length]} size={22} /></span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* WHO WE HELP */}
      {audience.length > 0 && (
        <section className="section" aria-labelledby="who-title">
          <div className="container">
            <SectionHead eyebrow={hd('who').eyebrow} title={hd('who').title} id="who-title" text={hd('who').text} />
            <div className="who-grid">
              {audience.map(([t, d], i) => (
                <article key={t} className={`who-card who-card--${i % 4}`}>
                  <span className="who-card__icon"><Icon name={WHO_ICONS[i % WHO_ICONS.length]} size={24} /></span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                  <Link to="/courses/" className="link-arrow">Find your course <Icon name="arrow" /></Link>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* JOURNEY */}
      {journey.length > 0 && (
        <section className="section section--tint" aria-labelledby="aj-title">
          <div className="container">
            <SectionHead eyebrow={hd('journey').eyebrow} title={hd('journey').title} id="aj-title" text={hd('journey').text} />
            <ol className="journey">
              {journey.map(([t, d], i) => (
                <li key={t}><span className="journey__num">{i + 1}</span><h3>{t}</h3><p>{d}</p></li>
              ))}
            </ol>
          </div>
        </section>
      )}

      {/* VALUES */}
      {values.length > 0 && (
        <section className="section" aria-labelledby="val-title">
          <div className="container values">
            <div>
              {hd('values').eyebrow && <span className="eyebrow">{hd('values').eyebrow}</span>}
              <h2 id="val-title">{hd('values').title}</h2>
              {hd('values').text && <p className="lead">{hd('values').text}</p>}
              {credentials.length > 0 && (
                <ul className="credentials">{credentials.map((c) => <li key={c}><Icon name="badge" />{c}</li>)}</ul>
              )}
            </div>
            <ol className="values__list">
              {values.map(([t, d], i) => (
                <li key={t}>
                  <span className="values__num">{String(i + 1).padStart(2, '0')}</span>
                  <div><h3>{t}</h3><p>{d}</p></div>
                </li>
              ))}
            </ol>
          </div>
        </section>
      )}

      {trainers.length > 0 && (
        <section className="section section--tint"><div className="container"><Trainers items={trainers} title="Meet our trainers" id="about-trainers" /></div></section>
      )}
      {testimonials.length > 0 && (
        <section className="section" aria-labelledby="arev">
          <div className="container">
            <SectionHead eyebrow={hd('reviews').eyebrow} title={hd('reviews').title} id="arev" text={hd('reviews').text} />
            <Testimonials items={testimonials} />
          </div>
        </section>
      )}
      <Partners items={partners} />

      {/* CTA */}
      <section className="cta-form" aria-labelledby="acta-title">
        <div className="container cta-form__inner">
          <div>
            {hd('cta').eyebrow && <span className="eyebrow eyebrow--light">{hd('cta').eyebrow}</span>}
            <h2 id="acta-title">{hd('cta').title}</h2>
            {hd('cta').text && <p>{hd('cta').text}</p>}
            <ul className="checks checks--light">
              {(trust.points || []).slice(0, 4).map((p) => <li key={p}><Icon name="check" />{p}</li>)}
            </ul>
          </div>
          <div className="form-card">
            <div className="form-card__head"><h3 className="h4">{hd('form').title}</h3>{hd('form').text && <p>{hd('form').text}</p>}</div>
            <EnquiryForm compact submitLabel="Request a call back" />
          </div>
        </div>
      </section>
    </>
  );
}
