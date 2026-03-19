<?php
/*
Plugin Name: RikoDev Plugin
Description: Plugin évolutif avec shortcodes
Version: 1.0
Author: RikoDev
*/

// 📁 Carregar shortcodes automaticamente
$shortcodes_path = plugin_dir_path(__FILE__) . 'shortcodes/';

foreach (glob($shortcodes_path . '*.php') as $file) {
    require_once $file;
}

// 🎨 Carregar TODOS os CSS (global por último)
function rikodev_load_all_styles() {

    $css_path = plugin_dir_path(__FILE__) . 'assets/css/';
    $css_url  = plugin_dir_url(__FILE__) . 'assets/css/';

    $files = glob($css_path . '*.css');

    if (!$files) return;

    // 🔥 força global.css carregar por último
    usort($files, function($a, $b) {
        return (strpos($a, 'global.css') === false) ? -1 : 1;
    });

    foreach ($files as $file) {

        $filename = basename($file);
        $handle = 'rikodev-' . str_replace('.css', '', $filename);

        wp_enqueue_style(
            $handle,
            $css_url . $filename,
            [],
            filemtime($file)
        );
    }
}

add_action('wp_enqueue_scripts', 'rikodev_load_all_styles', 20);

function rikodev_load_scripts() {

    wp_enqueue_script(
        'rikodev-animations',
        plugin_dir_url(__FILE__) . 'assets/js/animations.js',
        [],
        false,
        true
    );
}

add_action('wp_enqueue_scripts', 'rikodev_load_scripts');