<?php
/** Plugin Name: AutoAgora public dealership template */

defined('ABSPATH') || exit;

add_filter('template_include', static function ($template) {
    global $wp;

    if (!is_author() || is_feed() || is_embed()
        || !preg_match('~^dealership/[^/]+/?$~D', (string) $wp->request)
        || wp_parse_url(get_option('home'), PHP_URL_HOST) !== 'autoagora.cy') {
        return $template;
    }

    $dealer = get_queried_object();
    if (!$dealer instanceof WP_User || !in_array('dealership', (array) $dealer->roles, true)
        || !function_exists('render_car_card') || !function_exists('car_card_enqueue_assets')
        || !function_exists('autoagora_get_user_contact_phone_number') || !class_exists('ListingStateManager')) {
        return $template;
    }

    $dealer_template = __DIR__ . '/autoagora-dealership-author/author-dealership.php';
    return is_readable($dealer_template) ? $dealer_template : $template;
}, PHP_INT_MAX);
