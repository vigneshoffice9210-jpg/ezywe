import { Link } from 'react-router-dom';
import { Crumbs, formatDate } from '../components/Bits.jsx';

export default function Blog({ data }) {
  const { title = 'Blog', posts = [], page = 1, pages = 1 } = data;
  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
          <h1>{title}{page > 1 ? ` — Page ${page}` : ''}</h1>
          <p className="page-hero__lead">Career guides, interview tips and learning roadmaps for students and freshers.</p>
        </div>
      </header>
      <section className="section">
        <div className="container">
          {posts.length ? (
            <div className="grid grid--3">
              {posts.map((p) => (
                <article key={p.id} className="post-card">
                  {p.image && <Link to={p.path} className="post-card__img" tabIndex={-1} aria-hidden="true"><img src={p.image} alt="" loading="lazy" /></Link>}
                  {p.category && <span className="chip chip--soft">{p.category}</span>}
                  <h2 className="h3"><Link to={p.path}>{p.title}</Link></h2>
                  <p>{p.excerpt}</p>
                  <span className="post-card__meta">{formatDate(p.date)} · {p.minutes} min read</span>
                </article>
              ))}
            </div>
          ) : (
            <div className="empty"><h2>No articles yet</h2><p>New career guides are on the way. Meanwhile, explore our <Link to="/courses/">courses</Link>.</p></div>
          )}
          {pages > 1 && (
            <nav className="pager" aria-label="Pagination">
              {page > 1 && <Link to={page === 2 ? '/blog/' : `/blog/page/${page - 1}/`} className="btn btn--outline btn--sm">Newer articles</Link>}
              <span>Page {page} of {pages}</span>
              {page < pages && <Link to={`/blog/page/${page + 1}/`} className="btn btn--outline btn--sm">Older articles</Link>}
            </nav>
          )}
        </div>
      </section>
    </>
  );
}
