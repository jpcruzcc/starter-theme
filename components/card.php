<?php
if (!defined('ABSPATH')) {
    exit;
}

function starter_theme_card($args = []) {
    $defaults = [
        'image' => '',
        'title' => '',
        'excerpt' => '',
        'link' => '',
        'class' => '',
    ];
    $args = wp_parse_args($args, $defaults);
    ?>
    <article class="card <?php echo esc_attr($args['class']); ?>">
        <?php if ($args['image']) : ?>
            <div class="card-image">
                <a href="<?php echo esc_url($args['link']); ?>">
                    <img src="<?php echo esc_url($args['image']); ?>" alt="<?php echo esc_attr($args['title']); ?>" loading="lazy" />
                </a>
            </div>
        <?php endif; ?>
        <div class="card-content">
            <h3 class="card-title">
                <a href="<?php echo esc_url($args['link']); ?>">
                    <?php echo esc_html($args['title']); ?>
                </a>
            </h3>
            <p class="card-excerpt"><?php echo esc_html($args['excerpt']); ?></p>
        </div>
    </article>
    <?php
}