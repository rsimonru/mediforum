import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import copy from "rollup-plugin-copy-merge";

const targets = [
    // Vendor Extras
    {
        src: [
            // TinyMCE
            "node_modules/tinymce/*",
        ],
        dest: "public/build/tinymce",
    }
];

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Http/Livewire/**',
            ],
        }),
        copy({
            targets: [...targets],
            hook: "writeBundle",
        }),
    ],
});
