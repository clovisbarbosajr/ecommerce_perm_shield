const mix = require('laravel-mix');
require('laravel-mix-purgecss');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [])
    .styles([
        'public/template/rs-plugin/css/settings.css',
        'public/template/css/slider-arrows.css',
        'public/template/css/bootstrap.min.css',
        'public/template/css/font-awesome.min.css',
        'public/template/css/ionicons.min.css',
        'public/template/css/main.css',
        'public/template/css/style.css',
        'public/template/css/responsive.css'
    ], 'public/css/template.css')
    .scripts([
        'public/template/js/modernizr.js',
        'public/template/js/jquery-1.11.3.min.js',
        'public/template/js/bootstrap.min.js',
        'public/template/js/own-menu.js',
        'public/template/js/jquery.lighter.js',
        'public/template/js/owl.carousel.min.js',
        'public/template/rs-plugin/js/jquery.tp.t.min.js',
        'public/template/rs-plugin/js/jquery.tp.min.js',
        'public/template/js/main.js'
    ], 'public/js/template.js')
    .extract(['jquery', 'bootstrap'])
    .purgeCss({
        enabled: mix.inProduction(),
        folders: ['resources/views', 'resources/js'],
        extensions: ['html','js','php','vue']
    })
    .version();

// Copiar diretório de fontes do template para public/fonts
mix.copyDirectory('public/template/fonts', 'public/fonts');
