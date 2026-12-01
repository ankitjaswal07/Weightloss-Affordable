<?php
/**
 * Meta boxes: tabbed Treatment editor and Page Template editor.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Tab layout for the treatment editor: tab => [ field => [label, hint, full?] ].
 */
function wla_treatment_tabs(): array
{
    return [
        'general' => [
            'label'  => '1. General & Template',
            'fields' => [
                'template'      => ['Single Treatment Template', 'Controls the layout used on the single treatment page.', false],
                'brands'        => ['Brand / Molecule Subtitle', 'e.g. Wegovy® · Ozempic® · Rybelsus®', false],
                'tagline'       => ['Hero Tagline', 'Large line under the title.', true],
                'summary'       => ['Card Summary', 'Shown on archive and related cards.', true],
                'popularity'    => ['Popularity (1–100)', 'Controls default sort order.', false],
                'badges'        => ['Badges', 'One badge per line (max 2 shown).', false],
                'image'         => ['Card / Hero Image URL (normal)', 'Used when no featured image is set.', true],
                'hover_image'   => ['Hover Image URL', 'Shown on card and hero hover. Update independently from the normal image.', true],
            ],
        ],
        'pricing' => [
            'label'  => '2. Pricing & Heally URL',
            'fields' => [
                'price'          => ['Monthly Self-Pay Price ($)', '', false],
                'quarterly_price'=> ['3-Month Plan Monthly Rate ($)', 'Leave blank to auto-calculate (~12% off).', false],
                'price_note'     => ['Pricing Note', '', true],
                'heally_url'     => ['Custom Heally Booking URL', 'Leave blank to auto-build the treatment-tagged Heally link.', true],
            ],
        ],
        'clinical' => [
            'label'  => '3. Overview & Key Stat',
            'fields' => [
                'form'              => ['Dosage Format', '', false],
                'cadence'           => ['Dosing Cadence', '', false],
                'fda'               => ['FDA Status Text', '', true],
                'fda_approved'      => ['FDA-approved (on-label)?', 'Untick for compounded / off-label protocols.', false],
                'key_stat_value'    => ['Key Stat Value', 'e.g. 20.9%', false],
                'key_stat_label'    => ['Key Stat Label', 'e.g. average body weight lost', false],
                'key_stat_source'   => ['Key Stat Source', 'e.g. SURMOUNT-1, 72 weeks', true],
                'overview'          => ['Overview Paragraphs', 'One paragraph per line.', true],
                'benefits'          => ['Clinical Benefits', 'One bullet per line.', true],
            ],
        ],
        'protocol' => [
            'label'  => '4. Mechanism & Protocol',
            'fields' => [
                'mechanism' => ['Mechanism Steps', 'One per line: Title | Explanation', true],
                'protocol'  => ['Titration / Protocol Timeline', 'One per line: Phase | Window | Detail', true],
            ],
        ],
        'results' => [
            'label'  => '5. Trial Chart & Compare',
            'fields' => [
                'results'            => ['Chart Bars', 'One per line: Label | Value | Caption (value is a number)', true],
                'results_unit'       => ['Chart Unit Label', 'e.g. % body weight lost', false],
                'results_note'       => ['Chart Footnote', '', false],
                'comparison_caption' => ['Comparison Table Caption', '', true],
                'comparison'         => ['Comparison Table', 'First line = column headers separated by |. Following lines = rows.', true],
            ],
        ],
        'stories' => [
            'label'  => '6. Member Stories & Experiences',
            'fields' => [
                'story_title'   => ['Member Story — Headline', 'Shown as the quote headline on the treatment page.', false],
                'story_quote'   => ['Member Story — Body', 'The story text. One story per treatment.', true],
                'story_name'    => ['Story — Display Name', 'e.g. "Jordan R." Use initials unless written consent covers a full name.', false],
                'story_location'=> ['Story — Location', 'e.g. Austin, TX (optional).', false],
                'story_months'  => ['Story — Months on Plan', 'Number, e.g. 6.', false],
                'story_approved'=> ['Story is real & permissioned', 'Untick to label it publicly as an illustrative example (never present unapproved copy as a genuine testimonial).', false],
                'experiences'   => ['Member Experiences (3)', 'One per line: Display Name | Experience text. Process-focused copy; label stays "illustrative" unless approved.', true],
            ],
        ],
        'safety' => [
            'label'  => '7. Safety, FAQs & SEO',
            'fields' => [
                'safety_common'  => ['Common Side Effects', 'One per line.', true],
                'safety_serious' => ['Serious Risks & Boxed Warnings', 'One per line.', true],
                'safety_note'    => ['Safety Footnote', '', true],
                'faqs'           => ['FAQs', 'One per line: Question | Answer', true],
                'related'        => ['Related Treatment Slugs', 'Comma separated, e.g. tirzepatide, wegovy', true],
                'focus_keyword'  => ['Focus Keyword', 'The primary search phrase this page targets, e.g. "semaglutide online prescription".', false],
                'seo_title'      => ['SEO Title (60 characters or fewer)', 'Shown in search results. Leave blank to use the treatment name plus site name.', false],
                'seo_description'=> ['SEO Meta Description (120–160 characters)', 'Shown in search results. Lead with the focus keyword and a clear benefit.', true],
                'seo_intro'      => ['Keyword Intro Paragraph', 'Opens the overview. Use the focus keyword once, naturally, in the first sentence.', true],
            ],
        ],
    ];
}

