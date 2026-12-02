import { useId, useState } from 'react';
import { Link } from 'react-router-dom';
import Icon from './Icon.jsx';

export function SectionHead({ eyebrow, title, text, center = true, id }) {
  return (
    <div className={`section-head${center ? ' section-head--center' : ''}`}>
      {eyebrow && <span className="eyebrow">{eyebrow}</span>}
      <h2 id={id}>{title}</h2>
      {text && <p>{text}</p>}
    </div>
  );
}

/**
 * Controlled accordion: one panel open at a time (clicking an open one closes it).
 * `allOpen` (optional) forces every panel open, for "Expand all".
 * Panels stay in the DOM so their text is crawlable; height animates via CSS grid rows.
 */
export function Accordion({ items, className = '', itemClass = 'acc', head, body, allOpen = false, onToggle }) {
  const uid = useId();
  const [open, setOpen] = useState(0);
  if (!items?.length) return null;
  return (
    <div className={className}>
      {items.map((it, i) => {
        const isOpen = allOpen || open === i;
        const hid = `${uid}h${i}`;
        const pid = `${uid}p${i}`;
        return (
          <div key={i} className={`${itemClass}${isOpen ? ' is-open' : ''}`}>
            <h3 className="acc__h">
              <button
                type="button"
                id={hid}
                className="acc__btn"
                aria-expanded={isOpen}
                aria-controls={pid}
                onClick={() => {
                  if (allOpen) { onToggle?.(false); setOpen(i); return; }
                  setOpen((o) => (o === i ? -1 : i));
                }}
              >
                {head(it, i, isOpen)}
                <Icon name="chevron" />
              </button>
            </h3>
            <div id={pid} role="region" aria-labelledby={hid} className="acc__panel" aria-hidden={!isOpen}>
              <div className="acc__inner">{body(it, i)}</div>
            </div>
          </div>
        );
      })}
    </div>
  );
}

export function Faq({ items }) {
  if (!items?.length) return null;
  const rows = items.map((f) => (Array.isArray(f) ? { q: f[0], a: f[1] } : f));
  return (
    <Accordion
      className="faq"
      itemClass="faq__item"
      items={rows}
      head={(f) => <span className="faq__q">{f.q}</span>}
      body={(f) => <p>{f.a}</p>}
    />
  );
}

/** CMS HTML (from the WordPress editor). */
export function Html({ html, className = '' }) {
  if (!html) return null;
  return <div className={`ez-html prose ${className}`} dangerouslySetInnerHTML={{ __html: html }} />;
}

export function Crumbs({ items }) {
  return (
    <nav className="crumbs" aria-label="Breadcrumb">
      <ol>
        {items.map((it, i) => (
          <li key={i}>
            {it.path && i < items.length - 1 ? <Link to={it.path}>{it.label}</Link> : <span aria-current="page">{it.label}</span>}
          </li>
        ))}
      </ol>
    </nav>
  );
}

export function formatDate(iso, opts = { day: 'numeric', month: 'short', year: 'numeric' }) {
  if (!iso) return '';
  const d = new Date(iso.length === 10 ? iso + 'T00:00:00' : iso);
  return isNaN(d) ? iso : d.toLocaleDateString('en-IN', opts);
}

/** Renders "Learn the skills *AI-era companies* are hiring for" with gradient highlight. */
export function Highlight({ text }) {
  const parts = String(text || '').split('*');
  return parts.map((p, i) => (i % 2 ? <em key={i} className="grad-text">{p}</em> : <span key={i}>{p}</span>));
}
