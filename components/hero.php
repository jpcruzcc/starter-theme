<?php
if (!defined('ABSPATH')) {
    exit;
}

$hero_image = starter_theme_get_option('hero_image');
$hero_title = starter_theme_get_option('hero_title', get_bloginfo('name'));
$hero_subtitle = starter_theme_get_option('hero_subtitle', get_bloginfo('description'));
$hero_cta = starter_theme_get_option('hero_cta');

?>

<section class="hero-section" style="background-image: url('<?php echo esc_url($hero_image); ?>');" role="banner" aria-label="<?php echo esc_attr($hero_title); ?>">
    <div class="container">
        <h1><?php echo esc_html($hero_title); ?></h1>
        <p><?php echo esc_html($hero_subtitle); ?></p>
        <?php if ($hero_cta && !empty($hero_cta['url'])) : ?>
            <a href="<?php echo esc_url($hero_cta['url']); ?>" class="btn btn-primary" target="<?php echo esc_attr($hero_cta['target'] ?: '_self'); ?>">
                <?php echo esc_html($hero_cta['title']); ?>
            </a>
        <?php endif; ?>
    </div>
</section>