<?php
/** Public Dealerships page. */

defined('ABSPATH') || exit;

require_once __DIR__ . '/directory.php';

$asset_url = defined('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL')
    ? AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL
    : get_stylesheet_directory_uri() . '/includes/dealership-archive';
$shared_url = get_stylesheet_directory_uri() . '/includes/dealer-integration/assets';
$marketplace_buttons = defined('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL')
    ? $asset_url . '/marketplace-buttons.css'
    : get_stylesheet_directory_uri() . '/includes/dealership-author/marketplace-buttons.css';
$filter_pills_dir = defined('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL') ? __DIR__ : dirname(__DIR__) . '/marketplace-design';
$filter_pills_url = defined('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL') ? $asset_url : get_stylesheet_directory_uri() . '/includes/marketplace-design';

wp_enqueue_style('autoagora-archive-button-kit', $shared_url . '/button-kit/buttons.css');
wp_enqueue_style('autoagora-archive-marketplace-buttons', $marketplace_buttons, array('autoagora-archive-button-kit'));
wp_enqueue_style('autoagora-filter-pills', $filter_pills_url . '/filter-pills.css', array('bricks-child-theme-css'), filemtime($filter_pills_dir . '/filter-pills.css'));
wp_enqueue_style('autoagora-dealership-archive', $asset_url . '/archive.css', array('autoagora-archive-marketplace-buttons', 'autoagora-filter-pills'), filemtime(__DIR__ . '/archive.css'));

$cities = array('' => __('All cities', 'bricks-child')) + autoagora_dealer_profile_city_options();
$requested_city = isset($_GET['city']) && is_string($_GET['city']) ? sanitize_key(wp_unslash($_GET['city'])) : '';
$city = array_key_exists($requested_city, $cities) ? $requested_city : '';
$archive_url = get_permalink(get_queried_object_id());
$archive_url = $archive_url ?: autoagora_localized_page_url('dealerships');
$cars_url = autoagora_localized_page_url('cars');
$filter_url = $city === '' ? $archive_url : add_query_arg('city', $city, $archive_url);

$dealers = autoagora_dealership_directory();
$matches = $city === '' ? $dealers : array_values(array_filter(
    $dealers,
    static fn (array $dealer): bool => $dealer['city'] === $city
));
$per_page = 12;
$total = count($matches);
$max_page = max(1, (int) ceil($total / $per_page));
$requested_page = isset($_GET['dealer-page']) && is_string($_GET['dealer-page']) ? absint($_GET['dealer-page']) : 1;
$archive_page = max(1, min($max_page, $requested_page));
$visible_dealers = array_slice($matches, ($archive_page - 1) * $per_page, $per_page);
$next_page = $archive_page < $max_page ? add_query_arg('dealer-page', $archive_page + 1, $filter_url) : '';
$next_feed = $next_page !== '' ? add_query_arg('dealer-feed', '1', $next_page) : '';
$logo_manager = class_exists('UserLogoManager') ? new UserLogoManager() : null;

ob_start();
require __DIR__ . '/cards.php';
$dealer_cards = ob_get_clean();

if (isset($_GET['dealer-feed']) && $_GET['dealer-feed'] === '1') {
    nocache_headers();
    wp_send_json_success(array(
        'html' => $dealer_cards,
        'nextFeed' => $next_feed,
        'nextPage' => $next_page,
    ));
}

wp_enqueue_script('autoagora-dealership-archive', $asset_url . '/archive.js', array(), filemtime(__DIR__ . '/archive.js'), true);

$uploads = wp_get_upload_dir();
$hero_url = defined('AUTOAGORA_DEALERSHIP_ARCHIVE_ASSET_URL')
    ? $asset_url . '/car-dealership.webp'
    : trailingslashit($uploads['baseurl']) . '2025/12/car-dealership.webp';

get_header();
?>

