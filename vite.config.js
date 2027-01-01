import jigsaw from '@tighten/jigsaw-vite-plugin';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite'

export default defineConfig(({ command }) => ({
    // CSS url() paths have to match where Jigsaw publishes the built assets.
    base: command === 'build' ? '/assets/build/' : '/',
    plugins: [
        jigsaw({
            input: ['source/_assets/js/main.js', 'source/_assets/css/main.css'],
            refresh: true,
        }),
        tailwindcss()
    ],
}));
