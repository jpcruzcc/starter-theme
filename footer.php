<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<?php wp_footer(); ?>
<footer id="colophon" class="site-footer" role="contentinfo" style="background:#222;color:#fff;padding:1rem 0;text-align:center;">
    <div class="container">
        <span>
            <?php esc_html_e('Criado com', 'starter-theme'); ?>
            <span aria-label="coração" role="img" style="color:#e25555;">&#10084;&#65039;</span>
            <?php esc_html_e('por', 'starter-theme'); ?>
            <a href="https://jpcruz.me" target="_blank" rel="noopener" style="color:#fff;text-decoration:underline;">jpcruz</a>
        </span>
    </div>
</footer>
