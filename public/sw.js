const SEAKUMB_CACHE = 'graphtick-shell-v2';
const SEAKUMB_SHELL = [
  './offline.html',
  './assets/graphtick-logo.png',
  './assets/graphtick-logo.png',
  './assets/graphtick-logo.png',
  './assets/vendor/bootstrap.min.css',
  './assets/vendor/adminlte.min.css',
  './assets/vendor/fontawesome.min.css',
  './assets/vendor/jquery.min.js',
  './assets/vendor/bootstrap.bundle.min.js',
  './assets/vendor/adminlte.min.js',
  './assets/vendor/sweetalert2.all.min.js',
  './assets/vendor/chart.umd.min.js',
  './assets/vendor/html5-qrcode.min.js',
  './assets/webfonts/fa-brands-400.woff2',
  './assets/webfonts/fa-regular-400.woff2',
  './assets/webfonts/fa-solid-900.woff2'
];

self.addEventListener('install', event => {
  event.waitUntil(caches.open(SEAKUMB_CACHE).then(cache => cache.addAll(SEAKUMB_SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(key => (key.startsWith('graphtick-shell-') || key.startsWith('seakumb-shell-')) && key !== SEAKUMB_CACHE).map(key => caches.delete(key)))).then(() => self.clients.claim()));
});

self.addEventListener('fetch', event => {
  const request = event.request;
  if (request.method !== 'GET') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  if (url.pathname.endsWith('/index.php') || url.pathname.endsWith('/kiosk.php') || url.pathname.includes('/api/')) {
    if (request.mode === 'navigate') {
      event.respondWith(fetch(request).catch(() => caches.match('./offline.html')));
    }
    return;
  }
  if (request.mode === 'navigate') {
    event.respondWith(fetch(request).catch(() => caches.match('./offline.html')));
    return;
  }
  const isPublicStatic = url.pathname.includes('/assets/') || url.pathname.endsWith('/offline.html') || url.pathname.endsWith('/manifest.webmanifest');
  if (isPublicStatic && ['image', 'style', 'script', 'font', 'manifest'].includes(request.destination)) {
    event.respondWith(caches.match(request).then(cached => cached || fetch(request).then(response => {
      if (response.ok) {
        const copy = response.clone();
        caches.open(SEAKUMB_CACHE).then(cache => cache.put(request, copy));
      }
      return response;
    })));
  }
});
