<?php
/** Data for the public dealership directory. */

defined('ABSPATH') || exit;

function autoagora_dealership_directory_city(string $value): string
{
    $aliases = array(
        'nicosia' => 'Nicosia|Lefkosia|Lefkoşa|Λευκωσία',
        'limassol' => 'Limassol|Lemesos|Λεμεσός',
        'larnaca' => 'Larnaca|Larnaka|Λάρνακα',
        'paphos' => 'Paphos|Pafos|Πάφος',
        'famagusta' => 'Famagusta|Ammochostos|Ammochostos District|Αμμόχωστος',
    );

    foreach ($aliases as $slug => $names) {
        if (preg_match('/(?<!\p{L})(?:' . $names . ')(?!\p{L})/iu', $value)) {
            return $slug;
        }
    }

    return '';
}

function autoagora_dealership_directory(): array
{
    $dealers = get_users(array('role' => 'dealership', 'orderby' => 'display_name', 'order' => 'ASC'));
    if (!$dealers) {
        return array();
    }

    $dealer_ids = array_map(static fn (WP_User $dealer): int => (int) $dealer->ID, $dealers);
    cache_users($dealer_ids);

    $profiles = get_posts(array(
        'post_type' => 'dealer_profile',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_query' => array(
            array('key' => 'dealer_claim_status', 'value' => 'claimed'),
            array('key' => 'dealer_claimed_user_id', 'value' => $dealer_ids, 'compare' => 'IN', 'type' => 'UNSIGNED'),
        ),
    ));
    update_meta_cache('post', $profiles);
    $profile_cities = array();
    foreach ($profiles as $profile_id) {
        $dealer_id = (int) get_post_meta($profile_id, 'dealer_claimed_user_id', true);
        $city = autoagora_dealership_directory_city((string) get_post_meta($profile_id, 'dealer_city_slug', true))
            ?: autoagora_dealership_directory_city((string) get_post_meta($profile_id, 'dealer_district', true))
            ?: autoagora_dealership_directory_city((string) get_post_meta($profile_id, 'dealer_city', true));
        if ($city !== '') {
            $profile_cities[$dealer_id][$city] = true;
        }
    }

    // Use WP_Query so the staging stock restrictions and active listing rules still apply.
    $stock = new WP_Query(array(
        'post_type' => 'car',
        'post_status' => 'publish',
        'author__in' => $dealer_ids,
        'posts_per_page' => -1,
        'no_found_rows' => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
        'orderby' => 'none',
        'meta_query' => ListingStateManager::meta_query_active_only(),
    ));
    $stock_counts = array_count_values(wp_list_pluck($stock->posts, 'post_author'));

    $directory = array();
    foreach ($dealers as $dealer) {
        $dealer_id = (int) $dealer->ID;
        $city = '';
        foreach (array('dealer_city', 'dealer_district', 'user_location', 'city', 'location', 'dealer_maps_address') as $key) {
            $value = get_user_meta($dealer_id, $key, true);
            if (is_string($value) && ($city = autoagora_dealership_directory_city($value)) !== '') {
                break;
            }
        }
        if ($city === '' && count($profile_cities[$dealer_id] ?? array()) === 1) {
            $city = key($profile_cities[$dealer_id]);
        }

        $directory[] = array(
            'id' => $dealer_id,
            'name' => $dealer->display_name,
            'city' => $city,
            'stock' => $stock_counts[$dealer_id] ?? 0,
        );
    }

    // Preserve the stock-first archive order, with alphabetical ties.
    usort($directory, static fn (array $left, array $right): int =>
        ($right['stock'] <=> $left['stock']) ?: strcasecmp($left['name'], $right['name'])
    );

    return $directory;
}
