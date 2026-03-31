import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: 'https://dorb-logistics.ddev.site:5173',
        cors: {
            origin: 'https://dorb-logistics.ddev.site',
        },
        hmr: {
            host: 'dorb-logistics.ddev.site',
            protocol: 'wss',
            port: 5173,
        },
    },
    plugins: [
        tailwindcss(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
