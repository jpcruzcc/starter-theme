<?php
// Suporte a recursos do tema
function starter_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    // Exemplo: register_nav_menus(array('primary' => __('Menu Principal', 'starter-theme')));
}
add_action('after_setup_theme', 'starter_theme_setup');

// Registrar áreas de widgets
function starter_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Principal', 'starter-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Adicione widgets aqui.', 'starter-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'starter_theme_widgets_init');