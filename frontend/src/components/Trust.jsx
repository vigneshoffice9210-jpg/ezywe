import Icon from './Icon.jsx';

const POINT_ICONS = ['video', 'users', 'award', 'briefcase', 'shield', 'calendar'];

/** Star rating badge — only rendered when a real rating is entered in Site Settings. */
export function Rating({ trust, className = '' }) {
  if (!trust?.rating) return null;
  const value = parseFloat(trust.rating);
  const inner = (
    <>
      <span className="rating__stars" aria-hidden="true">
        {[0, 1, 2, 3, 4].map((i) => (
          <span key={i} className="rating__star" style={{ '--fill': `${Math.max(0, Math.min(1, value - i)) * 100}%` }}><Icon name="star" /></span>
        ))}
      </span>
      <strong>{trust.rating}/5</strong>
      <span className="rating__meta">
        {trust.ratingCount && <>{trust.ratingCount} reviews</>}
        {trust.ratingSource && <> on {trust.ratingSource}</>}
      </span>
    </>
  );
  return trust.ratingUrl ? (
    <a className={`rating ${className}`} href={trust.ratingUrl} target="_blank" rel="noopener noreferrer">{inner}</a>
  ) : (
    <p className={`rating ${className}`}>{inner}</p>
  );
}

/** Row of promises ("Free demo class before you pay", …). */
export function TrustPoints({ points, variant = 'row' }) {
  if (!points?.length) return null;
  return (
    <ul className={`trust trust--${variant}`}>
      {points.map((p, i) => (
        <li key={p}>
          <span className="trust__icon"><Icon name={POINT_ICONS[i % POINT_ICONS.length]} /></span>
          <span>{p}</span>
        </li>
      ))}
    </ul>
  );
}

function initials(name) {
  return name.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase();
}

export function Trainers({ items, title = 'Learn from industry practitioners', id = 'trainers' }) {
  if (!items?.length) return null;
  return (
    <div className="trainers" aria-labelledby={`${id}-t`}>
      <h2 id={`${id}-t`}>{title}</h2>
      <ul className="trainer-grid">
        {items.map((t) => (
          <li key={t.name} className="trainer">
            {t.photo ? <img src={t.photo} alt="" width="64" height="64" loading="lazy" /> : <span className="trainer__ph" aria-hidden="true">{initials(t.name)}</span>}
            <div>
              <strong>{t.name}</strong>
              <span>{t.role}</span>
            </div>
          </li>
        ))}
      </ul>
    </div>
  );
}

export function Testimonials({ items }) {
  if (!items?.length) return null;
  return (
    <ul className="reviews">
      {items.map((t, i) => (
        <li key={i} className="review">
          <Icon name="quote" className="review__q" />
          <blockquote><p>{t.text}</p></blockquote>
          <div className="review__by">
            <span className="trainer__ph" aria-hidden="true">{initials(t.name)}</span>
            <span><strong>{t.name}</strong>{t.meta && <small>{t.meta}</small>}</span>
          </div>
        </li>
      ))}
    </ul>
  );
}

export function Partners({ items }) {
  if (!items?.length) return null;
  return (
    <section className="partners" aria-label="Where our learners work">
      <div className="container">
        <p className="partners__label">Our learners work at</p>
        <ul>{items.map((p) => <li key={p}>{p}</li>)}</ul>
      </div>
    </section>
  );
}
