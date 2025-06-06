import path from 'path';
import { defineConfig } from 'vite';
import FullReload from 'vite-plugin-full-reload';
import fs from 'fs-extra';

const root = path.resolve(__dirname, 'src');
const themeDir = path.resolve(__dirname, 'html/webapp/wp-content/themes/willtec-work');

export default defineConfig(({ mode }) => ({
    root,
    base: './',
    server: {
        origin: 'http://localhost:5173',
        port: 5173,
    },
    build: {
        outDir: path.resolve(__dirname, 'html/webapp/wp-content/themes/willtec-work/'), // 出力先ディレクトリ
        assetsDir: './assets',
        emptyOutDir: false,
        manifest: true,
        rollupOptions: {
            input: {
                main: './src/scripts/main.js', // エントリーポイントを指定
            },
            output: {
                entryFileNames: 'scripts/[name].[hash].js',
                chunkFileNames: 'scripts/chunks/[name].js',
            },
        },
    },
    css: {
        devSourcemap: mode === 'development', // 開発モードのみソースマップを有効化
    },
    plugins: [
        FullReload(['./html/webapp/wp-content/**/*.php']), // PHPファイルの変更を監視
        {
            name: 'clean-old-assets',
            apply: 'build',
            buildStart() {
                // 古いビルド成果物を削除
                const assetsDir = path.resolve(themeDir, 'assets');
                const scriptsDir = path.resolve(themeDir, 'scripts');
                const manifestFile = path.resolve(themeDir, 'manifest.json');

                [assetsDir, scriptsDir, manifestFile].forEach((target) => {
                    if (fs.existsSync(target)) {
                        fs.removeSync(target);
                    }
                });
            },
        },
    ],
    resolve: {
        alias: {
            '@imgs': path.resolve(root, 'assets'),
        },
    },
}));
