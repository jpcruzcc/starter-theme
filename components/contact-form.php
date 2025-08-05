<?php
if (!defined('ABSPATH')) {
    exit;
}

// Simple contact form template (you can extend with validation and AJAX)
function starter_theme_contact_form() {
    ?>
    <form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
        <input type="hidden" name="action" value="starter_theme_contact_form_submit">
        <?php wp_nonce_field('starter_theme_contact_form', 'starter_theme_contact_nonce'); ?>

        <label for="name"><?php esc_html_e('Name', 'starter-theme'); ?></label>
        <input type="text" id="name" name="name" required aria-required="true" />

        <label for="email"><?php esc_html_e('Email', 'starter-theme'); ?></label>
        <input type="email" id="email" name="email" required aria-required="true" />

        <label for="message"><?php esc_html_e('Message', 'starter-theme'); ?></label>
        <textarea id="message" name="message" rows="5" required aria-required="true"></textarea>

        <button type="submit" class="btn btn-primary"><?php esc_html_e('Send', 'starter-theme'); ?></button>
    </form>
    <?php
}

// Handle form submission (add to inc/helpers.php or a new file)
add_action('admin_post_nopriv_starter_theme_contact_form_submit', 'starter_theme_handle_contact_form');
add_action('admin_post_starter_theme_contact_form_submit', 'starter_theme_handle_contact_form');

function starter_theme_handle_contact_form() {
    if (!isset($_POST['starter_theme_contact_nonce']) || !wp_verify_nonce($_POST['starter_theme_contact_nonce'], 'starter_theme_contact_form')) {
        wp_die(__('Security check failed', 'starter-theme'));
    }

    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        wp_redirect(wp_get_referer() . '?contact=error');
        exit;
    }

    // Send email (customize recipient)
    $to = get_option('admin_email');
    $subject = sprintf(__('Contact Form Submission from %s', 'starter-theme'), $name);
    $headers = ['Content-Type: text/plain; charset=UTF-8', "Reply-To: $name <$email>"];
    $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

    wp_mail($to, $subject, $body, $headers);

    wp_redirect(wp_get_referer() . '?contact=success');
    exit;
}