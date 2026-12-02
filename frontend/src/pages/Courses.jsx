import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import CourseCard from '../components/CourseCard.jsx';
import Icon from '../components/Icon.jsx';
import { Crumbs } from '../components/Bits.jsx';

/** All courses (/courses/) and a single category (/course-category/x/). */
export default function Courses({ data }) {
  const { courses = [], categories = [], term } = data;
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

  const title = term ? `${term.name} Courses` : 'All Courses';

  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={term ? [{ label: 'Home', path: '/' }, { label: 'Courses', path: '/courses/' }, { label: term.name }] : [{ label: 'Home', path: '/' }, { label: 'Courses' }]} />
          <h1>{title}</h1>
          <p className="page-hero__lead">
            {term?.description || 'Job-ready programmes in development, data science, AI, cloud, testing and marketing — with live classes, projects and placement support.'}
          </p>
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
                <input type="search" placeholder="Search e.g. Python, AWS" value={q} onChange={(e) => setQ(e.target.value)} />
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
              <h2>No courses match “{q}”</h2>
              <p>Try a different skill, or clear the filters to see every course.</p>
              <button type="button" className="btn btn--outline" onClick={() => { setQ(''); setLevel(''); }}>Clear filters</button>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
