// Applies the SEO payload (from Yoast via the API) to <head> on client-side navigation.

function setMeta(attr, key, value) {
  let el = document.head.querySelector(`meta[${attr}="${key}"]`);
  if (!value) {
    if (el) el.remove();
    return;
  }
  if (!el) {
    el = document.createElement('meta');
    el.setAttribute(attr, key);
    document.head.appendChild(el);
  }
  el.setAttribute('content', value);
}

function setLink(rel, href) {
  let el = document.head.querySelector(`link[rel="${rel}"]`);
  if (!href) {
    if (el) el.remove();
    return;
  }
  if (!el) {
    el = document.createElement('link');
    el.setAttribute('rel', rel);
    document.head.appendChild(el);
  }
  el.setAttribute('href', href);
}

export function applySeo(seo) {
  if (!seo) return;
  if (seo.title) document.title = decode(seo.title);
  setMeta('name', 'description', seo.description);
  setMeta('name', 'robots', seo.robots);
  setLink('canonical', seo.canonical);
  const og = seo.og || {};
  setMeta('property', 'og:type', og.type);
  setMeta('property', 'og:title', og.title || seo.title);
  setMeta('property', 'og:description', og.description || seo.description);
  setMeta('property', 'og:url', og.url || seo.canonical);
  setMeta('property', 'og:image', og.image);
  setMeta('property', 'og:site_name', og.site_name);

  // Replace Yoast's JSON-LD graph with the one for the new page.
  document.head.querySelectorAll('script.yoast-schema-graph, script[data-ez-schema]').forEach((s) => s.remove());
  if (seo.schema) {
    const s = document.createElement('script');
    s.type = 'application/ld+json';
    s.className = 'yoast-schema-graph';
    s.dataset.ezSchema = '1';
    s.textContent = JSON.stringify(seo.schema);
    document.head.appendChild(s);
  }
}

function decode(str) {
  const t = document.createElement('textarea');
  t.innerHTML = str;
  return t.value;
}
