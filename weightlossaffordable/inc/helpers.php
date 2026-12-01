<?php
/**
 * Shared helpers: field schema, data access, Heally handoff URLs, formatting.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Treatment category taxonomy terms (slug => label, blurb, tone).
 */
function wla_categories(): array
{
    return [
        'weight-loss'  => ['label' => __('Weight Loss', 'weight-loss-affordable'),        'blurb' => __('GLP-1 and metabolic medications prescribed by a licensed physician.', 'weight-loss-affordable'), 'tone' => 'lime'],
        'longevity'    => ['label' => __('Longevity', 'weight-loss-affordable'),          'blurb' => __('Healthspan protocols: NAD+, rapamycin, sermorelin and antioxidants.', 'weight-loss-affordable'), 'tone' => 'sky'],
        'peptides'     => ['label' => __('Peptides', 'weight-loss-affordable'),           'blurb' => __('Recovery, repair and sleep peptide protocols with provider oversight.', 'weight-loss-affordable'), 'tone' => 'peach'],
        'lab-testing'  => ['label' => __('Lab Testing', 'weight-loss-affordable'),        'blurb' => __('At-home bloodwork and biomarker panels, reviewed by a doctor.', 'weight-loss-affordable'), 'tone' => 'lemon'],
        'mens-health'  => ['label' => __("Men's Health", 'weight-loss-affordable'),       'blurb' => __('Testosterone, fertility and sexual performance care for men.', 'weight-loss-affordable'), 'tone' => 'mint'],
        'womens-health'=> ['label' => __("Women's Health", 'weight-loss-affordable'),     'blurb' => __('Hormone balance, PCOS and perimenopause programs.', 'weight-loss-affordable'), 'tone' => 'coral'],
        'wellness'     => ['label' => __('Everyday Wellness', 'weight-loss-affordable'),  'blurb' => __('B12, continuous glucose monitoring and metabolic support.', 'weight-loss-affordable'), 'tone' => 'sage'],
    ];
}

/**
 * Single-treatment layout templates.
 */
function wla_treatment_templates(): array
{
    return [
        'clinical-flagship' => 'Clinical Flagship (Default)',
        'conversion-split'  => 'Conversion Split Hero',
        'diagnostic-kit'    => 'At-Home Diagnostic / Lab Kit',
    ];
}

/**
 * Page layout templates (WordPress page template file => label).
 */
function wla_page_templates(): array
{
    return [
        'home'             => ['label' => 'WLA - Home (homepage design)',  'file' => 'page-tpl-home.php'],
        'category-hub'     => ['label' => 'Category Hub Template',        'file' => 'page-tpl-category-hub.php'],
        'how-it-works'     => ['label' => 'Process & Care Template',      'file' => 'page-tpl-how-it-works.php'],
        'pricing-matrix'   => ['label' => 'Transparent Pricing Template', 'file' => 'page-tpl-pricing-matrix.php'],
        'calculators-suite'=> ['label' => 'Health Calculators Template',  'file' => 'page-tpl-calculators.php'],
        'medical-team'     => ['label' => 'Medical Advisory Template',    'file' => 'page-tpl-medical-team.php'],
        'flexible-canvas'  => ['label' => 'Modular Sections Template',    'file' => 'page-tpl-flexible.php'],
    ];
}

/**
 * Meta field schema for the treatment post type.
 * Keys are stored as post meta with the _wla_ prefix.
 */