/**
 * Field types that live in textareas.
 */
function wla_textarea_fields(): array
{
    return ['tagline', 'summary', 'overview', 'benefits', 'mechanism', 'protocol', 'results', 'comparison',
        'comparison_caption', 'safety_common', 'safety_serious', 'safety_note', 'faqs', 'seo_description',
        'badges', 'comparison', 'story_quote'];
}

add_action('add_meta_boxes', static function (): void {
    add_meta_box('wla_treatment_fields', __('Treatment Fields (Advanced CPT)', 'weight-loss-affordable'), 'wla_render_treatment_box', 'treatment', 'normal', 'high');
    add_meta_box('wla_page_template_fields', __('Page Template Fields', 'weight-loss-affordable'), 'wla_render_page_box', 'page', 'normal', 'high');
});

/**
 * Render the tabbed treatment meta box.
 */
function wla_render_treatment_box(WP_Post $post): void
{
    wp_nonce_field('wla_save_treatment', 'wla_treatment_nonce');
    $tabs = wla_treatment_tabs();
    $schema = wla_treatment_field_schema();

    echo '<div class="wla-tabs" role="tablist">';
    $first = true;
    foreach ($tabs as $key => $tab) {
        printf(
            '<button type="button" role="tab" data-wla-tab="%1$s" class="%2$s">%3$s</button>',
            esc_attr($key),
            $first ? 'is-active' : '',
            esc_html($tab['label'])
        );
        $first = false;
    }
    echo '</div>';

    $first = true;
    foreach ($tabs as $key => $tab) {
        printf('<div class="wla-tab-panel %s" data-wla-panel="%s"><div class="wla-meta-grid">', $first ? 'is-active' : '', esc_attr($key));
        foreach ($tab['fields'] as $field => [$label, $hint, $full]) {
            $type  = $schema[$field] ?? 'text';
            $value = get_post_meta($post->ID, '_wla_' . $field, true);
            $css   = $full ? 'full' : '';
            echo '<div class="' . esc_attr($css) . '">';
            wla_render_input($field, $type, $label, $value, $hint, $post->ID);
            echo '</div>';
        }
        echo '</div></div>';
        $first = false;
    }
}

/**
 * Render one field according to its type.
 */
function wla_render_input(string $field, string $type, string $label, $value, string $hint, int $post_id): void
{
    $id   = 'wla_' . $field;
    $name = 'wla[' . $field . ']';
    echo '<label for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';

    if ($field === 'template') {
        echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
        foreach (wla_treatment_templates() as $k => $l) {
            printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($value ?: 'clinical-flagship', $k, false), esc_html($l));
        }
        echo '</select>';
    } elseif ($type === 'checkbox') {
        // story_approved must default to OFF: never present unapproved copy as genuine.
        $checked = $field === 'story_approved' ? ((string) $value === '1') : ($value === '' ? true : (bool) $value);
        printf('<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s />', esc_attr($id), esc_attr($name), checked($checked, true, false));
    } elseif ($type === 'number') {
        printf('<input type="number" class="small-text" id="%1$s" name="%2$s" value="%3$s" />', esc_attr($id), esc_attr($name), esc_attr((string) $value));
    } elseif ($type === 'url') {
        printf('<input type="url" class="widefat" id="%1$s" name="%2$s" value="%3$s" />', esc_attr($id), esc_attr($name), esc_attr((string) $value));
    } elseif (in_array($field, wla_textarea_fields(), true) || in_array($type, ['lines', 'rows2', 'rows3', 'textarea'], true)) {
        printf('<textarea class="widefat" rows="4" id="%1$s" name="%2$s">%3$s</textarea>', esc_attr($id), esc_attr($name), esc_textarea((string) $value));
    } else {
        printf('<input type="text" class="widefat" id="%1$s" name="%2$s" value="%3$s" />', esc_attr($id), esc_attr($name), esc_attr((string) $value));
    }

    if ($hint !== '') {
        echo '<p class="hint">' . esc_html($hint) . '</p>';
    }
}

/**
 * Save treatment meta with sanitisation per field type.
 */
