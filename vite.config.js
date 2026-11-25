import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // app: 'resources/css/app.css',
                // // admin: 'resources/css/filament/admin/theme.css',
                // js: 'resources/js/app.js',
                // admin: 'vendor/resma/filament-awin-theme/resources/css/theme.css',
                'resources/css/app.css', 'resources/js/app.js',
                // 'vendor/osamanagi/filament-abyss-theme/resources/css/theme.css',
                // 'resources/css/filament/admin/theme.css',
                // 'vendor/resma/filament-awin-theme/resources/css/theme.css',
                // 'resources/css/filament-theme.css',
            ],
            refresh: true,
        }),
    ],
});
