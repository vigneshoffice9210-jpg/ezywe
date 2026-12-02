import Icon from './Icon.jsx';
import { formatDate } from './Bits.jsx';

/* Colour theme per course category (th-1 … th-5). */
const THEMES = {
  'software-development': 1,
  'data-science-ai': 2,
  'cloud-devops': 3,
  'software-testing': 4,
  'digital-marketing': 5,
};
export function themeOf(slug = '') {
  if (THEMES[slug]) return `th-${THEMES[slug]}`;
  let h = 0;
  for (const ch of slug) h = (h * 31 + ch.charCodeAt(0)) >>> 0;
  return `th-${(h % 5) + 1}`;
}

/** Flat illustration of a trainer at a laptop (pure SVG, no external image). */
function Trainer() {
  return (
    <svg viewBox="0 0 200 150" className="hv__trainer" aria-hidden="true">
      <defs>
        <linearGradient id="hvBg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stopColor="#ffe8d6" /><stop offset="1" stopColor="#ffd1e8" /></linearGradient>
      </defs>
      <rect width="200" height="150" fill="url(#hvBg)" />
      <rect x="18" y="18" width="46" height="34" rx="4" fill="#fff" opacity=".7" />
      <rect x="24" y="25" width="24" height="4" rx="2" fill="#a970ff" />
      <rect x="24" y="33" width="34" height="4" rx="2" fill="#f59e0b" opacity=".7" />
      <rect x="24" y="41" width="18" height="4" rx="2" fill="#22c55e" opacity=".7" />
      <circle cx="160" cy="34" r="12" fill="#fff" opacity=".6" />
      {/* body */}
      <path d="M58 150c2-34 20-52 42-52s40 18 42 52z" fill="#7c2cf0" />
      <path d="M88 100l12 16 12-16" fill="#fff" />
      {/* neck + head */}
      <rect x="93" y="80" width="14" height="18" rx="6" fill="#c98b62" />
      <ellipse cx="100" cy="66" rx="20" ry="23" fill="#d99a6c" />
      <path d="M79 64c-2-18 10-29 23-29 14 0 23 10 21 27-4-8-11-12-20-12-9 0-17 4-24 14z" fill="#2a1a3a" />
      <circle cx="93" cy="68" r="2" fill="#2a1a3a" />
      <circle cx="107" cy="68" r="2" fill="#2a1a3a" />
      <path d="M94 78c4 3 8 3 12 0" stroke="#8a4b2c" strokeWidth="2" fill="none" strokeLinecap="round" />
      {/* laptop */}
      <path d="M60 150l10-26h60l10 26z" fill="#1f1b3a" />
      <circle cx="100" cy="137" r="3" fill="#a970ff" />
    </svg>
  );
}

const CODE = [
  [['k', 'def '], ['f', 'train_model'], ['p', '(data):']],
  [['i', '  '], ['v', 'X, y'], ['p', ' = '], ['f', 'split'], ['p', '(data)']],
  [['i', '  '], ['v', 'model'], ['p', '.'], ['f', 'fit'], ['p', '(X, y)']],
  [['i', '  '], ['k', 'return '], ['v', 'model']],
  [],
  [['f', 'print'], ['p', '('], ['s', '"Hired! 🎉"'], ['p', ')']],
];

/** Hero composition: a live-class window with floating cards, or an uploaded photo with the same cards. */
export function HeroVisual({ image, course, nextBatch }) {
  const floats = (
    <>
      <div className="hv__float hv__float--cert">
        <span className="hv__ic hv__ic--amber"><Icon name="award" /></span>
        <span><strong>Certificate</strong><small>On course completion</small></span>
      </div>
      <div className="hv__float hv__float--job">
        <span className="hv__ic hv__ic--green"><Icon name="briefcase" /></span>
        <span><strong>Mock interviews</strong><small>Placement support included</small></span>
      </div>
      {nextBatch && (
        <div className="hv__float hv__float--batch">
          <Icon name="calendar" /> Next batch · <strong>{formatDate(nextBatch, { day: 'numeric', month: 'short' })}</strong>
        </div>
      )}
    </>
  );

  if (image) {
    return (
      <div className="hv hv--photo">
        <img src={image} alt="Students learning at EzyWe" width="640" height="480" />
        {floats}
      </div>
    );
  }

  return (
    <div className="hv" aria-hidden="true">
      <div className="hv__window">
        <div className="hv__bar">
          <i /><i /><i />
          <span className="hv__title">Live class · {course?.title || 'Python Full Stack'}</span>
          <span className="hv__live">LIVE</span>
        </div>
        <div className="hv__body">
          <div className="hv__video">
            <Trainer />
            <span className="hv__name"><Icon name="video" /> Trainer</span>
          </div>
          <pre className="hv__code">
            {CODE.map((line, i) => (
              <span key={i} className="hv__line">
                <em>{i + 1}</em>
                {line.map(([t, s], j) => <span key={j} className={`c-${t}`}>{s}</span>)}
              </span>
            ))}
          </pre>
        </div>
        <div className="hv__foot">
          <div className="hv__peers">
            {['AK', 'PR', 'SN', 'RV'].map((p, i) => <span key={p} className={`hv__peer hv__peer--${i}`}>{p}</span>)}
            <small>+ classmates</small>
          </div>
          <div className="hv__prog">
            <small>Module 4 of {course?.modules || 8}</small>
            <span><i style={{ width: '52%' }} /></span>
          </div>
        </div>
      </div>
      {floats}
    </div>
  );
}

/** Course card / hero banner: uploaded featured image, or a themed gradient with the course icon. */
export function CourseBanner({ course, theme, size = 'card' }) {
  if (course.image) {
    return (
      <div className={`cbanner cbanner--${size} cbanner--img`}>
        <img src={course.image} alt="" loading="lazy" />
      </div>
    );
  }
  return (
    <div className={`cbanner cbanner--${size} ${theme}`} aria-hidden="true">
      <span className="cbanner__dots" />
      <span className="cbanner__ring" />
      <span className="cbanner__icon"><Icon name={course.icon || 'code'} size={size === 'card' ? 30 : 40} /></span>
      {course.skills?.length > 0 && (
        <span className="cbanner__chips">
          {course.skills.slice(0, 3).map((s) => <span key={s}>{s}</span>)}
        </span>
      )}
    </div>
  );
}

/** Certificate preview used in the course certification section. */
export function CertificatePreview({ course, brand = 'EzyWe' }) {
  return (
    <div className="certvis" aria-hidden="true">
      <div className="certvis__inner">
        <span className="certvis__brand">{brand}</span>
        <span className="certvis__kicker">Certificate of Completion</span>
        <span className="certvis__name">Your Name</span>
        <span className="certvis__line" />
        <span className="certvis__course">{course}</span>
        <span className="certvis__seal"><Icon name="award" /></span>
      </div>
    </div>
  );
}
