<?php
/**
 * Template Name: AutoAgora Design Guide
 *
 * Staging component reference.
 *
 * @package Bricks Child
 */

defined('ABSPATH') || exit;

if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'staging7.autoagora.cy') {
    status_header(404);
    nocache_headers();
    return;
}

$theme_dir = get_stylesheet_directory();
$theme_uri = get_stylesheet_directory_uri();
require_once $theme_dir . '/includes/marketplace-design/link-icons.php';

$cars_preview = '/autoagora-staging-cars-filter-design';
$dealer_preview = '/autoagora-staging-dealership-archive';
$marketplace_preview = '/autoagora-staging-marketplace-dock';
$styles = array(
    'guide-filter-pills' => array('/includes/marketplace-design/filter-pills.css', $cars_preview . '/includes/marketplace-design/filter-pills.css'),
    'guide-pagination' => array('/includes/marketplace-design/pagination.css', ''),
    'guide-button-kit' => array('/includes/dealer-integration/assets/button-kit/buttons.css', ''),
    'guide-marketplace-buttons' => array('/includes/dealership-author/marketplace-buttons.css', $cars_preview . '/includes/dealership-author/marketplace-buttons.css'),
    'guide-dealership-cards' => array('/includes/dealership-archive/archive.css', $dealer_preview . '/archive.css'),
    'guide-buyer-requests' => array('/includes/user-manage-listings/buyer-request-form.css', ''),
    'guide-review-stars' => array('/includes/shortcodes/seller-reviews/seller-reviews-display.css', ''),
    'guide-homepage-components' => array('/assets/css/custom-homepage.css', ''),
    'guide-brand-marks' => array('/assets/css/marketplace-brand-marks.css', ''),
    'autoagora-design-guide' => array('/assets/css/design-guide.css', ''),
    'autoagora-typography-tokens' => array('/assets/css/typography-tokens.css', ''),
    'autoagora-radius-tokens' => array('/assets/css/radius-tokens.css', ''),
);
foreach ($styles as $handle => list($path, $preview_path)) {
    if (is_readable($theme_dir . $path)) {
        wp_enqueue_style($handle, $theme_uri . $path, array('bricks-child-theme-css'), filemtime($theme_dir . $path));
    } elseif ($preview_path !== '' && is_readable(WPMU_PLUGIN_DIR . $preview_path)) {
        wp_enqueue_style($handle, WPMU_PLUGIN_URL . $preview_path, array('bricks-child-theme-css'), filemtime(WPMU_PLUGIN_DIR . $preview_path));
    }
}
wp_enqueue_script(
    'autoagora-design-guide',
    $theme_uri . '/assets/js/design-guide.js',
    array(),
    (string) filemtime($theme_dir . '/assets/js/design-guide.js'),
    true
);

if (!function_exists('autoagora_marketplace_arrow_link')) {
    $components = $theme_dir . '/includes/marketplace-design/components.php';
    require_once is_readable($components)
        ? $components
        : WPMU_PLUGIN_DIR . $marketplace_preview . '/includes/marketplace-design/components.php';
}
autoagora_marketplace_components();
car_card_enqueue_assets();
car_filters_enqueue_assets();

$render_preview_select = static function (string $id, string $label, string $placeholder, array $choices, bool $disabled = false, array $settings = array()): void {
    $options = array();
    foreach ($choices as $value => $choice) {
        $options[] = array('value' => $value, 'label' => $choice);
    }

    if (isset($settings['button_prefix'])) {
        echo '<div class="design-guide__sort">';
    } else {
        echo '<div class="design-guide__select-field"><label for="' . esc_attr($id . '-button') . '">' . esc_html($label) . '</label>';
    }

    car_filter_render_dropdown(array_merge(array(
        'id' => $id,
        'name' => $id,
        'placeholder' => $placeholder,
        'options' => $options,
        'disabled' => $disabled,
        'searchable' => false,
        'show_count' => false,
        'data_attrs' => array('group' => 'design-guide-controls', 'filter-type' => $id),
    ), $settings));
    echo '</div>';
};

$sections = array(
    'foundations' => 'Typography',
    'colours' => 'Colours',
    'corner-radii' => 'Corner radii',
    'actions' => 'Buttons & links',
    'fields' => 'Forms',
    'navigation' => 'Search & navigation',
    'cards' => 'Cards',
    'media' => 'Images & media',
    'data' => 'Tables & details',
    'overlays' => 'Dialogs & overlays',
    'states' => 'Feedback & states',
    'surfaces' => 'Page patterns',
);
$cars_url = autoagora_localized_page_url('cars');
$dealers_url = autoagora_localized_page_url('dealerships');
$requests_url = autoagora_localized_page_url('buyer-requests');
$sell_url = autoagora_localized_page_url('add-listing');
$blog_url = autoagora_localized_page_url('blog');

$car = new WP_Query(array(
    'post_type' => 'car',
    'post_status' => 'publish',
    'posts_per_page' => 1,
    'fields' => 'ids',
    'no_found_rows' => true,
    'car_listing_state_active_only' => true,
));
$car_id = (int) ($car->posts[0] ?? 0);
$guides = get_posts(array(
    'post_type' => 'cyprus_posts',
    'post_status' => 'publish',
    'posts_per_page' => 1,
    'update_post_term_cache' => false,
));
$guide = $guides[0] ?? null;
$hero_image = $theme_uri . '/assets/images/homepage-family-7669212-960.webp';
$listing_photo = '';
foreach ((array) get_post_meta($car_id, 'car_images', true) as $image) {
    $image_id = is_array($image) ? absint($image['ID'] ?? 0) : absint($image);
    if ($image_id && ($listing_photo = wp_get_attachment_image_url($image_id, 'large'))) {
        break;
    }
}

