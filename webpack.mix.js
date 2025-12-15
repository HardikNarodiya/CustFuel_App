const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .vue({ version: 2 }) // Correctly sets Vue version 2
    .sass('resources/sass/app.scss', 'public/css')
   .sass('resources/sass/sb-admin.min.scss', 'public/css') // Fixed path
    .js('resources/js/sb-admin.min.js', 'public/js') // Fixed path
    .extract([
        'axios',
        'lodash',
        'vue',
        'vue-router',
        'vuex',
        'vue2-datatable-component',
        'vue-awesome-notifications',
        'vue-select',
        'vue-sweetalert2'
    ])
    .version();

mix.autoload({
    'jquery': ['$', 'window.jQuery', 'jQuery'],
    'moment': ['moment', 'window.moment']
});

mix.webpackConfig({
    resolve: {
        extensions: ['.js', '.json', '.vue', '.scss', '.sass']
    }
});