<main id="brx-content" class="aa-dealer-archive ag-buttons ag-marketplace-buttons" data-dealership-archive="php">
    <section class="aa-dealer-archive__hero" aria-labelledby="dealership-archive-title">
        <img class="aa-dealer-archive__hero-image" src="<?php echo esc_url($hero_url); ?>" width="1920" height="1280" alt="" fetchpriority="high">
        <div class="aa-dealer-archive__hero-copy">
            <h1 id="dealership-archive-title"><?php esc_html_e('Dealerships', 'bricks-child'); ?></h1>
            <p class="aa-dealer-archive__hero-domain"><?php esc_html_e('on autoagora.cy', 'bricks-child'); ?></p>
            <p><?php esc_html_e('View all dealerships active on our site.', 'bricks-child'); ?></p>
        </div>
    </section>

    <section class="aa-dealer-archive__content" id="dealership-results" aria-labelledby="dealership-results-title">
        <h2 id="dealership-results-title"><?php esc_html_e('All Dealerships', 'bricks-child'); ?></h2>
        <p class="aa-dealer-archive__intro">
            <?php
            printf(
                esc_html__('Find your favourite dealerships, or search for %s.', 'bricks-child'),
                '<a href="' . esc_url($cars_url) . '">' . esc_html__('used cars in Cyprus', 'bricks-child') . '</a>'
            );
            ?>
        </p>

        <div class="aa-dealer-archive__filter-row">
            <nav class="aag-filter-pills" data-dealer-archive-filters aria-label="<?php esc_attr_e('Filter dealerships by city', 'bricks-child'); ?>">
                <?php foreach ($cities as $slug => $label) :
                    $url = $slug === '' ? $archive_url : add_query_arg('city', $slug, $archive_url);
                    ?>
                    <a class="aag-filter-pill"
                       <?php if ($slug === $city) echo 'aria-current="true"'; ?>
                       href="<?php echo esc_url($url . '#dealership-results'); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>

        <p class="aa-dealer-archive__count"><?php echo esc_html(sprintf(_n('%s dealership', '%s dealerships', $total, 'bricks-child'), number_format_i18n($total))); ?></p>
        <?php if (!$visible_dealers) : ?>
            <div class="aa-dealer-archive__empty">
                <p><?php esc_html_e('No dealerships found in this city.', 'bricks-child'); ?></p>
                <a class="btn btn-outline-secondary" href="<?php echo esc_url($archive_url . '#dealership-results'); ?>"><?php esc_html_e('Show all dealerships', 'bricks-child'); ?></a>
            </div>
        <?php else : ?>
            <ul class="aa-dealer-archive__grid" role="list" data-dealer-archive-grid>
                <?php echo $dealer_cards; // Rendered and escaped by cards.php. ?>
            </ul>

            <?php if ($max_page > 1) : ?>
                <div data-dealer-archive-tail
                     data-loading="<?php esc_attr_e('Loading more dealerships…', 'bricks-child'); ?>"
                     data-unavailable="<?php esc_attr_e('More dealerships couldn’t load automatically.', 'bricks-child'); ?>"
                     data-loaded="<?php esc_attr_e('Loaded %s more dealerships.', 'bricks-child'); ?>">
                    <div class="aa-dealer-archive__trigger" data-dealer-archive-trigger aria-hidden="true"></div>
                    <p class="aa-dealer-archive__load-error" role="status" data-dealer-archive-error hidden></p>
                    <span class="aa-dealer-archive__announcement" role="status" data-dealer-archive-announcement></span>
                    <nav class="aa-dealer-archive__pagination" aria-label="<?php esc_attr_e('Dealership pages', 'bricks-child'); ?>">
                        <?php if ($archive_page > 1) : ?>
                            <a class="btn btn-outline-secondary" data-dealer-archive-previous href="<?php echo esc_url(($archive_page === 2 ? $filter_url : add_query_arg('dealer-page', $archive_page - 1, $filter_url)) . '#dealership-results'); ?>"><?php esc_html_e('Previous page', 'bricks-child'); ?></a>
                        <?php endif; ?>
                        <?php if ($next_page !== '') : ?>
                            <a class="btn btn-outline-secondary" data-dealer-archive-next="<?php echo esc_url($next_feed); ?>" href="<?php echo esc_url($next_page . '#dealership-results'); ?>"><?php esc_html_e('Next page', 'bricks-child'); ?></a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
