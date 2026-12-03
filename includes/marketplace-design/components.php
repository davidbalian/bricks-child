<?php
/** Shared presentation for marketplace links and status badges. */

defined('ABSPATH') || exit;

function autoagora_marketplace_components(): void
{
    $base = defined('AUTOAGORA_MARKETPLACE_ASSET_URL')
        ? AUTOAGORA_MARKETPLACE_ASSET_URL
        : get_stylesheet_directory_uri();
    wp_enqueue_style(
        'autoagora-marketplace-components',
        $base . '/includes/marketplace-design/components.css',
        array(),
        filemtime(__DIR__ . '/components.css')
    );
}

function autoagora_marketplace_arrow_link(string $url, string $label, bool $new_tab = false): string
{
    return '<a class="ag-marketplace-link" href="' . esc_url($url) . '"'
        . ($new_tab ? ' target="_blank" rel="noopener noreferrer"' : '')
        . '><span>' . esc_html($label) . '</span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></a>';
}

function autoagora_marketplace_verified_badge(): string
{
    return '<span class="ag-marketplace-verified"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>'
        . esc_html__('Verified dealership', 'bricks-child') . '</span>';
}
