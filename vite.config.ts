import { fileURLToPath, URL } from 'node:url';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';
import laravel from 'laravel-vite-plugin';
import inertia from '@inertiajs/vite';
import { defineConfig, loadEnv } from 'vite';

export default defineConfig(({ command, isSsrBuild, mode }) => {
    const env = loadEnv(mode, process.cwd(), 'VITE_');

    const host = env['VITE_HOST'] || '127.0.0.1';
    const port = Number(env['VITE_PORT'] || 5173);
    const strictPort = env['VITE_STRICT_PORT'] !== 'false';

    return {
        base: command === 'build' ? '/build/' : '/',

        // ====================================================
        // PLUGINS
        // ====================================================

        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.tsx',
                    'resources/css/filament/admin/theme.css',
                    'resources/js/filament/guias/index.ts',
                ],

                ssr: 'resources/js/entry-server.tsx',
                ssrOutputDirectory: 'bootstrap/ssr',

                refresh: true,
                detectTls: false,
            }),

            react({
                exclude: [
                    /\/node_modules\//,
                    /\/\.local\//,
                ],
            }),

            tailwindcss({
                optimize: false,
            }),

            inertia(),
        ],

        // ====================================================
        // ALIAS
        // ====================================================

        resolve: {
            alias: {
                '@': fileURLToPath(
                    new URL('./resources/js', import.meta.url),
                ),
            },
        },

        // ====================================================
        // SERVIDOR DE DESARROLLO
        // ====================================================

        server: {
            host,
            port,
            strictPort,

            origin: `http://${host}:${port}`,

            cors: {
                origin: [
                    'https://hotel-bugambilia.test:8443',
                    'http://hotel-bugambilia.test',
                    'http://127.0.0.1:8000',
                    'http://localhost:8000',
                ],
            },

            ws: {
                host,
                protocol: 'ws',
                clientPort: port,
            },

            watch: {
                ignored: [
                    '**/.local/**',
                    '**/storage/**',
                    '**/bootstrap/cache/**',
                    '**/public/build/**',
                    '**/vendor/**',
                    '**/.git/**',
                    '**/.idea/**',
                ],
            },
        },

        // ====================================================
        // COMPILACION DE PRODUCCION
        // ====================================================

        build: {
            sourcemap: false,
            reportCompressedSize: false,

            minify: true,
            cssMinify: true,
            cssCodeSplit: true,

            rollupOptions: {
                output: isSsrBuild
                    ? {}
                    : {
                        manualChunks(id) {
                            const moduleId = id.replace(/\\/g, '/');

                            if (!moduleId.includes('/node_modules/')) {
                                return;
                            }

                            if (moduleId.includes('/driver.js/')) {
                                return 'driver';
                            }

                            if (moduleId.includes('/lucide-react/')) {
                                return 'vendor-icons';
                            }

                            if (moduleId.includes('/@inertiajs/')) {
                                return 'vendor-inertia';
                            }

                            if (
                                moduleId.includes('/react/') ||
                                moduleId.includes('/react-dom/') ||
                                moduleId.includes('/scheduler/')
                            ) {
                                return 'vendor-react';
                            }

                            return 'vendor';
                        },
                    },
            },
        },
    };
});