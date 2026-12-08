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
    'guide-homepage-components' => array('/assets/css/custom-homepage.css', ''),
    'autoagora-design-guide' => array('/assets/css/design-guide.css', ''),
);
foreach ($styles as $handle => list($path, $preview_path)) {
    if (is_readable($theme_dir . $path)) {
        wp_enqueue_style($handle, $theme_uri . $path, array('bricks-child-theme-css'), filemtime($theme_dir . $path));
    } elseif ($preview_path !== '' && is_readable(WPMU_PLUGIN_DIR . $preview_path)) {
        wp_enqueue_style($handle, WPMU_PLUGIN_URL . $preview_path, array('bricks-child-theme-css'), filemtime(WPMU_PLUGIN_DIR . $preview_path));
    }
}

if (!function_exists('autoagora_marketplace_arrow_link')) {
    $components = $theme_dir . '/includes/marketplace-design/components.php';
    require_once is_readable($components)
        ? $components
        : WPMU_PLUGIN_DIR . $marketplace_preview . '/includes/marketplace-design/components.php';
}
autoagora_marketplace_components();
car_card_enqueue_assets();
car_filters_enqueue_assets();

$sections = array(
    'foundations' => 'Foundations',
    'actions' => 'Buttons & links',
    'fields' => 'Forms',
    'navigation' => 'Search & navigation',
    'cards' => 'Cards',
    'states' => 'Badges & states',
    'surfaces' => 'Page patterns',
    'consolidation' => 'Consolidation',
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

get_header();
?>

<main id="brx-content" class="design-guide">
    <div class="design-guide__container">
        <header class="design-guide__intro">
            <h1>AutoAgora Design Guide</h1>
            <p>A staging reference for comparing the components in use and deciding which styles to standardise.</p>
        </header>
        <nav class="design-guide__index" aria-label="Design guide sections">
            <?php foreach ($sections as $id => $label) : ?>
                <a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>

        <section id="foundations" class="design-guide__section" aria-labelledby="foundations-title">
            <h2 id="foundations-title">Foundations</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Typography</h3>
                    <p class="design-guide__type-display">Find your next car in Cyprus</p>
                    <p class="design-guide__type-title">Latest cars</p>
                    <p>Search used cars from local dealerships and private sellers.</p>
                    <small>Inter is used for headings, body text and interface labels on staging.</small>
                </div>
                <div class="design-guide__sample">
                    <h3>Colours in use</h3>
                    <ul class="design-guide__swatches">
                        <?php foreach (array('Marketplace link' => '#0B72C1', 'Active pill' => '#357FCA', 'Body text' => '#2A3546', 'Pill background' => '#F1F4F7', 'Verified badge' => '#EAF6ED') as $label => $colour) : ?>
                            <li><span style="--swatch: <?php echo esc_attr($colour); ?>" aria-hidden="true"></span><?php echo esc_html($label); ?> <code><?php echo esc_html($colour); ?></code></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>

        <section id="actions" class="design-guide__section" aria-labelledby="actions-title">
            <h2 id="actions-title">Buttons and links</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Default theme buttons</h3>
                    <div class="design-guide__row">
                        <a class="btn btn-primary" href="<?php echo esc_url($cars_url); ?>">Browse cars</a>
                        <a class="btn btn-secondary" href="<?php echo esc_url($dealers_url); ?>">View dealerships</a>
                        <button class="btn btn-primary" type="button" disabled>Disabled</button>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Marketplace button kit</h3>
                    <div class="design-guide__row ag-buttons ag-marketplace-buttons">
                        <a class="btn btn-primary" href="<?php echo esc_url($sell_url); ?>">Sell your car</a>
                        <a class="btn btn-outline-secondary" href="<?php echo esc_url($dealers_url); ?>">View dealership</a>
                        <a class="btn btn-sm btn-outline-secondary" href="#cards">Small button</a>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Text links</h3>
                    <div class="design-guide__stack">
                        <a href="<?php echo esc_url($cars_url); ?>">Used Cars</a>
                        <?php echo autoagora_marketplace_arrow_link($dealers_url, 'Browse dealerships'); ?>
                        <a class="design-guide__breadcrumb" href="<?php echo esc_url($cars_url); ?>"><span aria-hidden="true">←</span> Used Cars for Sale in Cyprus</a>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Contact and icon actions</h3>
                    <div class="design-guide__row ag-buttons ag-marketplace-buttons">
                        <button type="button" class="btn btn-primary btn-sm" disabled>Show phone number</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Message seller</button>
                        <a href="#states" class="aag-filter-pill" aria-label="View favourite states"><?php echo autoagora_code_header_icon('heart'); ?> Favourites</a>
                    </div>
                    <small>Contact controls shown as examples.</small>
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
                <div class="design-guide__sample">
                    <h3>Entry and validation</h3>
                    <div class="design-guide__stack">
                        <label>Search listings <input type="search" placeholder="Try Toyota Corolla"></label>
                        <label>District <select><option>Choose a district</option><option>Nicosia</option><option>Limassol</option></select></label>
                        <label>Vehicle description <textarea rows="2" placeholder="Describe the condition and service history"></textarea></label>
                        <label>Email address <input type="email" aria-invalid="true" aria-describedby="guide-email-error" value="example"></label>
                        <small class="design-guide__validation" id="guide-email-error">Enter a valid email address.</small>
                        <label class="design-guide__choice"><input type="checkbox" checked> Include listings with photos</label>
                        <fieldset><legend>Seller type</legend>
                            <label class="design-guide__choice"><input type="radio" name="guide-seller" checked> All sellers</label>
                            <label class="design-guide__choice"><input type="radio" name="guide-seller"> Dealerships</label>
                        </fieldset>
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
                        <label>Sort by <select><option>Newest</option><option>Best Match</option><option>Price: Low to High</option></select></label>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Filter dialog</h3>
                    <button class="btn btn-primary" type="button" commandfor="design-guide-filter-dialog" command="show-modal">Preview filters</button>
                    <dialog id="design-guide-filter-dialog" class="design-guide__dialog" aria-labelledby="design-guide-dialog-title">
                        <h3 id="design-guide-dialog-title">Filters</h3>
                        <p>Choose the filters you want to apply.</p>
                        <label>Maximum price <input type="number" placeholder="€20,000"></label>
                        <form method="dialog" class="design-guide__row">
                            <button class="btn btn-primary" value="apply">Apply filters</button>
                            <button class="btn btn-secondary" value="close">Close preview</button>
                        </form>
                    </dialog>
                </div>
            </div>
        </section>

        <section id="cards" class="design-guide__section" aria-labelledby="cards-title">
            <h2 id="cards-title">Cards</h2>
            <div class="design-guide__cards">
                <div class="design-guide__specimen">
                    <h3>Car listing</h3>
                    <?php if ($car_id) : ?>
                        <?php render_car_card($car_id); ?>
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
                            <div class="buyer-request-card-footer"><span>Today</span><span class="buyer-request-view-link">View request →</span></div>
                        </a>
                    </article>
                </div>
                <?php if ($guide) : ?>
                    <div class="design-guide__specimen">
                        <h3>Buying guide</h3>
                        <a class="custom-homepage-article" href="<?php echo esc_url(get_permalink($guide)); ?>">
                            <div class="custom-homepage-article-image"><?php echo get_the_post_thumbnail($guide, 'medium_large', array('alt' => '', 'loading' => 'lazy')); ?></div>
                            <div class="custom-homepage-article-body"><strong><?php echo esc_html(get_the_title($guide)); ?></strong><span aria-hidden="true">→</span></div>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="states" class="design-guide__section" aria-labelledby="states-title">
            <h2 id="states-title">Badges and states</h2>
            <div class="design-guide__grid">
                <div class="design-guide__sample">
                    <h3>Listing and verification</h3>
                    <div class="design-guide__row">
                        <?php echo autoagora_marketplace_verified_badge(); ?>
                        <span class="car-card-badge badge-full">Full Details</span>
                        <span class="car-card-badge badge-extra">Extra Details</span>
                        <span class="car-card-signal-badge car-card-signal-badge--popular">Popular</span>
                    </div>
                    <h3>Price insights</h3>
                    <div class="design-guide__row">
                        <span class="car-card-price-insight car-card-price-insight--great">Great Deal</span>
                        <span class="car-card-price-insight car-card-price-insight--fair">Fair Deal</span>
                        <span class="car-card-price-insight car-card-price-insight--above">Above typical</span>
                    </div>
                </div>
                <div class="design-guide__sample">
                    <h3>Feedback</h3>
                    <div class="buyer-request-success-message">Your buyer request has been submitted.</div>
                    <p class="design-guide__validation">Check the highlighted field and try again.</p>
                    <div class="design-guide__empty">
                        <strong>No cars found</strong>
                        <p>Try a different brand or increase your budget.</p>
                        <a href="<?php echo esc_url($cars_url); ?>">Clear filters</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="surfaces" class="design-guide__section" aria-labelledby="surfaces-title">
            <h2 id="surfaces-title">Page patterns</h2>
            <p>Open each staging page to see how its components work together.</p>
            <div class="design-guide__grid">
                <?php foreach (array(
                    array('Homepage', 'Hero search, brand tiles and article cards.', home_url('/')),
                    array('Cars', 'Filter drawer, sort menu and listing grid.', $cars_url),
                    array('Dealership directory', 'Dealer cards, stock counts and location filters.', $dealers_url),
                    array('Buyer requests', 'Request cards, budgets and status messages.', $requests_url),
                    array('Buying advice', 'Article cards, editorial headings and in-content links.', $blog_url),
                    array('Sell your car', 'Labels, required fields and listing submission.', $sell_url),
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

        <section id="consolidation" class="design-guide__section" aria-labelledby="consolidation-title">
            <h2 id="consolidation-title">What to standardise first</h2>
            <ol class="design-guide__priorities">
                <li><strong>Buttons and links.</strong> Pick one primary and one secondary treatment. Set a shared control height and reserve plain links for navigation.</li>
                <li><strong>Forms.</strong> Align the marketplace and dashboard on label spacing, borders, focus rings, and disabled and error states.</li>
                <li><strong>Cards.</strong> Use the same border, radius and padding across card families, with consistent placement for titles and supporting details.</li>
                <li><strong>Statuses.</strong> Use the same colour and wording wherever a status reappears. Keep verification and pricing signals easy to tell apart.</li>
            </ol>
        </section>
    </div>
</main>

<?php get_footer(); ?>
