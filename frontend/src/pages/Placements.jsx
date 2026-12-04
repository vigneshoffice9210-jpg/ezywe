import { useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { useSite } from '../App.jsx';
import Icon from '../components/Icon.jsx';
import { Crumbs, formatDate } from '../components/Bits.jsx';

const PAGE = 12;
const initials = (name = '') => name.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase();
const hue = (s = '') => { let h = 0; for (const ch of s) h = (h * 31 + ch.charCodeAt(0)) >>> 0; return h % 5; };

function StudentCard({ s }) {
  return (
    <article className={`stu stu--${hue(s.name)}${s.pinned ? ' stu--pinned' : ''}`}>
      <div className="stu__top">
        {s.photo
          ? <img className="stu__photo" src={s.photo} alt="" width="72" height="72" loading="lazy" />
          : <span className="stu__photo stu__photo--init" aria-hidden="true">{initials(s.name)}</span>}
        <div className="stu__who">
          <h3>{s.name}</h3>
          {(s.role || s.company) && <p className="stu__role">{s.role}{s.role && s.company ? ' at ' : ''}{s.company && <strong>{s.company}</strong>}</p>}
        </div>
        {s.package && <span className="stu__pkg" title="Package">{s.package}</span>}
      </div>
      {s.quote && <blockquote className="stu__quote"><Icon name="quote" size={16} />{s.quote}</blockquote>}
      <ul className="stu__meta">
        {s.course && <li><Icon name="book" />{s.course.path ? <Link to={s.course.path}>{s.course.title}</Link> : s.course.title}</li>}
        {s.background && <li><Icon name="user" />{s.background}</li>}
        {s.batch && <li><Icon name="calendar" />Batch: {s.batch}</li>}
        {s.location && <li><Icon name="pin" />{s.location}</li>}
      </ul>
      <div className="stu__foot">
        {s.date ? <small>Placed {formatDate(s.date, { month: 'short', year: 'numeric' })}</small> : <span />}
        {s.linkedin && <a href={s.linkedin} target="_blank" rel="noopener noreferrer nofollow" aria-label={`${s.name} on LinkedIn`}><Icon name="linkedin" /></a>}
      </div>
    </article>
  );
}

export default function Placements({ data }) {
  const hd = (k) => (data.heads || {})[k] || {};
  const { site, openEnquiry } = useSite();
  const { title, excerpt, students = [], summary = {}, backgrounds = [] } = data;
  const [params, setParams] = useSearchParams();
  const [q, setQ] = useState(params.get('q') || '');
  const [course, setCourse] = useState('');
  const [company, setCompany] = useState('');
  const [bg, setBg] = useState('');
  const [shown, setShown] = useState(PAGE);
  const urlQ = params.get('q') || '';
  useEffect(() => { setQ(urlQ); setShown(PAGE); }, [urlQ]);

  const courses = useMemo(() => {
    const m = new Map();
    students.forEach((s) => s.course && m.set(String(s.course.id), s.course.title));
    return [...m.entries()].sort((a, b) => a[1].localeCompare(b[1]));
  }, [students]);
  const companies = useMemo(() => [...new Set(students.map((s) => s.company).filter(Boolean))].sort(), [students]);
  const usedBgs = useMemo(() => backgrounds.filter((b) => students.some((s) => s.background === b)), [backgrounds, students]);

  const list = useMemo(() => {
    const t = q.trim().toLowerCase();
    return students.filter((s) => {
      if (course && String(s.course?.id) !== course) return false;
      if (company && s.company !== company) return false;
      if (bg && s.background !== bg) return false;
      if (!t) return true;
      return [s.name, s.company, s.role, s.course?.title, s.location, s.batch].filter(Boolean).join(' ').toLowerCase().includes(t);
    });
  }, [students, q, course, company, bg]);

  const filtered = q || course || company || bg;
  const reset = () => { setQ(''); setCourse(''); setCompany(''); setBg(''); setShown(PAGE); setParams({}, { replace: true }); };
  const onQ = (v) => { setQ(v); setShown(PAGE); setParams(v ? { q: v } : {}, { replace: true }); };

  return (
    <>
      <header className="page-hero place-hero">
        <div className="container">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
          {hd('hero').eyebrow && <span className="eyebrow eyebrow--light">{hd('hero').eyebrow}</span>}
          <h1>{title}</h1>
          {excerpt && <p className="page-hero__lead">{excerpt}</p>}
          {summary.total > 0 && (
            <dl className="place-sum">
              <div><dd>{summary.total}</dd><dt>{summary.total === 1 ? 'Learner placed' : 'Learners placed'}</dt></div>
              {summary.companies > 0 && <div><dd>{summary.companies}</dd><dt>{summary.companies === 1 ? 'Hiring company' : 'Hiring companies'}</dt></div>}
              {summary.courses > 0 && <div><dd>{summary.courses}</dd><dt>{summary.courses === 1 ? 'Course' : 'Courses'}</dt></div>}
            </dl>
          )}
        </div>
      </header>

      <section className="section place" aria-label="Placed students">
        <div className="container">
          {students.length === 0 ? (
            <div className="place-empty">
              <span className="place-empty__icon"><Icon name="award" size={32} /></span>
              <h2>{hd('empty').title}</h2>
              {hd('empty').text && <p>{hd('empty').text}</p>}
              <div className="hero__actions">
                <Link to="/courses/" className="btn btn--primary">Explore courses <Icon name="arrow" /></Link>
                <button type="button" className="btn btn--outline" onClick={() => openEnquiry('')}>Talk to a counsellor</button>
              </div>
            </div>
          ) : (
            <>
              <div className="place-filters" role="search">
                <div className="place-filters__q">
                  <Icon name="search" />
                  <label htmlFor="pf-q" className="sr-only">Search placed students</label>
                  <input id="pf-q" type="search" placeholder="Search by name, company, role or course" value={q} onChange={(e) => onQ(e.target.value)} />
                </div>
                {courses.length > 1 && (
                  <label className="place-filters__sel"><span className="sr-only">Course</span>
                    <select value={course} onChange={(e) => { setCourse(e.target.value); setShown(PAGE); }}>
                      <option value="">All courses</option>
                      {courses.map(([id, t]) => <option key={id} value={id}>{t}</option>)}
                    </select>
                  </label>
                )}
                {companies.length > 1 && (
                  <label className="place-filters__sel"><span className="sr-only">Company</span>
                    <select value={company} onChange={(e) => { setCompany(e.target.value); setShown(PAGE); }}>
                      <option value="">All companies</option>
                      {companies.map((c) => <option key={c} value={c}>{c}</option>)}
                    </select>
                  </label>
                )}
              </div>
              {usedBgs.length > 1 && (
                <div className="place-chips" role="group" aria-label="Background">
                  <button type="button" aria-pressed={!bg} className={!bg ? 'is-on' : ''} onClick={() => setBg('')}>Everyone</button>
                  {usedBgs.map((b) => (
                    <button key={b} type="button" aria-pressed={bg === b} className={bg === b ? 'is-on' : ''} onClick={() => { setBg(bg === b ? '' : b); setShown(PAGE); }}>{b}</button>
                  ))}
                </div>
              )}
              <p className="place-count" aria-live="polite">
                Showing {Math.min(shown, list.length)} of {list.length} {list.length === 1 ? 'learner' : 'learners'}
                {filtered && <button type="button" className="link-btn" onClick={reset}>Clear filters</button>}
              </p>

              {list.length === 0 ? (
                <div className="place-empty place-empty--sm">
                  <h2 className="h4">No learners match these filters</h2>
                  <button type="button" className="btn btn--outline" onClick={reset}>Clear filters</button>
                </div>
              ) : (
                <div className="stu-grid">{list.slice(0, shown).map((s) => <StudentCard key={s.id} s={s} />)}</div>
              )}
              {shown < list.length && (
                <div className="place-more">
                  <button type="button" className="btn btn--outline btn--lg" onClick={() => setShown((n) => n + PAGE)}>
                    Load more ({list.length - shown} more)
                  </button>
                </div>
              )}
            </>
          )}
        </div>
      </section>

      <section className="cta-form cta-form--slim" aria-labelledby="pl-cta">
        <div className="container cta-form__band">
          <div>
            {hd('cta').eyebrow && <span className="eyebrow eyebrow--light">{hd('cta').eyebrow}</span>}
            <h2 id="pl-cta">{hd('cta').title}</h2>
            {hd('cta').text && <p>{hd('cta').text}</p>}
          </div>
          <button type="button" className="btn btn--accent btn--lg" onClick={() => openEnquiry('')}>Book a free demo <Icon name="arrow" /></button>
        </div>
      </section>
    </>
  );
}
