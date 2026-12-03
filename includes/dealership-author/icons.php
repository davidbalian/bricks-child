<?php
/** Tabler outline icons for dealership pages, with shared workspace icons reused. */

defined('ABSPATH') || exit;

function autoagora_dealership_icon(string $name): string
{
    // The social marks are bundled from the public Meta Brand Resource Center.
    if (in_array($name, array('instagram', 'facebook'), true)) {
        return sprintf(
            '<img class="agw-icon dealership-author__brand-icon" src="%s" alt="" width="20" height="20">',
            esc_url(plugins_url('brand-icons/' . $name . '.png', __FILE__))
        );
    }

    $paths = array(
        'arrow-up-right' => '<path d="M7 17l10 -10m-9 0l9 0l0 9"/>',
        'map-pin' => '<path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/>',
        'website' => '<path d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5M14 4h6v6m0-6-9 9"/>',
    );
    if (isset($paths[$name])) {
        return '<svg class="agw-icon icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
    }
    return \AutoAgora\Dealer\Workspace::icon($name);
}
