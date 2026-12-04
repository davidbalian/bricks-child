<?php
/** Plugin Name: AutoAgora public marketplace design */

defined('ABSPATH') || exit;

if (wp_parse_url(get_option('home'), PHP_URL_HOST) !== 'autoagora.cy') {
    return;
}

// The installed theme can still register the banner until its source catches up.
add_action('after_setup_theme', static function () {
    remove_action('wp_body_open', 'autoagora_render_facebook_group_campaign_banner', 6);
}, PHP_INT_MAX);

$marketplace_bundle = __DIR__ . '/autoagora-public-marketplace-v2';
if (!is_readable($marketplace_bundle . '/single-car.php')
    || !is_readable($marketplace_bundle . '/includes/dealership-author/author-dealership.php')
    || !is_readable($marketplace_bundle . '/includes/marketplace-design/components.php')) {
    return;
}

define('AUTOAGORA_MARKETPLACE_ASSET_URL', plugins_url('autoagora-public-marketplace-v2', __FILE__));

add_filter('template_include', static function ($template) use ($marketplace_bundle) {
    global $wp;

    if (is_embed() || is_feed()) {
        return $template;
    }
    if (is_singular('car')) {
        return $marketplace_bundle . '/single-car.php';
    }
    if (!is_author() || !preg_match('~^dealership/[^/]+/?$~D', (string) $wp->request)) {
        return $template;
    }
    $dealer = get_queried_object();
    if ($dealer instanceof WP_User && in_array('dealership', (array) $dealer->roles, true)
        && function_exists('render_car_card') && function_exists('car_card_enqueue_assets')
        && function_exists('autoagora_get_user_contact_phone_number') && class_exists('ListingStateManager')) {
        return $marketplace_bundle . '/includes/dealership-author/author-dealership.php';
    }
    return $template;
}, PHP_INT_MAX);
