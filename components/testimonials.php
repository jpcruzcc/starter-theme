<?php
if (!defined('ABSPATH')) {
    exit;
}

// Testimonials slider using Swiper.js
function starter_theme_testimonials_slider($testimonials = []) {
    if (empty($testimonials)) {
        return;
    }
    ?>
    <div class="testimonials-slider swiper" aria-label="<?php esc_attr_e('Testimonials Slider', 'starter-theme'); ?>">
        <div class="swiper-wrapper">
            <?php foreach ($testimonials as $testimonial) : ?>
                <div class="swiper-slide testimonial-slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr($testimonial['title']); ?>">
                    <blockquote>
                        <p><?php echo esc_html($testimonial['content']); ?></p>
                        <footer>
                            <cite><?php echo esc_html($testimonial['title']); ?></cite>
                        </footer>
                    </blockquote>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev" aria-label="<?php esc_attr_e('Previous testimonial', 'starter-theme'); ?>"></div>
        <div class="swiper-button-next" aria-label="<?php esc_attr_e('Next testimonial', 'starter-theme'); ?>"></div>
    </div>
    <?php
}