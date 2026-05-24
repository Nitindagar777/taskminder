const CACHE_NAME = 'taskminder-cache-v2';
const urlsToCache = [
  '/favicon.ico',
  '/manifest.json'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', event => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheWhitelist.indexOf(cacheName) === -1) {
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  // Check if this is an HTML navigation/page request
  const isHtmlRequest = event.request.mode === 'navigate' || 
                        (event.request.headers.get('accept') && 
                         event.request.headers.get('accept').includes('text/html'));

  if (isHtmlRequest) {
    // Network-First strategy for pages so dynamic data is always fresh when online
    event.respondWith(
      fetch(event.request)
        .then(response => {
          // Only cache successful GET requests
          if (response && response.status === 200 && response.type === 'basic') {
            const responseClone = response.clone();
            caches.open(CACHE_NAME).then(cache => {
              cache.put(event.request, responseClone);
            });
          }
          return response;
        })
        .catch(() => {
          // If offline, serve from cache if available
          return caches.match(event.request).then(cachedResponse => {
            if (cachedResponse) {
              return cachedResponse;
            }
            // Offline fallback
            return new Response('<h1>Offline</h1><p>Please check your connection.</p>', {
              headers: { 'Content-Type': 'text/html' }
            });
          });
        })
    );
  } else {
    // Cache-First strategy for static resources (CSS, JS, images, fonts)
    event.respondWith(
      caches.match(event.request)
        .then(response => {
          if (response) {
            return response;
          }
          return fetch(event.request);
        })
    );
  }
});
