<?php
/**
 * Template Name: Custom Homepage
 * Template Post Type: page
 *
 * @package Bricks Child
 */

if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_stylesheet_directory_uri();
$homepage_css = '/assets/css/custom-homepage.css';

wp_enqueue_style(
    'autoagora-custom-homepage',
    $theme_uri . $homepage_css,
    array('bricks-child-theme-css'),
    filemtime(get_stylesheet_directory() . $homepage_css)
);

if (function_exists('car_filters_enqueue_assets')) {
    car_filters_enqueue_assets();
}
if (function_exists('car_card_enqueue_assets')) {
    car_card_enqueue_assets();
}

$cars_url = autoagora_localized_page_url('cars');
$sell_url = autoagora_localized_page_url('add-listing');
$blog_url = get_post_type_archive_link('cyprus_posts') ?: autoagora_localized_page_url('blog');
// Photo by Kampus Production on Pexels (7669212).
$hero_image_base = $theme_uri . '/assets/images/homepage-family-7669212-';
$brand_marks = $theme_uri . '/assets/car-brand-marks.svg';

$brands = array(
    'toyota' => 'Toyota',
    'bmw' => 'BMW',
    'mercedes-benz' => 'Mercedes-Benz',
    'nissan' => 'Nissan',
    'honda' => 'Honda',
    'mazda' => 'Mazda',
    'volkswagen' => 'Volkswagen',
    'audi' => 'Audi',
);

$services = array(
    array(
        'icon' => 'key',
        'title' => __('Sell your car', 'bricks-child'),
        'description' => __('Create a listing and connect with buyers across Cyprus.', 'bricks-child'),
        'link' => __('List your car', 'bricks-child'),
        'url' => $sell_url,
    ),
    array(
        'icon' => 'building',
        'title' => __('Find a dealership', 'bricks-child'),
        'description' => __('Discover local dealerships and see the cars they have in stock.', 'bricks-child'),
        'link' => __('Browse dealerships', 'bricks-child'),
        'url' => autoagora_localized_page_url('dealerships'),
    ),
    array(
        'icon' => 'list-check',
        'title' => __('Looking for something specific?', 'bricks-child'),
        'description' => __('Tell sellers what car you want and what you’d like to spend.', 'bricks-child'),
        'link' => __('Explore buyer requests', 'bricks-child'),
        'url' => autoagora_localized_page_url('buyer-requests'),
    ),
);

$browse_groups = array(
    __('By city', 'bricks-child') => array(
        'used-cars-for-sale-in-nicosia' => __('Used cars in Nicosia', 'bricks-child'),
        'used-cars-for-sale-in-limassol' => __('Used cars in Limassol', 'bricks-child'),
        'used-cars-for-sale-in-larnaca' => __('Used cars in Larnaca', 'bricks-child'),
        'used-cars-for-sale-in-paphos' => __('Used cars in Paphos', 'bricks-child'),
    ),
    __('By category', 'bricks-child') => array(
        'cars/budget-cars' => __('Cars under €5,000', 'bricks-child'),
        'cars/family-suvs' => __('Family SUVs', 'bricks-child'),
        'cars/luxury-cars' => __('Luxury cars', 'bricks-child'),
        'cars/sporty-coupes-convertibles' => __('Coupés and convertibles', 'bricks-child'),
    ),
    __('By model', 'bricks-child') => array(
        'car_make/toyota-corolla' => 'Toyota Corolla',
        'car_make/mercedes-benz-a-class' => 'Mercedes-Benz A-Class',
        'car_make/mercedes-benz-gla' => 'Mercedes-Benz GLA',
        'car_make/mazda-cx-5' => 'Mazda CX-5',
    ),
);

get_header();
?>

