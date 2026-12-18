import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { bunny, fontsource } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/passkeys.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
                fontsource('Source Serif 4', {
                    weights: [400, 600, 700],
                    styles: ['normal', 'italic'],
                    preload: [{ weight: 400 }],
                }),
                fontsource('Cinzel', {
                    weights: [500, 600],
                    preload: false,
                }),
                fontsource('Cormorant', {
                    weights: [500, 600],
                    preload: false,
                }),
                fontsource('Sacramento', {
                    preload: false,
                }),
                fontsource('Allura', {
                    preload: false,
                }),
            ],
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
