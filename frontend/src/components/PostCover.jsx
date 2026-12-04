import Icon from './Icon.jsx';
import { themeOf } from './Visuals.jsx';

const ICONS = ['rocket', 'brain', 'code', 'cloud', 'chart', 'target', 'layers', 'database'];
const pick = (s = '') => { let h = 0; for (const ch of s) h = (h * 31 + ch.charCodeAt(0)) >>> 0; return h; };

/**
 * Article cover: the featured image when one is set in WordPress,
 * otherwise a colourful banner drawn in code from the title and category.
 */
export default function PostCover({ post, size = 'card', eager = false }) {
  const { image, title = '', category, catSlug } = post;
  if (image) {
    return (
      <div className={`pcover pcover--${size} pcover--img`}>
        <img src={image} alt="" loading={eager ? 'eager' : 'lazy'} width="800" height="450" />
      </div>
    );
  }
  const h = pick(title);
  const icons = [ICONS[h % ICONS.length], ICONS[(h >> 3) % ICONS.length], ICONS[(h >> 6) % ICONS.length]];
  return (
    <div className={`pcover pcover--${size} pcover--art ${themeOf(catSlug || category || title)}`} aria-hidden="true">
      <span className="pcover__ring" />
      <span className="pcover__dots" />
      <div className="pcover__text">
        {category && <span className="pcover__cat">{category}</span>}
        <strong>{title}</strong>
      </div>
      <div className="pcover__icons">
        {icons.map((ic, i) => <span key={i} className={`pcover__ic pcover__ic--${i}`}><Icon name={ic} size={i === 0 ? 30 : 20} /></span>)}
      </div>
    </div>
  );
}
