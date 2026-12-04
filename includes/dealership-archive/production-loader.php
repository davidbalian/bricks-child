<?php
/** Plugin Name: AutoAgora public dealership archive */

defined('ABSPATH') || exit;

if (wp_parse_url(get_option('home'), PHP_URL_HOST) !== 'autoagora.cy') {
    return;
}

add_filter('template_include', static function ($template) {
    $bundle = 'autoagora-public-dealership-archive-v2';
    $directory = __DIR__ . '/' . $bundle;
    if (is_embed() || is_feed() || !is_page(array(15860, 'dealerships', 'emporoi', 'avtodilery'))
        || !function_exists('autoagora_dealer_profile_city_options') || !class_exists('ListingStateManager')
        || !is_readable($directory . '/template.php')
        || !is_readable($directory . '/cards.php')
        || !is_readable($directory . '/directory.php')
        || !is_readable($directory . '/filter-pills.css')) {
        return $template;
    }

    define('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL', plugins_url($bundle, __FILE__));
    return $directory . '/template.php';
}, PHP_INT_MAX);
