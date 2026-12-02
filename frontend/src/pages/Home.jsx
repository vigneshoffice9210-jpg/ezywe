import { useState } from 'react';
import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import CourseCard from '../components/CourseCard.jsx';
import CourseFinder from '../components/CourseFinder.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Faq, Highlight, Html, SectionHead, formatDate } from '../components/Bits.jsx';
import { Partners, Rating, Testimonials, Trainers, TrustPoints } from '../components/Trust.jsx';
import { HeroVisual } from '../components/Visuals.jsx';

const WHY_ICONS = ['laptop', 'users', 'bot', 'briefcase', 'calendar', 'award'];

export default function Home({ data }) {
  const { site, openEnquiry } = useSite();
  const {
    hero = {}, stats = [], why = [], journey = [], faqs = [], featured = [], all = [], batches = [], posts = [],
    trainers = [], testimonials = [], partners = [],
  } = data;
  const trust = site.trust || {};
  const [tab, setTab] = useState('all');
  const shown = tab === 'all'
    ? [...featured, ...all.filter((c) => !featured.some((f) => f.id === c.id))].slice(0, 6)
    : all.filter((c) => c.categories?.some((k) => k.slug === tab));
  const nextBatch = batches[0]?.date;
  const ct = site.contact || {};

  return (
    <>
      {/* HERO */}
      <section className="hero" aria-labelledby="hero-title">
        <div className="container hero__grid">
          <div className="hero__copy">
            <p className="hero__badge">
              <span className="hero__dot" aria-hidden="true" />
              {nextBatch ? <>Next batch starts <strong>{formatDate(nextBatch, { day: 'numeric', month: 'long' })}</strong></> : (hero.badge || 'Admissions open')}
            </p>
            <h1 id="hero-title" className="hero__title"><Highlight text={hero.title} /></h1>
            <p className="hero__lead">{hero.text}</p>
            <div className="hero__actions">
              <button type="button" className="btn btn--accent btn--lg" onClick={() => openEnquiry('')}>Book a free demo <Icon name="arrow" /></button>
              <Link to="/courses/" className="btn btn--ghost-light btn--lg">Explore courses</Link>
            </div>
            <Rating trust={trust} className="hero__rating" />
            <TrustPoints points={trust.points} variant="grid" />
          </div>
          <HeroVisual image={hero.image} course={featured[0]} nextBatch={nextBatch} />
        </div>
      </section>

      {/* STATS */}
      {stats.length > 0 && (
        <section className="stats-band" aria-label="EzyWe at a glance">
          <div className="container">
            <dl className="stats">
              {stats.map(([v, l]) => (
                <div key={l} className="stat"><dt>{l}</dt><dd>{v}</dd></div>
              ))}
            </dl>
          </div>
        </section>
      )}

      <Partners items={partners} />

      {/* COURSES */}
      <section className="section" aria-labelledby="pop-title">
        <div className="container">
          <div className="section-head section-head--row">
            <div>
              <span className="eyebrow">Popular courses</span>
              <h2 id="pop-title">Job-ready courses with a clear syllabus</h2>
              <p>Every course lists its modules, projects, tools and batch dates up front, so you know exactly what you are signing up for.</p>
            </div>
            <Link to="/courses/" className="btn btn--outline">View all courses <Icon name="arrow" /></Link>
          </div>
          {site.categories?.length > 1 && (
            <div className="tabs" role="group" aria-label="Filter courses by category">
              <button type="button" className={tab === 'all' ? 'is-active' : ''} aria-pressed={tab === 'all'} onClick={() => setTab('all')}>Popular</button>
              {site.categories.map((c) => (
                <button key={c.slug} type="button" className={tab === c.slug ? 'is-active' : ''} aria-pressed={tab === c.slug} onClick={() => setTab(c.slug)}>
                  {c.name}
                </button>
              ))}
            </div>
          )}
          <div className="grid grid--3">
            {shown.map((c) => <CourseCard key={c.id} course={c} />)}
          </div>
        </div>
      </section>

      {/* WHY */}
      {why.length > 0 && (
        <section className="section section--dark" aria-labelledby="why-title">
          <div className="container">
            <SectionHead eyebrow="Why EzyWe" title="Training that is built around getting you hired" id="why-title" text="Small batches, practical projects and honest guidance — from your first class to your first interview." />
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

      {/* JOURNEY */}
      {journey.length > 0 && (
        <section className="section" aria-labelledby="journey-title">
          <div className="container">
            <SectionHead eyebrow="How it works" title="Your path from first class to first job" id="journey-title" />
            <ol className="journey">
              {journey.map(([t, d], i) => (
                <li key={t}>
                  <span className="journey__num">{i + 1}</span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                </li>
              ))}
            </ol>
          </div>
        </section>
      )}

      {/* FINDER */}
      <section className="section section--glow" aria-labelledby="finder-title">
        <div className="container split">
          <div>
            <span className="eyebrow">Course finder</span>
            <h2 id="finder-title">Not sure which course is right for you?</h2>
            <p className="lead">Answer two quick questions and we will suggest where to start. Prefer to talk it through? Our counsellors will map a path for you — free.</p>
            <ul className="checks">
              <li><Icon name="check" />Advice based on your background and goals</li>
              <li><Icon name="check" />Honest answers about fees, duration and outcomes</li>
              <li><Icon name="check" />No pressure to enrol</li>
            </ul>
            <div className="split__actions">
              <button type="button" className="btn btn--primary" onClick={() => openEnquiry('')}>Request a call back</button>
              {ct.whatsapp && <a className="btn btn--outline" href={`https://wa.me/${ct.whatsapp}`} target="_blank" rel="noopener noreferrer"><Icon name="whatsapp" /> Chat on WhatsApp</a>}
            </div>
          </div>
          <CourseFinder courses={all} />
        </div>
      </section>

      {/* TRAINERS */}
      {trainers.length > 0 && (
        <section className="section" aria-label="Trainers">
          <div className="container"><Trainers items={trainers} /></div>
        </section>
      )}

      {/* TESTIMONIALS */}
      {testimonials.length > 0 && (
        <section className="section" aria-labelledby="rev-title">
          <div className="container">
            <SectionHead eyebrow="Student reviews" title="What our learners say" id="rev-title" />
            <Testimonials items={testimonials} />
          </div>
        </section>
      )}

      {/* UPCOMING BATCHES */}
      {batches.length > 0 && (
        <section className="section" aria-labelledby="batch-title">
          <div className="container">
            <div className="section-head section-head--row">
              <div>
                <span className="eyebrow">Upcoming batches</span>
                <h2 id="batch-title">Reserve your seat in the next batch</h2>
              </div>
              <Link to="/courses/" className="link-arrow">All courses <Icon name="arrow" /></Link>
            </div>
            <div className="table-wrap">
              <table className="batch-table">
                <thead><tr><th scope="col">Course</th><th scope="col">Starts</th><th scope="col">Timing</th><th scope="col">Mode</th><th scope="col"><span className="sr-only">Action</span></th></tr></thead>
                <tbody>
                  {batches.map((b, i) => (
                    <tr key={i}>
                      <td><Link to={b.path}>{b.course}</Link></td>
                      <td><Icon name="calendar" /> {formatDate(b.date, { weekday: 'short', day: 'numeric', month: 'short' })}</td>
                      <td>{b.timing}</td>
                      <td>{b.mode}</td>
                      <td><button type="button" className="btn btn--outline btn--sm" onClick={() => openEnquiry(b.course)}>Enquire</button></td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </section>
      )}

      {data.content && (
        <section className="section"><div className="container container--narrow"><Html html={data.content} /></div></section>
      )}

      {/* FAQ */}
      {faqs.length > 0 && (
        <section className="section section--tint" aria-labelledby="faq-title">
          <div className="container faq-split">
            <div>
              <span className="eyebrow">FAQ</span>
              <h2 id="faq-title">Questions students ask us</h2>
              <p className="lead">Can’t find your answer? Speak to a counsellor — we reply to every enquiry.</p>
              <ul className="contact-mini">
                {ct.phone && <li><Icon name="phone" /><a href={`tel:${ct.phone.replace(/[^\d+]/g, '')}`}>{ct.phone}</a></li>}
                {ct.email && <li><Icon name="mail" /><a href={`mailto:${ct.email}`}>{ct.email}</a></li>}
                {ct.hours && <li><Icon name="clock" /><span>{ct.hours}</span></li>}
              </ul>
            </div>
            <Faq items={faqs} />
          </div>
        </section>
      )}

      {/* BLOG */}
      {posts.length > 0 && (
        <section className="section" aria-labelledby="blog-title">
          <div className="container">
            <div className="section-head section-head--row">
              <div><span className="eyebrow">Career guides</span><h2 id="blog-title">From our blog</h2></div>
              <Link to="/blog/" className="link-arrow">All articles <Icon name="arrow" /></Link>
            </div>
            <div className="grid grid--3">
              {posts.map((p) => (
                <article key={p.id} className="post-card">
                  <span className="chip chip--soft">{p.category}</span>
                  <h3><Link to={p.path}>{p.title}</Link></h3>
                  <p>{p.excerpt}</p>
                  <span className="post-card__meta">{formatDate(p.date)} · {p.minutes} min read</span>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* CTA */}
      <section className="cta-form" aria-labelledby="cta-title">
        <div className="container cta-form__inner">
          <div>
            <span className="eyebrow eyebrow--light">Free career counselling</span>
            <h2 id="cta-title">Start with a free demo class</h2>
            <p>See how we teach, meet your trainer and get the full syllabus, fees and batch dates — before you pay anything.</p>
            <ul className="checks checks--light">
              <li><Icon name="check" />Personalised course recommendation</li>
              <li><Icon name="check" />Weekday, weekend and fast-track batches</li>
              <li><Icon name="check" />No payment needed for the demo</li>
            </ul>
            {ct.phone && <a className="cta-form__phone" href={`tel:${ct.phone.replace(/[^\d+]/g, '')}`}><Icon name="phone" /> {ct.phone}</a>}
          </div>
          <div className="form-card">
            <div className="form-card__head">
              <h3 className="h4">Book your free demo</h3>
              <p>We’ll call you to fix a time that suits you.</p>
            </div>
            <EnquiryForm compact submitLabel="Book my free demo" />
          </div>
        </div>
      </section>
    </>
  );
}
