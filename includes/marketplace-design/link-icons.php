<?php
/** Shared arrows for text links. */

defined('ABSPATH') || exit;

function autoagora_link_arrow_svg(bool $back = false): string
{
    $path = $back ? 'M19 12H5m7-7-7 7 7 7' : 'M5 12h14m-7-7 7 7-7 7';
    return '<svg class="ag-link-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' . $path . '"/></svg>';
}
