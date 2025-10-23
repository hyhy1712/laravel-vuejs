import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path';
import vueJsx from '@vitejs/plugin-vue-jsx';

export default defineConfig({
    define: {
        __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: false
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'localhost',
        }
    },
    plugins: [
        vueJsx(),
        laravel([
            'resources/js/app.js',
            'resources/css/app.css',
            'resources/css/variable.css'
        ]),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: [
            {find: '@', replacement: path.resolve(__dirname, './resources/js')},
            {find: '@assets', replacement: path.resolve(__dirname, './resources')}
        ],
    }
});
