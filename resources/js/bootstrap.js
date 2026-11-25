import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

/**
 * Axios mengirim permintaan dari halaman ke Laravel.
 * Untuk perlindungan CSRF, Axios membaca kuki XSRF-TOKEN
 * dan meneruskan nilainya melalui header permintaan.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Contoh konfigurasi Laravel Echo untuk menerima peristiwa
 * yang disiarkan oleh server. Aktifkan koneksi ini hanya
 * jika aplikasi memakai layanan siaran waktu nyata.
 */

// import Echo from 'laravel-echo';

// import Pusher from 'pusher-js';
// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
//     wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
//     wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
//     forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
//     enabledTransports: ['ws', 'wss'],
// });
