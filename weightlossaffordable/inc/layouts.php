<?php
/**
 * Page layout engine. A WordPress page picks one of six layout templates
 * (Page Attributes > Template, or the "Page Layout Template" field). Both paths
 * call wla_render_page_layout(), which assembles the page from its meta fields
 * and live treatment data.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Collect every field a layout needs from a page.
 */
function wla_page_data(int $post_id): array
{
    $pinned = array_values(array_filter(array_map('trim', explode(',', (string) get_post_meta($post_id, '_wla_pinned_treatments', true)))));
    $hero_slug = (string) get_post_meta($post_id, '_wla_hero_treatment', true);
    $hero_image = (string) get_post_meta($post_id, '_wla_hero_image', true);
    if ($hero_image === '' && has_post_thumbnail($post_id)) {
        $hero_image = (string) get_the_post_thumbnail_url($post_id, 'large');
    }

    return [
        'id'         => $post_id,
        'title'      => get_the_title($post_id),
        'eyebrow'    => (string) get_post_meta($post_id, '_wla_hero_eyebrow', true) ?: __('Personalized online care', 'weight-loss-affordable'),
        'headline'   => (string) get_post_meta($post_id, '_wla_hero_headline', true) ?: get_the_title($post_id),
        'sub'        => (string) get_post_meta($post_id, '_wla_hero_subheadline', true),
        'image'      => wla_img($hero_image) ?: wla_eden('woman'),
        'cta'        => (string) get_post_meta($post_id, '_wla_hero_cta_text', true) ?: __('Get started', 'weight-loss-affordable'),
        'cta_slug'   => $hero_slug ?: ($pinned[0] ?? ''),
        'category'   => (string) get_post_meta($post_id, '_wla_treatment_category', true) ?: 'all',
        'pinned'     => $pinned,
        'highlights' => wla_page_highlights($post_id),
        'sections'   => wla_page_sections($post_id),
        'faqs'       => wla_page_faqs($post_id),
        'layout'     => wla_page_layout_key($post_id) ?: 'category-hub',
    ];
}

/**
 * Treatments for a page: pinned slugs first, then the category filter.
 */
function wla_page_treatments(array $page): array
{
    $all = wla_query_treatments();
    $by_slug = [];
    foreach ($all as $t) {
        $by_slug[$t['slug']] = $t;
    }
    $picked = [];
    foreach ($page['pinned'] as $slug) {
        if (isset($by_slug[$slug])) {
            $picked[$slug] = $by_slug[$slug];
        }
    }
    foreach ($all as $t) {
        if ($page['category'] !== 'all' && $t['category'] !== $page['category']) {
            continue;
        }
        if (!isset($picked[$t['slug']])) {
            $picked[$t['slug']] = $t;
        }
    }
    return array_values($picked);
}

/**
 * Render the full layout for a page.
 */
function wla_render_page_layout(int $post_id, string $key = ''): void
{
    $page   = wla_page_data($post_id);
    $layout = $key !== '' ? $key : $page['layout'];
    $templates = wla_page_templates();
    if (!isset($templates[$layout])) {
        $layout = 'category-hub';
    }

    // The Home template renders the full homepage composition.
    if ($layout === 'home') {
        get_template_part('template-parts/home');
        return;
    }

    set_query_var('wla_page', $page);
    get_template_part('template-parts/layouts/hero');
    get_template_part('template-parts/layouts/' . $layout);
    get_template_part('template-parts/layouts/common-bottom');
}
