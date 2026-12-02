import { Link } from 'react-router-dom';

export function Mark({ className = 'mark', id = 'mk' }) {
  return (
    <svg className={className} viewBox="0 0 100 124" aria-hidden="true" focusable="false">
      <defs>
        <linearGradient id={id} x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stopColor="#a64dff" />
          <stop offset=".55" stopColor="#6a1bd8" />
          <stop offset="1" stopColor="#3b0a9e" />
        </linearGradient>
      </defs>
      <path d="M17 38V96L85 57L17 17" fill="none" stroke={`url(#${id})`} strokeWidth="17" strokeLinecap="round" strokeLinejoin="round" />
      <path d="M22 112L84 76" fill="none" stroke={`url(#${id})`} strokeWidth="16" strokeLinecap="round" />
    </svg>
  );
}

export default function Brand({ name = 'EzyWe', id = 'brand' }) {
  const ezy = name.slice(0, 3);
  const rest = name.slice(3);
  return (
    <Link to="/" className="brand" aria-label={`${name} — home`}>
      <Mark id={id} />
      <span className="brand__sep" aria-hidden="true" />
      <span className="brand__word">
        {ezy}
        <span>{rest}</span>
      </span>
    </Link>
  );
}
