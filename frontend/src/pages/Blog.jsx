import { Link, NavLink } from 'react-router-dom';
import { useSite } from '../App.jsx';
import Icon from '../components/Icon.jsx';
import PostCover from '../components/PostCover.jsx';
import { Crumbs, formatDate } from '../components/Bits.jsx';

export function PostCard({ p }) {
  return (
    <article className="bcard">
      <Link to={p.path} className="bcard__cover" tabIndex={-1} aria-hidden="true"><PostCover post={p} /></Link>
      <div className="bcard__body">
        {p.category && (p.catPath ? <Link to={p.catPath} className="bcard__cat">{p.category}</Link> : <span className="bcard__cat">{p.category}</span>)}
        <h2 className="bcard__title"><Link to={p.path}>{p.title}</Link></h2>
        {p.excerpt && <p className="bcard__excerpt">{p.excerpt}</p>}
        <p className="bcard__meta">
          <span><Icon name="calendar" />Updated on {formatDate(p.modified || p.date)}</span>
          {p.minutes && <span><Icon name="clock" />{p.minutes} min read</span>}
        </p>
      </div>
    </article>
  );
}

/** Numbered pagination: base is /blog/ or /blog/category/x/. */
function Pager({ base, page, pages }) {
  if (pages < 2) return null;
  const url = (n) => (n === 1 ? base : `${base}page/${n}/`);
  const nums = [...new Set([1, page - 1, page, page + 1, pages])].filter((n) => n >= 1 && n <= pages).sort((a, b) => a - b);
  return (
    <nav className="bpager" aria-label="Pagination">
      {page > 1 && <Link to={url(page - 1)} className="bpager__btn" rel="prev"><Icon name="chevron" className="bpager__prev" /> Newer</Link>}
      {nums.map((n, i) => (
        <span key={n} className="bpager__wrap">
          {i > 0 && n - nums[i - 1] > 1 && <span className="bpager__gap">…</span>}
          {n === page ? <span className="bpager__num is-on" aria-current="page">{n}</span> : <Link to={url(n)} className="bpager__num">{n}</Link>}
        </span>
      ))}
      {page < pages && <Link to={url(page + 1)} className="bpager__btn" rel="next">Older <Icon name="chevron" /></Link>}
    </nav>
  );
}

export function BlogCategories({ sidebar = {}, active = '', blogBase = '/blog/' }) {
  const cats = sidebar.categories || [];
  return (
    <nav className="bcats" aria-label="Blog categories">
      <h2 className="bcats__title">Categories</h2>
      <ul>
        <li><NavLink to={blogBase} end className={() => (!active ? 'is-on' : '')}><span>All articles</span><em>{sidebar.total || 0}</em></NavLink></li>
        {cats.map((c) => (
          <li key={c.slug}><Link to={c.path} className={active === c.slug ? 'is-on' : ''} aria-current={active === c.slug ? 'page' : undefined}><span>{c.name}</span><em>{c.count}</em></Link></li>
        ))}
      </ul>
    </nav>
  );
}

export default function Blog({ data }) {
  const hd = (k) => (data.heads || {})[k] || {};
  const { openEnquiry } = useSite();
  const { title = 'Blog', intro, posts = [], page = 1, pages = 1, found = 0, sidebar = {}, active = '', base = '/blog/' } = data;
  const blogBase = active ? (base.split('/category/')[0] + '/') : base;
  const crumbs = active
    ? [{ label: 'Home', path: '/' }, { label: 'Blog', path: blogBase }, { label: title }]
    : [{ label: 'Home', path: '/' }, { label: title }];

  return (
    <>
      <header className="page-hero blog-hero">
        <div className="container">
          <Crumbs items={crumbs} />
          {(active ? 'Blog category' : hd('hero').eyebrow) && <span className="eyebrow eyebrow--light">{active ? 'Blog category' : hd('hero').eyebrow}</span>}
          <h1>{title}{page > 1 ? ` — Page ${page}` : ''}</h1>
          {intro && <p className="page-hero__lead">{intro}</p>}
        </div>
      </header>

      <section className="section blog-wrap">
        <div className="container blog-layout">
          <aside className="blog-side">
            <BlogCategories sidebar={sidebar} active={active} blogBase={blogBase} />
            <div className="blog-side__cta">
              <span className="blog-side__cta-ic"><Icon name="users" size={22} /></span>
              <h2>{hd('side').title}</h2>
              {hd('side').text && <p>{hd('side').text}</p>}
              <button type="button" className="btn btn--accent btn--sm" onClick={() => openEnquiry('')}>{hd('side').eyebrow || 'Talk to a counsellor'}</button>
            </div>
          </aside>

          <div className="blog-main">
            <p className="blog-count">{found} {found === 1 ? 'article' : 'articles'}{active ? ` in ${title}` : ''}</p>
            {posts.length ? (
              <div className="bgrid">{posts.map((p) => <PostCard key={p.id} p={p} />)}</div>
            ) : (
              <div className="place-empty">
                <h2 className="h4">No articles here yet</h2>
                <p>New career guides are on the way. Meanwhile, explore our courses.</p>
                <Link to="/courses/" className="btn btn--primary">Explore courses</Link>
              </div>
            )}
            <Pager base={base} page={page} pages={pages} />
          </div>
        </div>
      </section>
    </>
  );
}
