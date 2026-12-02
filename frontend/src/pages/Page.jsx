import { Crumbs, Html, SectionHead } from '../components/Bits.jsx';
import Icon from '../components/Icon.jsx';

const ICONS = ['laptop', 'users', 'bot', 'briefcase', 'calendar', 'award'];

/** Generic CMS page; About Us also shows highlights from Site Settings. */
export default function Page({ data }) {
  const { title, excerpt, content, stats = [], why = [] } = data;
  return (
    <>
      <header className="page-hero">
        <div className="page-hero__bg" aria-hidden="true"><span className="orb orb--1" /></div>
        <div className="container">
          <Crumbs items={[{ label: 'Home', path: '/' }, { label: title }]} />
          <h1>{title}</h1>
          {excerpt && <p className="page-hero__lead">{excerpt}</p>}
        </div>
      </header>
      <section className="section">
        <div className="container container--narrow">
          <Html html={content} />
        </div>
      </section>
      {stats.length > 0 && (
        <section className="section section--tight">
          <div className="container">
            <dl className="stats stats--light">
              {stats.map(([v, l]) => <div key={l} className="stat"><dt>{l}</dt><dd>{v}</dd></div>)}
            </dl>
          </div>
        </section>
      )}
      {why.length > 0 && (
        <section className="section section--tint">
          <div className="container">
            <SectionHead eyebrow="What makes us different" title="How we teach" />
            <div className="grid grid--3">
              {why.map(([t, d], i) => (
                <article key={t} className="feature">
                  <span className="feature__icon"><Icon name={ICONS[i % ICONS.length]} /></span>
                  <h3>{t}</h3>
                  <p>{d}</p>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}
    </>
  );
}
