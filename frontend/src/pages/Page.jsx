import { useEffect, useState } from 'react';
import { useSite } from '../App.jsx';
import { Crumbs, Html, formatDate } from '../components/Bits.jsx';
import Icon from '../components/Icon.jsx';
import { Toc } from './Post.jsx';

/**
 * Standard page (no EzyWe template) and the "EzyWe · Legal page" template
 * (Privacy Policy, Terms …): last-updated date, table of contents and a questions box,
 * all switched on/off and worded on the page in WP Admin.
 */
export default function Page({ data }) {
  const { openEnquiry } = useSite();
  const { title, excerpt, content, toc = [], modified, legal } = data;
  const hd = (k) => (data.heads || {})[k] || {};
  const [active, setActive] = useState(toc[0]?.id || '');

  useEffect(() => {
    if (!toc.length || typeof IntersectionObserver === 'undefined') return undefined;
    const els = toc.map((h) => document.getElementById(h.id)).filter(Boolean);
    const io = new IntersectionObserver((entries) => {
      const hit = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0];
      if (hit) setActive(hit.target.id);
    }, { rootMargin: '-90px 0px -65% 0px' });
    els.forEach((el) => io.observe(el));
    return () => io.disconnect();
  }, [toc]);

  const help = hd('help');

  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
          {hd('hero').eyebrow && <span className="eyebrow eyebrow--light">{hd('hero').eyebrow}</span>}
          <h1>{title}</h1>
          {excerpt && <p className="page-hero__lead">{excerpt}</p>}
          {modified && <p className="legal-updated"><Icon name="calendar" /> Last updated on {formatDate(modified, { day: 'numeric', month: 'long', year: 'numeric' })}</p>}
        </div>
      </header>

      <section className="section">
        <div className={`container ${toc.length ? 'article-layout' : 'container--narrow'}`}>
          <div className="article-main">
            {toc.length > 0 && <Toc items={toc} active={active} inline label="On this page" />}
            <Html html={content} className={legal ? 'article-prose' : ''} />

            {legal && help.text && (
              <aside className="legal-help">
                <span className="legal-help__ic"><Icon name="mail" size={22} /></span>
                <div>
                  <h2 className="h5">{help.title}</h2>
                  <p>{help.text}</p>
                </div>
                <button type="button" className="btn btn--primary btn--sm" onClick={() => openEnquiry('')}>{help.eyebrow || 'Contact us'}</button>
              </aside>
            )}
          </div>
          {toc.length > 0 && (
            <aside className="article-side">
              <div className="article-side__sticky"><Toc items={toc} active={active} /></div>
            </aside>
          )}
        </div>
      </section>
    </>
  );
}
