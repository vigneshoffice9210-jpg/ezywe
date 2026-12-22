import { Link } from 'react-router-dom';
import logo from '../assets/logo-ezywe.webp';
import logoLight from '../assets/logo-ezywe-light.webp';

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

/**
 * Site logo (image). variant="light" is for dark backgrounds such as the footer:
 * the dark "Ezy" lettering is white there.
 */
export default function Brand({ name = 'EzyWe', variant = 'dark' }) {
  return (
    <Link to="/" className={`brand brand--${variant}`} aria-label={`${name} — home`}>
      <img className="brand__logo" src={variant === 'light' ? logoLight : logo} alt={name} width="480" height="146" />
    </Link>
  );
}
