<?php
/**
 * Enqueue scripts and styles.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Constants
 * Note: BRICKS_CHILD_THEME_VERSION is defined in the main functions.php
 * Ensure it's defined before this file is included if you move the constant definition.
 */

/**
 * Enqueue styles
 */
function bricks_child_enqueue_styles() {
    // On cars browse + car_make landings, Bricks already loads Font Awesome icon layers — skip duplicate CDN bundle.
    $use_bricks_fa_only = function_exists( 'autoagora_is_cars_browse_light_context' ) && autoagora_is_cars_browse_light_context();
    if ( ! $use_bricks_fa_only ) {
        wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', array(), '6.7.2', 'all' );
    }

    $child_css_deps = array( 'bricks-frontend' );
    if ( ! $use_bricks_fa_only ) {
        $child_css_deps[] = 'font-awesome';
    }

    wp_enqueue_style( 'bricks-child-theme-css', get_stylesheet_directory_uri() . '/style.css', $child_css_deps, filemtime( get_stylesheet_directory() . '/style.css' ), 'all' );
    $colour_tokens = '/assets/css/colour-tokens.css';
    wp_enqueue_style( 'autoagora-colour-tokens', get_stylesheet_directory_uri() . $colour_tokens, array( 'bricks-child-theme-css' ), filemtime( get_stylesheet_directory() . $colour_tokens ) );
    $link_styles = '/assets/css/marketplace-links.css';
    wp_enqueue_style( 'autoagora-marketplace-links', get_stylesheet_directory_uri() . $link_styles, array( 'autoagora-colour-tokens' ), filemtime( get_stylesheet_directory() . $link_styles ) );
    $pagination_styles = '/includes/marketplace-design/pagination.css';
    wp_enqueue_style( 'autoagora-pagination', get_stylesheet_directory_uri() . $pagination_styles, array( 'bricks-child-theme-css' ), filemtime( get_stylesheet_directory() . $pagination_styles ) );

    // Favourites Button CSS moved to conditional loading in favorite-button.php



    // Enqueue car listings styles

    // Prime the shared car browse assets before the cars template renders its shortcodes.
    if (is_page_template('template-test-cars.php')) {
        // car-card.css and car-listings.css are normally enqueued from inside the shortcode
        // render, which runs after wp_head and lands them in the footer. Registering the same
        // handles here resolves them in <head>, and the later shortcode calls become no-ops.
        $card_css = get_stylesheet_directory() . '/includes/shortcodes/car-card/car-card.css';
        if ( file_exists( $card_css ) ) {
            wp_enqueue_style( 'car-card', get_stylesheet_directory_uri() . '/includes/shortcodes/car-card/car-card.css', array(), filemtime( $card_css ), 'all' );
        }

        $listings_css = get_stylesheet_directory() . '/includes/shortcodes/car-listings/car-listings.css';
        if ( file_exists( $listings_css ) ) {
            wp_enqueue_style( 'car-listings-shortcode', get_stylesheet_directory_uri() . '/includes/shortcodes/car-listings/car-listings.css', array(), filemtime( $listings_css ), 'all' );
        }

        // The template renders .car-filters-* markup inside the filters bar above .tcp-main,
        // so this stylesheet also has to resolve before first paint.
        $filters_css = get_stylesheet_directory() . '/includes/shortcodes/car-filters/car-filters.css';
        if ( file_exists( $filters_css ) ) {
            wp_enqueue_style( 'car-filters-css', get_stylesheet_directory_uri() . '/includes/shortcodes/car-filters/car-filters.css', array(), filemtime( $filters_css ), 'all' );
        }
    }

    // Enqueue add listing page styles. Translated pages do not always retain
    // the custom template assignment when Polylang resolves the request.
    if (is_page_template('template-add-listing.php') || is_page(array(68, 29644, 29818))) {
        wp_enqueue_style( 'bricks-child-add-listing-css', get_stylesheet_directory_uri() . '/includes/user-manage-listings/template-add-listing/add-listing.css', array('bricks-child-theme-css'), filemtime( get_stylesheet_directory() . '/includes/user-manage-listings/template-add-listing/add-listing.css' ), 'all' );
    }

    // Enqueue edit listing styles
    if (is_page_template('template-edit-listing.php')) {
        wp_enqueue_style( 'bricks-child-edit-listing-css', get_stylesheet_directory_uri() . '/includes/user-manage-listings/template-add-listing/add-listing.css', array('bricks-child-theme-css'), filemtime( get_stylesheet_directory() . '/includes/user-manage-listings/template-add-listing/add-listing.css' ), 'all' );
    }

    // Enqueue buyer request styles
    if (is_page_template('template-buyer-requests.php') || is_page_template('template-create-buyer-request.php') || is_singular('buyer_request')) {
        wp_enqueue_style( 'bricks-child-buyer-request-css', get_stylesheet_directory_uri() . '/includes/user-manage-listings/buyer-request-form.css', array('bricks-child-theme-css'), filemtime( get_stylesheet_directory() . '/includes/user-manage-listings/buyer-request-form.css' ), 'all' );
    }

    // Enqueue My Listings styles for the English page and its Polylang translations.
    // Bricks stores shortcode elements in post meta, so post_content detection alone
    // cannot identify translated Bricks pages.
    global $post;
    $is_my_listings_page = function_exists('autoagora_is_localized_page')
        ? autoagora_is_localized_page('my-listings')
        : is_page('my-listings');
    if ($is_my_listings_page || (is_singular() && is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'my_listings'))) {
        wp_enqueue_style( 'bricks-child-my-listings-css', get_stylesheet_directory_uri() . '/includes/user-account/my-listings/my-listings.css', array('bricks-child-theme-css'), filemtime( get_stylesheet_directory() . '/includes/user-account/my-listings/my-listings.css' ), 'all' );
    }

    // Keep the account base styles consistent on translated Bricks pages too.
    $is_my_account_page = function_exists('autoagora_is_localized_page')
        ? autoagora_is_localized_page('my-account')
        : is_page('my-account');
    if ($is_my_account_page) {
        wp_enqueue_style( 'bricks-child-my-account-css', get_stylesheet_directory_uri() . '/includes/user-account/my-account/my-account.css', array('bricks-child-theme-css'), filemtime( get_stylesheet_directory() . '/includes/user-account/my-account/my-account.css' ), 'all' );
    }

    // Enqueue account dropdown script for logged-in users
    // if ( is_user_logged_in() ) {
    //     wp_enqueue_script( 'bricks-child-account-dropdown-js', get_stylesheet_directory_uri() . '/includes/user-account/account-dropdown.js', array(), filemtime( get_stylesheet_directory() . '/includes/user-account/account-dropdown.js' ), true ); // true for loading in footer
    // }

    // Enqueue Car Listings script and localize data if relevant shortcodes might be present
    global $post;
    $load_car_listings_script = false;
    
    // Check if the current page has the shortcode
    if ( is_a( $post, 'WP_Post' ) && ( has_shortcode( $post->post_content, 'car_listings' ) || has_shortcode( $post->post_content, 'car_listing_detailed' ) ) ) {
        $load_car_listings_script = true;
    }
    
    // Also load on car archive pages or specific templates
    // COMMENTED OUT: Don't load on taxonomy archive pages (car_make, car_model)
    if ( is_post_type_archive('car') /* || is_tax('car_make') || is_tax('car_model') */ ) {
        $load_car_listings_script = true;
    }
    
    // Check if we're on a page with a specific template that might need car listings
    if ( is_page() && ( is_page_template('template-car-listings.php') || is_page_template('template-car-search.php') ) ) {
        $load_car_listings_script = true;
    }
    
    // For debugging - you can temporarily set this to true to always load the script
    // $load_car_listings_script = true;

    // DISABLED: Old car-listings system with undefined functions
    // The new [car_listings] shortcode in /includes/shortcodes/car-listings/ handles its own assets
    /*
    if ( $load_car_listings_script ) {
        wp_enqueue_script(
            'car-listings-script',
            get_stylesheet_directory_uri() . '/includes/car-listings/car-listings.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/includes/car-listings/car-listings.js'),
            false // Load in header instead of footer
        );

        // Prepare ALL data needed by car-listings.js

        // 1. Get all published cars with their meta data for filtering
        $all_cars_data = array();
        $args = array(
            'post_type' => 'car',
            'post_status' => 'publish',
            'posts_per_page' => -1, // Get all cars
        );
        $car_query = new WP_Query($args);

        if ($car_query->have_posts()) {
            while ($car_query->have_posts()) {
                $car_query->the_post();
                $car_id = get_the_ID();
                $all_cars_data[] = array(
                    'id' => $car_id,
                    'make' => get_field('make', $car_id),
                    'model' => get_field('model', $car_id),
                    // variant field removed
                    'location' => get_field('location', $car_id),
                    'price' => get_field('price', $car_id),
                    'year' => get_field('year', $car_id),
                    'mileage' => get_field('mileage', $car_id),
                    'engine_capacity' => get_field('engine_capacity', $car_id),
                    'fuel_type' => get_field('fuel_type', $car_id),
                    'body_type' => get_field('body_type', $car_id),
                    'drive_type' => get_field('drive_type', $car_id),
                    'exterior_color' => get_field('exterior_color', $car_id),
                    'interior_color' => get_field('interior_color', $car_id),
                    // Add other relevant fields if needed by JS filtering
                );
            }
            wp_reset_postdata();
        }

        // 2. Get filter counts and data using functions from car-listings-data.php
        // $make_data = get_car_makes_with_counts(); // COMMENTED OUT: Function doesn't exist
        // $model_data = get_car_models_by_make_with_counts($make_data['makes']); // COMMENTED OUT: Depends on line above
        // variant data removed
        $price_data = get_car_price_ranges_with_counts();
        $year_data = get_car_years_with_counts();
        $kilometer_data = get_car_kilometer_ranges_with_counts();
        $engine_size_data = get_car_engine_sizes_with_counts();
        $body_type_data = get_car_body_types_with_counts();
        $fuel_type_data = get_car_fuel_types_with_counts();
        $drive_type_data = get_car_drive_types_with_counts();
        $color_data = get_car_colors_with_counts();
        $min_max_data = get_car_filter_min_max_values(); // If needed by JS

        // 3. Structure data for localization
        $localized_data = array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('toggle_favorite_car'),
            'filter_nonce' => wp_create_nonce('filter_car_listings_nonce'),
            'all_cars' => $all_cars_data, // Pass the array of car objects
            // 'make_counts' => $make_data['counts'], // COMMENTED OUT: Depends on commented function
            // 'model_counts' => $model_data['model_counts'], // COMMENTED OUT: Depends on commented function
            // variant data removed
            'price_counts' => $price_data['counts'],
            'year_counts' => $year_data['counts'],
            'km_counts' => $kilometer_data['counts'],
            'engine_counts' => $engine_size_data['counts'],
            'body_type_counts' => $body_type_data['counts'],
            'fuel_type_counts' => $fuel_type_data['counts'],
            'drive_type_counts' => $drive_type_data['counts'],
            'exterior_color_counts' => $color_data['exterior_counts'],
            'interior_color_counts' => $color_data['interior_counts'],
            // Add min_max_data if your JS needs it: 'min_max' => $min_max_data
        );

        wp_localize_script('car-listings-script', 'carListingsData', $localized_data);
    }
    */
}
add_action( 'wp_enqueue_scripts', 'bricks_child_enqueue_styles', 15 );

