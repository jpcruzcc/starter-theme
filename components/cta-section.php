<?php
if (!defined('ABSPATH')) {
    exit;
}

function starter_theme_cta_section($args = []) {
    $defaults = [
        'title' => '',
        'text' => '',
        'button_text' => '',
        'button_url' => '',
        'class' => '',
    ];
    $args = wp_parse_args($args, $defaults);
    ?>
    <section class="cta-section <?php echo esc_attr($args['class']); ?>">
        <div class="container">
            <h2><?php echo esc_html($args['title']); ?></h2>
            <p><?php echo esc_html($args['text']); ?></p>
            <?php if ($args['button_text'] && $args['button_url']) : ?>
                <a href="<?php echo esc_url($args['button_url']); ?>" class="btn btn-primary">
                    <?php echo esc_html($args['button_text']); ?>
                </a>
            <?php endif; ?>
        </div>
    </section>
    <?php
}