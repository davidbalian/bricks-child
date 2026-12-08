<?php
/** Plugin Name: AutoAgora staging heading font */

defined('ABSPATH') || exit;

if (wp_get_environment_type() !== 'staging'
    || wp_parse_url(get_option('home'), PHP_URL_HOST) !== 'staging7.autoagora.cy') {
    return;
}

add_action('wp_enqueue_scripts', static function () {
    $stylesheet = '/assets/fonts/inter-tight/headings.css';
    $path = get_stylesheet_directory() . $stylesheet;
    if (is_readable($path)) {
        wp_enqueue_style(
            'autoagora-staging-heading-font',
            get_stylesheet_directory_uri() . $stylesheet,
            array(),
            (string) filemtime($path)
        );
    }
}, PHP_INT_MAX);
