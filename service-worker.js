const CACHE = 'simaservis-v1';
const BASE = new URL('./', self.location).pathname;

const SHELL = [
  'cek.php',
  'manifest.json',
  'public/css/app.css',
  'public/css/image/TeknoFix-Logo-Horizontal.png',
  'public/css/image/TeknoFix-Icon.png',
  'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
  'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'
];

self.addEventListener('install', e => {
  e.waitUntil(
    caches.open(CACHE).then(c =>
      Promise.all(SHELL.map(u => c.add(u).catch(() => {})))
    )
  );
  self.skipWaiting();
});

self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys()
      .then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

async function networkFirst(req, fallbackKey) {
  const cache = await caches.open(CACHE);
  try {
    const res = await fetch(req);
    if (res.ok) {
      cache.put(req, res.clone());
      if (fallbackKey) cache.put(fallbackKey, res.clone());
    }
    return res;
  } catch (err) {
    return (await cache.match(req))
      || (fallbackKey && await cache.match(fallbackKey))
      || Response.error();
  }
}

async function staleWhileRevalidate(req) {
  const cache = await caches.open(CACHE);
  const cached = await cache.match(req);
  const jaringan = fetch(req)
    .then(res => {
      if (res.ok || res.type === 'opaque') cache.put(req, res.clone());
      return res;
    })
    .catch(() => cached);
  return cached || jaringan;
}

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);

  if (url.origin === self.location.origin) {
    const path = url.pathname.slice(BASE.length);

    if (path.startsWith('api/tiket/')) return e.respondWith(networkFirst(req));
    if (path === 'cek.php') return e.respondWith(networkFirst(req, 'cek.php'));
    if (path.startsWith('public/') || path === 'manifest.json') {
      return e.respondWith(staleWhileRevalidate(req));
    }
    return; // login, dashboard, dll TIDAK di-cache (isinya data internal)
  }

  if (url.hostname === 'cdn.jsdelivr.net') {
    e.respondWith(staleWhileRevalidate(req));
  }
});