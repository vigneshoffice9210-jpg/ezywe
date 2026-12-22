// Page layouts, each in its own file that loads only when needed (code splitting).
// Preloading a link (see store/index.js) also preloads the layout it needs,
// so clicking still opens the page instantly.
const loaders = {
  home: () => import('./pages/Home.jsx'),
  courses: () => import('./pages/Courses.jsx'),
  category: () => import('./pages/Courses.jsx'),
  course: () => import('./pages/Course.jsx'),
  blog: () => import('./pages/Blog.jsx'),
  post: () => import('./pages/Post.jsx'),
  page: () => import('./pages/Page.jsx'),
  about: () => import('./pages/About.jsx'),
  contact: () => import('./pages/Contact.jsx'),
  corporate: () => import('./pages/Corporate.jsx'),
  placements: () => import('./pages/Placements.jsx'),
  404: () => import('./pages/NotFound.jsx'),
};

const ready = {};
const pending = {};

const keyOf = (type) => (loaders[type] ? String(type) : 'page');

/** The layout component for a page type, or null if its file hasn't loaded yet. */
export function getView(type) {
  return ready[keyOf(type)] || null;
}

/** Load the layout for a page type (once); resolves to the component. */
export function loadView(type) {
  const k = keyOf(type);
  if (ready[k]) return Promise.resolve(ready[k]);
  pending[k] = pending[k] || loaders[k]().then((m) => (ready[k] = m.default)).catch((e) => { delete pending[k]; throw e; });
  return pending[k];
}
