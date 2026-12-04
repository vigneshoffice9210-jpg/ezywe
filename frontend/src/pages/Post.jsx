import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import EnquiryForm from '../components/EnquiryForm.jsx';
import Icon from '../components/Icon.jsx';
import PostCover from '../components/PostCover.jsx';
import { Crumbs, Faq, Html, formatDate } from '../components/Bits.jsx';
import { themeOf } from '../components/Visuals.jsx';
import { PostCard } from './Blog.jsx';

const initials = (n = '') => n.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase();

function Avatar({ author, size = 44 }) {
  const [broken, setBroken] = useState(false);
  if (author.avatar && !broken) {
    return <img className="avatar" src={author.avatar} alt="" width={size} height={size} onError={() => setBroken(true)} />;
  }
  return <span className="avatar avatar--init" style={{ width: size, height: size }} aria-hidden="true">{initials(author.name) || 'E'}</span>;
}

function Share({ title, variant = '' }) {
  const [copied, setCopied] = useState(false);
  const url = typeof window !== 'undefined' ? window.location.href.split('#')[0] : '';
  const u = encodeURIComponent(url);
  const t = encodeURIComponent(title);
  const links = [
    ['linkedin', 'LinkedIn', `https://www.linkedin.com/sharing/share-offsite/?url=${u}`],
    ['x', 'X', `https://twitter.com/intent/tweet?url=${u}&text=${t}`],
    ['facebook', 'Facebook', `https://www.facebook.com/sharer/sharer.php?u=${u}`],
    ['whatsapp', 'WhatsApp', `https://wa.me/?text=${t}%20${u}`],
  ];
  const copy = () => {
    navigator.clipboard?.writeText(url).then(() => { setCopied(true); setTimeout(() => setCopied(false), 2000); });
  };
  return (
    <div className={`share ${variant}`}>
      <span className="share__label">Share</span>
      {links.map(([k, label, href]) => (
        <a key={k} href={href} target="_blank" rel="noopener noreferrer" className={`share__btn share__btn--${k}`} aria-label={`Share on ${label}`}><Icon name={k} size={16} /></a>
      ))}
      <button type="button" className="share__btn share__btn--copy" onClick={copy} aria-label="Copy link">
        <Icon name={copied ? 'check' : 'link'} size={16} />
      </button>
      <span className="sr-only" aria-live="polite">{copied ? 'Link copied' : ''}</span>
    </div>
  );
}

/** Table of contents with scroll-spy. */
export function Toc({ items, active, inline = false, label = 'In this article' }) {
  const [open, setOpen] = useState(false);
  if (!items.length) return null;
  const list = (
    <ol className="toc__list">
      {items.map((h) => (
        <li key={h.id} className={`toc__item toc__item--h${h.level}${active === h.id ? ' is-on' : ''}`}>
          <a href={`#${h.id}`} onClick={() => setOpen(false)}>{h.text}</a>
        </li>
      ))}
    </ol>
  );
  if (inline) {
    return (
      <nav className={`toc toc--inline${open ? ' is-open' : ''}`} aria-label="Table of contents">
        <button type="button" className="toc__toggle" aria-expanded={open} onClick={() => setOpen((o) => !o)}>
          <span><Icon name="book" size={18} /> {label} <small>({items.length} sections)</small></span>
          <Icon name="chevron" className="toc__chev" />
        </button>
        {open && list}
      </nav>
    );
  }
  return (
    <nav className="toc toc--side" aria-label="On this page">
      <p className="toc__title">On this page</p>
      {list}
    </nav>
  );
}

function CoursePromo({ course, onEnquire }) {
  const theme = themeOf(course.categories?.[0]?.slug || course.slug);
  return (
    <aside className={`cpromo ${theme}`} aria-label="Related course">
      <div className="cpromo__head">
        <span className="cpromo__ic"><Icon name={course.icon || 'code'} size={26} /></span>
        <div>
          <span className="cpromo__eyebrow">Recommended course</span>
          <h2 className="cpromo__title"><Link to={course.path}>{course.title}</Link></h2>
        </div>
      </div>
      {course.tagline && <p className="cpromo__text">{course.tagline}</p>}
      <ul className="cpromo__facts">
        {course.duration && <li><Icon name="clock" />{course.duration}</li>}
        {course.mode && <li><Icon name="laptop" />{course.mode}</li>}
        {course.level && <li><Icon name="chart" />{course.level}</li>}
      </ul>
      {course.batches?.length > 0 && (
        <ul className="cpromo__batches" aria-label="Upcoming batches">
          {course.batches.map((b, i) => (
            <li key={i}>
              <strong>{formatDate(b.date, { day: 'numeric', month: 'short' })}</strong>
              <span>{[b.timing, b.mode].filter(Boolean).join(' · ') || 'Upcoming batch'}</span>
            </li>
          ))}
        </ul>
      )}
      <div className="cpromo__actions">
        <Link to={course.path} className="btn btn--primary">View course &amp; syllabus <Icon name="arrow" /></Link>
        <button type="button" className="btn btn--outline" onClick={onEnquire}>Book a free demo</button>
      </div>
    </aside>
  );
}

