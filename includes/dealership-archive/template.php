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
$requested_page = filter_var($_GET['dealer-page'] ?? '', FILTER_VALIDATE_INT, array(
    'options' => array('min_range' => 1),
)) ?: 1;
$archive_page = min($max_page, $requested_page);
$is_feed = isset($_GET['dealer-feed']) && $_GET['dealer-feed'] === '1';
if ($requested_page > $max_page) {
    if ($is_feed) {
        nocache_headers();
        wp_send_json_error(array('message' => __('Dealership page unavailable.', 'bricks-child')), 404);
    }
    $last_page = $max_page > 1 ? add_query_arg('dealer-page', $max_page, $filter_url) : $filter_url;
    wp_safe_redirect($last_page . '#dealership-results');
    exit;
}

$pagination = '';
if ($max_page > 1) {
    // Keep the city from the directory URL and exclude the fragment request flag.
    $page_link = static fn () => $filter_url;
    add_filter('get_pagenum_link', $page_link, PHP_INT_MAX);
    try {
        $pagination = (string) paginate_links(array(
            'base' => $filter_url . '%_%',
            'format' => (wp_parse_url($filter_url, PHP_URL_QUERY) ? '&' : '?') . 'dealer-page=%#%',
            'add_fragment' => '#dealership-results',
            'current' => $archive_page,
            'total' => $max_page,
            'type' => 'list',
            'prev_text' => __('Previous', 'bricks-child'),
            'next_text' => __('Next', 'bricks-child'),
        ));
    } finally {
        remove_filter('get_pagenum_link', $page_link, PHP_INT_MAX);
    }
}
$count_label = sprintf(_n('%s dealership', '%s dealerships', $total, 'bricks-child'), number_format_i18n($total));
$visible_dealers = array_slice($matches, ($archive_page - 1) * $per_page, $per_page);
$logo_manager = class_exists('UserLogoManager') ? new UserLogoManager() : null;

ob_start();
require __DIR__ . '/cards.php';
$dealer_cards = ob_get_clean();

if ($is_feed) {
    // Earlier cached markup can still use the old next-page response fields.
    $next_page = $archive_page < $max_page ? add_query_arg('dealer-page', $archive_page + 1, $filter_url) : '';
    nocache_headers();
    wp_send_json_success(array(
        'html' => $dealer_cards,
        'pagination' => $pagination,
        'page' => $archive_page,
        'countLabel' => $count_label,
        'nextFeed' => $next_page !== '' ? add_query_arg('dealer-feed', '1', $next_page) : '',
        'nextPage' => $next_page,
    ));
}

if ($city === '' && $archive_page > 1) {
    $canonical = add_query_arg('dealer-page', $archive_page, $archive_url);
    add_filter('wpseo_canonical', static fn () => $canonical);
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

    <section class="aa-dealer-archive__content" id="dealership-results" aria-labelledby="dealership-results-title"
        data-directory-page="<?php echo esc_attr($archive_page); ?>" data-directory-city="<?php echo esc_attr($city); ?>">
        <h2 id="dealership-results-title" tabindex="-1"><?php esc_html_e('All Dealerships', 'bricks-child'); ?></h2>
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

        <p class="aa-dealer-archive__count" data-dealer-archive-count><?php echo esc_html($count_label); ?></p>
        <?php if (!$visible_dealers) : ?>
            <div class="aa-dealer-archive__empty">
                <p><?php esc_html_e('No dealerships found in this city.', 'bricks-child'); ?></p>
                <a class="btn btn-outline-secondary" href="<?php echo esc_url($archive_url . '#dealership-results'); ?>"><?php esc_html_e('Show all dealerships', 'bricks-child'); ?></a>
            </div>
        <?php else : ?>
            <ul class="aa-dealer-archive__grid" role="list" data-dealer-archive-grid>
                <?php echo $dealer_cards; // Rendered and escaped by cards.php. ?>
            </ul>

            <?php if ($pagination !== '') : ?>
                <div class="aa-dealer-archive__pagination-row">
                    <nav class="aa-dealer-archive__pagination" data-dealer-archive-pagination aria-label="<?php esc_attr_e('Dealership pages', 'bricks-child'); ?>">
                        <?php echo $pagination; // Escaped by paginate_links(). ?>
                    </nav>
                    <p class="aa-dealer-archive__pagination-status" role="status" data-dealer-archive-status
                        data-loading-label="<?php esc_attr_e('Loading dealerships…', 'bricks-child'); ?>"></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
