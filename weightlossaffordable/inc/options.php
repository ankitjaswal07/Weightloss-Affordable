<?php
/**
 * Theme options panel (Heally partner settings, banner, contact, homepage copy).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', static function (): void {
    add_menu_page(
        __('WLA Theme Options', 'weight-loss-affordable'),
        __('WLA Options', 'weight-loss-affordable'),
        'manage_options',
        'wla-options',
        'wla_render_options_page',
        'dashicons-admin-generic',
        59
    );
});

add_action('admin_init', static function (): void {
    register_setting('wla_options_group', 'wla_options', [
        'type'              => 'array',
        'sanitize_callback' => 'wla_sanitize_options',
        'default'           => [],
    ]);
});

/**
 * Option field definitions: key => [label, type, default, hint].
 */
function wla_option_fields(): array
{
    return [
        'heally_base_url'       => ['Heally booking base URL', 'url', 'https://md.getheally.com/f/vshop-book_appt', 'Third-party provider booking form that every CTA hands off to.'],
        'heally_visit_type_id'  => ['Heally visit type ID', 'text', '17343', 'The first-visit type sent to Heally.'],
        'phone'                 => ['Support phone', 'text', '(415) 580-3096', 'Shown in the header, footer and booking band.'],
        'banner_messages'       => ['Announcement banner messages', 'textarea', '', 'One message per line. Rotates in the yellow top bar.'],
        'home_hero_words'       => ['Homepage rotating headline words', 'textarea', "Weight Loss\nMuscle growth\nAnti-aging\nHormones\nLab testing\nLongevity", 'One word or phrase per line.'],
        'home_hero_suffix'      => ['Homepage headline suffix', 'text', 'tailored to you', 'Static text after the rotating word.'],
        'home_hero_sub'         => ['Homepage subheadline', 'text', 'Look, feel and perform your best every day.', ''],
        'footer_disclaimer'     => ['Footer disclaimer', 'textarea', 'Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Prescriptions are issued only after an online consultation with an independent licensed provider. WeightLossAffordable is an information and referral service; clinical services are provided by Heally, an independent third-party telehealth provider. If you are experiencing a medical emergency, call 911.', 'Shown above the footer copyright line.'],
        'seo_home_title'        => ['SEO: homepage title', 'text', 'Weight Loss Affordable | GLP-1 Weight Loss, Longevity & Hormone Care Online', 'Keep under 60 characters.'],
        'seo_home_description'  => ['SEO: homepage meta description', 'textarea', 'Physician-led GLP-1 weight loss, healthy aging, peptides, hormones and at-home labs. Free first visit, licensed in all 50 states, shipped in 24–48 hours.', 'Keep between 120 and 160 characters.'],
        'seo_home_title_es'     => ['SEO: homepage title (Spanish)', 'text', 'Weight Loss Affordable | Pérdida de peso, longevidad y hormonas en línea', 'Shown when the ES language switcher is active. Keep under 60 characters.'],
        'seo_home_description_es' => ['SEO: homepage meta description (Spanish)', 'textarea', 'Pérdida de peso con GLP-1, envejecimiento saludable, péptidos, hormonas y análisis en línea supervisados por médicos. Primera visita gratis, en los 50 estados.', 'Keep between 120 and 160 characters.'],
        'home_focus_keyword'    => ['SEO: homepage focus keyword', 'text', 'weight loss treatment online', 'Primary phrase the homepage targets (used by Yoast when active).'],
        'seo_archive_title'     => ['SEO: treatments archive title', 'text', 'All Treatments & Prices: GLP-1, Longevity, Peptides, Labs | Weight Loss Affordable', ''],
        'seo_archive_description' => ['SEO: treatments archive description', 'textarea', 'Compare every physician-led treatment: GLP-1 weight loss, NAD+ and longevity, peptides, hormone therapy and at-home labs. Transparent prices, free first visit.', ''],
        'seo_logo_url'          => ['SEO: organization logo URL', 'url', '', 'Square logo, at least 112px. Leave blank to use the default mark.'],
        'seo_og_image'          => ['SEO: default social share image', 'url', '', 'Recommended 1200×630px. Leave blank to use the default image.'],
        'consult_title'         => ['Intake modal title', 'text', 'See if you are eligible in 60 seconds', ''],
        'handoff_note'          => ['Handoff note', 'text', '$0 due today for your first Heally consultation. Prescriptions are issued only if a licensed Heally clinician determines treatment is medically appropriate.', 'Shown in the intake modal.'],
    ];
}

function wla_sanitize_options($input): array
{
    $clean = [];
    foreach (wla_option_fields() as $key => [$label, $type]) {
        $raw = $input[$key] ?? '';
        $clean[$key] = match ($type) {
            'url'      => esc_url_raw((string) $raw),
            'textarea' => sanitize_textarea_field((string) $raw),
            default    => sanitize_text_field((string) $raw),
        };
    }
    return $clean;
}

function wla_render_options_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $opts = get_option('wla_options', []);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Weight Loss Affordable — Theme Options', 'weight-loss-affordable'); ?></h1>

        <?php if (isset($_GET['wla_imported'])) : ?>
            <div class="notice notice-success is-dismissible"><p>
                <?php echo esc_html(sprintf(__('Demo content imported: %1$d treatments, %2$d pages.', 'weight-loss-affordable'), (int) $_GET['wla_imported'], (int) ($_GET['wla_pages'] ?? 0))); ?>
            </p></div>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields('wla_options_group'); ?>
            <table class="form-table" role="presentation">
                <?php foreach (wla_option_fields() as $key => [$label, $type, $default, $hint]) :
                    $value = $opts[$key] ?? $default;
                    $id = 'wla_opt_' . $key;
                    $name = 'wla_options[' . $key . ']';
                    ?>
                    <tr>
                        <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th>
                        <td>
                            <?php if ($type === 'textarea') : ?>
                                <textarea class="large-text" rows="4" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"><?php echo esc_textarea((string) $value); ?></textarea>
                            <?php else : ?>
                                <input type="<?php echo $type === 'url' ? 'url' : 'text'; ?>" class="regular-text" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) $value); ?>" />
                            <?php endif; ?>
                            <?php if ($hint) : ?><p class="description"><?php echo esc_html($hint); ?></p><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php submit_button(); ?>
        </form>

        <hr />
        <h2><?php esc_html_e('Demo content', 'weight-loss-affordable'); ?></h2>
        <p><?php esc_html_e('Import the 36 treatments and the nine page templates (weight loss, healthy aging, peptides, hormones, lab testing, how it works, pricing, calculators, medical experts). Existing items with the same slug are updated, not duplicated.', 'weight-loss-affordable'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="wla_import_demo" />
            <?php wp_nonce_field('wla_import_demo'); ?>
            <?php submit_button(__('Import / refresh demo content', 'weight-loss-affordable'), 'secondary', 'submit', false); ?>
        </form>
    </div>
    <?php
}
