import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "public/css/style.css",
                "public/css/menu.css",
                "resources/css/app.css",
                "resources/css/app.scss",
                "resources/css/estilos.css",
                "resources/css/fonts.css",
                "resources/js/app.js",
                "resources/js/closemenuhome",
                "resources/js/dark-light-mode",
                "resources/js/menu-admin-hide",
                "resources/js/password-show-hide",
                "resources/js/section-calificaciones-general-public-student",
                "resources/js/back-cedula-public-studens",
                "resources/js/modales",
                "resources/js/autocompletado-carrera",
                "resources/js/autocompletado-nucleos",
                "resources/js/app.jsx",
                "resources/js/chart.js",
                "resources/js/modalesmultiples.js",
                "resources/js/imageUpload.js",
                // "resources/js/fabricjs/index.min.js",
                // "resources/js/fabricjs/index.min.js.map",
                // "resources/js/fabricjs/index.min.mjs",
                // "resources/js/fabricjs/index.min.mjs.map",
                // "resources/js/fabricjs/index.mjs",
                // "resources/js/fabricjs/index.mjs.map",
                // "resources/js/fabricjs/index.node.mjs",
                // "resources/js/fabricjs/index.node.mjs.map",
            ],
            refresh: true,
        }),
    ],
    assetsInclude: ['**/*.ufm'],
});
