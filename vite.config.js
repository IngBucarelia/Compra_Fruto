import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/offline-app.js',
                'resources/css/app.css'
            ],
            refresh: true,
        }),
    ],
    build: {
        // 🔥 Dividir en chunks para reducir tamaño
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules')) {
                        // Librerías de terceros separadas
                        if (id.includes('vue')) {
                            return 'vendor-vue';
                        }
                        if (id.includes('axios')) {
                            return 'vendor-axios';
                        }
                        if (id.includes('bootstrap')) {
                            return 'vendor-bootstrap';
                        }
                        return 'vendor';
                    }
                    // Archivos de la aplicación
                    if (id.includes('resources/js/offline-app.js')) {
                        return 'offline-app';
                    }
                    if (id.includes('resources/js/app.js')) {
                        return 'app';
                    }
                },
                // 🔥 Nombres de archivos con hash para caché
                entryFileNames: 'assets/[name].[hash].js',
                chunkFileNames: 'assets/[name].[hash].js',
                assetFileNames: 'assets/[name].[hash].[ext]',
            },
        },
        // 🔥 Optimizaciones
        minify: 'esbuild',
        sourcemap: false,
        chunkSizeWarningLimit: 1000,
        cssCodeSplit: true,
    },
    server: {
        hmr: {
            host: 'localhost',
        },
    },
    resolve: {
        alias: {
            '@': '/resources/js',
            '~': '/resources',
        },
    },
})