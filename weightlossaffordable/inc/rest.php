<?php
/**
 * REST API: /wp-json/wla/v1/...  (read-only, used by the live finder and calculators).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', static function (): void {
    register_rest_route('wla/v1', '/treatments', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'args'                => [
            'category' => ['sanitize_callback' => 'sanitize_key'],
            'q'        => ['sanitize_callback' => 'sanitize_text_field'],
            'max'      => ['sanitize_callback' => 'absint'],
            'fda'      => ['sanitize_callback' => 'rest_sanitize_boolean'],
        ],
        'callback' => static function (WP_REST_Request $request): WP_REST_Response {
            $q = (string) $request->get_param('q');
            $items = wla_query_treatments([
                'category' => (string) $request->get_param('category'),
                'max_price'=> (int) $request->get_param('max'),
                'fda_only' => (bool) $request->get_param('fda'),
            ]);
            if ($q !== '') {
                $needle = mb_strtolower($q);
                $items = array_values(array_filter($items, static function (array $t) use ($needle): bool {
                    return str_contains(mb_strtolower($t['name'] . ' ' . $t['brands'] . ' ' . $t['tagline'] . ' ' . $t['summary']), $needle);
                }));
            }
            return new WP_REST_Response(['ok' => true, 'total' => count($items), 'items' => array_map('wla_rest_treatment', $items)]);
        },
    ]);

    register_rest_route('wla/v1', '/treatments/(?P<slug>[a-z0-9-]+)', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response|WP_Error {
            $t = wla_get_treatment_by_slug((string) $request['slug']);
            if (!$t) {
                return new WP_Error('not_found', __('Treatment not found', 'weight-loss-affordable'), ['status' => 404]);
            }
            return new WP_REST_Response(['ok' => true, 'item' => wla_rest_treatment($t)]);
        },
    ]);

    register_rest_route('wla/v1', '/categories', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => static function (): WP_REST_Response {
            $out = [];
            foreach (wla_categories() as $slug => $cat) {
                $out[] = ['slug' => $slug, 'label' => $cat['label'], 'blurb' => $cat['blurb'], 'count' => count(wla_query_treatments(['category' => $slug]))];
            }
            return new WP_REST_Response(['ok' => true, 'items' => $out]);
        },
    ]);

    register_rest_route('wla/v1', '/reviews', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'args'                => ['slug' => ['sanitize_callback' => 'sanitize_title']],
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response {
            $args = [
                'post_type'   => 'wla_review',
                'post_status' => 'publish',
                'numberposts' => 12,
                'orderby'     => 'date',
                'order'       => 'DESC',
            ];
            if ($request->get_param('slug')) {
                $args['meta_query'] = [['key' => '_wla_treatment_slug', 'value' => $request->get_param('slug')]];
            }
            $posts = get_posts($args);
            $items = array_map(static fn(WP_Post $p): array => [
                'id'            => $p->ID,
                'authorName'    => (string) get_post_meta($p->ID, '_wla_author_name', true),
                'location'      => (string) get_post_meta($p->ID, '_wla_location', true),
                'treatmentName' => (string) get_post_meta($p->ID, '_wla_treatment_name', true),
                'rating'        => (int) get_post_meta($p->ID, '_wla_rating', true),
                'metricBadge'   => (string) get_post_meta($p->ID, '_wla_metric_badge', true),
                'monthsOnPlan'  => (int) get_post_meta($p->ID, '_wla_months_on_plan', true),
                'headline'      => $p->post_title,
                'body'          => wp_strip_all_tags($p->post_content),
            ], $posts);
            return new WP_REST_Response(['ok' => true, 'total' => count($items), 'items' => $items]);
        },
    ]);
});

/**
 * Public shape of a treatment for JSON consumers.
 */
function wla_rest_treatment(array $t): array
{
    return [
        'slug'        => $t['slug'],
        'name'        => $t['name'],
        'brands'      => $t['brands'],
        'category'    => $t['category'],
        'template'    => $t['template'],
        'tagline'     => $t['tagline'],
        'summary'     => $t['summary'],
        'price'       => $t['price'],
        'quarterly'   => $t['quarterly'],
        'form'        => $t['form'],
        'cadence'     => $t['cadence'],
        'fdaApproved' => $t['fda_approved'],
        'image'       => $t['image'],
        'permalink'   => $t['permalink'],
        'heallyUrl'   => $t['heally_url'],
        'keyStat'     => $t['key_stat'],
        'popularity'  => $t['popularity'],
    ];
}
