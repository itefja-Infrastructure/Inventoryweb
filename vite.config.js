import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            buildDirectory: 'dist',
            refresh: true,
        }),
    ],
    build: {
    outDir: 'public/dist',  // penting: keluaran masuk ke public/dist
    manifest: true,
  },
});
