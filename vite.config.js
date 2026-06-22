import { defineConfig } from 'vite';
import RetailEase from 'RetailEase-vite-plugin';

export default defineConfig({
    plugins: [
        RetailEase({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
