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
 * Default copy for every editable page-hero/layout string. Single source of
 * truth: the editor prefills from here and the front end falls back to it,
 * so no field is ever blank and no page ever shows a missing label.
 *
 * @return array<string,string>
 */
function wla_page_field_defaults(): array
{
    return [
        'hero_eyebrow'        => __('Personalized online care', 'weight-loss-affordable'),
        'hero_cta_text'       => __('Get started', 'weight-loss-affordable'),
        'hero_cta2_text'      => __("See if you're eligible", 'weight-loss-affordable'),
        'hero_check1'         => __('First provider visit $0', 'weight-loss-affordable'),
        'hero_check2'         => __('All 50 US states', 'weight-loss-affordable'),
        'hero_check3'         => __('FSA & HSA eligible', 'weight-loss-affordable'),
        'hero_featured_label' => __('Featured protocol', 'weight-loss-affordable'),
        'hero_featured_cta'   => __('View guide', 'weight-loss-affordable'),
        'faq_heading'         => __('Frequently asked questions', 'weight-loss-affordable'),
        'featured_heading'    => __('Featured treatments', 'weight-loss-affordable'),
        'grid_eyebrow'        => __('Dynamic treatment grid', 'weight-loss-affordable'),
        'grid_cta'            => __('Browse all treatments', 'weight-loss-affordable'),
        'howto_eyebrow'       => __('How online care works', 'weight-loss-affordable'),
        'howto_heading'       => __('Three steps. About 15 minutes of your time.', 'weight-loss-affordable'),
        'howto_heading2'      => __('Most requested treatments to start with', 'weight-loss-affordable'),
        'howto_cta'           => __('All treatments', 'weight-loss-affordable'),
        'howto_step1_title'   => __('Five-minute online health profile', 'weight-loss-affordable'),
        'howto_step1_body'    => __('Check your BMI, compare transparent pricing across every treatment, and share your health goals.', 'weight-loss-affordable'),
        'howto_step2_title'   => __('Free 15-minute provider video visit', 'weight-loss-affordable'),
        'howto_step2_body'    => __('Meet a state-licensed clinician who reviews your history and labs, and prescribes when medically appropriate.', 'weight-loss-affordable'),
        'howto_step3_title'   => __('24–48h discreet pharmacy shipping', 'weight-loss-affordable'),
        'howto_step3_body'    => __('Your prescription ships free from a US-licensed pharmacy, with ongoing refills and 24/7 messaging.', 'weight-loss-affordable'),
        'price_title'         => 'Live price matrix (%d published treatments)',
        'price_note'          => 'Prices update automatically from the treatment post type.',
        'price_btn_3m'        => '3-month · save ~12%',
        'price_btn_monthly'   => 'Monthly',
        'price_btn_fsa'       => 'Simulate HSA/FSA savings',
    ];
}

/**
 * Stored page field with the shared default as fallback.
 *
 * @param int    $post_id Page ID.
 * @param string $key     Field key (without the _wla_ prefix).
 * @return string
 */
function wla_page_text(int $post_id, string $key): string
{
    $value = (string) get_post_meta($post_id, '_wla_' . $key, true);
    if ($value !== '') {
        return $value;
    }
    return wla_page_field_defaults()[$key] ?? '';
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
        'eyebrow'    => wla_page_text($post_id, 'hero_eyebrow'),
        'headline'   => (string) get_post_meta($post_id, '_wla_hero_headline', true) ?: get_the_title($post_id),
        'sub'        => (string) get_post_meta($post_id, '_wla_hero_subheadline', true),
        'image'      => wla_img($hero_image) ?: wla_eden('woman'),
        'cta'        => wla_page_text($post_id, 'hero_cta_text'),
        'cta_link'   => (string) get_post_meta($post_id, '_wla_hero_cta_link', true),
        'cta2'       => wla_page_text($post_id, 'hero_cta2_text'),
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
