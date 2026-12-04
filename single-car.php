<?php
/**
 * Repository-owned template for individual car listings.
 *
 * @package Bricks_Child
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once get_stylesheet_directory() . '/includes/single-car/single-car-helpers.php';
require_once get_stylesheet_directory() . '/includes/single-car/single-car-lucide-icons.php';

$post_id = (int) get_queried_object_id();
if ($post_id <= 0 || get_post_type($post_id) !== 'car') {
    include get_404_template();
    return;
}

// Contact shortcodes use the current post and its author from the main loop.
the_post();

$latitude  = (float) autoagora_single_car_field($post_id, 'car_latitude');
$longitude = (float) autoagora_single_car_field($post_id, 'car_longitude');
$has_map   = defined('GOOGLE_MAPS_API_KEY')
    && GOOGLE_MAPS_API_KEY
    && $latitude >= -90.0
    && $latitude <= 90.0
    && $longitude >= -180.0
    && $longitude <= 180.0
    && $latitude !== 0.0
    && $longitude !== 0.0;

$asset_path = get_stylesheet_directory() . '/includes/single-car/';
$asset_url  = get_stylesheet_directory_uri() . '/includes/single-car/';
$marketplace_base = defined('AUTOAGORA_MARKETPLACE_ASSET_URL')
    ? AUTOAGORA_MARKETPLACE_ASSET_URL
    : get_stylesheet_directory_uri();
$design_path = __DIR__ . '/includes/';
require_once $design_path . 'marketplace-design/components.php';
autoagora_marketplace_components();
wp_enqueue_style('autoagora-single-car-button-kit', get_stylesheet_directory_uri() . '/includes/dealer-integration/assets/button-kit/buttons.css', array(), '1.2.0');
wp_enqueue_style(
    'autoagora-marketplace-buttons',
    $marketplace_base . '/includes/dealership-author/marketplace-buttons.css',
    array('autoagora-single-car-button-kit'),
    filemtime($design_path . 'dealership-author/marketplace-buttons.css')
);
wp_add_inline_style('autoagora-marketplace-components', '@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(' . esc_url(get_template_directory_uri() . '/assets/fonts/builder/Inter.woff2') . ') format("woff2")}');

$action_button = static function (string $shortcode, string $existing_class, string $variant, bool $icon_only = false): string {
    $html = new WP_HTML_Tag_Processor(do_shortcode($shortcode));
    if ($html->next_tag(array('class_name' => $existing_class))) {
        $html->remove_attribute('style');
        $html->add_class('btn');
        $html->add_class($variant);
        if ($icon_only) {
            $html->add_class('btn-icon');
        }
    }
    return $html->get_updated_html();
};


if ($has_map) {
    $maps_url = add_query_arg(
        array(
            'key'      => GOOGLE_MAPS_API_KEY,
            'language' => function_exists('autoagora_current_language') ? autoagora_current_language() : 'en',
        ),
        'https://maps.googleapis.com/maps/api/js'
    );
    wp_enqueue_script('google-maps', $maps_url, array(), null, true);
}

wp_enqueue_style(
    'autoagora-single-car',
    $marketplace_base . '/includes/single-car/single-car.css',
    array('bricks-child-theme-css', 'autoagora-marketplace-buttons', 'autoagora-marketplace-components'),
    filemtime($design_path . 'single-car/single-car.css')
);
wp_enqueue_script(
    'autoagora-single-car',
    $asset_url . 'single-car.js',
    $has_map ? array('google-maps') : array(),
    filemtime($asset_path . 'single-car.js'),
    true
);
wp_localize_script(
    'autoagora-single-car',
    'autoagoraSingleCar',
    array(
        'readMore' => __('Read More', 'bricks-child'),
        'readLess' => __('Read Less', 'bricks-child'),
        'map' => $has_map ? array(
            'latitude' => $latitude,
            'longitude' => $longitude,
            'zoom' => 15,
        ) : null,
    )
);

if (function_exists('car_card_enqueue_assets')) {
    car_card_enqueue_assets();
}

$year             = autoagora_single_car_field($post_id, 'year');
$make             = autoagora_single_car_field($post_id, 'make');
$model            = autoagora_single_car_field($post_id, 'model');
$mileage          = autoagora_single_car_field($post_id, 'mileage');
$price            = autoagora_single_car_field($post_id, 'price');
$transmission     = autoagora_single_car_field($post_id, 'transmission');
$fuel_type        = autoagora_single_car_field($post_id, 'fuel_type');
$engine_capacity  = autoagora_single_car_field($post_id, 'engine_capacity');
$drive_type       = autoagora_single_car_field($post_id, 'drive_type');
$horsepower       = autoagora_single_car_field($post_id, 'hp');
$body_type        = autoagora_single_car_field($post_id, 'body_type');
$doors            = autoagora_single_car_field($post_id, 'number_of_doors');
$seats            = autoagora_single_car_field($post_id, 'number_of_seats');
$exterior_color   = autoagora_single_car_field($post_id, 'exterior_color');
$interior_color   = autoagora_single_car_field($post_id, 'interior_color');
$description      = autoagora_single_car_field($post_id, 'description');
$owners           = autoagora_single_car_field($post_id, 'numowners');
$mot_until        = autoagora_single_car_field($post_id, 'motuntil');
$is_antique       = autoagora_single_car_field($post_id, 'isantique');
$address          = autoagora_single_car_field($post_id, 'car_address');
$city             = autoagora_single_car_field($post_id, 'car_city');
$extras           = autoagora_single_car_list_labels(autoagora_single_car_list_values(autoagora_single_car_field($post_id, 'extras')), 'extras');
$vehicle_history  = autoagora_single_car_list_labels(autoagora_single_car_list_values(autoagora_single_car_field($post_id, 'vehiclehistory')), 'history');
$terms            = autoagora_single_car_terms($post_id);
$related_query    = autoagora_single_car_related_query($post_id, 8);
$author_id        = (int) get_post_field('post_author', $post_id);
$author           = get_userdata($author_id);
$seller_id        = $author ? (int) $author->ID : 0;
$author_name      = $author ? $author->display_name : '';
if ($author && !in_array('dealership', (array) $author->roles, true)) {
    $private_seller_name = trim(
        (string) get_user_meta($author_id, 'first_name', true)
        . ' '
        . (string) get_user_meta($author_id, 'last_name', true)
    );

    if ($private_seller_name !== '') {
        $author_name = $private_seller_name;
    }
}
$author_url       = $seller_id ? get_author_posts_url($seller_id) : '';
$city_url         = autoagora_single_car_city_url((string) $city);
$posted_label     = autoagora_single_car_relative_date($post_id);
$is_posted_today  = $posted_label === __('Posted today', 'bricks-child');
$formatted_price  = autoagora_single_car_number($price);
$formatted_miles  = autoagora_single_car_number($mileage);
$transmission_display = autoagora_single_car_translated_value($transmission);
$fuel_type_display = autoagora_single_car_translated_value($fuel_type);
$drive_type_display = autoagora_single_car_translated_value($drive_type);
$body_type_display = autoagora_single_car_translated_value($body_type);
$exterior_color_display = autoagora_single_car_translated_value($exterior_color);
$interior_color_display = autoagora_single_car_translated_value($interior_color);
$city_display      = autoagora_single_car_translated_value($city);
$page_title       = get_the_title($post_id);
$gallery_html     = do_shortcode('[single_car_template_gallery post_id="' . (int) $post_id . '"]');
$seller_reviews_html = $author_id
    ? do_shortcode('[seller_reviews seller_id="' . $author_id . '" show_reviews="false" show_form="true"]')
    : '';
$make_url = '';
$model_url = '';

if ($terms['make'] instanceof WP_Term) {
    $make_term_url = get_term_link($terms['make']);
    if (!is_wp_error($make_term_url)) {
        $make_url = $make_term_url;
    }
}

if ($terms['model'] instanceof WP_Term) {
    $model_term_url = get_term_link($terms['model']);
    if (!is_wp_error($model_term_url)) {
        $model_url = $model_term_url;
    }
}

if ($page_title === '') {
    $page_title = trim(implode(' ', array_filter(array($year, $make, $model))));
}

$summary_specs = array_filter(
    array(
        $year,
        autoagora_single_car_has_value($mileage) && $formatted_miles !== '' ? $formatted_miles . 'km' : '',
        $transmission_display,
        $fuel_type_display,
    ),
    static function ($value) {
        return autoagora_single_car_has_value($value);
    }
);

$performance_specs = array_filter(
    array(
        array(
            'label' => __('Make', 'bricks-child'),
            'value' => $terms['make'] instanceof WP_Term ? $terms['make']->name : $make,
            'url'   => $make_url,
        ),
        array(
            'label' => __('Model', 'bricks-child'),
            'value' => $terms['model'] instanceof WP_Term ? $terms['model']->name : $model,
            'url'   => $model_url,
        ),
        array('label' => __('Engine Capacity', 'bricks-child'), 'value' => autoagora_single_car_has_value($engine_capacity) ? $engine_capacity . 'L' : ''),
        array('label' => __('Fuel Type', 'bricks-child'), 'value' => $fuel_type_display),
        array('label' => __('Transmission', 'bricks-child'), 'value' => $transmission_display),
        array('label' => __('Drive Type', 'bricks-child'), 'value' => $drive_type_display),
        array('label' => __('Horsepower', 'bricks-child'), 'value' => autoagora_single_car_has_value($horsepower) ? $horsepower . 'hp' : ''),
    ),
    static function ($spec) {
        return autoagora_single_car_has_value($spec['value']);
    }
);

$design_specs = array_filter(
    array(
        array('label' => __('Body Type', 'bricks-child'), 'value' => $body_type_display),
        array('label' => __('Doors', 'bricks-child'), 'value' => autoagora_single_car_has_value($doors) ? $doors : ''),
        array('label' => __('Seats', 'bricks-child'), 'value' => autoagora_single_car_has_value($seats) ? $seats : ''),
        array('label' => __('Exterior Color', 'bricks-child'), 'value' => $exterior_color_display),
        array('label' => __('Interior Color', 'bricks-child'), 'value' => $interior_color_display),
    ),
    static function ($spec) {
        return autoagora_single_car_has_value($spec['value']);
    }
);

$background_specs = array_filter(
    array(
        array('label' => __('Number of Owners', 'bricks-child'), 'value' => autoagora_single_car_has_value($owners) ? $owners : ''),
        array('label' => __('MOT Until', 'bricks-child'), 'value' => autoagora_single_car_has_value($mot_until) ? autoagora_single_car_mot_label($mot_until) : ''),
        array('label' => __('Registered as an Antique', 'bricks-child'), 'value' => !empty($is_antique) ? __('Yes', 'bricks-child') : ''),
    ),
    static function ($spec) {
        return autoagora_single_car_has_value($spec['value']);
    }
);
$has_background = !empty($background_specs);

get_header();
?>
<main id="primary" class="autoagora-single-car ag-buttons ag-marketplace-buttons" data-marketplace-layout="single-car">
    <div class="autoagora-single-car__container">
        <nav class="autoagora-single-car__breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'bricks-child'); ?>">
            <a href="<?php echo esc_url(autoagora_localized_page_url()); ?>"><?php esc_html_e('Home', 'bricks-child'); ?></a>
            <span aria-hidden="true">/</span>
            <a href="<?php echo esc_url(autoagora_localized_page_url('cars')); ?>"><?php esc_html_e('Cars', 'bricks-child'); ?></a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo esc_html($page_title); ?></span>
        </nav>

        <section class="autoagora-single-car__hero" aria-labelledby="single-car-title">
            <div class="autoagora-single-car__gallery">
                <?php echo $gallery_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output. ?>
            </div>

            <aside class="autoagora-single-car__card autoagora-single-car__summary">
                <h1 id="single-car-title"><?php echo esc_html($page_title); ?></h1>

                <?php if ($summary_specs) : ?>
                    <div class="autoagora-single-car__summary-specs">
                        <?php foreach ($summary_specs as $spec) : ?>
                            <span><?php echo esc_html($spec); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (autoagora_single_car_has_value($price) && $formatted_price !== '') : ?>
                    <p class="autoagora-single-car__price">&euro;<?php echo esc_html($formatted_price); ?></p>
                <?php endif; ?>

                <?php if ($posted_label !== '') : ?>
                    <p class="autoagora-single-car__posted"><?php if ($is_posted_today) : ?><span aria-hidden="true"></span><?php endif; ?><?php echo esc_html($posted_label); ?></p>
                <?php endif; ?>

                <?php if ($address) : ?>
                    <p class="autoagora-single-car__address"><?php echo autoagora_single_car_lucide_icon('map-pin'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG. ?><?php echo esc_html($address); ?></p>
                <?php endif; ?>

                <div class="autoagora-single-car__seller">
                    <?php if ($seller_id) : ?>
                        <?php $logo = do_shortcode('[dealership_logo user_id="' . $seller_id . '" size="medium" class="autoagora-single-car__seller-logo-image"]'); ?>
                        <a class="autoagora-single-car__seller-profile" href="<?php echo esc_url($author_url); ?>">
                            <?php if ($logo !== '') : ?>
                                <span class="autoagora-single-car__seller-logo">
                                    <?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output. ?>
                                </span>
                            <?php endif; ?>
                            <span class="autoagora-single-car__seller-copy">
                                <?php if ($author && in_array('dealership', (array) $author->roles, true)) : ?>
                                    <?php echo autoagora_marketplace_verified_badge(); ?>
                                <?php endif; ?>
                                <span class="autoagora-single-car__seller-name"><?php echo esc_html($author_name); ?></span>
                            </span>
                        </a>
                        <div class="ag-marketplace-reviews">
                            <?php echo $seller_reviews_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output. ?>
                        </div>
                    <?php endif; ?>

                    <div class="autoagora-single-car__contact-actions ag-marketplace-contact-row">
                        <?php
                        $call_button = $action_button('[car_single_call_button icon_set="lucide"]', 'car-call-button', 'btn-primary');
                        $whatsapp_button = $action_button('[car_single_whatsapp_button]', 'car-whatsapp-button', 'btn-outline-secondary');
                        echo $call_button, $whatsapp_button; // Existing shortcode output with presentation classes.
                        ?>
                    </div>
                </div>

                <div class="autoagora-single-car__utility-row">
                    <div class="autoagora-single-car__utility-row-main">
                        <div class="autoagora-single-car__views"><?php echo autoagora_single_car_lucide_icon('eye'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG. ?><?php echo do_shortcode('[car_views_counter_single car_id="' . (int) $post_id . '"]'); ?></div>
                        <div class="autoagora-single-car__utility-actions">
                            <?php echo $action_button('[share_button design="single" size="normal" icon_set="lucide"]', 'share-btn', 'btn-outline-secondary', true); ?>
                            <?php echo $action_button('[favorite_button car_id="' . (int) $post_id . '" design="single" size="normal" icon_set="lucide"]', 'favorite-btn', 'btn-outline-secondary', true); ?>
                            <?php echo $action_button('[report_button car_id="' . (int) $post_id . '" design="single" size="normal" icon_set="lucide"]', 'report-btn', 'btn-outline-secondary', true); ?>
                        </div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="autoagora-single-car__card autoagora-single-car__specification-card">
            <div class="autoagora-single-car__spec-tables<?php echo $description ? '' : ' autoagora-single-car__spec-tables--single'; ?>">
                <div class="autoagora-single-car__spec-column">
                    <?php if ($performance_specs) : ?>
                        <div class="autoagora-single-car__spec-section">
                            <h2><?php esc_html_e('Overview & Performance', 'bricks-child'); ?></h2>
                            <div class="autoagora-single-car__table-wrap">
                                <table class="autoagora-single-car__spec-table">
                                    <tbody>
                                        <?php foreach ($performance_specs as $spec) : ?>
                                            <tr>
                                                <th scope="row"><?php echo esc_html($spec['label']); ?></th>
                                                <td>
                                                    <?php if (!empty($spec['url'])) : ?>
                                                        <?php echo autoagora_marketplace_arrow_link($spec['url'], $spec['value']); ?>
                                                    <?php else : ?>
                                                        <?php echo esc_html($spec['value']); ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($design_specs) : ?>
                        <div class="autoagora-single-car__spec-section">
                            <h2><?php esc_html_e('Body & Design', 'bricks-child'); ?></h2>
                            <div class="autoagora-single-car__table-wrap">
                                <table class="autoagora-single-car__spec-table">
                                    <tbody>
                                        <?php foreach ($design_specs as $spec) : ?>
                                            <tr>
                                                <th scope="row"><?php echo esc_html($spec['label']); ?></th>
                                                <td><?php echo esc_html($spec['value']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($description) : ?>
                    <div class="autoagora-single-car__detail-section autoagora-single-car__overview-section">
                        <h2><?php esc_html_e('Description', 'bricks-child'); ?></h2>
                        <div id="single-car-overview-description" class="autoagora-single-car__description is-collapsible" data-single-car-description>
                            <?php echo wpautop(wp_kses_post($description)); ?>
                        </div>
                        <button type="button" class="autoagora-single-car__read-more" data-single-car-read-more aria-expanded="false" aria-controls="single-car-overview-description" hidden>
                            <span data-single-car-read-more-label><?php esc_html_e('Read More', 'bricks-child'); ?></span>
                            <span class="autoagora-single-car__read-more-icon autoagora-single-car__read-more-icon--down"><?php echo autoagora_single_car_lucide_icon('chevron-down'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG. ?></span>
                            <span class="autoagora-single-car__read-more-icon autoagora-single-car__read-more-icon--up"><?php echo autoagora_single_car_lucide_icon('chevron-up'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG. ?></span>
                        </button>
                        <noscript>
                            <style>
                                #single-car-overview-description { max-height: none; }
                                #single-car-overview-description::after,
                                .autoagora-single-car__read-more { display: none; }
                            </style>
                        </noscript>
                        <script>
                            (function () {
                                if (!window.matchMedia('(min-width: 821px)').matches) {
                                    return;
                                }

                                var description = document.getElementById('single-car-overview-description');
                                var overview = description && description.closest('.autoagora-single-car__overview-section');
                                var column = document.querySelector('.autoagora-single-car__spec-column');
                                var button = overview && overview.querySelector('[data-single-car-read-more]');
                                var heading = overview && overview.querySelector('h2');

                                if (!description || !column || !button || !heading) {
                                    return;
                                }

                                button.hidden = false;
                                var headingStyle = window.getComputedStyle(heading);
                                var buttonStyle = window.getComputedStyle(button);
                                var chromeHeight = heading.getBoundingClientRect().height
                                    + (parseFloat(headingStyle.marginBottom) || 0)
                                    + button.getBoundingClientRect().height
                                    + (parseFloat(buttonStyle.marginTop) || 0);
                                var collapsedHeight = Math.max(160, column.getBoundingClientRect().height - chromeHeight);

                                description.style.setProperty('--single-car-overview-collapsed-height', collapsedHeight + 'px');

                                if (description.scrollHeight <= collapsedHeight + 8) {
                                    description.classList.remove('is-collapsible');
                                    button.hidden = true;
                                }
                            }());
                        </script>
                    </div>
                <?php endif; ?>
            </div>

        </section>

        <?php if ($has_background) : ?>
            <section class="autoagora-single-car__card autoagora-single-car__details-card">
                <h2><?php esc_html_e('Registration & Background Info', 'bricks-child'); ?></h2>
                <div class="autoagora-single-car__table-wrap">
                    <table class="autoagora-single-car__spec-table">
                        <tbody>
                            <?php foreach ($background_specs as $spec) : ?>
                                <tr>
                                    <th scope="row"><?php echo esc_html($spec['label']); ?></th>
                                    <td><?php echo esc_html($spec['value']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

        <?php if (($city && $city_url) || $has_map) : ?>
            <section class="autoagora-single-car__card autoagora-single-car__location-card" aria-labelledby="single-car-location">
                <?php if ($has_map) : ?>
                    <div id="autoagora-single-car-map" class="autoagora-single-car__map" role="region"
                        aria-label="<?php esc_attr_e('Car location map', 'bricks-child'); ?>"></div>
                <?php endif; ?>
                <div class="autoagora-single-car__location-info">
                    <div>
                        <h2 id="single-car-location" class="ag-marketplace-section-title"><?php esc_html_e('Location', 'bricks-child'); ?></h2>
                        <?php if ($address || $city_display) : ?>
                            <p><?php echo esc_html($address ?: $city_display); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if ($city && $city_url) : ?>
                        <?php echo autoagora_marketplace_arrow_link($city_url, sprintf(__('View all cars in %s', 'bricks-child'), $city_display)); ?>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($extras || $vehicle_history) : ?>
            <section class="autoagora-single-car__card autoagora-single-car__pills-card">
                <?php if ($extras) : ?>
                    <div class="autoagora-single-car__detail-section">
                        <h2><?php esc_html_e('Extras', 'bricks-child'); ?></h2>
                        <ul class="autoagora-single-car__tag-list">
                            <?php foreach ($extras as $extra) : ?><li><?php echo esc_html($extra); ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($vehicle_history) : ?>
                    <?php if ($extras) : ?><hr><?php endif; ?>
                    <div class="autoagora-single-car__detail-section">
                        <h2><?php esc_html_e('Vehicle History', 'bricks-child'); ?></h2>
                        <ul class="autoagora-single-car__tag-list">
                            <?php foreach ($vehicle_history as $history_item) : ?><li><?php echo esc_html($history_item); ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>

    <?php if ($related_query instanceof WP_Query && $related_query->have_posts()) : ?>
        <section class="autoagora-single-car__related" aria-labelledby="single-car-related-heading">
            <div class="autoagora-single-car__container">
                <h2 id="single-car-related-heading" class="ag-marketplace-section-title"><?php esc_html_e('Related cars', 'bricks-child'); ?></h2>
                <div class="autoagora-single-car__related-grid car-card-grid">
                    <?php
                    $related_index = 0;
                    while ($related_query->have_posts()) :
                        $related_query->the_post();
                        render_car_card(get_the_ID(), array('listing_index' => $related_index));
                        $related_index++;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php
get_footer();