function wla_treatment_field_schema(): array
{
    return [
        'brands'            => 'text',
        'tagline'           => 'textarea',
        'summary'           => 'textarea',
        'price'             => 'number',
        'quarterly_price'   => 'number',
        'price_note'        => 'text',
        'heally_url'        => 'url',
        'badges'            => 'lines',
        'popularity'        => 'number',
        'form'              => 'text',
        'cadence'           => 'text',
        'fda'               => 'text',
        'fda_approved'      => 'checkbox',
        'image'             => 'url',
        'key_stat_value'    => 'text',
        'key_stat_label'    => 'text',
        'key_stat_source'   => 'text',
        'overview'          => 'lines',
        'mechanism'         => 'rows2',
        'benefits'          => 'lines',
        'protocol'          => 'rows3',
        'results'           => 'rows3',
        'results_unit'      => 'text',
        'results_note'      => 'text',
        'comparison_caption'=> 'text',
        'comparison'        => 'lines',
        'safety_common'     => 'lines',
        'safety_serious'    => 'lines',
        'safety_note'       => 'textarea',
        'faqs'              => 'rows2',
        'related'           => 'text',
        'template'          => 'select',
        'seo_title'         => 'text',
        'seo_description'   => 'textarea',
        'focus_keyword'     => 'text',
        'seo_intro'         => 'textarea',
    ];
}

/**
 * Get a raw meta value with default.
 */
function wla_meta(int $post_id, string $key, $default = '')
{
    $value = get_post_meta($post_id, '_wla_' . $key, true);
    return ($value === '' || $value === null) ? $default : $value;
}

/**
 * Split a textarea into non-empty trimmed lines.
 */
function wla_lines(string $raw): array
{
    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    return array_values(array_filter(array_map('trim', $lines), 'strlen'));
}

/**
 * Parse "a | b | c" lines into rows with named columns.
 */
