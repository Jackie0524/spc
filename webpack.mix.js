const mix = require("laravel-mix");
const path = require('path');
const ImageminPlugin = require("imagemin-webpack-plugin").default;

mix
    .js("src/main.js", "dist/js")
    .setPublicPath("dist")
    .sass("src/assets/sass/app.scss", "dist/css")
    .options({
        processCssUrls: false,
    })
    .copyDirectory("public/**/*.html", "dist")
    .copyDirectory("public/**/*.php", "dist")
    .webpackConfig({
        plugins: [
            new ImageminPlugin({
                test: /\.(jpe?g|png|gif|svg|ico)$/i,
                pngquant: {
                    quality: "80",
                },
            }),
        ],
        resolve: {
            alias: {
                'jquery': path.join(__dirname, 'node_modules', 'jquery/dist/jquery')
            }
        },
    })
    .copyDirectory("src/assets/images", "dist/images")
    .copyDirectory("src/assets/pdf", "dist/pdf")
    .disableNotifications()
    .disableSuccessNotifications()
    .browserSync({
        proxy: false,
        server: {
            baseDir: "dist",
        },
        port: 8000,
        files: ["dist/**/*"],
        reloadDebounce: 1000, // 10000ミリ秒のディレイ後にリロード
    });
