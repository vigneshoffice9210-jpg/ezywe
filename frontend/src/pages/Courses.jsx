import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import CourseCard from '../components/CourseCard.jsx';
import Icon from '../components/Icon.jsx';
import { Crumbs, Html } from '../components/Bits.jsx';

/**
 * Courses template: all courses (/courses/) and a single category (/course-category/x/).
 * Heading, intro, search text, empty state and call-to-action come from the Courses page in WP Admin.
 */
export default function Courses({ data }) {
  const { openEnquiry } = useSite();
  const { courses = [], categories = [], term, search } = data;
  const hd = (k) => (data.heads || {})[k] || {};
  const [q, setQ] = useState('');
  const [level, setLevel] = useState('');

  const levels = useMemo(() => [...new Set(courses.map((c) => c.level).filter(Boolean))], [courses]);
  const list = useMemo(() => {
    const needle = q.trim().toLowerCase();
    return courses.filter((c) => {
      if (level && c.level !== level) return false;
      if (!needle) return true;
      return [c.title, c.excerpt, ...(c.skills || [])].join(' ').toLowerCase().includes(needle);
    });
  }, [courses, q, level]);

  const title = term ? `${term.name} Courses` : (data.title || 'All Courses');

  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={term ? [{ label: 'Home', path: '/' }, { label: 'Courses', path: '/courses/' }, { label: term.name }] : [{ label: 'Home', path: '/' }, { label: 'Courses' }]} />
          {hd('hero').eyebrow && <span className="eyebrow eyebrow--light">{hd('hero').eyebrow}</span>}
          <h1>{title}</h1>
          {(term ? term.description : data.excerpt) && <p className="page-hero__lead">{term ? term.description : data.excerpt}</p>}
        </div>
      </header>

      <section className="section section--tight">
        <div className="container">
          <div className="filters">
            <nav className="filters__cats" aria-label="Course categories">
              <Link to="/courses/" className={`cat-pill${!term ? ' is-active' : ''}`} aria-current={!term ? 'page' : undefined}>All</Link>
              {categories.map((c) => (
                <Link key={c.slug} to={c.path} className={`cat-pill${term?.slug === c.slug ? ' is-active' : ''}`} aria-current={term?.slug === c.slug ? 'page' : undefined}>
                  {c.name}
                </Link>
              ))}
            </nav>
            <div className="filters__tools">
              <label className="search">
                <Icon name="search" />
                <span className="sr-only">Search courses</span>
                <input type="search" placeholder={search || 'Search courses'} value={q} onChange={(e) => setQ(e.target.value)} />
              </label>
              {levels.length > 1 && (
                <label className="select">
                  <span className="sr-only">Level</span>
                  <select value={level} onChange={(e) => setLevel(e.target.value)}>
                    <option value="">All levels</option>
                    {levels.map((l) => <option key={l}>{l}</option>)}
                  </select>
                </label>
              )}
            </div>
          </div>

          <p className="results-count" aria-live="polite">{list.length} {list.length === 1 ? 'course' : 'courses'}</p>

          {list.length ? (
            <div className="grid grid--3">
              {list.map((c) => <CourseCard key={c.id} course={c} headingLevel={2} />)}
            </div>
          ) : (
            <div className="empty">
              <Icon name="search" size={32} />
              <h2>{(hd('empty').title || '').replace('{q}', q)}</h2>
              {hd('empty').text && <p>{hd('empty').text}</p>}
              <button type="button" className="btn btn--outline" onClick={() => { setQ(''); setLevel(''); }}>{hd('empty').eyebrow || 'Clear filters'}</button>
            </div>
          )}
        </div>
      </section>

      {!term && data.content && (
        <section className="section section--tight"><div className="container container--narrow"><Html html={data.content} /></div></section>
      )}

      {hd('cta').text && (
        <section className="cta-form cta-form--slim" aria-labelledby="crs-cta">
          <div className="container cta-form__band">
            <div>
              {hd('cta').eyebrow && <span className="eyebrow eyebrow--light">{hd('cta').eyebrow}</span>}
              <h2 id="crs-cta">{hd('cta').title}</h2>
              <p>{hd('cta').text}</p>
            </div>
            <button type="button" className="btn btn--accent btn--lg" onClick={() => openEnquiry('')}>Talk to a counsellor <Icon name="arrow" /></button>
          </div>
        </section>
      )}
    </>
  );
}