<main id="brx-content" class="custom-homepage-main ag-marketplace-buttons">
    <section class="custom-homepage-hero" aria-labelledby="custom-homepage-title">
        <div class="custom-homepage-container">
            <div class="custom-homepage-hero-banner">
                <img class="custom-homepage-hero-image"
                    src="<?php echo esc_url($hero_image_base . '960.webp'); ?>"
                    srcset="<?php echo esc_url($hero_image_base . '640.webp'); ?> 640w,
                            <?php echo esc_url($hero_image_base . '960.webp'); ?> 960w,
                            <?php echo esc_url($hero_image_base . '1600.webp'); ?> 1600w"
                    sizes="(max-width: 767px) calc(100vw - 2rem), (max-width: 1328px) 62vw, 794px"
                    alt="" width="960" height="641" fetchpriority="high" decoding="async">
                <div class="custom-homepage-hero-copy">
                    <h1 id="custom-homepage-title"><?php esc_html_e('Find your next car in Cyprus', 'bricks-child'); ?></h1>
                    <p><?php esc_html_e('Search used cars from local dealerships and private sellers.', 'bricks-child'); ?></p>
                </div>
            </div>

            <div class="custom-homepage-search-card">
                <div class="custom-homepage-search-nav">
                    <h2><?php esc_html_e('Search used cars', 'bricks-child'); ?></h2>
                    <a href="<?php echo esc_url($sell_url); ?>"><?php esc_html_e('Sell your car', 'bricks-child'); ?> <span aria-hidden="true">→</span></a>
                </div>
                <?php echo do_shortcode('[car_filters filters="make,model,price" mode="redirect" group="homepage"]'); ?>
                <a class="custom-homepage-advanced" href="<?php echo esc_url($cars_url); ?>"><?php esc_html_e('Browse all cars and filters', 'bricks-child'); ?> <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="custom-homepage-container custom-homepage-section" aria-labelledby="homepage-discover-title">
        <h2 id="homepage-discover-title"><?php esc_html_e('Discover more on AutoAgora', 'bricks-child'); ?></h2>
        <div class="custom-homepage-services">
            <?php foreach ($services as $service) : ?>
                <article class="custom-homepage-service">
                    <img width="24" height="24" loading="lazy" decoding="async" alt=""
                        src="<?php echo esc_url($theme_uri . '/assets/svg/regular/' . $service['icon'] . '.svg'); ?>">
                    <h3><?php echo esc_html($service['title']); ?></h3>
                    <p><?php echo esc_html($service['description']); ?></p>
                    <a href="<?php echo esc_url($service['url']); ?>"><?php echo esc_html($service['link']); ?> <span aria-hidden="true">→</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="custom-homepage-container custom-homepage-section" aria-labelledby="homepage-brand-title">
        <div class="custom-homepage-section-heading">
            <h2 id="homepage-brand-title"><?php esc_html_e('Browse by brand', 'bricks-child'); ?></h2>
            <a href="<?php echo esc_url($cars_url); ?>"><?php esc_html_e('View all cars', 'bricks-child'); ?> <span aria-hidden="true">→</span></a>
        </div>
        <ul class="custom-homepage-brands">
            <?php foreach ($brands as $slug => $name) : ?>
                <li>
                    <a href="<?php echo esc_url(add_query_arg('make', $slug, $cars_url)); ?>">
                        <svg viewBox="0 0 24 24" width="38" height="38" aria-hidden="true" focusable="false">
                            <use href="<?php echo esc_url($brand_marks . '#' . $slug); ?>"></use>
                        </svg>
                        <span><?php echo esc_html($name); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="custom-homepage-inventory custom-homepage-section" aria-labelledby="homepage-latest-title">
        <div class="custom-homepage-container">
            <div class="custom-homepage-section-heading">
                <h2 id="homepage-latest-title"><?php esc_html_e('Latest cars', 'bricks-child'); ?></h2>
                <a href="<?php echo esc_url($cars_url); ?>"><?php esc_html_e('Browse all listings', 'bricks-child'); ?> <span aria-hidden="true">→</span></a>
            </div>
            <?php
            $listing_args = array(
                'post_type' => 'car',
                'post_status' => 'publish',
                'posts_per_page' => 4,
                'orderby' => 'date',
                'order' => 'DESC',
                '_car_listings_orderby' => 'date',
                'ignore_sticky_posts' => true,
                'no_found_rows' => true,
                'car_listing_state_active_only' => true,
            );
            $latest = function_exists('car_listings_execute_query')
                ? car_listings_execute_query($listing_args)
                : new WP_Query($listing_args);
            ?>
            <?php if ($latest->have_posts() && function_exists('render_car_card')) : ?>
                <?php
                update_postmeta_cache(wp_list_pluck($latest->posts, 'ID'));
                update_post_thumbnail_cache($latest);
                ?>
                <div class="car-card-grid">
                    <?php foreach ($latest->posts as $car) : ?>
                        <?php render_car_card($car->ID); ?>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e('No cars are available right now.', 'bricks-child'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <?php
    $articles = new WP_Query(array(
        'post_type' => 'cyprus_posts',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
        'update_post_term_cache' => false,
    ));
    update_post_thumbnail_cache($articles);
    ?>
    <section class="custom-homepage-container custom-homepage-section" aria-labelledby="homepage-advice-title">
        <div class="custom-homepage-section-heading">
            <h2 id="homepage-advice-title"><?php esc_html_e('Car buying advice', 'bricks-child'); ?></h2>
            <a href="<?php echo esc_url($blog_url); ?>"><?php esc_html_e('Read the blog', 'bricks-child'); ?> <span aria-hidden="true">→</span></a>
        </div>
        <?php if ($articles->have_posts()) : ?>
            <div class="custom-homepage-articles">
                <?php foreach ($articles->posts as $article) : ?>
                    <article>
                        <a class="custom-homepage-article" href="<?php echo esc_url(get_permalink($article)); ?>">
                            <div class="custom-homepage-article-image">
                                <?php
                                echo get_the_post_thumbnail($article, 'medium_large', array(
                                    'alt' => '',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                    'sizes' => '(min-width: 1200px) 460px, (min-width: 640px) 45vw, 94vw',
                                ));
                                ?>
                            </div>
                            <div class="custom-homepage-article-body">
                                <h3><?php echo esc_html(get_the_title($article)); ?></h3>
                                <span aria-hidden="true">→</span>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="custom-homepage-container custom-homepage-section" aria-labelledby="homepage-explore-title">
        <h2 id="homepage-explore-title"><?php esc_html_e('Explore used cars in Cyprus', 'bricks-child'); ?></h2>
        <div class="custom-homepage-explore">
            <?php foreach ($browse_groups as $group => $links) : ?>
                <div>
                    <h3><?php echo esc_html($group); ?></h3>
                    <ul>
                        <?php foreach ($links as $path => $label) : ?>
                            <li><a href="<?php echo esc_url(autoagora_localized_page_url($path)); ?>"><?php echo esc_html($label); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
