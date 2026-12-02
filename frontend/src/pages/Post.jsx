import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import { Crumbs, Html, formatDate } from '../components/Bits.jsx';

export default function Post({ data: p }) {
  const { openEnquiry } = useSite();
  return (
    <article>
      <header className="page-hero page-hero--article">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container container--narrow">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: 'Blog', path: '/blog/' }, { label: p.title }]} />
          {p.category && <span className="chip chip--glass">{p.category}</span>}
          <h1>{p.title}</h1>
          <p className="article-meta">
            {p.author && <span>By {p.author}</span>}
            <time dateTime={p.date}>{formatDate(p.date)}</time>
            <span>{p.minutes} min read</span>
          </p>
        </div>
      </header>
      <div className="section">
        <div className="container container--narrow">
          {p.image && <img className="article-img" src={p.image} alt="" />}
          <Html html={p.content} />
          <aside className="article-cta">
            <h2 className="h4">Ready to build these skills?</h2>
            <p>Join a free demo class and get a personalised learning path from a mentor.</p>
            <button type="button" className="btn btn--primary" onClick={() => openEnquiry('')}>Book a free demo</button>
          </aside>
          {p.related?.length > 0 && (
            <nav className="more-posts" aria-label="More articles">
              <h2 className="h4">More articles</h2>
              <ul>{p.related.map((r) => <li key={r.id}><Link to={r.path}>{r.title}</Link></li>)}</ul>
            </nav>
          )}
        </div>
      </div>
    </article>
  );
}
