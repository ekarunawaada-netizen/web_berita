import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// ================================
// AXIOS SETUP
// ================================
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF Token
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

// ================================
// LARAVEL ECHO + PUSHER (Real-time)
// ================================
window.Pusher = Pusher;

const pusherKey    = import.meta.env.VITE_PUSHER_APP_KEY;
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'ap1';

if (pusherKey && pusherKey !== 'your-pusher-app-key') {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey,
        cluster: pusherCluster,
        wsHost: import.meta.env.VITE_PUSHER_HOST ?? `ws-${pusherCluster}.pusher.com`,
        wsPort: parseInt(import.meta.env.VITE_PUSHER_PORT ?? '443'),
        wssPort: parseInt(import.meta.env.VITE_PUSHER_PORT ?? '443'),
        forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
    });

    // Subscribe to public news channel
    window.Echo.channel('public.news')
        .listen('ArticlePublished', (event) => {
            console.log('[Echo] New article published:', event.article?.title);

            // Show real-time toast
            window.showToast(
                '⚡ Berita Baru Tersedia',
                event.article?.title ?? 'Artikel baru telah dipublikasikan',
                'live'
            );

            // Notify Livewire NewsGrid component
            window.Livewire?.dispatch('echo:public.news,ArticlePublished', event);
        });
} else {
    console.info('[BeritaAI] Pusher not configured — real-time updates disabled.');
}
