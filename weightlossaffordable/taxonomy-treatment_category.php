<?php
/**
 * Treatment category archive (/treatment-category/{slug}/). Uses the same live filter UI.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$term = get_queried_object();
$cats = wla_categories();
$blurb = $cats[$term->slug]['blurb'] ?? $term->description;
get_template_part('template-parts/archive/treatments', null, [
    'category' => $term->slug,
    'title'    => $term->name,
    'intro'    => $blurb,
]);
get_footer();
