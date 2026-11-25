import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/admin/dashboard.js',
                'resources/js/admin/car-photos.js',
                'resources/js/admin/reports.js',
                'resources/js/frontend/cars.js',
                'resources/js/frontend/orders.js',
                'resources/js/frontend/reviews.js',
            ],
            refresh: true,
        }),
    ],
});