get_header();
?>

<main id="brx-content" class="design-guide ag-buttons ag-marketplace-buttons">
    <div class="design-guide__container">
        <header class="design-guide__intro">
            <h1>AutoAgora Design Guide</h1>
            <p>Review one example of each component and its key states. Use the section links when giving feedback. Preview controls do not submit forms or save changes.</p>
        </header>
        <nav class="design-guide__index" aria-label="Design guide sections">
            <?php foreach ($sections as $id => $label) : ?>
                <a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>

        <section id="foundations" class="design-guide__section" aria-labelledby="foundations-title">
            <h2 id="foundations-title">Typography</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample" id="heading-levels">
                    <h3>Headings</h3>
                    <div class="design-guide__type-levels">
                        <div><small>Display</small><p class="design-guide__type-display">Find your next car</p></div>
                        <div><small>H1 · Page</small><h1>Used cars in Cyprus</h1></div>
                        <div><small>H2 · Section</small><h2>Latest cars</h2></div>
                        <div><small>H3 · Subsection</small><h3>Browse by brand</h3></div>
                        <div><small>H4 · Card</small><h4>Toyota Yaris Hybrid</h4></div>
                        <div><small>H5 · Detail group</small><h5>Vehicle history</h5></div>
                        <div><small>H6 · Minor heading</small><h6>Service records</h6></div>
                    </div>
                    <small>Headings, display text and field labels use Inter Tight at 500. Body text uses Inter at 400. Button labels and emphasis use Inter at 500. All use the font’s default letter spacing.</small>
                </div>
                <div class="design-guide__sample" id="body-copy">
                    <h3>Body copy and metadata</h3>
                    <div class="design-guide__stack">
                        <p>Search used cars from local dealerships and private sellers. Explore the <a href="<?php echo esc_url($cars_url); ?>">latest listings</a> by budget, location and mileage.</p>
                        <p><strong>Full service history</strong> · <em>Available to view by appointment</em></p>
                        <ul><li>Automatic transmission</li><li>Two previous owners</li></ul>
                        <ol><li>Compare similar cars</li><li>Arrange a viewing</li></ol>
                        <blockquote>Check the service history before booking a test drive.</blockquote>
                        <p><small>Posted <time datetime="2026-12-01">1 December 2026</time> · Nicosia</small></p>
                        <p><strong class="car-card-price">€12,450</strong> <small>· 82,000 km</small></p>
                    </div>
                </div>
            </div>
        </section>

        <section id="colours" class="design-guide__section" aria-labelledby="colours-title">
            <h2 id="colours-title">Colour palette</h2>
            <p>The original Marketplace blues are used for links, actions, selection and focus. Slate neutrals carry the interface. Green, amber and red communicate status.</p>
            <?php
            $palette = array(
                'Brand' => array(
                    array('AutoAgora blue', 'brand', 'The dealership button’s base colour and the focus outline.'),
                    array('AutoAgora deep blue', 'brand-deep', 'Links and selected pills.'),
                ),
                'Neutrals' => array(
                    array('Text', 'text', 'Headings, body copy and labels.'),
                    array('Muted text', 'text-muted', 'Metadata, hints and placeholders.'),
                    array('Surface', 'surface', 'Cards, inputs, menus and dialogs.'),
                    array('Canvas', 'canvas', 'Page backgrounds and quiet controls.'),
                    array('Muted surface', 'surface-muted', 'Hover, disabled fields and loading placeholders.'),
                    array('Border', 'border', 'Cards, inputs, secondary buttons and dividers.'),
                ),
                'Status' => array(
                    array('Success', 'success', 'Verification, success and positive price signals.'),
                    array('Warning', 'warning', 'Cautions, pending states and ratings.'),
                    array('Danger', 'danger', 'Errors, destructive actions and the saved heart.'),
                ),
            );
            ?>
            <div class="design-guide__palette">
                <?php foreach ($palette as $group => $swatches) : ?>
                    <div class="design-guide__sample">
                        <h3><?php echo esc_html($group); ?></h3>
                        <ul class="design-guide__swatches">
                            <?php foreach ($swatches as list($label, $name, $usage)) : ?>
                                <?php $token = '--aa-color-' . $name; ?>
                                <li>
                                    <span class="design-guide__swatch" style="<?php echo esc_attr('--swatch: var(' . $token . ')'); ?>" aria-hidden="true"></span>
                                    <div>
                                        <strong><?php echo esc_html($label); ?></strong>
                                        <code data-guide-colour="<?php echo esc_attr($token); ?>"></code>
                                        <code class="design-guide__colour-token"><?php echo esc_html($token); ?></code>
                                        <small><?php echo esc_html($usage); ?></small>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="design-guide__sample design-guide__colour-usage">
                <h3>Colour pairings</h3>
                <div class="design-guide__row">
                    <span class="design-guide__pair design-guide__pair--action">Primary action</span>
                    <span class="design-guide__pair design-guide__pair--hover">Action hover</span>
                    <span class="design-guide__pair design-guide__status--info">Information</span>
                    <span class="design-guide__pair design-guide__status--success">Success</span>
                    <span class="design-guide__pair design-guide__status--warning">Warning</span>
                    <span class="design-guide__pair design-guide__status--error">Error</span>
                </div>
                <p>Primary buttons use the dealership button’s subtle highlight. Status backgrounds are derived from the palette above.</p>
            </div>
        </section>

        <section id="corner-radii" class="design-guide__section" aria-labelledby="corner-radii-title">
            <h2 id="corner-radii-title">Corner radii</h2>
            <div class="design-guide__sample design-guide__radius-samples">
                <?php foreach (array(
                    array('Details', 'detail', '8 px', 'Inputs, badges and thumbnails'),
                    array('Cards', 'card', '16 px', 'Listings, tiles, menus and dialogs'),
                    array('Hero', 'hero', '24 px', 'Homepage hero and large feature panels'),
                    array('Pills', 'pill', 'Full', 'Buttons, filters and pagination'),
                ) as list($label, $name, $value, $usage)) : ?>
                    <figure class="design-guide__figure">
                        <div class="design-guide__radius-shape" style="<?php echo esc_attr('--radius-preview: var(--aa-radius-' . $name . ')'); ?>" aria-hidden="true"></div>
                        <figcaption>
                            <strong><?php echo esc_html($label); ?></strong> · <?php echo esc_html($value); ?>
                            <span><?php echo esc_html($usage); ?></span>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="actions" class="design-guide__section" aria-labelledby="actions-title">
            <h2 id="actions-title">Buttons and links</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample" id="button-sizes">
                    <h3>Marketplace button kit</h3>
                    <dl class="design-guide__button-sizes">
                        <?php foreach (array('Standard' => '', 'Small' => 'btn-sm') as $label => $modifier) : ?>
                            <div>
                                <dt><?php echo esc_html($label); ?></dt>
                                <dd class="design-guide__row">
                                    <a class="btn btn-primary <?php echo esc_attr($modifier); ?>" href="<?php echo esc_url($sell_url); ?>">Sell your car</a>
                                    <a class="btn btn-outline-secondary <?php echo esc_attr($modifier); ?>" href="<?php echo esc_url($dealers_url); ?>">View dealerships</a>
                                </dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
                <div class="design-guide__sample" id="icon-actions">
                    <h3>Icon-only buttons</h3>
                    <dl class="design-guide__button-sizes">
                        <?php foreach (array('Standard' => '', 'Small' => 'btn-sm') as $label => $modifier) : ?>
                            <div>
                                <dt><?php echo esc_html($label); ?></dt>
                                <dd class="design-guide__row">
                                    <a class="btn btn-primary btn-icon <?php echo esc_attr($modifier); ?>" href="<?php echo esc_url($cars_url); ?>" aria-label="Search cars"><?php echo autoagora_code_header_icon('search'); ?></a>
                                    <button type="button" class="btn btn-outline-secondary btn-icon <?php echo esc_attr($modifier); ?>" data-guide-toggle aria-label="Favourite listing" aria-pressed="false"><?php echo autoagora_code_header_icon('heart'); ?></button>
                                </dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
                <div class="design-guide__sample" id="button-variants">
                    <h3>Button variants and states</h3>
                    <div class="design-guide__stack">
                        <div class="design-guide__row">
                            <a class="btn btn-primary" href="<?php echo esc_url($sell_url); ?>"><?php echo autoagora_code_header_icon('add'); ?> Add listing</a>
                            <button type="button" class="btn btn-outline-secondary" data-guide-dialog="guide-filters">Show filters <?php echo autoagora_code_header_icon('chevron'); ?></button>
                        </div>
                        <div class="design-guide__row">
                            <button type="button" class="btn btn-primary" data-button-tone="danger" data-guide-dialog="guide-confirm">Delete listing</button>
                            <button type="button" class="btn btn-primary" disabled>Disabled</button>
                            <button type="button" class="btn btn-primary" disabled><span class="design-guide__spinner" aria-hidden="true"></span> Saving…</button>
                        </div>
                        <a class="btn btn-primary design-guide__button-block" href="<?php echo esc_url($cars_url); ?>">Browse cars</a>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Contact buttons and text links</h3>
                    <div class="design-guide__row">
                        <button type="button" class="btn btn-primary btn-sm" data-guide-dialog="guide-phone">Show phone number</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-guide-dialog="guide-contact">Message seller</button>
                    </div>
                    <div class="design-guide__stack design-guide__button-links">
                        <a href="<?php echo esc_url($cars_url); ?>">Used Cars</a>
                        <?php echo autoagora_marketplace_arrow_link($dealers_url, 'Browse dealerships'); ?>
                        <a class="design-guide__breadcrumb ag-link-with-arrow" href="<?php echo esc_url($cars_url); ?>"><?php echo autoagora_link_arrow_svg(true); ?><span>Used Cars for Sale in Cyprus</span></a>
                    </div>
                </div>
            </div>
        </section>

        <section id="fields" class="design-guide__section" aria-labelledby="fields-title">
            <h2 id="fields-title">Forms</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Marketplace filters</h3>
                    <?php echo do_shortcode('[car_filters filters="make,model,price,mileage" mode="redirect" layout="vertical" show_button="false" group="design-guide"]'); ?>
                </div>
                <div class="design-guide__sample" id="text-inputs">
                    <h3>Text and number fields</h3>
                    <div class="design-guide__stack">
                        <label>Listing title <input type="text" placeholder="e.g. Toyota Yaris Hybrid"></label>
                        <label>Search listings <input type="search" placeholder="Try Toyota Corolla"></label>
                        <label>Asking price <span class="design-guide__input-group"><span aria-hidden="true">€</span><input type="number" min="1" placeholder="12,450"></span></label>
                        <label>Vehicle description <textarea rows="3" placeholder="Describe the condition and service history"></textarea></label>
                        <label>Registration date <input type="date"></label>
                    </div>
                </div>
                <div class="design-guide__sample" id="account-inputs">
                    <h3>Account and validation fields</h3>
                    <div class="design-guide__stack">
                        <label><span>Email address <span aria-hidden="true">*</span></span><input type="email" required aria-invalid="true" aria-describedby="guide-email-error" value="example"></label>
                        <small class="design-guide__validation" id="guide-email-error">Enter a valid email address.</small>
                        <label>Phone number <input type="tel" inputmode="tel" placeholder="+357 99 000 000" aria-describedby="guide-phone-hint"></label>
                        <small id="guide-phone-hint">Include the country code.</small>
                        <div>
                            <label>Password <input id="guide-password" type="password" placeholder="Enter your password"></label>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-guide-password aria-controls="guide-password" aria-pressed="false">Show password</button>
                        </div>
                        <label>Verification code <input type="text" inputmode="numeric" maxlength="6" placeholder="000000"></label>
                        <label>Account reference <input type="text" value="AA-2048" readonly></label>
                    </div>
                </div>
                <div class="design-guide__sample" id="selection-inputs">
                    <h3>Selection controls</h3>
                    <div class="design-guide__stack">
                        <?php $render_preview_select('guide-district', 'District', 'Choose a district', array('nicosia' => 'Nicosia', 'limassol' => 'Limassol')); ?>
                        <?php $render_preview_select('guide-disabled-model', 'Model', 'Select a brand first', array(), true); ?>
                        <label class="design-guide__choice"><input type="checkbox" checked> Include listings with photos</label>
                        <fieldset><legend>Seller type</legend>
                            <label class="design-guide__choice"><input type="radio" name="guide-seller" checked> All sellers</label>
                            <label class="design-guide__choice"><input type="radio" name="guide-seller"> Dealerships</label>
                        </fieldset>
                        <label class="design-guide__choice"><input type="checkbox" class="design-guide__switch" role="switch"> Email me when new cars match</label>
                    </div>
                </div>
            </div>
        </section>

        <section id="navigation" class="design-guide__section" aria-labelledby="navigation-title">
            <h2 id="navigation-title">Search and navigation</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Filter pills</h3>
                    <div class="aag-filter-pills" aria-label="Example filters">
                        <a class="aag-filter-pill" href="<?php echo esc_url($cars_url); ?>">Location</a>
                        <a class="aag-filter-pill" aria-current="true" href="<?php echo esc_url(add_query_arg('make', 'bmw', $cars_url)); ?>">BMW</a>
                        <a class="aag-filter-pill" href="<?php echo esc_url($cars_url); ?>">Price</a>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Numbered pagination</h3>
                    <nav class="design-guide__row" aria-label="Example pagination">
                        <a class="prev page-numbers" href="#navigation">Previous</a>
                        <a class="page-numbers" href="#navigation">1</a>
                        <span class="page-numbers current" aria-current="page">2</span>
                        <a class="page-numbers" href="#navigation">3</a>
                        <span class="page-numbers dots">…</span>
                        <a class="next page-numbers" href="#navigation">Next</a>
                    </nav>
                </div>
                <div class="design-guide__sample">
                    <h3>Results and sorting</h3>
                    <div class="design-guide__row design-guide__results">
                        <span>24 cars found</span>
                        <?php
                        $render_preview_select('guide-sort', 'Sort by:', 'Newest', array(
                            'newest' => 'Newest',
                            'relevance' => 'Best Match',
                            'oldest' => 'Oldest',
                            'price-asc' => 'Price: Low to High',
                            'price-desc' => 'Price: High to Low',
                            'mileage-asc' => 'Mileage: Low to High',
                            'mileage-desc' => 'Mileage: High to Low',
                            'year-desc' => 'Year: Newest',
                            'year-asc' => 'Year: Oldest',
                        ), false, array(
                            'button_prefix' => 'Sort by:',
                            'selected' => 'newest',
                            'show_empty' => false,
                        ));
                        ?>
                    </div>
                </div>
                <div class="design-guide__sample" id="menus">
                    <h3>Menus and tabs</h3>
                    <div class="design-guide__stack">
                        <nav class="design-guide__breadcrumb design-guide__row" aria-label="Example breadcrumb">
                            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">/</span>
                            <a href="<?php echo esc_url($cars_url); ?>">Cars</a><span aria-hidden="true">/</span>
                            <span aria-current="page">Toyota Yaris</span>
                        </nav>
                        <details class="design-guide__menu">
                            <summary>Account <?php echo autoagora_code_header_icon('chevron'); ?></summary>
                            <div>
                                <a href="<?php echo esc_url(autoagora_localized_page_url('my-account')); ?>">My account</a>
                                <a href="<?php echo esc_url(autoagora_localized_page_url('my-listings')); ?>">My listings</a>
                                <a href="<?php echo esc_url(autoagora_localized_page_url('favourite-listings')); ?>">Saved cars</a>
                            </div>
                        </details>
                        <div data-guide-tabs>
                            <div class="design-guide__tabs" role="tablist" aria-label="Listing details">
                                <button class="btn btn-outline-secondary btn-sm" type="button" role="tab" id="guide-tab-specs" aria-selected="true" aria-controls="guide-panel-specs">Specifications</button>
                                <button class="btn btn-outline-secondary btn-sm" type="button" role="tab" id="guide-tab-history" aria-selected="false" aria-controls="guide-panel-history" tabindex="-1">History</button>
                            </div>
                            <div role="tabpanel" id="guide-panel-specs" aria-labelledby="guide-tab-specs" tabindex="0">Hybrid · Automatic · 82,000 km</div>
                            <div role="tabpanel" id="guide-panel-history" aria-labelledby="guide-tab-history" tabindex="0" hidden>Two owners · Full service history</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="cards" class="design-guide__section" aria-labelledby="cards-title">
            <h2 id="cards-title">Cards</h2>
            <div class="design-guide__cards">
                <div class="design-guide__specimen">
                    <h3>Car listing</h3>
                    <?php if ($car_id) : ?>
                        <?php
                        ob_start();
                        render_car_card($car_id);
                        $card = new WP_HTML_Tag_Processor(ob_get_clean());
                        while ($card->next_tag()) {
                            if ($card->has_class('car-card-arrow') || $card->has_class('favorite-btn')) {
                                $card->add_class('btn');
                                $card->add_class('btn-outline-secondary');
                                $card->add_class('btn-icon');
                                $card->add_class('btn-sm');
                            } elseif ($card->has_class('car-card-view-all-btn')) {
                                $card->add_class('btn');
                                $card->add_class('btn-primary');
                                $card->add_class('btn-sm');
                            }
                        }
                        echo $card->get_updated_html(); // The listing renderer escapes its data.
                        ?>
                    <?php else : ?>
                        <p>Staging has no cars to preview.</p>
                    <?php endif; ?>
                </div>
                <div class="design-guide__specimen">
                    <h3>Dealership directory</h3>
                    <a class="aa-dealer-archive aa-dealer-archive__dealer" href="<?php echo esc_url($dealers_url); ?>">
                        <span class="aa-dealer-archive__logo" aria-hidden="true">AA</span>
                        <span class="aa-dealer-archive__dealer-info">
                            <span class="aa-dealer-archive__name">Demo Motors</span>
                            <span class="aa-dealer-archive__stock">12 listings</span>
                            <span class="aa-dealer-archive__city">Nicosia</span>
                        </span>
                    </a>
                </div>
                <div class="design-guide__specimen">
                    <h3>Buyer request</h3>
                    <article class="buyer-request-card">
                        <a class="buyer-request-card-link" href="<?php echo esc_url($requests_url); ?>">
                            <div class="buyer-request-card-header">
                                <h4 class="buyer-request-title">Toyota Yaris Hybrid</h4>
                                <div class="buyer-request-price"><span class="buyer-request-price-label">Up to</span> <strong class="buyer-request-price-amount">€12,000</strong></div>
                            </div>
                            <div class="buyer-request-description">Automatic, with service history and under 100,000 km.</div>
                            <div class="buyer-request-card-footer"><span>Today</span><span class="buyer-request-view-link"><span class="ag-link-label">View request</span><?php echo autoagora_link_arrow_svg(); ?></span></div>
                        </a>
                    </article>
                </div>
                <div class="design-guide__specimen" id="editorial-card">
                    <h3>Buying guide</h3>
                    <a class="custom-homepage-article" href="<?php echo esc_url($guide ? get_permalink($guide) : $blog_url); ?>">
                        <div class="custom-homepage-article-image">
                            <?php if ($guide && has_post_thumbnail($guide)) : ?>
                                <?php echo get_the_post_thumbnail($guide, 'medium_large', array('alt' => '', 'loading' => 'lazy')); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url($hero_image); ?>" alt="" loading="lazy" decoding="async">
                            <?php endif; ?>
                        </div>
                        <div class="custom-homepage-article-body ag-link-with-arrow"><strong class="ag-link-label"><?php echo esc_html($guide ? get_the_title($guide) : 'What to check when buying a used car'); ?></strong><?php echo autoagora_link_arrow_svg(); ?></div>
                    </a>
                </div>
                <div class="design-guide__specimen" id="profile-card">
                    <h3>Seller profile</h3>
                    <div class="design-guide__panel design-guide__stack">
                        <div class="design-guide__row"><span class="design-guide__avatar" aria-hidden="true">DM</span><strong>Demo Motors</strong></div>
                        <?php echo autoagora_marketplace_verified_badge(); ?>
                        <span>Nicosia · 12 active listings</span>
                        <?php echo autoagora_marketplace_arrow_link($dealers_url, 'View seller inventory'); ?>
                    </div>
                </div>
                <div class="design-guide__specimen" id="review-card">
                    <h3>Seller review</h3>
                    <div class="design-guide__panel design-guide__stack">
                        <div class="design-guide__row"><span class="design-guide__avatar" aria-hidden="true">AC</span><strong>Alex C.</strong></div>
                        <span aria-label="4 out of 5 stars" role="img"><span class="star star-full" aria-hidden="true">★★★★</span><span class="star star-empty" aria-hidden="true">★</span></span>
                        <p>The car matched the listing and the seller had the service history ready.</p>
                        <small>2 December 2026</small>
                    </div>
                </div>
                <div class="design-guide__specimen" id="brand-tile">
                    <h3>Brand tile</h3>
                    <div class="custom-homepage-brands">
                        <a href="<?php echo esc_url(add_query_arg('make', 'toyota', $cars_url)); ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><use href="<?php echo esc_url($theme_uri . '/assets/car-brand-marks.svg#toyota'); ?>"></use></svg>
                            <span>Toyota</span>
                        </a>
                    </div>
                </div>
                <div class="design-guide__specimen" id="feature-card">
                    <h3>Feature card</h3>
                    <div class="design-guide__panel design-guide__feature">
                        <h4>Find cars by budget</h4>
                        <p>See what’s available within your price range.</p>
                        <?php echo autoagora_marketplace_arrow_link($cars_url, 'Browse by price'); ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="media" class="design-guide__section" aria-labelledby="media-title">
            <h2 id="media-title">Images and media</h2>
            <div class="design-guide__grid">
                <figure class="design-guide__sample design-guide__figure" id="hero-image">
                    <h3>Homepage hero</h3>
                    <div class="custom-homepage-hero-panel">
                        <div class="custom-homepage-search-card">
                            <h4 class="design-guide__type-display">Find your next car</h4>
                            <a class="btn btn-primary" href="<?php echo esc_url($cars_url); ?>">Browse cars</a>
                        </div>
                        <div class="custom-homepage-hero-media">
                            <img class="custom-homepage-hero-image" src="<?php echo esc_url($hero_image); ?>" alt="Family at the back of a parked car" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <figcaption>The larger radius wraps the search panel and image together.</figcaption>
                </figure>
                <figure class="design-guide__sample design-guide__figure" id="listing-gallery">
                    <h3>Listing gallery</h3>
                    <?php if ($listing_photo) : ?>
                        <img class="design-guide__photo design-guide__photo--listing" src="<?php echo esc_url($listing_photo); ?>" alt="Vehicle from a staging listing" loading="lazy" decoding="async">
                        <div class="design-guide__gallery-strip">
                            <button type="button" class="design-guide__thumbnail" data-guide-dialog="guide-lightbox" aria-label="Enlarge vehicle photo"><img src="<?php echo esc_url($listing_photo); ?>" alt="" loading="lazy" decoding="async"></button>
                        </div>
                        <figcaption>Listing image, selected thumbnail and full-size viewer.</figcaption>
                    <?php else : ?>
                        <p>No staging listing photo is available.</p>
                    <?php endif; ?>
                </figure>
                <figure class="design-guide__sample design-guide__figure" id="image-fallback">
                    <h3>Missing listing image</h3>
                    <div class="design-guide__photo-placeholder"><?php echo autoagora_code_header_icon('car'); ?><span>No photo available</span></div>
                    <figcaption>Fallback for a missing or unavailable vehicle photo.</figcaption>
                </figure>
                <div class="design-guide__sample" id="upload">
                    <h3>Photo picker and drop zone</h3>
                    <label class="design-guide__drop-zone">
                        <?php echo autoagora_code_header_icon('add'); ?>
                        <strong>Choose photos or drop them here</strong>
                        <small>JPG, PNG or WebP. This preview keeps files on your device.</small>
                        <input type="file" accept="image/jpeg,image/png,image/webp" multiple data-guide-files aria-describedby="guide-file-status">
                    </label>
                    <p id="guide-file-status" role="status">No photos selected.</p>
                </div>
            </div>
        </section>

        <section id="data" class="design-guide__section" aria-labelledby="data-title">
            <h2 id="data-title">Tables and details</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample" id="inventory-table">
                    <h3>Inventory table</h3>
                    <div class="design-guide__table-region" tabindex="0" role="region" aria-label="Example stock inventory table">
                        <table class="design-guide__table" aria-label="Stock inventory">
                            <thead><tr><th scope="col">Vehicle</th><th scope="col">Price</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
                            <tbody><tr><th scope="row">Toyota Yaris <small>2020 · 82,000 km</small></th><td>€12,450</td><td><span class="design-guide__status design-guide__status--success">Active</span></td><td><button class="btn btn-outline-secondary btn-sm" type="button" data-guide-dialog="guide-listing">Edit</button></td></tr></tbody>
                        </table>
                    </div>
                </div>
                <div class="design-guide__sample" id="vehicle-specs">
                    <h3>Vehicle specifications</h3>
                    <dl class="design-guide__definition">
                        <div><dt>Fuel type</dt><dd>Hybrid</dd></div>
                        <div><dt>Transmission</dt><dd>Automatic</dd></div>
                        <div><dt>Mileage</dt><dd>82,000 km</dd></div>
                    </dl>
                </div>
                <div class="design-guide__sample" id="dashboard-metric">
                    <h3>Dashboard metric</h3>
                    <dl class="design-guide__panel design-guide__metric"><dt>Active listings</dt><dd>24</dd></dl>
                </div>
                <div class="design-guide__sample" id="disclosure">
                    <h3>Accordion and checklist</h3>
                    <details class="design-guide__panel">
                        <summary>What should I check before buying?</summary>
                        <p>Ask to see the service history and confirm the mileage before booking a test drive.</p>
                    </details>
                    <ol class="design-guide__steps" aria-label="Listing progress">
                        <li>Photos</li><li aria-current="step">Vehicle details</li><li>Review</li>
                    </ol>
                </div>
                <div class="design-guide__sample" id="location-card">
                    <h3>Location and directions</h3>
                    <div class="design-guide__panel design-guide__stack">
                        <div class="design-guide__photo-placeholder"><span>Map preview unavailable</span></div>
                        <strong>Location</strong>
                        <span>Strovolos, Nicosia</span>
                        <?php echo autoagora_marketplace_arrow_link($dealers_url, 'View dealerships in Nicosia'); ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="overlays" class="design-guide__section" aria-labelledby="overlays-title">
            <h2 id="overlays-title">Dialogs and overlays</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample" id="dialog-examples">
                    <h3>Dialogs</h3>
                    <div class="design-guide__row">
                        <button class="btn btn-primary" type="button" data-guide-dialog="guide-filters">Filters</button>
                        <button class="btn btn-outline-secondary" type="button" data-guide-dialog="guide-report">Report a listing</button>
                        <button class="btn btn-outline-secondary" type="button" data-guide-dialog="guide-share">Share</button>
                        <button class="btn btn-primary" data-button-tone="danger" type="button" data-guide-dialog="guide-confirm">Delete listing</button>
                    </div>
                </div>
                <div class="design-guide__sample" id="inline-overlays">
                    <h3>Tooltip and notice</h3>
                    <div class="design-guide__stack">
                        <div class="design-guide__tooltip">
                            <button class="btn btn-outline-secondary btn-sm" type="button" aria-describedby="guide-price-tip">What is a Great Deal?</button>
                            <span id="guide-price-tip" role="tooltip">The asking price is below typical prices for comparable cars.</span>
                        </div>
                        <div class="design-guide__banner">
                            <span>Choose your cookie preferences.</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-guide-dialog="guide-cookies">Manage preferences</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $dialogs = array(
                'guide-filters' => array('Filters', 'Choose the filters you want to apply.', 'Apply filters'),
                'guide-report' => array('Report a listing', 'Tell us why the listing needs a review.', 'Submit report'),
                'guide-share' => array('Share listing', 'Copy the link to share this example.', 'Done'),
                'guide-confirm' => array('Delete this listing?', 'The listing would be removed from your inventory.', 'Delete listing'),
                'guide-contact' => array('Contact seller', 'Ask about availability or arrange a viewing.', 'Done'),
                'guide-phone' => array('Seller phone number', 'Example contact number for a listing.', 'Done'),
                'guide-cookies' => array('Cookie preferences', 'Essential cookies are always enabled.', 'Save preferences'),
                'guide-listing' => array('Edit stock', 'Update the asking price for this vehicle.', 'Save changes'),
            );
            ?>
            <?php foreach ($dialogs as $id => list($title, $description, $action)) : ?>
                <dialog id="<?php echo esc_attr($id); ?>" class="design-guide__dialog" aria-labelledby="<?php echo esc_attr($id . '-title'); ?>">
                    <h3 id="<?php echo esc_attr($id . '-title'); ?>"><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($description); ?></p>
                    <form method="dialog" class="design-guide__stack">
                        <?php if ($id === 'guide-filters' || $id === 'guide-listing') : ?>
                            <label><?php echo $id === 'guide-filters' ? 'Maximum price' : 'Asking price'; ?> <input type="number" min="1" placeholder="€20,000"></label>
                        <?php elseif ($id === 'guide-report') : ?>
                            <?php $render_preview_select('guide-report-reason', 'Reason', 'Choose a reason', array('details' => 'Incorrect vehicle details', 'availability' => 'Listing is no longer available')); ?>
                            <label>Details <textarea rows="3" placeholder="Add any useful context"></textarea></label>
                        <?php elseif ($id === 'guide-share') : ?>
                            <label>Listing link <input type="url" readonly value="<?php echo esc_url($car_id ? get_permalink($car_id) : $cars_url); ?>"></label>
                        <?php elseif ($id === 'guide-contact') : ?>
                            <label>Message <textarea rows="3" placeholder="Hi, is the car still available?"></textarea></label>
                        <?php elseif ($id === 'guide-phone') : ?>
                            <strong>+357 00 000 000</strong>
                        <?php elseif ($id === 'guide-cookies') : ?>
                            <label class="design-guide__choice"><input type="checkbox" checked disabled> Essential</label>
                            <label class="design-guide__choice"><input type="checkbox"> Analytics</label>
                        <?php endif; ?>
                        <div class="design-guide__row">
                            <button class="btn btn-primary"<?php if ($id === 'guide-confirm') : ?> data-button-tone="danger"<?php endif; ?> value="apply"><?php echo esc_html($action); ?></button>
                            <button class="btn btn-outline-secondary" value="cancel" formnovalidate>Close</button>
                        </div>
                    </form>
                </dialog>
            <?php endforeach; ?>
            <?php if ($listing_photo) : ?>
                <dialog id="guide-lightbox" class="design-guide__dialog design-guide__lightbox" aria-labelledby="guide-lightbox-title">
                    <h3 id="guide-lightbox-title">Listing photo</h3>
                    <img src="<?php echo esc_url($listing_photo); ?>" alt="Vehicle from a staging listing" loading="lazy" decoding="async">
                    <form method="dialog"><button class="btn btn-outline-secondary">Close photo</button></form>
                </dialog>
            <?php endif; ?>
        </section>

        <section id="states" class="design-guide__section" aria-labelledby="states-title">
            <h2 id="states-title">Feedback, badges and states</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Listing and verification</h3>
                    <div class="design-guide__row">
                        <?php echo autoagora_marketplace_verified_badge(); ?>
                        <span class="car-card-badge badge-full">Full Details</span>
                        <span class="car-card-badge badge-extra">Extra Details</span>
                        <span class="car-card-signal-badge car-card-signal-badge--popular">Popular</span>
                        <span class="car-card-badge car-card-promotion-badge--priority">Priority</span>
                        <span class="car-card-badge car-card-promotion-badge--showcase">Showcase</span>
                    </div>
                    <h3>Price insights</h3>
                    <div class="design-guide__row">
                        <span class="car-card-price-insight car-card-price-insight--great">Great Deal</span>
                        <span class="car-card-price-insight car-card-price-insight--good">Good Deal</span>
                        <span class="car-card-price-insight car-card-price-insight--fair">Fair Deal</span>
                        <span class="car-card-price-insight car-card-price-insight--above">Above typical</span>
                    </div>
                    <h3>Listing and connection status</h3>
                    <div class="design-guide__row">
                        <span class="design-guide__status design-guide__status--info">Draft</span>
                        <span class="design-guide__status design-guide__status--warning">Pending review</span>
                        <span class="design-guide__status design-guide__status--success">Active</span>
                        <span class="design-guide__status">Sold</span>
                        <span class="design-guide__status design-guide__status--error">Expired</span>
                    </div>
                </div>
                <div class="design-guide__sample" id="alerts">
                    <h3>Inline alerts</h3>
                    <div class="design-guide__stack">
                        <div class="design-guide__status--info design-guide__alert"><strong>Tip</strong> Add a photo of the service history.</div>
                        <div class="buyer-request-success-message design-guide__alert"><strong>Success</strong> Your buyer request has been submitted.</div>
                        <div class="design-guide__status--warning design-guide__alert"><strong>Warning</strong> This listing expires in two days.</div>
                        <div class="form-error-message design-guide__alert"><strong>Error</strong> Check the highlighted fields and try again.</div>
                    </div>
                </div>
                <div class="design-guide__sample" id="loading-empty">
                    <h3>Loading and empty results</h3>
                    <div class="design-guide__stack">
                        <div class="design-guide__loading" aria-label="Example loading state">
                            <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
                        </div>
                        <label class="design-guide__progress">Upload progress <progress value="60" max="100">60%</progress><small>60%</small></label>
                        <div class="design-guide__empty">
                            <strong>No cars found</strong>
                            <p>Try a different brand or increase your budget.</p>
                            <a href="<?php echo esc_url($cars_url); ?>">Clear filters</a>
                        </div>
                    </div>
                </div>
                <div class="design-guide__sample" id="toast">
                    <h3>Toast</h3>
                    <div class="design-guide__row">
                        <button class="btn btn-primary" type="button" data-guide-toast>Preview toast</button>
                    </div>
                    <div class="design-guide__toast" data-guide-toast-box hidden>
                        <span role="status">Changes saved</span>
                        <button class="btn btn-outline-secondary btn-icon btn-sm" type="button" data-guide-dismiss aria-label="Dismiss toast"><?php echo autoagora_code_header_icon('close'); ?></button>
                    </div>
                </div>
            </div>
        </section>

        <section id="surfaces" class="design-guide__section" aria-labelledby="surfaces-title">
            <h2 id="surfaces-title">Page patterns</h2>
            <p>The site header, footer and mobile navigation surround this page. Open the examples to see the rest of each page layout.</p>
            <div class="design-guide__grid">
                <?php foreach (array(
                    array('Homepage', 'Hero search, brand tiles and article cards.', home_url('/')),
                    array('Cars', 'Filter drawer, sort menu and listing grid.', $cars_url),
                    array('Vehicle details', 'Photo gallery, seller panel and vehicle specifications.', $car_id ? get_permalink($car_id) : $cars_url),
                    array('Dealership directory', 'Dealer cards, stock counts and location filters.', $dealers_url),
                    array('Buyer requests', 'Request cards, budgets and status messages.', $requests_url),
                    array('Buying advice', 'Article cards, editorial headings and in-content links.', $blog_url),
                    array('Sell your car', 'Labels, required fields and listing submission.', $sell_url),
                    array('Account', 'Profile, saved cars and listing management.', autoagora_localized_page_url('my-account')),
                    array('Dealer workspace', 'Dashboard controls, tables, dialogs and status labels.', add_query_arg('autoagora_connect', 'workspace', home_url('/'))),
                ) as list($label, $description, $url)) : ?>
                    <div class="design-guide__sample">
                        <h3><?php echo esc_html($label); ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                        <?php echo autoagora_marketplace_arrow_link($url, 'Open ' . $label); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</main>

<?php get_footer(); ?>
