<?php
/** Stock queries and cursor-based loading for the dealership author archive. */

defined('ABSPATH') || exit;

function autoagora_dealership_inventory(WP_User $dealer, string $author_url): array
{
    $page = isset($_GET['inventory-page']) && is_string($_GET['inventory-page'])
        ? max(1, absint($_GET['inventory-page']))
        : 1;
    $page_size = 8;
    $args = apply_filters('autoagora_dealership_author_inventory_args', array(
        'post_type' => 'car',
        'post_status' => 'publish',
        'author__in' => array((int) $dealer->ID),
        'posts_per_page' => $page_size,
        'paged' => $page,
        'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
        'ignore_sticky_posts' => true,
        'meta_query' => ListingStateManager::meta_query_active_only(),
    ), $dealer);

    if (isset($_GET['inventory-after'])) {
        autoagora_dealership_inventory_fragment($args, $page_size, $author_url, $page);
    }

    $inventory = new WP_Query($args);
    $has_more = $inventory->post_count > 0 && $page < $inventory->max_num_pages;
    return array(
        'posts' => $inventory->posts,
        'total' => (int) $inventory->found_posts,
        'first_index' => ($page - 1) * $page_size,
        'next_feed' => $has_more ? autoagora_dealership_inventory_url($author_url, $page + 1, end($inventory->posts)) : '',
        'next_page' => $has_more ? autoagora_dealership_inventory_url($author_url, $page + 1) : '',
        'previous_page' => $page > 1 ? autoagora_dealership_inventory_url($author_url, $page - 1) : '',
    );
}

function autoagora_dealership_inventory_url(string $author_url, int $page, ?WP_Post $last = null): string
{
    $args = $page > 1 ? array('inventory-page' => $page) : array();
    if ($last) {
        $args['inventory-after'] = rawurlencode($last->post_date . '.' . $last->ID);
        return add_query_arg($args, $author_url);
    }
    return ($args ? add_query_arg($args, $author_url) : $author_url) . '#dealership-inventory';
}

function autoagora_dealership_inventory_fragment(array $args, int $page_size, string $author_url, int $page): void
{
    $cursor = is_string($_GET['inventory-after']) ? wp_unslash($_GET['inventory-after']) : '';
    if (!preg_match('/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\.([1-9]\d{0,17})$/D', $cursor, $parts)) {
        wp_send_json_error(array('message' => __('Invalid inventory cursor.', 'bricks-child')), 400);
    }

    // Keep the date/ID sort stable if cars are added or removed between batches.
    $query = new WP_Query();
    $cursor_where = static function (string $where, WP_Query $candidate) use ($query, $parts): string {
        if ($candidate !== $query) {
            return $where;
        }
        global $wpdb;
        return $where . $wpdb->prepare(
            " AND ({$wpdb->posts}.post_date < %s OR ({$wpdb->posts}.post_date = %s AND {$wpdb->posts}.ID < %d))",
            $parts[1],
            $parts[1],
            (int) $parts[2]
        );
    };
    $args['posts_per_page'] = $page_size + 1;
    $args['paged'] = 1;
    $args['no_found_rows'] = true;
    add_filter('posts_where', $cursor_where, 10, 2);
    try {
        $posts = $query->query($args);
    } finally {
        remove_filter('posts_where', $cursor_where, 10);
    }

    $has_more = count($posts) > $page_size;
    $posts = array_slice($posts, 0, $page_size);
    ob_start();
    foreach ($posts as $listing) {
        render_car_card($listing->ID);
    }
    wp_send_json_success(array(
        'html' => ob_get_clean(),
        'nextFeed' => $has_more ? autoagora_dealership_inventory_url($author_url, $page + 1, end($posts)) : '',
        'nextPage' => $has_more ? autoagora_dealership_inventory_url($author_url, $page + 1) : '',
    ));
}
