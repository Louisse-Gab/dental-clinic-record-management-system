import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // theme.css = DENTALLY colors (CSS variables); load it before app.css.
            input: ['resources/css/theme.css', 'resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
