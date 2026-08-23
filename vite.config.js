import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

// Laravel + React, single project.
// `npm run dev` starts the Vite dev server; Laravel's @vite directive in the
// blade view automatically points the browser at it (HMR) while the page
// itself is still served by Laravel (php artisan serve). Because everything
// loads under the same Laravel origin, fetch('/api/...') calls, the session
// cookie, and CSRF-exempt /api/* routes all just work with zero CORS setup.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/main.jsx'],
            refresh: true,
        }),
        react(),
    ],
});
