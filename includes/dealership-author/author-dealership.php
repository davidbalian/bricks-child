<?php
/** Main public dealership author archive. */

defined('ABSPATH') || exit;

require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/inventory.php';

$dealer = get_queried_object();
$dealer_id = (int) $dealer->ID;
$name = $dealer->display_name;
$author_url = get_author_posts_url($dealer_id);
$inventory = autoagora_dealership_inventory($dealer, $author_url);
$address = trim((string) get_user_meta($dealer_id, 'dealer_maps_address', true));
$phone = autoagora_get_user_contact_phone_number($dealer_id);
$phone_label = $phone !== '' ? '+' . preg_replace('/^(\d{3})(\d+)$/', '$1 $2', $phone) : '';

$logo = (int) get_user_meta($dealer_id, 'user_profile_picture', true);
if (!$logo && class_exists('UserLogoManager')) {
    $logo = (new UserLogoManager())->getUserLogoAttachmentId($dealer_id);
}
$logo_html = $logo ? wp_get_attachment_image($logo, 'medium', false, array('alt' => '')) : '';

$contact_rows = array('direct' => array(), 'social' => array());
if ($phone_label !== '') {
    $contact_rows['direct'][] = array('tel:+' . $phone, $phone_label, '');
}
$contact_fields = array(
    'dealer_website' => array(__('Website', 'bricks-child'), 'website'),
    'dealer_instagram' => array(__('Instagram', 'bricks-child'), 'instagram'),
    'dealer_facebook' => array(__('Facebook', 'bricks-child'), 'facebook'),
);
foreach ($contact_fields as $key => list($label, $icon)) {
    $url = trim((string) get_user_meta($dealer_id, $key, true));
    if (in_array(wp_parse_url($url, PHP_URL_SCHEME), array('http', 'https'), true) && wp_parse_url($url, PHP_URL_HOST)) {
        $row = $key === 'dealer_website' ? 'direct' : 'social';
        $contact_rows[$row][] = array($url, $label, $icon);
    }
}
$contact_rows = array_filter($contact_rows);

$claim_message = '';
if (function_exists('get_dealership_access_message_html')) {
    $claimed = function_exists('get_field') ? get_field('autoagora_dealer', 'user_' . $dealer_id) : null;
    if ($claimed === null || $claimed === '' || $claimed === false) {
        $claimed = get_user_meta($dealer_id, 'autoagora_dealer', true);
    }
    if ((int) $claimed !== 1) {
        $claim_message = get_dealership_access_message_html();
        wp_enqueue_style('dealership-access-message-styles', get_stylesheet_directory_uri() . '/includes/shortcodes/dealership-access-message/dealership-access-message.css', array(), '1.0.0');
    }
}

$stored_map = trim((string) get_user_meta($dealer_id, 'dealer_maps_url', true));
if (preg_match('/\bsrc\s*=\s*(["\x27])([^"\x27]+)\1/i', $stored_map, $match)) {
    $stored_map = html_entity_decode($match[2], ENT_QUOTES, 'UTF-8');
}
$map_host = strtolower((string) wp_parse_url($stored_map, PHP_URL_HOST));
$map_path = (string) wp_parse_url($stored_map, PHP_URL_PATH);
$is_google_url = wp_parse_url($stored_map, PHP_URL_SCHEME) === 'https'
    && in_array($map_host, array('www.google.com', 'maps.google.com', 'maps.app.goo.gl'), true);
$is_google_embed = $is_google_url && $map_host === 'www.google.com' && str_starts_with($map_path, '/maps/embed');
$map_query = trim($name . ($address !== '' ? ', ' . $address : ''));
$map_embed = $is_google_embed ? $stored_map : '';
$map_url = $is_google_url && !$is_google_embed ? $stored_map : '';
if ($address !== '') {
    $map_embed = $map_embed ?: 'https://www.google.com/maps?output=embed&q=' . rawurlencode($map_query);
    $map_url = $map_url ?: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($map_query);
}
$map_url = $map_url ?: $map_embed;
$show_map = $map_embed !== '' || $map_url !== '';
if ($map_embed !== '') {
    do_action('autoagora_dealership_author_map_embed');
}

$system_dir = '/includes/dealer-integration/assets/';
$system_url = get_stylesheet_directory_uri() . $system_dir;
$system_path = get_stylesheet_directory() . $system_dir;
wp_enqueue_style('autoagora-dealership-workspace', $system_url . 'workspace.css', array(), filemtime($system_path . 'workspace.css'));
wp_enqueue_style('autoagora-dealership-buttons', $system_url . 'button-kit/buttons.css', array('autoagora-dealership-workspace'), filemtime($system_path . 'button-kit/buttons.css'));
wp_enqueue_style('autoagora-marketplace-buttons', plugins_url('marketplace-buttons.css', __FILE__), array('autoagora-dealership-buttons'), filemtime(__DIR__ . '/marketplace-buttons.css'));
wp_enqueue_style('autoagora-dealership-author', plugins_url('dealership-author.css', __FILE__), array('autoagora-marketplace-buttons'), filemtime(__DIR__ . '/dealership-author.css'));
wp_enqueue_script('autoagora-dealership-inventory', plugins_url('dealership-inventory.js', __FILE__), array(), filemtime(__DIR__ . '/dealership-inventory.js'), true);
wp_add_inline_style('autoagora-dealership-author', '@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(' . esc_url(get_template_directory_uri() . '/assets/fonts/builder/Inter.woff2') . ') format("woff2")}');
if ($inventory['posts']) {
    car_card_enqueue_assets();
}
$reviews = do_shortcode('[seller_reviews seller_id="' . $dealer_id . '"]');

