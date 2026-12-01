<?php
/**
 * Demo content importer. Reads data/treatments.json and data/pages.json and
 * creates or updates treatment posts and page-template pages by slug.
 *
 * Runs once on theme activation and again from WLA Options > Import demo content.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_switch_theme', static function (): void {
    wla_import_demo_content();
}, 20);

/**
 * Import everything. Returns counts.
 */
function wla_import_demo_content(): array
{
    $treatments = wla_read_json('treatments.json');
    $pages      = wla_read_json('pages.json');
    $seo_t      = wla_read_json('seo-treatments.json');
    $seo_p      = wla_read_json('seo-pages.json');

    // SEO records override the base rows (matched by slug) so titles, descriptions,
    // focus keywords, keyword intros, highlights, sections and FAQs are all search-optimised.
    $t_count = 0;
    foreach ($treatments as $row) {
        $slug = (string) ($row['slug'] ?? '');
        $row  = array_merge($row, $seo_t[$slug] ?? []);
        if (wla_upsert_treatment_from_row($row)) {
            $t_count++;
        }
    }

    $p_count = 0;
    foreach ($pages as $row) {
        $slug = (string) ($row['slug'] ?? '');
        $row  = array_merge($row, $seo_p[$slug] ?? []);
        if (wla_upsert_page_from_row($row)) {
            $p_count++;
        }
    }

    update_option('wla_demo_imported', current_time('mysql'));
    return ['treatments' => $t_count, 'pages' => $p_count];
}

function wla_read_json(string $file): array
{
    $path = WLA_DIR . '/data/' . $file;
    if (!is_readable($path)) {
        return [];
    }
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

/**
 * Make a value safe for a "a | b | c" line (no stray pipes or newlines).
 */
function wla_row_cell($value): string
{
    $value = trim(preg_replace('/\s+/', ' ', (string) $value));
    return str_replace('|', '/', $value);
}

/**
 * Turn an array of objects into "a | b" lines using the given keys.
 */
function wla_objects_to_lines(array $items, array $keys): string
{
    $lines = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }
        $cells = [];
        foreach ($keys as $k) {
            $cells[] = wla_row_cell($item[$k] ?? '');
        }
        $lines[] = implode(' | ', $cells);
    }
    return implode("\n", $lines);
}

