import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import App from './App.jsx';
import { boot } from './lib/api.js';
import './styles.css';

const root = document.getElementById('root');
root.innerHTML = ''; // replace the server-rendered fallback

createRoot(root).render(
  <StrictMode>
    <BrowserRouter basename={boot.base || '/'}>
      <App />
    </BrowserRouter>
  </StrictMode>
);

// Hide the boot loader once the app has painted.
requestAnimationFrame(() => {
  const l = document.getElementById('ez-boot-loader');
  if (l) {
    l.classList.add('is-done');
    setTimeout(() => l.remove(), 500);
  }
});
