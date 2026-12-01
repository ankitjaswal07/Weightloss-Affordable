<?php
/**
 * Custom post types and taxonomies.
 *
 * - treatment            : the Advanced Treatment Custom Post Type (36 Heally protocols)
 * - treatment_category   : taxonomy used for Weight Loss, Longevity, Peptides, etc.
 * - wla_lead             : private store for consultation intakes, saved plans and subscribers
 * - wla_review           : member stories shown on treatments and the homepage
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', static function (): void {
    register_post_type('treatment', [
        'labels' => [
            'name'               => __('Treatments', 'weight-loss-affordable'),
            'singular_name'      => __('Treatment', 'weight-loss-affordable'),
            'add_new_item'       => __('Add New Treatment', 'weight-loss-affordable'),
            'edit_item'          => __('Edit Treatment', 'weight-loss-affordable'),
            'all_items'          => __('All Treatments', 'weight-loss-affordable'),
            'search_items'       => __('Search Treatments', 'weight-loss-affordable'),
            'menu_name'          => __('Treatments', 'weight-loss-affordable'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => 'treatments',
        'rewrite'      => ['slug' => 'treatments', 'with_front' => false],
        'menu_icon'    => 'dashicons-heart',
        'menu_position'=> 20,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes'],
    ]);

    register_taxonomy('treatment_category', ['treatment'], [
        'labels' => [
            'name'          => __('Treatment Categories', 'weight-loss-affordable'),
            'singular_name' => __('Treatment Category', 'weight-loss-affordable'),
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'treatment-category', 'with_front' => false],
    ]);

    register_post_type('wla_lead', [
        'labels' => [
            'name'          => __('Leads & Intakes', 'weight-loss-affordable'),
            'singular_name' => __('Lead', 'weight-loss-affordable'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => 'edit.php?post_type=treatment',
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'supports'        => ['title'],
        'menu_icon'       => 'dashicons-groups',
    ]);

    register_post_type('wla_review', [
        'labels' => [
            'name'          => __('Member Stories', 'weight-loss-affordable'),
            'singular_name' => __('Member Story', 'weight-loss-affordable'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => 'edit.php?post_type=treatment',
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'supports'        => ['title', 'editor'],
    ]);
});

/**
 * Seed the treatment categories on first load.
 */
add_action('init', static function (): void {
    foreach (wla_categories() as $slug => $cat) {
        if (!term_exists($slug, 'treatment_category')) {
            wp_insert_term($cat['label'], 'treatment_category', ['slug' => $slug, 'description' => $cat['blurb']]);
        }
    }
}, 20);

/**
 * Admin columns for treatments: price, template, status.
 */
add_filter('manage_treatment_posts_columns', static function (array $cols): array {
    $new = [];
    foreach ($cols as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['wla_price']    = __('Price', 'weight-loss-affordable');
            $new['wla_template'] = __('Single Template', 'weight-loss-affordable');
        }
    }
    return $new;
});

add_action('manage_treatment_posts_custom_column', static function (string $column, int $post_id): void {
    if ($column === 'wla_price') {
        echo esc_html(wla_money((int) wla_meta($post_id, 'price', 149)) . '/mo');
    }
    if ($column === 'wla_template') {
        $tpls = wla_treatment_templates();
        $key  = (string) wla_meta($post_id, 'template', 'clinical-flagship');
        echo esc_html($tpls[$key] ?? $key);
    }
}, 10, 2);

/**
 * Flush rewrite rules on theme switch so /treatments/ works immediately.
 */
add_action('after_switch_theme', static function (): void {
    flush_rewrite_rules();
});