function wla_rows(string $raw, array $columns): array
{
    $rows = [];
    foreach (wla_lines($raw) as $line) {
        $parts = array_map('trim', explode('|', $line));
        $row = [];
        foreach ($columns as $i => $col) {
            $row[$col] = $parts[$i] ?? '';
        }
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Normalise a treatment post into a plain array used by every template.
 */
function wla_treatment(int $post_id): array
{
    $cats = wp_get_post_terms($post_id, 'treatment_category');
    $cat  = !empty($cats) && !is_wp_error($cats) ? $cats[0] : null;
    $cat_slug = $cat ? $cat->slug : 'weight-loss';
    $cat_info = wla_categories()[$cat_slug] ?? ['label' => ucfirst($cat_slug), 'tone' => 'lime'];

    $price = (int) wla_meta($post_id, 'price', 149);
    $quarterly = (int) wla_meta($post_id, 'quarterly_price', 0);
    if ($quarterly <= 0) {
        $quarterly = max(45, (int) round($price * 0.88));
    }

    $badges = wla_lines((string) wla_meta($post_id, 'badges'));
    $related = array_values(array_filter(array_map('trim', explode(',', (string) wla_meta($post_id, 'related')))));

    return [
        'id'          => $post_id,
        'slug'        => get_post_field('post_name', $post_id),
        'name'        => get_the_title($post_id),
        'permalink'   => get_permalink($post_id),
        'brands'      => (string) wla_meta($post_id, 'brands'),
        'category'    => $cat_slug,
        'category_label' => $cat_info['label'],
        'tone'        => $cat_info['tone'],
        'template'    => (string) wla_meta($post_id, 'template', 'clinical-flagship'),
        'tagline'     => (string) wla_meta($post_id, 'tagline'),
        'summary'     => (string) wla_meta($post_id, 'summary'),
        'price'       => $price,
        'quarterly'   => $quarterly,
        'save_pct'    => max(5, (int) round((($price - $quarterly) / max(1, $price)) * 100)),
        'price_note'  => (string) wla_meta($post_id, 'price_note', 'per month, free consultation included'),
        'heally_url'  => wla_heally_url($post_id, 'order'),
        'badges'      => $badges,
        'popularity'  => (int) wla_meta($post_id, 'popularity', 70),
        'form'        => (string) wla_meta($post_id, 'form'),
        'cadence'     => (string) wla_meta($post_id, 'cadence'),
        'fda'         => (string) wla_meta($post_id, 'fda'),
        'fda_approved'=> (bool) wla_meta($post_id, 'fda_approved', 1),
        'image'       => wla_treatment_image($post_id),
        'key_stat'    => [
            'value'  => (string) wla_meta($post_id, 'key_stat_value', '—'),
            'label'  => (string) wla_meta($post_id, 'key_stat_label', 'clinical metric'),
            'source' => (string) wla_meta($post_id, 'key_stat_source', 'Clinical protocol'),
        ],
        'overview'    => wla_lines((string) wla_meta($post_id, 'overview')),
        'mechanism'   => wla_rows((string) wla_meta($post_id, 'mechanism'), ['title', 'body']),
        'benefits'    => wla_lines((string) wla_meta($post_id, 'benefits')),
        'protocol'    => wla_rows((string) wla_meta($post_id, 'protocol'), ['phase', 'window', 'detail']),
        'results'     => array_values(array_filter(array_map(static function ($r) {
            return ['label' => $r['label'], 'value' => (float) $r['value'], 'caption' => $r['caption']];
        }, wla_rows((string) wla_meta($post_id, 'results'), ['label', 'value', 'caption'])), static fn($r) => $r['label'] !== '')),
        'results_unit'=> (string) wla_meta($post_id, 'results_unit'),
        'results_note'=> (string) wla_meta($post_id, 'results_note'),
        'comparison_caption' => (string) wla_meta($post_id, 'comparison_caption'),
        'comparison'  => wla_comparison_table((string) wla_meta($post_id, 'comparison')),
        'safety'      => [
            'common'  => wla_lines((string) wla_meta($post_id, 'safety_common')),
            'serious' => wla_lines((string) wla_meta($post_id, 'safety_serious')),
            'note'    => (string) wla_meta($post_id, 'safety_note'),
        ],
        'faqs'        => array_map(static fn($r) => ['q' => $r['q'], 'a' => $r['a']], wla_rows((string) wla_meta($post_id, 'faqs'), ['q', 'a'])),
        'related'     => $related,
        'hover_image' => (string) wla_meta($post_id, 'hover_image'),
        'story'       => [
            'title'    => (string) wla_meta($post_id, 'story_title'),
            'quote'    => (string) wla_meta($post_id, 'story_quote'),
            'name'     => (string) wla_meta($post_id, 'story_name'),
            'location' => (string) wla_meta($post_id, 'story_location'),
            'months'   => (int) wla_meta($post_id, 'story_months', 0),
            'approved' => (bool) wla_meta($post_id, 'story_approved', 0),
        ],
        'experiences' => wla_rows((string) wla_meta($post_id, 'experiences'), ['name', 'text']),
        'seo_title'       => (string) wla_meta($post_id, 'seo_title'),
        'seo_description' => (string) wla_meta($post_id, 'seo_description'),
        'focus_keyword'   => (string) wla_meta($post_id, 'focus_keyword'),
        'seo_intro'       => (string) wla_meta($post_id, 'seo_intro'),
    ];
}

/**
 * Comparison table: first line = columns, following lines = rows (pipe separated).
 */
function wla_comparison_table(string $raw): array
{
    $lines = wla_lines($raw);
    if (count($lines) < 2) {
        return ['columns' => [], 'rows' => []];
    }
    $columns = array_map('trim', explode('|', array_shift($lines)));
    $rows = array_map(static fn($l) => array_map('trim', explode('|', $l)), $lines);
    return ['columns' => $columns, 'rows' => $rows];
}

/**
 * Resolve a treatment image: featured image, then meta URL, then bundled asset.
 */
function wla_treatment_image(int $post_id): string
{
    if (has_post_thumbnail($post_id)) {
        return (string) get_the_post_thumbnail_url($post_id, 'large');
    }
    $url = (string) wla_meta($post_id, 'image');
    if ($url === '') {
        return WLA_URI . '/assets/images/glp1-pen.jpg';
    }
    if (strpos($url, '/images/') === 0) {
        return WLA_URI . '/assets/images/' . basename($url);
    }
    return $url;
}

/**
 * Build the third-party Heally booking URL for a treatment or generic intake.
 *
 * @param int|null $post_id  Treatment post ID or null for generic handoff.
 * @param string   $campaign consult | order | eligible
 */
function wla_heally_url(?int $post_id = null, string $campaign = 'consult'): string
{
    if ($post_id) {
        $custom = trim((string) wla_meta($post_id, 'heally_url'));
        if ($custom !== '') {
            return esc_url_raw($custom);
        }
    }

    $base = wla_opt('heally_base_url', 'https://md.getheally.com/f/vshop-book_appt');
    $visit_id = wla_opt('heally_visit_type_id', '17343');

    $args = [
        'visit_type_first' => 'true',
        'visit_type_id'    => $visit_id,
        'utm_source'       => 'weightlossaffordable',
        'utm_medium'       => 'partner_referral',
        'utm_campaign'     => $campaign,
    ];
    if ($post_id) {
        $slug = get_post_field('post_name', $post_id);
        $args['utm_content'] = $slug;
        $args['treatment']   = $slug;
    }

    return add_query_arg($args, $base);
}

/**
 * Pricing plans shown on cards and widgets (3-month and monthly).
 */
function wla_plans(array $t): array
{
    $is_one_time = stripos($t['price_note'], 'per test') !== false || stripos($t['price_note'], 'per panel') !== false;
    if ($is_one_time) {
        return [
            ['id' => 'single',   'label' => 'Complete Kit + Doctor Review', 'cadence' => 'One-time panel',   'monthly' => $t['price'],     'badge' => 'Includes MD review', 'note' => '$' . $t['price'] . ' one-time · free shipping'],
            ['id' => 'biannual', 'label' => 'Baseline + 90-Day Retest',     'cadence' => '2-panel bundle',  'monthly' => $t['quarterly'], 'badge' => 'Best for tracking',  'note' => '$' . $t['quarterly'] . ' per panel · save ' . $t['save_pct'] . '%'],
        ];
    }
    return [
        ['id' => 'quarterly', 'label' => '3-Month Plan',  'cadence' => '3-Month Supply',   'monthly' => $t['quarterly'], 'badge' => 'Most Popular', 'note' => '$' . $t['quarterly'] . '/mo · save ' . $t['save_pct'] . '%'],
        ['id' => 'monthly',   'label' => 'Monthly Plan',  'cadence' => 'Month-to-Month',   'monthly' => $t['price'],     'badge' => 'Flexible',      'note' => '$' . $t['price'] . '/mo · cancel anytime'],
    ];
}

/**
 * Query published treatments and return normalised arrays.
 *
 * @param array $args Optional: category (slug), ids (array), per_page, orderby, search, max_price, fda_only
 */
function wla_query_treatments(array $args = []): array
{
    // Sorted in PHP below so treatments without a popularity value are never dropped.
    $query_args = [
        'post_type'      => 'treatment',
        'post_status'    => 'publish',
        'posts_per_page' => $args['per_page'] ?? -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    ];

    if (!empty($args['category']) && $args['category'] !== 'all') {
        $query_args['tax_query'] = [[
            'taxonomy' => 'treatment_category',
            'field'    => 'slug',
            'terms'    => $args['category'],
        ]];
    }
    if (!empty($args['ids'])) {
        $query_args['post__in'] = array_map('intval', $args['ids']);
        $query_args['orderby']  = 'post__in';
    }
    if (!empty($args['search'])) {
        $query_args['s'] = sanitize_text_field($args['search']);
    }

    $posts = get_posts($query_args);
    $items = array_map(static fn($p) => wla_treatment($p->ID), $posts);

    if (!empty($args['max_price'])) {
        $items = array_values(array_filter($items, static fn($t) => $t['price'] <= (int) $args['max_price']));
    }
    if (!empty($args['fda_only'])) {
        $items = array_values(array_filter($items, static fn($t) => $t['fda_approved']));
    }

    if (empty($args['ids'])) {
        usort($items, static fn($a, $b) => ($b['popularity'] <=> $a['popularity']) ?: strcmp($a['name'], $b['name']));
    }

    if (!empty($args['per_page']) && $args['per_page'] > 0) {
        $items = array_slice($items, 0, (int) $args['per_page']);
    }

    return $items;
}

/**
 * Find a treatment by slug (published only unless $include_drafts).
 */
function wla_get_treatment_by_slug(string $slug): ?array
{
    $post = get_page_by_path($slug, OBJECT, 'treatment');
    if (!$post || $post->post_status !== 'publish') {
        return null;
    }
    return wla_treatment($post->ID);
}

/**
 * Published pages that use one of the layout templates (drives the Pages menu and footer).
 */
function wla_layout_pages(): array
{
    $pages = get_posts([
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => 30,
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
        'meta_query'     => [['key' => '_wla_page_template_key', 'value' => '', 'compare' => '!=']],
    ]);
    return array_map(static fn(WP_Post $p) => [
        'id'    => $p->ID,
        'title' => get_the_title($p),
        'url'   => get_permalink($p),
        'layout'=> (string) get_post_meta($p->ID, '_wla_page_template_key', true),
        'eyebrow' => (string) get_post_meta($p->ID, '_wla_hero_eyebrow', true),
    ], $pages);
}

/**
 * Format a price for display.
 */
function wla_money(int $amount): string
{
    return '$' . number_format_i18n($amount);
}

/**
 * Read a single theme option with a default.
 */
function wla_opt(string $key, $default = '')
{
    $opts = get_option('wla_options', []);
    if (!is_array($opts) || !array_key_exists($key, $opts) || $opts[$key] === '') {
        return $default;
    }
    return $opts[$key];
}

/**
 * Banner messages for the top announcement bar (one per line in options).
 */
function wla_banner_messages(): array
{
    $lines = wla_lines((string) wla_opt('banner_messages', ''));
    return $lines ?: [
        'Semaglutide from $149/mo · First provider visit $0',
        'Free expedited & discreet shipping on all prescriptions',
        'Tirzepatide & Zepbound® from $299/mo · Licensed in all 50 states',
    ];
}

/**
 * Phone number helpers.
 */
function wla_phone(): string
{
    return (string) wla_opt('phone', '(415) 580-3096');
}

function wla_phone_href(): string
{
    return 'tel:+' . preg_replace('/\D+/', '', wla_phone());
}

/**
 * Eden-style asset URL inside the theme.
 */
function wla_asset(string $path): string
{
    return WLA_URI . '/assets/' . ltrim($path, '/');
}

/**
 * Resolve an image value from content: bundled "/images/..." paths map into the theme,
 * absolute URLs pass through unchanged.
 */
function wla_img(string $url): string
{
    if ($url === '') {
        return '';
    }
    if (strpos($url, '/images/') === 0) {
        return WLA_URI . '/assets/images/' . basename($url);
    }
    return $url;
}

/**
 * Remote Eden CDN artwork used by the layout. Kept in one place so it can be swapped.
 */
function wla_eden(string $key): string
{
    static $map = null;
    if ($map === null) {
        $cdn = 'https://cdn.prod.website-files.com/6a0ccac3db38d1a0339ab050';
        $map = [
            'check'        => $cdn . '/6a0ccac3db38d1a0339ab562_checksvg.svg',
            'arrow_prev'   => $cdn . '/6a0ccac3db38d1a0339ab700_Arrow_Prev.svg',
            'arrow_next'   => $cdn . '/6a0ccac3db38d1a0339ab701_Arrow-Next.svg',
            'usp_people'   => $cdn . '/6a0ccac3db38d1a0339ab79a_person.2.svg',
            'usp_truck'    => $cdn . '/6a0ccac3db38d1a0339ab79b_truck.box.svg',
            'usp_shield'   => $cdn . '/6a0ccac3db38d1a0339ab79c_checkmark.shield.svg',
            'hero_1'       => $cdn . '/6a0ccac3db38d1a0339ab75e_main-card-alt-1.webp',
            'hero_1_hover' => $cdn . '/6a0ccac3db38d1a0339ab775_main-card-alt-1-hover.webp',
            'hero_2'       => $cdn . '/6a0ccac3db38d1a0339ab761_main-card-alt-2.webp',
            'hero_2_hover' => $cdn . '/6a0ccac3db38d1a0339ab773_main-card-alt-2-hover.webp',
            'hero_3'       => $cdn . '/6a0ccac3db38d1a0339ab760_main-card-alt-3.webp',
            'hero_3_hover' => $cdn . '/6a0ccac3db38d1a0339ab75f_main-card-alt-3-hover.webp',
            'sub_1'        => $cdn . '/6a0ccac3db38d1a0339ab75a_sub-card-1.webp',
            'sub_1_shadow' => $cdn . '/6a0ccac3db38d1a0339ab776_sub-card-1-shadow.webp',
            'sub_2'        => $cdn . '/6a0ccac3db38d1a0339ab75b_sub-card-2.webp',
            'sub_2_shadow' => $cdn . '/6a0ccac3db38d1a0339ab759_sub-card-2-shadow.webp',
            'sub_3'        => $cdn . '/6a0ccac3db38d1a0339ab75d_sub-card-3.webp',
            'sub_3_shadow' => $cdn . '/6a0ccac3db38d1a0339ab758_sub-card-3-shadow.webp',
            'sub_4'        => $cdn . '/6a0ccac3db38d1a0339ab75c_sub-card-4.webp',
            'sub_4_shadow' => $cdn . '/6a0ccac3db38d1a0339ab757_sub-card-4-shadow.webp',
            'woman'        => $cdn . '/6a0ccac3db38d1a0339ab604_big-girl-img.avif',
            'bmi_vector'   => $cdn . '/6a0ccac3db38d1a0339ab6a3_Vector.webp',
            'bmi_under'    => $cdn . '/6a0ccac3db38d1a0339ab6a4_underweight-status-png.webp',
            'bmi_healthy'  => $cdn . '/6a0ccac3db38d1a0339ab6a5_healthy-status-png.webp',
            'bmi_over'     => $cdn . '/6a0ccac3db38d1a0339ab6a6_overweight-status-png.webp',
            'bmi_obese'    => $cdn . '/6a0ccac3db38d1a0339ab6a7_1234.webp',
            'video_mp4'    => $cdn . '/6a0ccac3db38d1a0339ab5ec_MULTIPRODUCT_V05_SAMPLE-transcode.mp4',
            'video_webm'   => $cdn . '/6a0ccac3db38d1a0339ab5ec_MULTIPRODUCT_V05_SAMPLE-transcode.webm',
            'nad_portrait' => $cdn . '/6a0ccac3db38d1a0339ab5af_nad_old-lady.webp',
            'nad_tile'     => $cdn . '/6a0ccac3db38d1a0339ab600_nad_tile.avif',
            'nad_vial'     => $cdn . '/6a0ccac3db38d1a0339ab649_NAD%2BInjections.webp',
            'nad_cream'    => $cdn . '/6a0ccac3db38d1a0339ab64c_NAD%2B%20Face%20Cream%201.webp',
            'nad_spray'    => $cdn . '/6a0ccac3db38d1a0339ab650_NAD%2B%20Nasal%20Spray_PNG%201.webp',
            'product_1'    => $cdn . '/6a0ccac3db38d1a0339ab5b1_product_tile-1.webp',
            'product_2'    => $cdn . '/6a0ccac3db38d1a0339ab601_tile-2.webp',
            'usp_support'  => $cdn . '/6a0ccac3db38d1a0339ab5b5_image_1.avif',
            'usp_app'      => $cdn . '/6a0ccac3db38d1a0339ab5b4_image-1.webp',
            'usp_pens'     => $cdn . '/6a0ccac3db38d1a0339ab5b0_image-2.webp',
            'usp_box'      => $cdn . '/6a0ccac3db38d1a0339ab5ca_image-3.webp',
            'doc_chen'     => $cdn . '/6a0ccac3db38d1a0339ab625_doctor_chen.webp',
            'doc_emch'     => $cdn . '/6a0ccac3db38d1a0339ab644_doctor_emch.webp',
            'doc_bennett'  => $cdn . '/6a0ccac3db38d1a0339ab623_doctor_bennett.webp',
            'doc_lee'      => $cdn . '/6a0ccac3db38d1a0339ab624_doctor_lee.webp',
            'school_miami' => $cdn . '/6a0ccac3db38d1a0339ab627_school_miami.webp',
            'school_einstein' => $cdn . '/6a0ccac3db38d1a0339ab642_school_einstein.webp',
            'school_mercer'=> $cdn . '/6a0ccac3db38d1a0339ab645_school_mercer.webp',
            'school_csu'   => $cdn . '/6a0ccac3db38d1a0339ab63d_school_csu.webp',
            'school_upstate' => $cdn . '/6a0ccac3db38d1a0339ab641_school_upstate.webp',
            'school_cornell' => $cdn . '/6a0ccac3db38d1a0339ab643_school_cornell.webp',
            'school_pitt'  => $cdn . '/6a0ccac3db38d1a0339ab640_school_pittsburgh.webp',
            'badge_hare'   => $cdn . '/6a0ccac3db38d1a0339ab717_hare.svg',
            'badge_tree'   => $cdn . '/6a0ccac3db38d1a0339ab71b_tree.svg',
            'badge_leaf'   => $cdn . '/6a0ccac3db38d1a0339ab719_leaf.svg',
            'badge_flask'  => $cdn . '/6a0ccac3db38d1a0339ab716_flask.svg',
            'badge_atom'   => $cdn . '/6a0ccac3db38d1a0339ab718_atom.svg',
            'badge_wheat'  => $cdn . '/6a0ccac3db38d1a0339ab71a_wheat.svg',
            'guide_wl'     => $cdn . '/6a0ccac3db38d1a0339ab5ce_Rectangle%2034624400.webp',
            'guide_aging'  => $cdn . '/6a0ccac3db38d1a0339ab5cc_Rectangle%2034624401.webp',
            'guide_hormones' => $cdn . '/6a0ccac3db38d1a0339ab5cf_Rectangle%2034624402.webp',
        ];
    }
    return $map[$key] ?? '';
}

/**
 * Safe echo of a Heally-linked CTA button.
 */
function wla_cta(string $label, string $url, string $class = 'btn btn-primary', array $data = []): void
{
    $attrs = '';
    foreach ($data as $k => $v) {
        $attrs .= ' data-' . esc_attr($k) . '="' . esc_attr((string) $v) . '"';
    }
    printf(
        '<a class="%1$s" href="%2$s" target="_blank" rel="noopener noreferrer"%3$s>%4$s</a>',
        esc_attr($class),
        esc_url($url),
        $attrs,
        esc_html($label)
    );
}

/**
 * Open the intake modal from any button (JS picks up data-wla-open).
 */
function wla_open_button(string $label, string $class, string $slug = '', string $mode = 'order'): void
{
    printf(
        '<button type="button" class="%1$s" data-wla-open data-slug="%2$s" data-mode="%3$s">%4$s</button>',
        esc_attr($class),
        esc_attr($slug),
        esc_attr($mode),
        esc_html($label)
    );
}
