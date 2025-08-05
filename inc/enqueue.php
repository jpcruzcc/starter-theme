<?php
function starter_theme_enqueue_scripts()
{
    // Caminho físico (no servidor) e URL (para o navegador)
    $main_css_path = get_template_directory() . '/dist/css/main.css';
    $main_css_uri = get_template_directory_uri() . '/dist/css/main.css';

    $main_js_path = get_template_directory() . '/assets/js/menu.js';
    $main_js_uri = get_template_directory_uri() . '/assets/js/menu.js';

    // Swiper (ajuste o caminho se necessário)
    $swiper_css_uri = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css';
    $swiper_js_uri = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js';

    // Enfileira o CSS principal
    if (file_exists($main_css_path)) {
        wp_enqueue_style(
            'starter-theme-style',
            $main_css_uri,
            [],
            filemtime($main_css_path)
        );
    }

    // Enfileira o CSS do Swiper
    wp_enqueue_style(
        'swiper-style',
        $swiper_css_uri,
        [],
        null
    );

    // Enfileira o JS do Swiper
    wp_enqueue_script(
        'swiper-js',
        $swiper_js_uri,
        [],
        null,
        true
    );

    // Enfileira o JS principal/menu
    if (file_exists($main_js_path)) {
        wp_enqueue_script(
            'starter-theme-js',
            $main_js_uri,
            ['jquery', 'swiper-js'],
            filemtime($main_js_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'starter_theme_enqueue_scripts');
