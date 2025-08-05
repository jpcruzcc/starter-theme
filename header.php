<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link screen-reader-text" href="#site-navigation"><?php esc_html_e('Pular para o menu', 'starter-theme'); ?></a>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Pular para o conteúdo', 'starter-theme'); ?></a>

<header id="masthead" class="site-header" role="banner">
    <div class="container header-container">
        <div class="site-branding">
            <?php
            if (function_exists('the_custom_logo') && has_custom_logo()) {
                the_custom_logo();
            } else { ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <span class="site-title"><?php bloginfo('name'); ?></span>
                </a>
            <?php } ?>
        </div>

        <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Menu principal', 'starter-theme'); ?>">
            <?php
            require_once get_template_directory() . '/inc/walkers/class-main-walker.php';
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'walker'         => new Main_Walker(),
                'depth'          => 3,
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

        <!-- Botão do menu mobile -->
        <button id="mobile-menu-toggle" class="mobile-menu-toggle" aria-controls="mobile-menu" aria-expanded="false">
          <span class="hamburger">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
          </span>
          <span class="screen-reader-text">Abrir menu mobile</span>
        </button>
    </div>

    <!-- Menu Mobile -->
    <nav id="mobile-menu" class="mobile-navigation" role="navigation" aria-label="<?php esc_attr_e('Menu mobile', 'starter-theme'); ?>" hidden>
        <?php
        require_once get_template_directory() . '/inc/walkers/class-mobile-walker.php';
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id'        => 'mobile-menu-list',
            'container'      => false,
            'walker'         => new Mobile_Walker(),
            'depth'          => 3,
            'fallback_cb'    => false,
        ));
        ?>
    </nav>

    <div class="mobile-overlay" id="mobile-overlay"></div>
</header>

<main id="content" class="site-content" tabindex="-1"></main>