import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/pages/home.css",
                "resources/css/pages/philosophy.css",
                "resources/css/pages/business.css",
                "resources/css/pages/company.css",
                "resources/css/pages/contact.css",
                "resources/js/app.js",
                "resources/js/pages/home.js",
                "resources/js/pages/philosophy.js",
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