/**
 * Keep the critical cars-page stylesheet out of WP Rocket's persistent minify
 * cache. The source is already small and versioned with filemtime; serving it
 * directly prevents a deploy from reusing an older /cache/min/ copy.
 */
function autoagora_exclude_cars_page_css_from_rocket_minify( $excluded_files ) {
    $excluded_files[] = '/wp-content/themes/bricks-child/assets/css/cars-page.css';
    return $excluded_files;
}
add_filter( 'rocket_exclude_css', 'autoagora_exclude_cars_page_css_from_rocket_minify' );

/**
 * Dashicons are only needed for the admin bar. Dropping them for visitors cuts unused CSS on listings and elsewhere.
 */
function bricks_child_dequeue_dashicons_when_admin_bar_hidden() {
	if ( ! is_admin_bar_showing() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'bricks_child_dequeue_dashicons_when_admin_bar_hidden', 100 );

/**
 * Enqueue styles for the custom login page.
 */
function bricks_child_enqueue_login_styles() {
    wp_enqueue_style( 'bricks-child-login-css', get_stylesheet_directory_uri() . '/includes/auth/login.css', array(), filemtime( get_stylesheet_directory() . '/includes/auth/login.css' ), 'all' );
}
add_action( 'login_enqueue_scripts', 'bricks_child_enqueue_login_styles' );

/**
 * Enqueue login styles on the custom signin page
 */
function bricks_child_enqueue_signin_page_styles() {
    // Check if we're on the custom signin page
    if ( is_page('signin') ) {
        wp_enqueue_style( 'bricks-child-login-css', get_stylesheet_directory_uri() . '/includes/auth/login.css', array(), filemtime( get_stylesheet_directory() . '/includes/auth/login.css' ), 'all' );
    }
}
add_action( 'wp_enqueue_scripts', 'bricks_child_enqueue_signin_page_styles' );

/**
 * Enqueue intl-tel-input library assets for registration and login forms.
 */
function enqueue_intl_tel_input_assets() {
    global $post;
    $load_assets = false;

    // Check if on the custom login page (slug 'signin')
    if ( is_page('signin') ) {
        $load_assets = true;
    }
    // Check if on the registration page (slug 'register')
    elseif ( is_page('register') ) {
        $load_assets = true;
    }
    // Check if on a page/post containing the registration shortcode
    elseif ( is_singular() && is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'custom_registration' ) ) {
        $load_assets = true;
    }
    // Check if on the forgot password page (slug 'forgot-password')
    elseif ( is_page('forgot-password') ) {
        $load_assets = true;
    }

    if ( $load_assets ) {
        // Enqueue CSS
        wp_enqueue_style( 'intl-tel-input-css', 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css', array(), '17.0.13' );

        // Enqueue registration-specific styles
        if ( is_page('register') || ( is_singular() && is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'custom_registration' ) ) ) {
             wp_enqueue_style( 'bricks-child-register-css', get_stylesheet_directory_uri() . '/includes/auth/register.css', array(), filemtime( get_stylesheet_directory() . '/includes/auth/register.css' ), 'all' );
        }

        // Enqueue JS (needs jQuery)
        wp_enqueue_script( 'intl-tel-input-js', 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js', array('jquery'), '17.0.13', true );

        // Enqueue utils.js (required for getNumber etc.)
        wp_enqueue_script( 'intl-tel-input-utils-js', 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js', array('intl-tel-input-js'), '17.0.13', true );
    }
}
add_action( 'wp_enqueue_scripts', 'enqueue_intl_tel_input_assets' );

function enqueue_theme_scripts() {
    $theme_dir = get_stylesheet_directory_uri();

    // Theme scripts can be added here if needed
}
add_action('wp_enqueue_scripts', 'enqueue_theme_scripts');
