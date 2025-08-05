<?php
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title'    => __('Theme Setup', 'starter-theme'),
        'menu_title'    => __('Theme Setup', 'starter-theme'),
        'menu_slug'     => 'theme-setup',
        'capability'    => 'edit_theme_options',
        'redirect'      => false
    ));
}