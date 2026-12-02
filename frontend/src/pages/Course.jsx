import { useEffect, useState } from 'react';
import { useSite } from '../App.jsx';
import CourseCard from '../components/CourseCard.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import { Accordion, Crumbs, Faq, Html, formatDate } from '../components/Bits.jsx';
import { Rating, Testimonials, Trainers, TrustPoints } from '../components/Trust.jsx';
import { CertificatePreview, themeOf } from '../components/Visuals.jsx';

export default function Course({ data: c }) {
  const { site, openEnquiry } = useSite();
  const [openAll, setOpenAll] = useState(false);
  const [active, setActive] = useState('overview');

  const sections = [
    ['overview', 'Overview', true],
    ['syllabus', 'Syllabus', c.modules?.length],
    ['skills', 'Tools', c.skills?.length],
    ['projects', 'Projects', c.projects?.length],
    ['careers', 'Careers', c.careers?.length],
    ['batches', 'Batches', true],
    ['certification', 'Certification', !!c.certification],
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

  const cat = c.categories?.[0];
  const fee = c.fee ? new Intl.NumberFormat('en-IN', { style: 'currency', currency: site.currency || 'INR', maximumFractionDigits: 0 }).format(c.fee) : null;

  const trust = site.trust || {};
  const ct = site.contact || {};
  const next = c.batches?.find((b) => b.date);
  const topics = (c.modules || []).reduce((n, m) => n + (m.topics?.length || 0), 0);

  return (
    <>
      <header className={`course-hero ${themeOf(cat?.slug)}`}>
        <div className="container course-hero__grid">
          <div>
            <Crumbs items={[{ label: 'Home', path: '/' }, { label: 'Courses', path: '/courses/' }, ...(cat ? [{ label: cat.name, path: cat.path }] : []), { label: c.title }]} />
            {cat && <span className="course-hero__cat">{cat.name}</span>}
            <h1>{c.title}</h1>
            {c.tagline && <p className="course-hero__tagline">{c.tagline}</p>}
            <Rating trust={trust} />
            <ul className="course-hero__facts">
              {c.duration && <li><Icon name="clock" /><span><small>Duration</small>{c.duration}</span></li>}
              {c.hours && <li><Icon name="book" /><span><small>Learning hours</small>{c.hours}+ hrs</span></li>}
              {c.mode && <li><Icon name="laptop" /><span><small>Mode</small>{c.mode}</span></li>}
              {c.level && <li><Icon name="target" /><span><small>Level</small>{c.level}</span></li>}
            </ul>
            {c.highlights?.length > 0 && (
              <ul className="checks course-hero__highlights">
                {c.highlights.slice(0, 4).map((h) => <li key={h}><Icon name="check" />{h}</li>)}
              </ul>
            )}
            <div className="hero__actions">
              <button type="button" className="btn btn--accent btn--lg" onClick={() => openEnquiry(c.title)}>Enrol now <Icon name="arrow" /></button>
              <button type="button" className="btn btn--ghost-light btn--lg" onClick={() => openEnquiry(c.title)}><Icon name="download" /> Get the syllabus</button>
            </div>
          </div>
          <aside className="form-card" aria-labelledby="demo-title">
            <div className="form-card__head">
              {fee && <p className="price"><small>Course fee</small>{fee}</p>}
              <h2 id="demo-title" className="h4">Book a free demo class</h2>
              <p>Attend a live session before you decide. No payment needed.</p>
            </div>
            <EnquiryForm course={c.title} compact submitLabel="Book my free demo" />
          </aside>
        </div>
      </header>

      {trust.points?.length > 0 && (
        <div className={`trust-band ${themeOf(cat?.slug)}`}><div className="container"><TrustPoints points={trust.points} /></div></div>
      )}

      <nav className="subnav" aria-label="Course sections">
        <div className="container subnav__inner">
          {sections.map(([id, label]) => (
            <a key={id} href={`#${id}`} className={active === id ? 'is-active' : ''} onClick={(e) => { e.preventDefault(); document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' }); history.replaceState(null, '', `#${id}`); }}>
              {label}
            </a>
          ))}
        </div>
      </nav>

      <div className="container course-body">
        <div className="course-main">
          <section id="overview" className="course-sec">
            <h2>{c.title} overview</h2>
            <Html html={c.content} />
            {(c.audience?.length > 0 || c.prerequisites?.length > 0) && (
              <div className="grid grid--2 course-who">
                {c.audience?.length > 0 && (
                  <div className="panel">
                    <h3><Icon name="users" /> Who should join</h3>
                    <ul className="checks">{c.audience.map((a) => <li key={a}><Icon name="check" />{a}</li>)}</ul>
                  </div>
                )}
                {c.prerequisites?.length > 0 && (
                  <div className="panel">
                    <h3><Icon name="target" /> Prerequisites</h3>
                    <ul className="checks">{c.prerequisites.map((a) => <li key={a}><Icon name="check" />{a}</li>)}</ul>
                  </div>
                )}
              </div>
            )}
          </section>

          {c.modules?.length > 0 && (
            <section id="syllabus" className="course-sec">
              <div className="course-sec__head">
                <h2>{c.title} syllabus</h2>
                <button type="button" className="btn btn--outline btn--sm" onClick={() => setOpenAll((o) => !o)}>{openAll ? 'Collapse all' : 'Expand all'}</button>
              </div>
              <p className="muted">{c.modules.length} modules · {topics} topics</p>
              <Accordion
                key={c.id}
                className="modules"
                itemClass="module"
                items={c.modules}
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
            </section>
          )}

          {c.skills?.length > 0 && (
            <section id="skills" className="course-sec">
              <h2>Tools &amp; technologies you’ll master</h2>
              <ul className="tool-grid">{c.skills.map((s) => <li key={s}><Icon name="spark" />{s}</li>)}</ul>
            </section>
          )}

          {c.projects?.length > 0 && (
            <section id="projects" className="course-sec">
              <h2>Hands-on projects</h2>
              <div className="grid grid--2">
                {c.projects.map((p, i) => (
                  <article key={p.title} className="project">
                    <span className="project__num">Project {i + 1}</span>
                    <h3>{p.title}</h3>
                    <p>{p.description}</p>
                  </article>
                ))}
              </div>
            </section>
          )}

          {c.careers?.length > 0 && (
            <section id="careers" className="course-sec">
              <h2>Career opportunities after {c.title}</h2>
              <ul className="role-list">{c.careers.map((r) => <li key={r}><Icon name="briefcase" />{r}</li>)}</ul>
              {c.placement?.length > 0 && (
                <div className="panel panel--accent">
                  <h3>Placement support included</h3>
                  <ul className="checks">{c.placement.map((p) => <li key={p}><Icon name="check" />{p}</li>)}</ul>
                </div>
              )}
            </section>
          )}

          <section id="batches" className="course-sec">
            <h2>Upcoming batches</h2>
            {c.batches?.length ? (
              <div className="table-wrap">
                <table className="batch-table">
                  <thead><tr><th scope="col">Starts</th><th scope="col">Timing</th><th scope="col">Mode</th><th scope="col"><span className="sr-only">Action</span></th></tr></thead>
                  <tbody>
                    {c.batches.map((b, i) => (
                      <tr key={i}>
                        <td><Icon name="calendar" /> {b.date ? formatDate(b.date, { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) : 'To be announced'}</td>
                        <td>{b.timing}</td>
                        <td>{b.mode}</td>
                        <td><button type="button" className="btn btn--primary btn--sm" onClick={() => openEnquiry(c.title)}>Reserve seat</button></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              <p className="panel">New batches start every month. <button type="button" className="link-btn" onClick={() => openEnquiry(c.title)}>Ask for the next batch date</button>.</p>
            )}
          </section>

          {c.certification && (
            <section id="certification" className="course-sec">
              <div className="cert">
                <div>
                  <span className="cert__icon"><Icon name="award" size={30} /></span>
                  <h2>{c.title} certification</h2>
                  <p>{c.certification}</p>
                </div>
                <CertificatePreview course={c.title} brand={site.brand} />
              </div>
            </section>
          )}

          {c.trainers?.length > 0 && (
            <section className="course-sec"><Trainers items={c.trainers} title="Your trainers" id="course-trainers" /></section>
          )}

          {c.testimonials?.length > 0 && (
            <section className="course-sec" aria-labelledby="course-rev">
              <h2 id="course-rev">What our learners say</h2>
              <Testimonials items={c.testimonials.slice(0, 4)} />
            </section>
          )}

          {c.faqs?.length > 0 && (
            <section id="faqs" className="course-sec">
              <h2>{c.title} FAQs</h2>
              <Faq items={c.faqs} />
            </section>
          )}
        </div>

        <aside className="course-aside" aria-label="Course at a glance">
          <div className="glance">
            <h2 className="glance__title">Course at a glance</h2>
            <dl className="glance__list">
              {next && <div><dt><Icon name="calendar" />Next batch</dt><dd>{formatDate(next.date)}</dd></div>}
              {c.duration && <div><dt><Icon name="clock" />Duration</dt><dd>{c.duration}</dd></div>}
              {c.hours && <div><dt><Icon name="book" />Learning hours</dt><dd>{c.hours}+ hrs</dd></div>}
              {c.modules?.length > 0 && <div><dt><Icon name="layers" />Syllabus</dt><dd>{c.modules.length} modules · {topics} topics</dd></div>}
              {c.projects?.length > 0 && <div><dt><Icon name="rocket" />Projects</dt><dd>{c.projects.length} hands-on</dd></div>}
              {c.mode && <div><dt><Icon name="laptop" />Mode</dt><dd>{c.mode}</dd></div>}
              {c.certification && <div><dt><Icon name="award" />Certificate</dt><dd>On completion</dd></div>}
              <div><dt><Icon name="badge" />Fee</dt><dd>{fee || <button type="button" className="link-btn" onClick={() => openEnquiry(c.title)}>Ask for fee details</button>}</dd></div>
            </dl>
            <button type="button" className="btn btn--primary btn--block" onClick={() => openEnquiry(c.title)}>Enrol now</button>
            <button type="button" className="btn btn--outline btn--block" onClick={() => openEnquiry(c.title)}><Icon name="download" /> Download syllabus</button>
            {(ct.phone || ct.whatsapp || ct.email) && (
              <div className="glance__help">
                <p>Questions? Talk to us</p>
                {ct.phone && <a href={`tel:${ct.phone.replace(/[^\d+]/g, '')}`}><Icon name="phone" />{ct.phone}</a>}
                {ct.whatsapp && <a href={`https://wa.me/${ct.whatsapp}`} target="_blank" rel="noopener noreferrer"><Icon name="whatsapp" />WhatsApp us</a>}
                {ct.email && <a href={`mailto:${ct.email}`}><Icon name="mail" />{ct.email}</a>}
              </div>
            )}
          </div>
        </aside>
      </div>

      {c.related?.length > 0 && (
        <section className="section section--tint" aria-labelledby="rel-title">
          <div className="container">
            <div className="section-head"><span className="eyebrow">Keep exploring</span><h2 id="rel-title">Related courses</h2></div>
            <div className="grid grid--3">{c.related.map((r) => <CourseCard key={r.id} course={r} />)}</div>
          </div>
        </section>
      )}

      <div className="mobile-cta">
        <button type="button" className="btn btn--primary btn--block" onClick={() => openEnquiry(c.title)}>Enrol now — free demo</button>
      </div>
    </>
  );
}