add_action('save_post_treatment', static function (int $post_id): void {
    if (!isset($_POST['wla_treatment_nonce']) || !wp_verify_nonce($_POST['wla_treatment_nonce'], 'wla_save_treatment')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $input  = isset($_POST['wla']) && is_array($_POST['wla']) ? wp_unslash($_POST['wla']) : [];
    $schema = wla_treatment_field_schema();

    foreach ($schema as $field => $type) {
        $meta_key = '_wla_' . $field;
        if ($type === 'checkbox') {
            update_post_meta($post_id, $meta_key, isset($input[$field]) ? 1 : 0);
            continue;
        }
        $raw = $input[$field] ?? '';
        switch ($type) {
            case 'number':
                $value = (string) max(0, (int) $raw);
                break;
            case 'url':
                $value = esc_url_raw((string) $raw);
                break;
            case 'select':
                $value = array_key_exists((string) $raw, wla_treatment_templates()) ? (string) $raw : 'clinical-flagship';
                break;
            case 'textarea':
            case 'lines':
            case 'rows2':
            case 'rows3':
                $value = sanitize_textarea_field((string) $raw);
                break;
            default:
                $value = sanitize_text_field((string) $raw);
        }
        update_post_meta($post_id, $meta_key, $value);
    }

});

/**
 * Page Template fields (hero, featured treatments, highlights, sections, FAQs).
 */
function wla_render_page_box(WP_Post $post): void
{
    wp_nonce_field('wla_save_page', 'wla_page_nonce');

    $tpl_key = (string) get_post_meta($post->ID, '_wla_page_template_key', true);
    $fields = [
        'page_template_key'     => ['Page Layout Template', '', false, 'select'],
        'hero_eyebrow'          => ['Hero Eyebrow Badge', '', false, 'text'],
        'hero_headline'         => ['Hero Headline', 'Defaults to the page title.', false, 'text'],
        'hero_subheadline'      => ['Hero Subheadline', '', true, 'textarea'],
        'hero_image'            => ['Hero Image URL', 'Or set a featured image.', false, 'url'],
        'hero_cta_text'         => ['Primary CTA Text', '', false, 'text'],
        'hero_cta_link'         => ['Primary CTA Link', 'Optional custom URL. Leave blank to send the button to the provider handoff for the treatment slug.', false, 'url'],
        'hero_cta2_text'        => ['Secondary CTA Text', 'Second hero button. Defaults to “See if you\'re eligible”.', false, 'text'],
        'hero_check1'           => ['Hero checklist item 1', 'Defaults to “First provider visit $0”.', false, 'text'],
        'hero_check2'           => ['Hero checklist item 2', 'Defaults to “All 50 US states”.', false, 'text'],
        'hero_check3'           => ['Hero checklist item 3', 'Defaults to “FSA & HSA eligible”.', false, 'text'],
        'hero_featured_label'   => ['Featured card — small label', 'Defaults to “Featured protocol”.', false, 'text'],
        'hero_featured_cta'     => ['Featured card — button', 'Defaults to “View guide”.', false, 'text'],
        'hero_treatment'        => ['Primary Treatment Slug', 'Used for the hero CTA and featured card.', false, 'text'],
        'treatment_category'    => ['Treatment Category Filter', 'Slug, e.g. weight-loss. Use "all" for every treatment.', false, 'text'],
        'pinned_treatments'     => ['Pinned Treatment Slugs', 'Comma separated. Pinned items appear first.', true, 'text'],
        'highlights'            => ['Highlight Cards', 'One per line: Stat | Title | Body', true, 'rows3'],
        'sections'              => ['Content Sections', 'One per line: Eyebrow | Heading | Body | Bullets (separate with ;) | Image URL | left or right', true, 'rows6'],
        'page_faqs'             => ['Page FAQs', 'One per line: Question | Answer', true, 'rows2'],
        'grid_eyebrow'          => ['Treatment Grid — eyebrow', '', false, 'text'],
        'grid_cta'              => ['Treatment Grid — browse button', '', false, 'text'],
        'faq_heading'           => ['FAQ section heading', '', false, 'text'],
        'featured_heading'      => ['Featured treatments heading', '', false, 'text'],
        'howto_eyebrow'         => ['How It Works — eyebrow', '', false, 'text'],
        'howto_heading'         => ['How It Works — heading', '', false, 'text'],
        'howto_heading2'        => ['How It Works — top treatments heading', '', false, 'text'],
        'howto_cta'             => ['How It Works — all-treatments button', '', false, 'text'],
        'howto_step1_title'     => ['Step 1 — title', '', false, 'text'],
        'howto_step1_body'      => ['Step 1 — description', '', true, 'textarea'],
        'howto_step2_title'     => ['Step 2 — title', '', false, 'text'],
        'howto_step2_body'      => ['Step 2 — description', '', true, 'textarea'],
        'howto_step3_title'     => ['Step 3 — title', '', false, 'text'],
        'howto_step3_body'      => ['Step 3 — description', '', true, 'textarea'],
        'price_title'           => ['Pricing — title', 'Use %d for the treatment count.', false, 'text'],
        'price_note'            => ['Pricing — note', '', true, 'textarea'],
        'price_btn_3m'          => ['Pricing — 3-month toggle', '', false, 'text'],
        'price_btn_monthly'     => ['Pricing — monthly toggle', '', false, 'text'],
        'price_btn_fsa'         => ['Pricing — HSA/FSA button', '', false, 'text'],
        'focus_keyword'         => ['SEO Focus Keyword', 'Primary search phrase for this page.', false, 'text'],
        'seo_title'             => ['SEO Title (60 characters or fewer)', 'Leave blank to use the page title.', false, 'text'],
        'seo_description'       => ['SEO Meta Description (120–160 characters)', 'Lead with the focus keyword and a clear benefit.', true, 'textarea'],
    ];

    echo '<div class="wla-meta-grid">';
    $defaults = function_exists('wla_page_field_defaults') ? wla_page_field_defaults() : [];
    foreach ($fields as $field => [$label, $hint, $full, $type]) {
        $value = get_post_meta($post->ID, '_wla_' . $field, true);
        if ($value === '' && isset($defaults[$field])) {
            $value = $defaults[$field]; /* prefill with the live design default */
        }
        echo '<div class="' . ($full ? 'full' : '') . '">';
        $id = 'wla_page_' . $field;
        $name = 'wlapage[' . $field . ']';
        echo '<label for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
        if ($field === 'page_template_key') {
            echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
            echo '<option value="">— Default (WordPress page) —</option>';
            foreach (wla_page_templates() as $k => $tpl) {
                printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($tpl_key, $k, false), esc_html($tpl['label']));
            }
            echo '</select>';
        } elseif ($type === 'textarea' || str_starts_with($type, 'rows')) {
            printf('<textarea class="widefat" rows="4" id="%1$s" name="%2$s">%3$s</textarea>', esc_attr($id), esc_attr($name), esc_textarea((string) $value));
        } else {
            printf('<input type="text" class="widefat" id="%1$s" name="%2$s" value="%3$s" />', esc_attr($id), esc_attr($name), esc_attr((string) $value));
        }
        if ($hint !== '') {
            echo '<p class="hint">' . esc_html($hint) . '</p>';
        }
        echo '</div>';
    }
    echo '</div>';
}

