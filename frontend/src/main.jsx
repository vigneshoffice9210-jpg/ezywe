import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import { Provider } from 'react-redux';
import { store, startPrefetching } from './store/index.js';
import App from './App.jsx';
import { boot } from './lib/boot.js';
import { loadView } from './views.js';
import './styles.css';

const root = document.getElementById('root');

function mount() {
  root.innerHTML = ''; // replace the server-rendered fallback
  createRoot(root).render(
    <StrictMode>
      <Provider store={store}>
        <BrowserRouter basename={boot.base || '/'}>
          <App />
        </BrowserRouter>
      </Provider>
    </StrictMode>
  );
}

// Load this page's layout first, so the server-rendered page stays visible until React can show it.
loadView(boot.initial?.type || 'page').then(mount, mount);

// Preload pages the visitor is about to open (links on hover/focus/touch, menu pages when idle).
startPrefetching();

// Hide the boot loader once the app has painted.
requestAnimationFrame(() => {
  const l = document.getElementById('ez-boot-loader');
  if (l) {
    l.classList.add('is-done');
    setTimeout(() => l.remove(), 500);
  }
});
