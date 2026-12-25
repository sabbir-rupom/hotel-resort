import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { viteStaticCopy } from 'vite-plugin-static-copy';
import path from 'node:path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Admin assets
                'resources/admin/sass/main.scss',
                'resources/admin/js/main.js',
                'resources/admin/js/dashboard.js',
                'resources/admin/js/form-generator.js',
                'resources/admin/js/menu-dnd-form.js',

                // Frontend assets
                'resources/frontend/sass/styles.scss',
                'resources/frontend/js/scripts.js',
                'resources/frontend/js/home.js',
                'resources/frontend/js/range-slider.js',
                'resources/frontend/js/hotel-room.js',
                'resources/frontend/js/payment.js',
                'resources/frontend/js/auth.js',
            ],
            refresh: true,
        }),
        viteStaticCopy({
            targets: [
                { src: 'resources/global/css', dest: 'assets', rename: { stripBase: 2 } },
                { src: 'resources/global/js', dest: 'assets', rename: { stripBase: 2 } },
                { src: 'resources/global/fonts', dest: 'assets', rename: { stripBase: 2 } },
                { src: 'resources/global/webfonts', dest: 'assets', rename: { stripBase: 2 } },
                { src: 'resources/frontend/vendor', dest: 'assets', rename: { stripBase: 2 } },
            ],
        }),
    ],
    resolve: {
        alias: {
            '~bootstrap': path.resolve(import.meta.dirname, 'node_modules/bootstrap'),
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                // Bootstrap 5.3 still relies on the legacy Sass API; silence its noise until Bootstrap 6.
                quietDeps: true,
                silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'if-function'],
            },
        },
    },
});
