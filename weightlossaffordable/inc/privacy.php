<?php
/**
 * Privacy & data protection helpers.
 *
 * - Advertises a ready-made Privacy Policy snippet (WP core privacy page).
 * - Registers personal-data exporter / eraser handlers so admins can honour
 *   access & deletion requests for intakes, plans, subscribers and stories.
 * - Keeps lead records out of public queries (private CPT + explicit guards).
 *
 * Only the information necessary for the stated service is stored: contact
 * details, consent record, goal/plan context and workflow status. No sensitive
 * values are placed in URLs, query strings or logs by the theme.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Privacy policy guidance shown under Settings > Privacy.
 */
add_action('init', static function (): void {
    if (!function_exists('wp_add_privacy_policy_content')) {
        return;
    }
    wp_add_privacy_policy_content(
        __('Weight Loss Affordable — consultation requests', 'weight-loss-affordable'),
        wp_kses_post(
            '<p>' . __('When you submit a consultation request, save a plan, subscribe or share a member story through this site, we collect only what is needed to perform that request: your name, email, optional phone and state, your stated health goal and plan context, and a record of your consent. This information is stored privately in the site database, is accessible only to site administrators, and is used solely to arrange your consultation and follow up about your request.', 'weight-loss-affordable') . '</p>'
            . '<p>' . __('Health-related details you choose to include (for example medical notes) are treated as sensitive: they are never written to URLs, analytics events or public logs, are not sold, and are retained only as long as needed for the workflow or as required by law. You can request a copy or deletion of your information at any time through the site contact channels.', 'weight-loss-affordable') . '</p>'
            . '<p>' . __('Clinical care, prescribing and fulfillment are provided by an independent third-party telehealth provider; submitting this form hands you off to that provider to complete your visit.', 'weight-loss-affordable') . '</p>'
        )
    );
});

/** Post types that may hold personal data. */
function wla_personal_data_types(): array
{
    return ['wla_lead', 'wla_review'];
}

/** Find lead/review IDs that store a given email. */
function wla_find_posts_by_email(string $email): array
{
    $ids = [];
    foreach (wla_personal_data_types() as $type) {
        $found = get_posts([
            'post_type'      => $type,
            'post_status'    => ['publish', 'pending', 'private', 'draft'],
            'posts_per_page' => 50,
            'fields'         => 'ids',
            'meta_query'     => [['key' => '_wla_email', 'value' => $email, 'compare' => '=']],
        ]);
        foreach ($found as $id) {
            $ids[] = (int) $id;
        }
        // Author email on stories (author_name only — match on story email meta too).
        $found = get_posts([
            'post_type'      => $type,
            'post_status'    => ['publish', 'pending', 'private', 'draft'],
            'posts_per_page' => 50,
            'fields'         => 'ids',
            'meta_query'     => [['key' => '_wla_review_email', 'value' => $email, 'compare' => '=']],
        ]);
        foreach ($found as $id) {
            $ids[] = (int) $id;
        }
    }
    return array_values(array_unique($ids));
}

/**
 * Personal data exporter.
 */
add_filter('wp_privacy_personal_data_exporters', static function (array $exporters): array {
    $exporters['weight-loss-affordable'] = [
        'exporter_friendly_name' => __('Weight Loss Affordable requests', 'weight-loss-affordable'),
        'callback'               => static function (string $email): array {
            $data = [];
            foreach (wla_find_posts_by_email($email) as $id) {
                $post  = get_post($id);
                $items = [];
                foreach (get_post_meta($id) as $key => $values) {
                    if (strpos($key, '_wla_') !== 0) {
                        continue;
                    }
                    $items[] = [
                        'name'  => preg_replace('/^_wla_/', '', $key),
                        'value' => wp_strip_all_tags((string) ($values[0] ?? '')),
                    ];
                }
                if ($post) {
                    array_unshift($items, ['name' => 'record', 'value' => $post->post_title . ' (' . $post->post_status . ')']);
                }
                $data[] = [
                    'group_id'    => 'wla_' . ($post ? $post->post_type : 'lead'),
                    'group_label' => __('Consultation & story records', 'weight-loss-affordable'),
                    'item_id'     => 'wla-' . $id,
                    'data'        => $items,
                ];
            }
            return ['data' => $data, 'done' => true];
        },
    ];
    return $exporters;
});

/**
 * Personal data eraser — removes matched records and their meta.
 */
add_filter('wp_privacy_personal_data_erasers', static function (array $erasers): array {
    $erasers['weight-loss-affordable'] = [
        'eraser_friendly_name' => __('Weight Loss Affordable requests', 'weight-loss-affordable'),
        'callback'             => static function (string $email): array {
            $removed = 0;
            foreach (wla_find_posts_by_email($email) as $id) {
                wp_delete_post($id, true);
                $removed++;
            }
            return ['items_removed' => $removed, 'items_retained' => 0, 'done' => true];
        },
    ];
    return $erasers;
});

/**
 * Belt-and-braces: lead/review types must never be publicly queryable or
 * exposed through REST even if a future edit loosens their registration.
 */
add_filter('rest_endpoints', static function (array $endpoints): array {
    foreach ($endpoints as $route => $handlers) {
        if (strpos($route, '/wla_lead') !== false || strpos($route, '/wla_review') !== false) {
            unset($endpoints[$route]);
        }
    }
    return $endpoints;
});

/** Prevent search engines (and site search) from indexing private records. */
add_filter('pre_get_posts', static function (WP_Query $query): void {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_search()) {
        $query->set('post_type', ['post', 'page', 'treatment']);
    }
});
