import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { viteStaticCopy } from 'vite-plugin-static-copy';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/admin.css',
                'resources/css/styles.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/main.js',
                'resources/js/offer-detail.js',
            ],
            refresh: true,
        }),
        viteStaticCopy({
            targets: [
                {
                    src: 'resources/img/*',
                    dest: 'img'
                }
            ]
        })
    ],
});
