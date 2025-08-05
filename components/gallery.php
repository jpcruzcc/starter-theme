<?php
if (!defined('ABSPATH')) {
    exit;
}

// Example gallery with masonry layout and lightbox (requires JS integration)
function starter_theme_gallery($images = []) {
    if (empty($images)) {
        return;
    }
    ?>
    <div class="gallery masonry-gallery" role="list">
        <?php foreach ($images as $image) : ?>
            <a href="<?php echo esc_url($image['url']); ?>" class="gallery-item" data-lightbox="gallery" role="listitem" tabindex="0">
                <img src="<?php echo esc_url($image['sizes']['medium']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy" />
            </a>
        <?php endforeach; ?>
    </div>
    <?php
}