import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '127.0.0.1',
        hmr: {
            host: '127.0.0.1',
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                'resources/views/**',
                'app/Livewire/**',
                'app/Filament/**',
                'routes/**',
            ],
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor-charts': ['apexcharts', 'chart.js'],
                    'vendor-editor': ['@tiptap/core', '@tiptap/starter-kit'],
                    'vendor-realtime': ['laravel-echo', 'pusher-js'],
                },
            },
        },
        chunkSizeWarningLimit: 1000,
    },
});
