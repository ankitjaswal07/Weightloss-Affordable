<?php
/**
 * Dedicated Home page + section-by-section homepage content editor.
 *
 * - Creates a "Home" page using the WLA - Home template and points
 *   Settings > Reading at it on activation.
 * - Registers the page template so it appears under Page Attributes.
 * - Adds a "Homepage Sections" editor so every homepage section's headings,
 *   paragraphs, buttons, links, images, hover images, backgrounds and badges
 *   can be updated from wp-admin without touching code.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Homepage sections and the fields each one exposes.
 * field key => [label, type] where type is text|textarea|url|background.
 */
function wla_home_sections_schema(): array
{
    $text   = 'text';
    $area   = 'textarea';
    $url    = 'url';
    $bg     = 'background';

    return [
        'hero' => [
            'label'  => '1. Hero (rotating headline & bento cards)',
            'fields' => [
                'sub'            => ['Subheadline', $area],
                'cta_primary'    => ['Primary button text', $text],
                'cta_secondary'  => ['Secondary button text', $text],
                'image'          => ['Featured card image (normal)', $url],
                'hover_image'    => ['Featured card image (hover)', $url],
                'background'     => ['Background', $bg],
            ],
        ],
        'weight_loss' => [
            'label'  => '2. Medical Weight Loss feature',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'cta_primary'    => ['Primary button text', $text],
                'cta_secondary'  => ['Secondary button text', $text],
                'image'          => ['Feature image (normal)', $url],
                'hover_image'    => ['Feature image (hover)', $url],
                'badge'          => ['Image chip / badge', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'catalog' => [
            'label'  => '3. Treatment catalog',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'sub'            => ['Paragraph', $area],
                'cta_primary'    => ['Button text', $text],
                'cta_link'       => ['Button link', $url],
                'background'     => ['Background', $bg],
            ],
        ],
        'longevity' => [
            'label'  => '4. Longevity / NAD+ feature',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'sub'            => ['Paragraph', $area],
                'cta_primary'    => ['Button text', $text],
                'image'          => ['Image (normal)', $url],
                'hover_image'    => ['Image (hover)', $url],
                'badge'          => ['Chip / badge', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'experts' => [
            'label'  => '5. USP & Medical Experts',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'team_heading'   => ['Medical experts heading', $text],
                'cta_primary'    => ['Button text', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'calculators' => [
            'label'  => '6. Health Calculators',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'sub'            => ['Paragraph', $area],
                'cta_primary'    => ['Button text', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'reviews' => [
            'label'  => '7. Standards & Member Stories',
            'fields' => [
                'eyebrow'        => ['Eyebrow badge', $text],
                'heading'        => ['Heading', $text],
                'stories_heading'=> ['Member stories heading', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'faq' => [
            'label'  => '8. FAQ & Guides',
            'fields' => [
                'heading'        => ['Heading', $text],
                'sub'            => ['Paragraph', $area],
                'cta_primary'    => ['Button text', $text],
                'background'     => ['Background', $bg],
            ],
        ],
        'booking' => [
            'label'  => '9. Booking band (final call to action)',
            'fields' => [
                'heading'        => ['Heading', $text],
                'sub'            => ['Paragraph', $area],
                'cta_primary'    => ['Button text', $text],
                'background'     => ['Background', $bg],
            ],
        ],
    ];
}

/**
 * Resolve the Home page ID (front page, /home slug, or the queried page).
 */
function wla_home_id(): int
{
    $front = (int) get_option('page_on_front');
    if ($front && get_post_status($front) === 'publish') {
        return $front;
    }
    $home = get_page_by_path('home');
    if ($home) {
        return (int) $home->ID;
    }
    return (int) get_queried_object_id();
}

/**
 * Are we rendering the homepage? Section overrides only apply there — shared
 * sections reused on other pages keep their default content.
 */
function wla_on_home(): bool
{
    if (function_exists('is_front_page') && is_front_page()) {
        return true;
    }
    return function_exists('is_page') && is_page() && get_queried_object_id() === wla_home_id();
}

/**
 * Read one homepage section field with a fallback default.
 * Returns the default on every non-homepage view.
 */
function wla_hf(string $section, string $field, string $default = ''): string
{
    if (!wla_on_home()) {
        return $default;
    }
    $id = wla_home_id();
    if (!$id) {
        return $default;
    }
    $value = (string) get_post_meta($id, '_wla_home_' . $section . '_' . $field, true);
    return $value === '' ? $default : $value;
}

/**
 * Section background override → a modifier class (empty = theme default).
 */
function wla_home_bg_class(string $section): string
{
    $map = [
        ''          => '',
        'default'   => '',
        'white'     => 'section--white',
        'paper'     => 'section--paper-2',
        'paper-3'   => 'section--paper-3',
        'mint'      => 'section--mint',
        'mint-flat' => 'section--mint-flat',
        'dark'      => 'section--dark',
    ];
    $value = wla_hf($section, 'background', 'default');
    return $map[$value] ?? '';
}

/**
 * Inline background style for sections that are not <section class="section">.
 */
function wla_home_bg_style(string $section): string
{
    $value = wla_hf($section, 'background', 'default');
    $map   = [
        'white'     => 'background:#fff',
        'paper'     => 'background:var(--paper-2)',
        'paper-3'   => 'background:var(--paper-3)',
        'mint'      => 'background:linear-gradient(180deg,var(--paper-3),var(--mint) 50%,var(--paper-3))',
        'mint-flat' => 'background:var(--mint)',
        'dark'      => 'background:var(--ink);color:var(--paper)',
    ];
    return $map[$value] ?? '';
}

/**
 * Create the Home page (once) and make it the static homepage.
 * Runs on theme activation, after demo content import.
 */
function wla_ensure_home_page(): int
{
    $existing = get_page_by_path('home');
    if ($existing) {
        $page_id = (int) $existing->ID;
    } else {
        $page_id = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Home',
            'post_name'    => 'home',
            'post_content' => '',
        ]);
        if (is_wp_error($page_id) || !$page_id) {
            return 0;
        }
        $page_id = (int) $page_id;
    }

    update_post_meta($page_id, '_wp_page_template', 'page-tpl-home.php');
    update_post_meta($page_id, '_wla_page_template_key', 'home');

    // Point Settings > Reading at this page unless the admin chose differently
    // and the front page is already a page.
    if (get_option('show_on_front') !== 'page' || (int) get_option('page_on_front') !== $page_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_id);
    }

    return $page_id;
}

add_action('after_switch_theme', static function (): void {
    wla_ensure_home_page();
}, 30);

/**
 * Homepage Sections meta box (section-by-section editor).
 */
add_action('add_meta_boxes', static function (): void {
    add_meta_box(
        'wla_home_sections',
        __('Homepage Sections (dynamic content)', 'weight-loss-affordable'),
        'wla_render_home_sections_box',
        'page',
        'normal',
        'high'
    );
});

function wla_render_home_sections_box(WP_Post $post): void
{
    // Only relevant for the Home page / Home template.
    $tpl = get_page_template_slug($post->ID);
    $key = (string) get_post_meta($post->ID, '_wla_page_template_key', true);
    if ($key !== 'home' && $tpl !== 'page-tpl-home.php' && (int) get_option('page_on_front') !== $post->ID) {
        echo '<p class="description">' . esc_html__('This editor applies to the Home page (WLA - Home template). Select that template under Page Attributes to enable it.', 'weight-loss-affordable') . '</p>';
        return;
    }

    wp_nonce_field('wla_save_home_sections', 'wla_home_nonce');
    $schema = wla_home_sections_schema();
    $first  = true;
    ?>
    <p class="description"><?php esc_html_e('Edit every homepage section below. Leave a field blank to keep the default design content. Normal and hover images update independently.', 'weight-loss-affordable'); ?></p>
    <div class="wla-tabs" role="tablist">
        <?php foreach ($schema as $key => $section) : ?>
            <button type="button" role="tab" data-wla-tab="home-<?php echo esc_attr($key); ?>" class="<?php echo $first ? 'is-active' : ''; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>">
                <?php echo esc_html($section['label']); ?>
            </button>
            <?php $first = false; ?>
        <?php endforeach; ?>
    </div>
    <?php
    $first = true;
    foreach ($schema as $key => $section) :
        ?>
        <div class="wla-tab-panel <?php echo $first ? 'is-active' : ''; ?>" data-wla-panel="home-<?php echo esc_attr($key); ?>">
            <div class="wla-meta-grid">
                <?php foreach ($section['fields'] as $field => [$label, $type]) :
                    $meta  = '_wla_home_' . $key . '_' . $field;
                    $value = (string) get_post_meta($post->ID, $meta, true);
                    $id    = 'wla_home_' . $key . '_' . $field;
                    $name  = 'wlasec[' . $key . '][' . $field . ']';
                    ?>
                    <div class="<?php echo in_array($type, ['textarea', 'background'], true) ? 'full' : ''; ?>">
                        <label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label>
                        <?php if ($type === 'textarea') : ?>
                            <textarea class="widefat" rows="3" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"><?php echo esc_textarea($value); ?></textarea>
                        <?php elseif ($type === 'background') : ?>
                            <select id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>">
                                <?php foreach ([
                                    'default'   => __('Default (theme design)', 'weight-loss-affordable'),
                                    'white'     => __('White', 'weight-loss-affordable'),
                                    'paper'     => __('Light grey', 'weight-loss-affordable'),
                                    'paper-3'   => __('Soft grey', 'weight-loss-affordable'),
                                    'mint'      => __('Mint gradient', 'weight-loss-affordable'),
                                    'mint-flat' => __('Mint flat', 'weight-loss-affordable'),
                                    'dark'      => __('Dark', 'weight-loss-affordable'),
                                ] as $opt => $opt_label) : ?>
                                    <option value="<?php echo esc_attr($opt); ?>" <?php selected($value ?: 'default', $opt); ?>><?php echo esc_html($opt_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else : ?>
                            <input type="<?php echo $type === 'url' ? 'url' : 'text'; ?>" class="widefat" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>" />
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        $first = false;
    endforeach;
}

/** Save homepage section fields. */
add_action('save_post_page', static function (int $post_id): void {
    if (!isset($_POST['wla_home_nonce']) || !wp_verify_nonce($_POST['wla_home_nonce'], 'wla_save_home_sections')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    $input = isset($_POST['wlasec']) && is_array($_POST['wlasec']) ? wp_unslash($_POST['wlasec']) : [];
    foreach ($input as $section => $fields) {
        if (!is_array($fields)) {
            continue;
        }
        $section = sanitize_key((string) $section);
        foreach ($fields as $field => $value) {
            $field = sanitize_key((string) $field);
            $meta  = '_wla_home_' . $section . '_' . $field;
            $clean = in_array($field, ['image', 'hover_image', 'cta_link'], true)
                ? esc_url_raw((string) $value)
                : sanitize_textarea_field((string) $value);
            update_post_meta($post_id, $meta, $clean);
        }
    }
});
