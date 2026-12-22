import { useEffect, useState } from 'react';
import { useSite } from '../App.jsx';
import CourseCard from '../components/CourseCard.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Accordion, Crumbs, Faq, Html, formatDate } from '../components/Bits.jsx';
import { Partners, Rating, Testimonials, Trainers } from '../components/Trust.jsx';
import { CertificatePreview, themeOf } from '../components/Visuals.jsx';

const FEATURE_ICONS = ['video', 'rocket', 'users', 'briefcase', 'book', 'award', 'shield', 'calendar'];
const SUPPORT_ICONS = ['user', 'users', 'laptop', 'target', 'briefcase', 'mail', 'award', 'calendar'];

function money(v, currency) {
  return new Intl.NumberFormat('en-IN', { style: 'currency', currency: currency || 'INR', maximumFractionDigits: 0 }).format(v);
}

function batchType(timing = '', type = '') {
  if (type) return type === 'weekend' ? 'Weekend' : 'Weekdays';
  if (/weekend|sat|sun/i.test(timing)) return 'Weekend';
  if (/fast/i.test(timing)) return 'Fast track';
  return 'Weekdays';
}

/** Shows the first `limit` children, with a Show more / Show less toggle. */
function useMore(items = [], limit) {
  const [all, setAll] = useState(false);
  const list = all ? items : items.slice(0, limit);
  const toggle = items.length > limit ? (
    <button type="button" className="more-btn" aria-expanded={all} onClick={() => setAll((a) => !a)}>
      {all ? 'Show less' : `Show all ${items.length}`} <Icon name="chevron" />
    </button>
  ) : null;
  return [list, toggle];
}

function initials(s) {
  return s.replace(/[^A-Za-z0-9 ]/g, ' ').split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase();
}

