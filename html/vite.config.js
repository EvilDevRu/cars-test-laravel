import {defineConfig, loadEnv} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({command, mode}) => {
    const env = loadEnv(mode, process.cwd(), '');
    const conf = {
        plugins: [
            laravel({
                ssr: false,
                input: [
                    'resources/js/app.js',
                ],
                refresh: true,
            }),
        ],
    };

    if (mode !== 'production' && env.VITE_ASSET_URL) {
        conf.server = {
            origin: env.VITE_ASSET_URL,
            host: '0.0.0.0',
            port: 5173,
            cors: true,
        };
    }

    return conf;
})
