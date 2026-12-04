<?php
/** Cards shared by the directory and its next batch response. */

defined('ABSPATH') || exit;
?>
<?php foreach ($visible_dealers as $dealer) :
    $logo_id = $logo_manager ? $logo_manager->getUserLogoAttachmentId($dealer['id']) : (int) get_user_meta($dealer['id'], 'user_profile_picture', true);
    $logo = $logo_id ? wp_get_attachment_image($logo_id, 'medium', false, array(
        'alt' => '',
        'loading' => 'lazy',
        'sizes' => '64px',
    )) : '';
    ?>
    <li data-dealer-id="<?php echo esc_attr($dealer['id']); ?>">
        <a class="aa-dealer-archive__dealer" href="<?php echo esc_url(get_author_posts_url($dealer['id'])); ?>">
            <span class="aa-dealer-archive__logo">
                <?php if ($logo) : ?>
                    <?php echo $logo; // WordPress escapes attachment attributes. ?>
                <?php else : ?>
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l8-4v18m6 0V10l-6-3M8 9v.01M8 13v.01M8 17v.01m8-3v.01m0 4v.01"/></svg>
                <?php endif; ?>
            </span>
            <span class="aa-dealer-archive__dealer-info">
                <span class="aa-dealer-archive__name"><?php echo esc_html($dealer['name']); ?></span>
                <span class="aa-dealer-archive__stock"><?php echo esc_html(sprintf(_n('%s listing', '%s listings', $dealer['stock'], 'bricks-child'), number_format_i18n($dealer['stock']))); ?></span>
                <?php if ($dealer['city'] !== '') : ?>
                    <span class="aa-dealer-archive__city">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        <?php echo esc_html($cities[$dealer['city']]); ?>
                    </span>
                <?php endif; ?>
            </span>
        </a>
    </li>
<?php endforeach; ?>