export default function Course({ data: c }) {
  const { site, openEnquiry } = useSite();
  const fee = c.fee ? money(c.fee, site.currency) : null;
  const feeWas = c.fee && c.feeOriginal > c.fee ? money(c.feeOriginal, site.currency) : null;
  // Shared headings from Courses → Course page template ({course} already filled in).
  const hd = (k) => (c.heads || {})[k] || {};
  const [openAll, setOpenAll] = useState(false);
  const [active, setActive] = useState('overview');
  const trust = site.trust || {};
  const ct = site.contact || {};
  const cat = c.categories?.[0];
  const theme = themeOf(cat?.slug);
  const topics = (c.modules || []).reduce((n, m) => n + (m.topics?.length || 0), 0);
  const enquire = () => openEnquiry(c.title);

  const [modules, modulesMore] = useMore(c.modules, 6);
  const [audience, audienceMore] = useMore(c.audience, 8);
  const [careers, careersMore] = useMore(c.careers, 8);

  const sections = [
    ['overview', 'Overview', true],
    ['tools', 'Tools', c.skills?.length],
    ['batches', 'Batches', true],
    ['who', 'Who can join', c.audience?.length || c.careers?.length],
    ['features', 'Features', c.included?.length],
    ['syllabus', 'Syllabus', c.modules?.length],
    ['projects', 'Projects', c.projects?.length],
    ['careers', 'Careers', c.placement?.length || c.salaries?.length],
    ['certification', 'Certification', !!c.certification],
    ['reviews', 'Reviews', c.testimonials?.length],
    ['faqs', 'FAQs', c.faqs?.length],
  ].filter((s) => s[2]);

  useEffect(() => {
    const els = sections.map(([id]) => document.getElementById(id)).filter(Boolean);
    const io = new IntersectionObserver(
      (entries) => entries.forEach((e) => e.isIntersecting && setActive(e.target.id)),
      { rootMargin: '-140px 0px -60% 0px' }
    );
    els.forEach((el) => io.observe(el));
    return () => io.disconnect();
  }, [c.id]); // eslint-disable-line react-hooks/exhaustive-deps

  const jump = (e, id) => {
    e.preventDefault();
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
    history.replaceState(null, '', `#${id}`);
  };

  return (
    <>
      {/* 1. HERO + PRICING CARD */}
      <header className={`course-hero ${theme}`}>
        <div className="container course-hero__grid">
          <div>
            <Crumbs items={[{ label: 'Home', path: '/' }, { label: 'Courses', path: '/courses/' }, ...(cat ? [{ label: cat.name, path: cat.path }] : []), { label: c.title }]} />
            {cat && <span className="course-hero__cat">{cat.name}</span>}
            <h1>{c.title}</h1>
            {c.tagline && <p className="course-hero__tagline">{c.tagline}</p>}
            {(trust.rating || c.enrolled) && (
              <div className="proof-row">
                <Rating trust={trust} />
                {c.enrolled && <span className="proof-row__chip"><Icon name="users" /> {c.enrolled} learners enrolled</span>}
              </div>
            )}
            {c.highlights?.length > 0 && (
              <ul className="checks course-hero__highlights">
                {c.highlights.slice(0, 4).map((h) => <li key={h}><Icon name="check" />{h}</li>)}
              </ul>
            )}
            <ul className="course-hero__facts">
              {c.duration && <li><Icon name="clock" /><span><small>Duration</small>{c.duration}</span></li>}
              {c.mode && <li><Icon name="laptop" /><span><small>Format</small>{c.mode}</span></li>}
              {c.hours && <li><Icon name="book" /><span><small>Learning hours</small>{c.hours}+ hrs</span></li>}
              {c.lms ? <li><Icon name="layers" /><span><small>Learning portal</small>{c.lms}</span></li>
                : c.level && <li><Icon name="target" /><span><small>Level</small>{c.level}</span></li>}
            </ul>
            <div className="hero__actions">
              <button type="button" className="btn btn--accent btn--lg" onClick={enquire}>Enrol now <Icon name="arrow" /></button>
              <button type="button" className="btn btn--ghost-light btn--lg" onClick={enquire}><Icon name="download" /> Download syllabus</button>
            </div>
          </div>

          <aside className="price-card" aria-label="Book a free demo">
            <div className="price-card__form">
              <h2 className="h4">{hd('demo').title}</h2>
              {hd('demo').text && <p>{hd('demo').text}</p>}
              <EnquiryForm course={c.title} compact submitLabel={hd('demo').eyebrow || 'Book my free demo'} />
            </div>
          </aside>
        </div>
      </header>

      {/* 2. STICKY IN-PAGE NAV */}
      <nav className="subnav" aria-label="Course sections">
        <div className="container subnav__wrap">
          <div className="subnav__inner">
            {sections.map(([id, label]) => (
              <a key={id} href={`#${id}`} className={active === id ? 'is-active' : ''} onClick={(e) => jump(e, id)}>{label}</a>
            ))}
          </div>
          <button type="button" className="btn btn--primary btn--sm subnav__cta" onClick={enquire}>Enrol now</button>
        </div>
      </nav>

      <Partners items={c.partners} />

      {/* 3. OVERVIEW + WHAT YOU'LL LEARN */}
      <section id="overview" className="csec">
        <div className="container">
          <div className="overview">
            <div>
              {hd('overview').eyebrow && <span className="eyebrow">{hd('overview').eyebrow}</span>}
              <h2>{hd('overview').title}</h2>
              {hd('overview').text && <p className="lead">{hd('overview').text}</p>}
              <Html html={c.content} />
            </div>
            {c.prerequisites?.length > 0 && (
              <aside className="panel overview__side">
                <h3><Icon name="target" /> Prerequisites</h3>
                <ul className="checks">{c.prerequisites.map((a) => <li key={a}><Icon name="check" />{a}</li>)}</ul>
                <button type="button" className="btn btn--outline btn--block" onClick={enquire}>Not sure? Talk to an advisor</button>
              </aside>
            )}
          </div>
          {c.learn?.length > 0 && (
            <>
              <h3 className="csec__sub">What you’ll learn</h3>
              <div className="learn-grid">
                {c.learn.map((l, i) => (
                  <article key={l.title} className="learn-card">
                    <span className="learn-card__num">{String(i + 1).padStart(2, '0')}</span>
                    <h4>{l.title}</h4>
                    <p>{l.description}</p>
                  </article>
                ))}
              </div>
            </>
          )}
        </div>
      </section>

      {/* 4. TOOLS */}
      {c.skills?.length > 0 && (
        <section id="tools" className="csec csec--tint">
          <div className="container">
            <div className="csec__head">
              <div>{hd('tools').eyebrow && <span className="eyebrow">{hd('tools').eyebrow}</span>}<h2>{hd('tools').title}</h2>{hd('tools').text && <p>{hd('tools').text}</p>}</div>
            </div>
            <ul className="tool-tiles">
              {c.skills.map((s, i) => (
                <li key={s}><span className={`tool-tiles__logo tl-${i % 6}`}>{initials(s)}</span>{s}</li>
              ))}
            </ul>
          </div>
        </section>
      )}

      {/* 5. BATCHES */}
      <section id="batches" className="csec">
        <div className="container">
          <div className="csec__head">
            <div>{hd('batches').eyebrow && <span className="eyebrow">{hd('batches').eyebrow}</span>}<h2>{hd('batches').title}</h2>{hd('batches').text && <p>{hd('batches').text}</p>}</div>
          </div>
          {c.batches?.length ? (
            <div className="batch-cards">
              {c.batches.map((b, i) => (
                <article key={i} className="batch-card">
                  <span className={`batch-card__type batch-card__type--${batchType(b.timing, b.type).replace(/\s/g, '').toLowerCase()}`}>{batchType(b.timing, b.type)}</span>
                  <p className="batch-card__date">
                    {b.date ? <><strong>{formatDate(b.date, { day: 'numeric' })}</strong><span>{formatDate(b.date, { month: 'short', year: 'numeric' })}<small>{formatDate(b.date, { weekday: 'long' })}</small></span></> : <strong className="batch-card__tba">Date to be announced</strong>}
                  </p>
                  <ul>
                    {b.timing && <li><Icon name="clock" />{b.timing.split('·').pop().trim()}</li>}
                    {b.mode && <li><Icon name="laptop" />{b.mode}</li>}
                  </ul>
                  {fee && <p className="batch-card__fee">{fee}{feeWas && <s>{feeWas}</s>}</p>}
                  <button type="button" className="btn btn--primary btn--block" onClick={enquire}>Enrol now</button>
                </article>
              ))}
            </div>
          ) : (
            <p className="panel">New batches start every month.</p>
          )}
          <div className="batch-links">
            <span><Icon name="calendar" /> Can’t find a suitable time?</span>
            <button type="button" className="btn btn--outline btn--sm" onClick={enquire}>Request a custom time</button>
            <button type="button" className="btn btn--outline btn--sm" onClick={enquire}>Book a free demo</button>
          </div>
        </div>
      </section>

      {/* 6. WHO CAN JOIN + JOB ROLES */}
      {(c.audience?.length > 0 || c.careers?.length > 0) && (
        <section id="who" className="csec csec--tint">
          <div className="container two-col">
            {c.audience?.length > 0 && (
              <div>
                {hd('audience').eyebrow && <span className="eyebrow">{hd('audience').eyebrow}</span>}
                <h2>{hd('audience').title}</h2>
                {hd('audience').text && <p>{hd('audience').text}</p>}
                <ul className="tiles">{audience.map((a) => <li key={a}><Icon name="user" />{a}</li>)}</ul>
                {audienceMore}
              </div>
            )}
            {c.careers?.length > 0 && (
              <div>
                {hd('roles').eyebrow && <span className="eyebrow">{hd('roles').eyebrow}</span>}
                <h2>{hd('roles').title}</h2>
                {hd('roles').text && <p>{hd('roles').text}</p>}
                <ul className="tiles tiles--roles">{careers.map((r) => <li key={r}><Icon name="briefcase" />{r}</li>)}</ul>
                {careersMore}
              </div>
            )}
          </div>
        </section>
      )}

      {/* 7. WHAT'S INCLUDED */}
      {c.included?.length > 0 && (
        <section id="features" className="csec section--dark">
          <div className="container">
            <div className="csec__head csec__head--center">
              <div>{hd('included').eyebrow && <span className="eyebrow">{hd('included').eyebrow}</span>}<h2>{hd('included').title}</h2>{hd('included').text && <p>{hd('included').text}</p>}</div>
            </div>
            <div className="features features--incl">
              {c.included.map((f, i) => (
                <article key={f.title} className="feature">
                  <span className="feature__icon"><Icon name={FEATURE_ICONS[i % FEATURE_ICONS.length]} size={22} /></span>
                  <h3>{f.title}</h3>
                  <ul className="mini-list">{(f.points || []).map((p) => <li key={p}>{p}</li>)}</ul>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* 8. SYLLABUS */}
      {c.modules?.length > 0 && (
        <section id="syllabus" className="csec">
          <div className="container syllabus">
            <div className="syllabus__main">
              <div className="csec__head">
                <div>
                  {hd('syllabus').eyebrow && <span className="eyebrow">{hd('syllabus').eyebrow}</span>}
                  <h2>{hd('syllabus').title}</h2>
                  {hd('syllabus').text && <p>{hd('syllabus').text}</p>}
                  <p className="muted">{c.modules.length} modules · {topics} topics</p>
                </div>
                <button type="button" className="btn btn--outline btn--sm" onClick={() => setOpenAll((o) => !o)}>{openAll ? 'Collapse all' : 'Expand all'}</button>
              </div>
              <Accordion
                key={`${c.id}-${modules.length}`}
                className="modules"
                itemClass="module"
                items={modules}
                allOpen={openAll}
                onToggle={setOpenAll}
                head={(m, i) => (
                  <>
                    <span className="module__num">{String(i + 1).padStart(2, '0')}</span>
                    <span className="module__title">{m.title}</span>
                    <span className="module__count">{m.topics?.length || 0} topics</span>
                  </>
                )}
                body={(m) => <ul>{(m.topics || []).map((t) => <li key={t}>{t}</li>)}</ul>}
              />
              {modulesMore}
            </div>
            <aside className="syllabus__side">
              <div className="side-cta">
                <span className="side-cta__icon"><Icon name="download" size={26} /></span>
                <h3>Get the detailed syllabus</h3>
                <p>Module-wise topics, project briefs and the batch calendar, sent to your inbox.</p>
                <button type="button" className="btn btn--accent btn--block" onClick={enquire}>Download syllabus</button>
                <button type="button" className="btn btn--ghost-light btn--block" onClick={enquire}>Talk to an advisor</button>
              </div>
            </aside>
          </div>
        </section>
      )}

      {/* 9. PROJECTS */}
      {c.projects?.length > 0 && (
        <section id="projects" className="csec csec--tint">
          <div className="container">
            <div className="csec__head"><div>{hd('projects').eyebrow && <span className="eyebrow">{hd('projects').eyebrow}</span>}<h2>{hd('projects').title}</h2>{hd('projects').text && <p>{hd('projects').text}</p>}</div></div>
            <div className="grid grid--3">
              {c.projects.map((p, i) => (
                <article key={p.title} className={`project-card ${themeOf(String(i))}`}>
                  <span className="project-card__band"><Icon name="rocket" /> Project {i + 1}</span>
                  <h3>{p.title}</h3>
                  <p>{p.description}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* 10. CAREER SUPPORT + SALARIES */}
      {(c.placement?.length > 0 || c.salaries?.length > 0) && (
        <section id="careers" className="csec">
          <div className="container two-col">
            {c.placement?.length > 0 && (
              <div>
                {hd('placement').eyebrow && <span className="eyebrow">{hd('placement').eyebrow}</span>}
                <h2>{hd('placement').title}</h2>
                {hd('placement').text && <p>{hd('placement').text}</p>}
                <ul className="support-grid">
                  {c.placement.map((p, i) => (
                    <li key={p}><span className={`support-grid__icon si-${i % 6}`}><Icon name={SUPPORT_ICONS[i % SUPPORT_ICONS.length]} /></span>{p}</li>
                  ))}
                </ul>
              </div>
            )}
            {c.salaries?.length > 0 && (
              <div>
                {hd('salary').eyebrow && <span className="eyebrow">{hd('salary').eyebrow}</span>}
                <h2>{hd('salary').title}</h2>
                {hd('salary').text && <p>{hd('salary').text}</p>}
                <div className="table-wrap">
                  <table className="salary-table">
                    <thead><tr><th scope="col">Job role</th><th scope="col">Typical salary</th></tr></thead>
                    <tbody>{c.salaries.map((s) => <tr key={s.role}><td>{s.role}</td><td>{s.salary}</td></tr>)}</tbody>
                  </table>
                </div>
                <p className="fine">Indicative ranges in India; actual offers depend on your skills, experience, location and employer.</p>
                <button type="button" className="btn btn--primary" onClick={enquire}>Talk to a placement advisor</button>
              </div>
            )}
          </div>
        </section>
      )}

      {/* 11. CERTIFICATION */}
      {c.certification && (
        <section id="certification" className="csec section--glow">
          <div className="container cert-wrap">
            <CertificatePreview course={c.title} brand={site.brand} />
            <div>
              {hd('cert').eyebrow && <span className="eyebrow">{hd('cert').eyebrow}</span>}
              <h2>{hd('cert').title}</h2>
              {hd('cert').text && <p className="lead">{hd('cert').text}</p>}
              <p>{c.certification}</p>
              {c.certTypes?.length > 0 && (
                <div className="cert-types">
                  {c.certTypes.map((t) => (
                    <div key={t.title} className="cert-type">
                      <span className="cert-type__icon"><Icon name="award" /></span>
                      <div><strong>{t.title}</strong><p>{t.text}</p></div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        </section>
      )}

      {c.trainers?.length > 0 && (
        <section className="csec"><div className="container"><Trainers items={c.trainers} title="Meet your trainers" id="course-trainers" /></div></section>
      )}

      {/* 12. COMPARISON (only when filled in Site Settings) */}
      {c.comparison?.length > 0 && (
        <section className="csec csec--tint">
          <div className="container">
            <div className="csec__head"><div>{hd('compare').eyebrow && <span className="eyebrow">{hd('compare').eyebrow}</span>}<h2>{hd('compare').title}</h2>{hd('compare').text && <p>{hd('compare').text}</p>}</div></div>
            <div className="table-wrap">
              <table className="compare-table">
                <thead><tr><th scope="col">Feature</th><th scope="col">{site.brand}</th><th scope="col">Typical institutes</th></tr></thead>
                <tbody>{c.comparison.map((r) => <tr key={r[0]}><th scope="row">{r[0]}</th><td>{r[1]}</td><td>{r[2]}</td></tr>)}</tbody>
              </table>
            </div>
          </div>
        </section>
      )}

      {/* 13. REVIEWS */}
      {c.testimonials?.length > 0 && (
        <section id="reviews" className="csec">
          <div className="container">
            <div className="csec__head"><div>{hd('reviews').eyebrow && <span className="eyebrow">{hd('reviews').eyebrow}</span>}<h2>{hd('reviews').title}</h2>{hd('reviews').text && <p>{hd('reviews').text}</p>}</div><Rating trust={trust} /></div>
            <Testimonials items={c.testimonials.slice(0, 6)} />
          </div>
        </section>
      )}

      {/* 14. FAQ */}
      {c.faqs?.length > 0 && (
        <section id="faqs" className="csec csec--tint">
          <div className="container faq-split">
            <div>
              {hd('faq').eyebrow && <span className="eyebrow">{hd('faq').eyebrow}</span>}
              <h2>{hd('faq').title}</h2>
              {hd('faq').text && <p className="lead">{hd('faq').text}</p>}
              <ul className="contact-mini">
                {ct.phone && <li><Icon name="phone" /><a href={`tel:${ct.phone.replace(/[^\d+]/g, '')}`}>{ct.phone}</a></li>}
                {ct.whatsapp && <li><Icon name="whatsapp" /><a href={`https://wa.me/${ct.whatsapp}`} target="_blank" rel="noopener noreferrer">WhatsApp us</a></li>}
                {ct.email && <li><Icon name="mail" /><a href={`mailto:${ct.email}`}>{ct.email}</a></li>}
              </ul>
              <button type="button" className="btn btn--primary" onClick={enquire}>Ask a question</button>
            </div>
            <Faq items={c.faqs} />
          </div>
        </section>
      )}

      {/* 15. RELATED */}
      {c.related?.length > 0 && (
        <section className="csec" aria-labelledby="rel-title">
          <div className="container">
            <div className="csec__head"><div>{hd('related').eyebrow && <span className="eyebrow">{hd('related').eyebrow}</span>}<h2 id="rel-title">{hd('related').title}</h2>{hd('related').text && <p>{hd('related').text}</p>}</div></div>
            <div className="grid grid--3">{c.related.map((r) => <CourseCard key={r.id} course={r} />)}</div>
          </div>
        </section>
      )}

      {/* 16. CLOSING CTA */}
      <section className="cta-form" aria-labelledby="ccta-title">
        <div className="container cta-form__inner">
          <div>
            {hd('cta').eyebrow && <span className="eyebrow eyebrow--light">{hd('cta').eyebrow}</span>}
            <h2 id="ccta-title">{hd('cta').title}</h2>
            {hd('cta').text && <p>{hd('cta').text}</p>}
            <ul className="checks checks--light">
              {(trust.points || []).slice(0, 4).map((p) => <li key={p}><Icon name="check" />{p}</li>)}
            </ul>
          </div>
          <div className="form-card">
            <div className="form-card__head"><h3 className="h4">{hd('form').title}</h3>{hd('form').text && <p>{hd('form').text}</p>}</div>
            <EnquiryForm course={c.title} compact submitLabel={hd('form').eyebrow || 'Book my free demo'} />
          </div>
        </div>
      </section>

      <div className="mobile-cta">
        <button type="button" className="btn btn--primary btn--block" onClick={enquire}>Enrol now — free demo</button>
      </div>
    </>
  );
}
