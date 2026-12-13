import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { readdirSync } from 'node:fs';

const pages = readdirSync('resources/js/pages')
    .filter((file) => file.endsWith('.js'))
    .map((file) => `resources/js/pages/${file}`);

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', ...pages],
            refresh: true,
        }),
    ],
});
