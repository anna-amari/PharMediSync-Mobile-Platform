<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    // Serves the customer PWA shell
    public function customer()
    {
        return view('pwa_shell');
    }

    // Serves the staff PWA shell (same shell, role selected inside JS)
    public function staff()
    {
        return view('pwa_shell');
    }

    // Serves manifest.json for PWA install
    public function manifest()
    {
        $this->response->setHeader('Content-Type', 'application/manifest+json');
        return $this->response->setBody(json_encode([
            'name'             => 'PharMediSync',
            'short_name'       => 'PharMedi',
            'start_url'        => base_url(),
            'display'          => 'standalone',
            'background_color' => '#1A1A2E',
            'theme_color'      => '#E8284B',
            'icons'            => [
                ['src' => base_url('images/robinrose.png'), 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => base_url('images/robinrose.png'), 'sizes' => '512x512', 'type' => 'image/png'],
            ],
        ]));
    }

    // Serves the service worker JS
    public function sw()
    {
        $this->response->setHeader('Content-Type', 'application/javascript');
        $this->response->setHeader('Service-Worker-Allowed', '/');

        $js = <<<JS
const CACHE = 'pharmedisync-v1';
const ASSETS = [
  '/',
  '/manifest.json',
];

self.addEventListener('install', e => {
  e.waitUntil(
    caches.open(CACHE).then(c => c.addAll(ASSETS))
  );
  self.skipWaiting();
});

self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', e => {
  if (e.request.method !== 'GET') return;
  e.respondWith(
    fetch(e.request)
      .then(res => {
        const clone = res.clone();
        caches.open(CACHE).then(c => c.put(e.request, clone));
        return res;
      })
      .catch(() => caches.match(e.request))
  );
});
JS;

        return $this->response->setBody($js);
    }
}