get_header();
?>

<main id="brx-content" class="dealership-author agw ag-buttons ag-marketplace-buttons" data-dealership-template="php">
    <div class="agw-main dealership-author__main">
        <div class="dealership-author__overview<?php echo $show_map ? ' dealership-author__overview--with-map' : ''; ?>" id="dealership-overview">
            <section class="card dealership-author__card dealership-author__profile" aria-labelledby="dealership-name">
                <?php echo $claim_message; // The existing shortcode renderer escapes its link and translated copy. ?>
                <div class="dealership-author__identity">
                    <div class="dealership-author__avatar">
                        <?php echo $logo_html ?: autoagora_dealership_icon('building'); ?>
                    </div>
                    <div class="dealership-author__identity-copy">
                        <span class="dealership-author__verified"><?php echo autoagora_dealership_icon('circle-check'); ?><?php esc_html_e('Verified dealership', 'bricks-child'); ?></span>
                        <h1 id="dealership-name"><?php echo esc_html($name); ?></h1>
                    </div>
                </div>
                <div class="dealership-author__reviews"><?php echo $reviews; ?></div>
                <?php if ($contact_rows) : ?>
                    <div class="dealership-author__contact">
                        <h2><?php esc_html_e('Socials & contact', 'bricks-child'); ?></h2>
                        <div class="dealership-author__actions">
                            <?php foreach ($contact_rows as $row) : ?>
                                <div class="dealership-author__action-row">
                                    <?php foreach ($row as list($url, $label, $icon)) : ?>
                                        <?php if ($icon === '') : ?>
                                            <a class="btn btn-primary" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                                        <?php else : ?>
                                            <a class="btn btn-outline-secondary" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo autoagora_dealership_icon($icon); ?><?php echo esc_html($label); ?></a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <?php if ($show_map) : ?>
                <section id="dealership-location" class="card dealership-author__card dealership-author__location" aria-labelledby="dealership-location-heading">
                    <?php if ($map_embed !== '') : ?>
                        <iframe src="<?php echo esc_url($map_embed); ?>" title="<?php echo esc_attr(sprintf(__('%s location map', 'bricks-child'), $name)); ?>" referrerpolicy="no-referrer" allowfullscreen></iframe>
                    <?php endif; ?>
                    <div class="dealership-author__location-footer">
                        <div class="dealership-author__location-details">
                            <h2 id="dealership-location-heading"><?php echo autoagora_dealership_icon('map-pin'); ?><?php esc_html_e('Location', 'bricks-child'); ?></h2>
                            <?php if ($address !== '') : ?>
                                <p class="dealership-author__address"><?php echo esc_html($address); ?></p>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo esc_url($map_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Get directions', 'bricks-child'); ?><?php echo autoagora_dealership_icon('arrow-up-right'); ?></a>
                    </div>
                </section>
            <?php endif; ?>
        </div>

        <section id="dealership-inventory" class="card dealership-author__card dealership-author__inventory" aria-labelledby="dealership-inventory-heading" data-dealer-inventory>
            <div class="dealership-author__inventory-heading">
                <div>
                    <h2 id="dealership-inventory-heading"><?php esc_html_e('Stock inventory', 'bricks-child'); ?></h2>
                    <p><?php echo esc_html(sprintf(_n('%s car', '%s cars', $inventory['total'], 'bricks-child'), number_format_i18n($inventory['total']))); ?></p>
                </div>
            </div>

            <?php if ($inventory['posts']) : ?>
                <div class="dealership-author__grid car-card-grid" data-inventory-grid>
                    <?php foreach ($inventory['posts'] as $index => $listing) : ?>
                        <?php render_car_card($listing->ID, array('listing_index' => $inventory['first_index'] + $index)); ?>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dealership-author__empty">
                    <?php echo autoagora_dealership_icon('car-side'); ?>
                    <p><?php esc_html_e('No cars available right now', 'bricks-child'); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($inventory['next_page'] || $inventory['previous_page']) : ?>
                <div class="dealership-author__inventory-tail" data-inventory-tail
                    data-loading="<?php esc_attr_e('Loading more cars…', 'bricks-child'); ?>"
                    data-unavailable="<?php esc_attr_e('More cars couldn’t load automatically.', 'bricks-child'); ?>"
                    data-loaded="<?php esc_attr_e('Showing %s cars.', 'bricks-child'); ?>">
                    <span class="dealership-author__inventory-trigger" data-inventory-trigger aria-hidden="true"></span>
                    <p role="status" data-inventory-status hidden></p>
                    <span class="dealership-author__inventory-announcement" role="status" data-inventory-announcement></span>
                    <nav aria-label="<?php esc_attr_e('Inventory pagination', 'bricks-child'); ?>">
                        <?php if ($inventory['previous_page']) : ?>
                            <a data-inventory-previous href="<?php echo esc_url($inventory['previous_page']); ?>"><?php esc_html_e('Previous page', 'bricks-child'); ?></a>
                        <?php endif; ?>
                        <?php if ($inventory['next_page']) : ?>
                            <a data-inventory-next="<?php echo esc_url($inventory['next_feed']); ?>" href="<?php echo esc_url($inventory['next_page']); ?>"><?php esc_html_e('Next page', 'bricks-child'); ?></a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php get_footer(); ?>
