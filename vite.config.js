import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import react from "@vitejs/plugin-react";

export default defineConfig({
    server: {
        host: "127.0.0.1",
        port: 5173,
        strictPort: true,
        cors: {
            origin: [
                "http://127.0.0.1:8000",
                "http://localhost:8000",
            ],
        },
        hmr: {
            host: "127.0.0.1",
            protocol: "ws",
            port: 5173,
        },
    },
    plugins: [
        react(),
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/js/app.jsx",
            ],
            refresh: true,
        }),
    ],
});