function wla_decode($value): array
{
    if (is_array($value)) {
        return $value;
    }
    $decoded = json_decode((string) $value, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Create or update a single treatment from a database row.
 */
function wla_upsert_treatment_from_row(array $row): bool
{
    $slug = sanitize_title((string) ($row['slug'] ?? ''));
    if ($slug === '') {
        return false;
    }

    $existing = get_page_by_path($slug, OBJECT, 'treatment');
    $args = [
        'post_type'    => 'treatment',
        'post_name'    => $slug,
        'post_title'   => (string) ($row['name'] ?? $slug),
        'post_status'  => ($row['status'] ?? 'published') === 'draft' ? 'draft' : 'publish',
        'post_excerpt' => (string) ($row['summary'] ?? ''),
    ];
    if ($existing) {
        $args['ID'] = $existing->ID;
        $post_id = wp_update_post($args, true);
    } else {
        $post_id = wp_insert_post($args, true);
    }
    if (is_wp_error($post_id) || !$post_id) {
        return false;
    }

    $key_stat = wla_decode($row['key_stat'] ?? []);
    $safety   = wla_decode($row['safety'] ?? []);
    $comparison = wla_decode($row['comparison'] ?? []);
    $comparison_lines = '';
    if (!empty($comparison['columns'])) {
        $lines = [implode(' | ', array_map('wla_row_cell', $comparison['columns']))];
        foreach ((array) ($comparison['rows'] ?? []) as $r) {
            $lines[] = implode(' | ', array_map('wla_row_cell', (array) $r));
        }
        $comparison_lines = implode("\n", $lines);
    }

    $results = wla_decode($row['results'] ?? []);
    $result_lines = implode("\n", array_map(static fn($r) => wla_row_cell($r['label'] ?? '') . ' | ' . (float) ($r['value'] ?? 0) . ' | ' . wla_row_cell($r['caption'] ?? ''), $results));

    $mechanism = wla_decode($row['mechanism'] ?? []);
    $protocol  = wla_decode($row['protocol'] ?? []);
    $faqs      = wla_decode($row['faqs'] ?? []);
    $related   = wla_decode($row['related'] ?? []);
    $badges    = wla_decode($row['badges'] ?? []);

    $meta = [
        'brands'             => (string) ($row['brands'] ?? ''),
        'tagline'            => (string) ($row['tagline'] ?? ''),
        'summary'            => (string) ($row['summary'] ?? ''),
        'price'              => (string) (int) ($row['price'] ?? 149),
        'quarterly_price'    => (string) (int) ($row['quarterly_price'] ?? 0),
        'price_note'         => (string) ($row['price_note'] ?? ''),
        'heally_url'         => (string) ($row['heally_url'] ?? ''),
        'badges'             => implode("\n", array_map('wla_row_cell', $badges)),
        'popularity'         => (string) (int) ($row['popularity'] ?? 70),
        'form'               => (string) ($row['form'] ?? ''),
        'cadence'            => (string) ($row['cadence'] ?? ''),
        'fda'                => (string) ($row['fda'] ?? ''),
        'fda_approved'       => !empty($row['fda_approved']) && $row['fda_approved'] !== 'f' ? 1 : 0,
        'image'              => (string) ($row['image'] ?? ''),
        'key_stat_value'     => (string) ($key_stat['value'] ?? ''),
        'key_stat_label'     => (string) ($key_stat['label'] ?? ''),
        'key_stat_source'    => (string) ($key_stat['source'] ?? ''),
        'overview'           => implode("\n", wla_decode($row['overview'] ?? [])),
        'mechanism'          => wla_objects_to_lines($mechanism, ['title', 'body']),
        'benefits'           => implode("\n", array_map('wla_row_cell', wla_decode($row['benefits'] ?? []))),
        'protocol'           => wla_objects_to_lines($protocol, ['phase', 'window', 'detail']),
        'results'            => $result_lines,
        'results_unit'       => (string) ($row['results_unit'] ?? ''),
        'results_note'       => (string) ($row['results_note'] ?? ''),
        'comparison_caption' => (string) ($comparison['caption'] ?? ''),
        'comparison'         => $comparison_lines,
        'safety_common'      => implode("\n", array_map('wla_row_cell', (array) ($safety['common'] ?? []))),
        'safety_serious'     => implode("\n", array_map('wla_row_cell', (array) ($safety['serious'] ?? []))),
        'safety_note'        => (string) ($safety['note'] ?? ''),
        'faqs'               => wla_objects_to_lines($faqs, ['q', 'a']),
        'related'            => implode(', ', array_map('sanitize_title', (array) $related)),
        'template'           => (string) ($row['template'] ?? 'clinical-flagship'),
        'seo_title'          => (string) ($row['seo_title'] ?? ''),
        'seo_description'    => (string) ($row['seo_description'] ?? ''),
        'focus_keyword'      => (string) ($row['focus_keyword'] ?? ''),
        'seo_intro'          => (string) ($row['seo_intro'] ?? ''),
        'hover_image'        => (string) ($row['hover_image'] ?? ''),
    ];

    /*
     * Member story + three experiences: every treatment page ships with one
     * story and three experience entries. The seeded copy is process-focused
     * and ALWAYS labelled "illustrative" (story_approved = 0) — replace it with
     * permissioned testimonials via the treatment editor before publishing.
     */
    $story_defaults = [
        'story_title'    => 'What a first month usually looks like',
        'story_quote'    => 'Illustrative example of the standard member journey: book a free 15-minute video visit, review goals and history with a licensed provider, and — when treatment is appropriate — receive a plan that ships from a US-licensed pharmacy within a few days. Follow-up happens through secure messaging. This describes the typical process; it is not a real patient account.',
        'story_name'     => 'Sample member',
        'story_location' => 'Example profile',
        'story_months'   => '1',
        'story_approved' => '0',
        'experiences'    => implode("\n", [
            'Before the visit | Illustrative example: comparing programs, checking transparent pricing and learning what a visit involves before booking.',
            'First week | Illustrative example: completing the video visit, receiving the plan by mail and setting up secure messaging with the care team.',
            'Ongoing | Illustrative example: scheduled check-ins, refills arranged with the provider and questions answered by secure message.',
        ]),
    ];

    foreach ($meta as $k => $v) {
        update_post_meta($post_id, '_wla_' . $k, $v);
    }
    foreach ($story_defaults as $k => $v) {
        $key = '_wla_' . $k;
        if ($k !== 'story_approved' && get_post_meta($post_id, $key, true) !== '') {
            continue; // never overwrite editor-supplied stories on re-import
        }
        if ($k === 'story_approved' && get_post_meta($post_id, $key, true) !== '') {
            continue;
        }
        update_post_meta($post_id, $key, $v);
    }

    $term_slug = (string) ($row['category'] ?? 'weight-loss');
    wp_set_object_terms($post_id, $term_slug, 'treatment_category');

    return true;
}

/**
 * Create or update a page-template page from a database row.
 */
function wla_upsert_page_from_row(array $row): bool
{
    $slug = sanitize_title((string) ($row['slug'] ?? ''));
    if ($slug === '') {
        return false;
    }

    $existing = get_page_by_path($slug, OBJECT, 'page');
    $args = [
        'post_type'   => 'page',
        'post_name'   => $slug,
        'post_title'  => (string) ($row['title'] ?? $slug),
        'post_status' => ($row['status'] ?? 'published') === 'draft' ? 'draft' : 'publish',
        'post_content'=> '',
    ];
    if ($existing) {
        $args['ID'] = $existing->ID;
        $post_id = wp_update_post($args, true);
    } else {
        $post_id = wp_insert_post($args, true);
    }
    if (is_wp_error($post_id) || !$post_id) {
        return false;
    }

    $template_key = (string) ($row['template'] ?? 'category-hub');
    $templates = wla_page_templates();
    $file = $templates[$template_key]['file'] ?? '';

    $sections = wla_decode($row['content_sections'] ?? []);
    $section_lines = implode("\n", array_map(static function (array $s): string {
        $bullets = implode('; ', array_map('wla_row_cell', (array) ($s['bullets'] ?? [])));
        $layout  = (($s['layout'] ?? 'split-right') === 'split-left') ? 'left' : 'right';
        return implode(' | ', [
            wla_row_cell($s['eyebrow'] ?? ''),
            wla_row_cell($s['heading'] ?? ''),
            wla_row_cell($s['body'] ?? ''),
            $bullets,
            wla_row_cell($s['image'] ?? ''),
            $layout,
        ]);
    }, $sections));

    $highlights = wla_decode($row['highlights'] ?? []);
    $highlight_lines = implode("\n", array_map(static fn($h) => implode(' | ', [
        wla_row_cell($h['stat'] ?? ''),
        wla_row_cell($h['title'] ?? ''),
        wla_row_cell($h['body'] ?? ''),
    ]), $highlights));

    $featured = wla_decode($row['featured_treatment_slugs'] ?? []);
    $faqs = wla_decode($row['faqs'] ?? []);

    $meta = [
        'page_template_key'  => $template_key,
        'hero_eyebrow'       => (string) ($row['hero_eyebrow'] ?? ''),
        'hero_headline'      => (string) ($row['hero_headline'] ?? ''),
        'hero_subheadline'   => (string) ($row['hero_subheadline'] ?? ''),
        'hero_image'         => (string) ($row['hero_image'] ?? ''),
        'hero_cta_text'      => (string) ($row['hero_primary_cta_text'] ?? 'Get started'),
        'hero_treatment'     => (string) ($row['hero_primary_treatment_slug'] ?? ''),
        'treatment_category' => (string) ($row['treatment_category'] ?? 'all'),
        'pinned_treatments'  => implode(', ', array_map('sanitize_title', $featured)),
        'highlights'         => $highlight_lines,
        'sections'           => $section_lines,
        'page_faqs'          => wla_objects_to_lines($faqs, ['q', 'a']),
        'seo_title'          => (string) ($row['seo_title'] ?? ''),
        'seo_description'    => (string) ($row['seo_description'] ?? ''),
        'focus_keyword'      => (string) ($row['focus_keyword'] ?? ''),
    ];
    foreach ($meta as $k => $v) {
        if ($k === 'page_template_key') {
            update_post_meta($post_id, '_wla_page_template_key', $v);
            continue;
        }
        update_post_meta($post_id, '_wla_' . $k, $v);
    }

    if ($file) {
        update_post_meta($post_id, '_wp_page_template', $file);
    }
    return true;
}