/**
 * Save page template meta.
 */
add_action('save_post_page', static function (int $post_id): void {
    if (!isset($_POST['wla_page_nonce']) || !wp_verify_nonce($_POST['wla_page_nonce'], 'wla_save_page')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    $input = isset($_POST['wlapage']) && is_array($_POST['wlapage']) ? wp_unslash($_POST['wlapage']) : [];
    $allowed_templates = array_keys(wla_page_templates());

    foreach ($input as $field => $raw) {
        $field = sanitize_key((string) $field);
        if ($field === 'page_template_key') {
            $value = in_array((string) $raw, $allowed_templates, true) ? (string) $raw : '';
            update_post_meta($post_id, '_wla_page_template_key', $value);
            continue;
        }
        if (in_array($field, ['hero_image', 'hero_cta_link'], true)) {
            update_post_meta($post_id, '_wla_' . $field, esc_url_raw((string) $raw));
            continue;
        }
        update_post_meta($post_id, '_wla_' . $field, sanitize_textarea_field((string) $raw));
    }
});

/**
 * Helper: parse the "sections" rows for the page template.
 */
function wla_page_sections(int $post_id): array
{
    $rows = wla_rows((string) get_post_meta($post_id, '_wla_sections', true), ['eyebrow', 'heading', 'body', 'bullets', 'image', 'layout']);
    return array_map(static function (array $r): array {
        $r['bullets'] = array_values(array_filter(array_map('trim', explode(';', $r['bullets'])), 'strlen'));
        $r['layout']  = $r['layout'] === 'left' ? 'left' : 'right';
        return $r;
    }, $rows);
}

/**
 * Helper: parse page highlight cards.
 */
function wla_page_highlights(int $post_id): array
{
    return wla_rows((string) get_post_meta($post_id, '_wla_highlights', true), ['stat', 'title', 'body']);
}

/**
 * Helper: parse page FAQs.
 */
function wla_page_faqs(int $post_id): array
{
    return array_map(static fn($r) => ['q' => $r['q'], 'a' => $r['a']], wla_rows((string) get_post_meta($post_id, '_wla_page_faqs', true), ['q', 'a']));
}

/**
 * Helper: the page's Page Layout Template key, empty if the default page template.
 */
function wla_page_layout_key(int $post_id): string
{
    return (string) get_post_meta($post_id, '_wla_page_template_key', true);
}