export default function Post({ data: p }) {
  const { site, openEnquiry } = useSite();
  const { toc = [], takeaways = [], faqs = [], related = [], sidebar = {}, author = {}, course, categories = [], tags = [] } = p;
  const [active, setActive] = useState(toc[0]?.id || '');
  const [progress, setProgress] = useState(0);
  const cat = categories[0];
  const cta = site.blogCta || {};

  // Scroll-spy for the table of contents + reading progress.
  useEffect(() => {
    const heads = toc.map((h) => document.getElementById(h.id)).filter(Boolean);
    const io = heads.length ? new IntersectionObserver((entries) => {
      const vis = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
      if (vis[0]) setActive(vis[0].target.id);
    }, { rootMargin: '-90px 0px -65% 0px' }) : null;
    heads.forEach((h) => io.observe(h));
    const body = document.querySelector('.article-body');
    const onScroll = () => {
      if (!body) return;
      const r = body.getBoundingClientRect();
      const total = r.height - window.innerHeight * 0.6;
      setProgress(Math.max(0, Math.min(1, -r.top / (total > 0 ? total : 1))));
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => { io?.disconnect(); window.removeEventListener('scroll', onScroll); };
  }, [toc]);

  return (
    <article className="article">
      <div className="read-progress" style={{ transform: `scaleX(${progress})` }} aria-hidden="true" />

      {/* HERO */}
      <header className="page-hero article-hero">
        <div className="container article-hero__inner">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: 'Blog', path: '/blog/' }, ...(cat ? [{ label: cat.name, path: cat.path }] : []), { label: p.title }]} />
          {cat && <Link to={cat.path} className="article-hero__cat">{cat.name}</Link>}
          <h1>{p.title}</h1>
          {p.excerpt && <p className="page-hero__lead">{p.excerpt}</p>}
          <div className="article-hero__meta">
            <div className="byline">
              <Avatar author={author} />
              <div>
                <strong>{author.name}</strong>
                {author.role && <small>{author.role}</small>}
              </div>
            </div>
            <ul className="article-hero__facts">
              <li><Icon name="calendar" />Updated on <time dateTime={p.modified}>{formatDate(p.modified || p.date)}</time></li>
              <li><Icon name="clock" />{p.minutes} min read</li>
            </ul>
            <Share title={p.title} variant="share--light" />
          </div>
        </div>
      </header>

      {/* BODY */}
      <div className="section article-section">
        <div className="container article-layout">
          <div className="article-main">
            <div className="article-cover"><PostCover post={p} size="hero" eager /></div>

            {takeaways.length > 0 && (
              <section className="takeaways" aria-labelledby="kt-title">
                <h2 id="kt-title"><Icon name="spark" size={20} /> Key takeaways</h2>
                <ul>{takeaways.map((t) => <li key={t}><Icon name="check" />{t}</li>)}</ul>
              </section>
            )}

            <Toc items={toc} active={active} inline />

            <div className="article-body">
              <Html html={p.content} className="article-prose" />
            </div>

            {course && <CoursePromo course={course} onEnquire={() => openEnquiry(course.title)} />}

            {faqs.length > 0 && (
              <section className="article-faq" aria-labelledby="afaq">
                <h2 id="afaq">Frequently asked questions</h2>
                <Faq items={faqs} />
              </section>
            )}

            <div className="article-foot">
              {tags.length > 0 && <ul className="article-tags" aria-label="Tags">{tags.map((t) => <li key={t}>#{t}</li>)}</ul>}
              <Share title={p.title} />
            </div>

            {/* AUTHOR */}
            <section className="author-box" aria-label="About the author">
              <Avatar author={author} size={72} />
              <div>
                <span className="author-box__label">Written by</span>
                <h2 className="author-box__name">{author.name}</h2>
                {author.role && <p className="author-box__role">{author.role}</p>}
                {author.bio && <p className="author-box__bio">{author.bio}</p>}
                {author.posts > 1 && <p className="author-box__count">{author.posts} articles on the {site.brand} blog</p>}
              </div>
            </section>

            {(p.prev || p.next) && (
              <nav className="post-nav" aria-label="More articles">
                {p.prev ? <Link to={p.prev.path} className="post-nav__link" rel="prev"><small><Icon name="chevron" className="post-nav__back" /> Previous article</small><strong>{p.prev.title}</strong></Link> : <span />}
                {p.next ? <Link to={p.next.path} className="post-nav__link post-nav__link--next" rel="next"><small>Next article <Icon name="chevron" /></small><strong>{p.next.title}</strong></Link> : <span />}
              </nav>
            )}
          </div>

          {/* SIDEBAR */}
          <aside className="article-side">
            <div className="article-side__sticky">
              <Toc items={toc} active={active} />
              <div className="side-cta">
                <h2>{course ? `Interested in ${course.title}?` : 'Talk to a career counsellor'}</h2>
                <p>Get the syllabus, batch timings and fees on a free call.</p>
                <button type="button" className="btn btn--accent btn--block" onClick={() => openEnquiry(course?.title || '')}>Book a free demo</button>
              </div>
            </div>
          </aside>
        </div>
      </div>

      {/* KEEP EXPLORING */}
      <section className="section section--tint explore" aria-label="Keep exploring">
        <div className="container explore__grid">
          {(sidebar.courses || []).length > 0 && (
            <div className="explore__box">
              <h2 className="explore__title">Popular courses</h2>
              <ul className="explore__courses">
                {sidebar.courses.map((c) => (
                  <li key={c.path}><Link to={c.path} className={themeOf(c.slug)}><span className="prog__ic"><Icon name={c.icon || 'code'} size={18} /></span><span>{c.title}<small>{c.duration}</small></span></Link></li>
                ))}
              </ul>
            </div>
          )}
          {(sidebar.latest || []).length > 0 && (
            <div className="explore__box">
              <h2 className="explore__title">Latest articles</h2>
              <ul className="explore__latest">
                {sidebar.latest.map((l) => (
                  <li key={l.path}><Link to={l.path}><strong>{l.title}</strong><small>Updated on {formatDate(l.date)}</small></Link></li>
                ))}
              </ul>
            </div>
          )}
          <div className="explore__box">
            <h2 className="explore__title">Browse topics</h2>
            <ul className="explore__cats">
              <li><Link to="/blog/">All articles <em>{sidebar.total}</em></Link></li>
              {(sidebar.categories || []).map((c) => <li key={c.slug}><Link to={c.path}>{c.name} <em>{c.count}</em></Link></li>)}
            </ul>
          </div>
        </div>
      </section>

      {related.length > 0 && (
        <section className="section" aria-labelledby="rec-title">
          <div className="container">
            <div className="rec-head">
              <h2 id="rec-title">Recommended articles</h2>
              <Link to="/blog/" className="link-arrow">View all articles <Icon name="arrow" /></Link>
            </div>
            <div className="bgrid bgrid--3">{related.map((r) => <PostCard key={r.id} p={r} />)}</div>
          </div>
        </section>
      )}

      {/* CTA */}
      <section className="cta-form" aria-labelledby="post-cta">
        <div className="container cta-form__inner">
          <div>
            <span className="eyebrow eyebrow--light">Free career counselling</span>
            <h2 id="post-cta">{cta.title || 'Want to build these skills with a mentor?'}</h2>
            {cta.text && <p>{cta.text}</p>}
            <ul className="checks checks--light">
              {(site.trust?.points || []).slice(0, 4).map((pt) => <li key={pt}><Icon name="check" />{pt}</li>)}
            </ul>
          </div>
          <div className="form-card">
            <div className="form-card__head"><h3 className="h4">Request a call back</h3><p>We’ll call you at a time that suits you.</p></div>
            <EnquiryForm compact course={course?.title || ''} submitLabel="Request a call back" />
          </div>
        </div>
      </section>
    </article>
  );
}
