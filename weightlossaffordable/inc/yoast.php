<?php
/**
 * Yoast SEO integration.
 *
 * When Yoast SEO is active it becomes the primary interface for titles, meta
 * descriptions, canonical URLs, focus keywords and sitemaps. This module maps
 * the theme's per-treatment / per-page SEO fields onto Yoast's filters so the
 * two never duplicate each other, and keeps the focus-keyword field in sync.
 *
 * When Yoast is NOT active the theme's own SEO layer (inc/seo.php) runs as the
 * fallback — nothing changes for those installs.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

function wla_yoast_active(): bool
{
    return defined('WPSEO_VERSION') || class_exists('WPSEO_Options');
}

/**
 * Theme SEO fields for the current view, resolved once.
 * Mirrors inc/seo.php so both layers agree on the source of truth.
 */
function wla_seo_fields_for_yoast(): array
{
    $fields = ['title' => '', 'description' => '', 'focus' => '', 'canonical' => ''];

    if (is_singular(['treatment', 'page'])) {
        $id = get_queried_object_id();
        $fields['title']       = (string) get_post_meta($id, '_wla_seo_title', true);
        $fields['description'] = (string) get_post_meta($id, '_wla_seo_description', true);
        $fields['focus']       = (string) get_post_meta($id, '_wla_focus_keyword', true);
        if ($fields['focus'] === '') {
            $yoast_kw = (string) get_post_meta($id, '_yoast_wpseo_focuskw', true);
            $fields['focus'] = $yoast_kw;
        }
        $fields['canonical'] = (string) get_permalink($id);
        if (is_singular('treatment') && $fields['description'] === '') {
            $fields['description'] = wp_trim_words((string) get_post_meta($id, '_wla_summary', true), 30, '…');
        }
        if (is_singular('page') && $fields['description'] === '') {
            $fields['description'] = wp_trim_words((string) get_post_meta($id, '_wla_hero_subheadline', true), 30, '…');
        }
        return $fields;
    }

    if (is_front_page()) {
        $es        = wla_is_spanish();
        $fields['title']       = (string) wla_opt($es ? 'seo_home_title_es' : 'seo_home_title', '');
        $fields['description'] = (string) wla_opt($es ? 'seo_home_description_es' : 'seo_home_description', '');
        $fields['focus']       = (string) wla_opt('home_focus_keyword', '');
        $fields['canonical']   = home_url('/');
        return $fields;
    }

    if (is_post_type_archive('treatment')) {
        $fields['title']       = (string) wla_opt('seo_archive_title', '');
        $fields['description'] = (string) wla_opt('seo_archive_description', '');
        $fields['canonical']   = (string) get_post_type_archive_link('treatment');
        return $fields;
    }

    if (is_tax('treatment_category')) {
        $term = get_queried_object();
        $cats = wla_categories();
        $label = $cats[$term->slug]['label'] ?? $term->name;
        $fields['title']       = $label . ' Treatments Online: Prices & Plans | ' . get_bloginfo('name');
        $blurb = $cats[$term->slug]['blurb'] ?? $term->description;
        $fields['description'] = wp_trim_words($blurb . ' Transparent monthly prices, free physician consultation and free shipping.', 30, '…');
        $link = get_term_link($term);
        $fields['canonical'] = is_wp_error($link) ? '' : (string) $link;
        return $fields;
    }

    return $fields;
}

if (!wla_yoast_active()) {
    /**
     * Yoast not installed: show a one-line recommendation in wp-admin so the
     * content team knows titles/meta live in Yoast once it is activated.
     */
    add_action('admin_notices', static function (): void {
        if (!current_user_can('manage_options') || get_option('wla_yoast_notice_dismissed')) {
            return;
        }
        echo '<div class="notice notice-info"><p><strong>Weight Loss Affordable:</strong> ';
        echo esc_html__('Yoast SEO is recommended as the primary SEO interface (titles, meta descriptions, canonicals, sitemaps). The theme ships a built-in fallback until it is installed.', 'weight-loss-affordable');
        echo ' <a href="' . esc_url(admin_url('plugins.php?action=activate&plugin=wordpress-seo/wp-seo.php&_wpnonce=' . wp_create_nonce('activate-plugin_wordpress-seo/wp-seo.php'))) . '">' . esc_html__('Activate Yoast SEO', 'weight-loss-affordable') . '</a>';
        echo '</p></div>';
    });
    return;
}

/* ---------- Yoast is active from here on ---------- */

/** Document title: theme field wins when set, otherwise Yoast handles it. */
add_filter('wpseo_title', static function (string $title): string {
    $fields = wla_seo_fields_for_yoast();
    if ($fields['title'] !== '') {
        return $fields['title'];
    }
    return $title;
}, 15);

/** Meta description. */
add_filter('wpseo_metadesc', static function (string $desc): string {
    $fields = wla_seo_fields_for_yoast();
    if ($fields['description'] !== '') {
        return $fields['description'];
    }
    return $desc;
}, 15);

/** Canonical URL. */
add_filter('wpseo_canonical', static function (string $canonical): string {
    $fields = wla_seo_fields_for_yoast();
    if ($fields['canonical'] !== '') {
        // Language-aware canonical for the built-in switcher.
        if (wla_language_provider() === 'theme' && wla_is_spanish()) {
            return add_query_arg('wla_lang', 'es', $fields['canonical']);
        }
        return $fields['canonical'];
    }
    return $canonical;
}, 15);

/** Open Graph image fallback. */
add_filter('wpseo_og_image', static function (string $image): string {
    if ($image !== '') {
        return $image;
    }
    if (is_singular() && has_post_thumbnail()) {
        return (string) get_the_post_thumbnail_url(get_queried_object_id(), 'large');
    }
    if (is_singular('treatment')) {
        return wla_treatment_image(get_queried_object_id());
    }
    return (string) wla_opt('seo_og_image', wla_asset('images/hero-collage.jpg'));
});

/** Open Graph locale for the active language. */
add_filter('wpseo_og_locale', static function (string $locale): string {
    return wla_og_locale();
});

/** hreflang alternates through Yoast's sitemap/SEO link output. */
add_filter('wpseo_hreflang_links', static function (array $links): array {
    if (wla_language_provider() !== 'theme') {
        return $links;
    }
    $base = wla_clean_current_url();
    $links[] = ['hreflang' => 'en', 'href' => $base];
    $links[] = ['hreflang' => 'es', 'href' => add_query_arg('wla_lang', 'es', $base)];
    $links[] = ['hreflang' => 'x-default', 'href' => $base];
    return $links;
});

/**
 * Keep the theme focus-keyword field and Yoast's focus keyword in sync so the
 * content team can edit either place and both stay correct.
 */
add_action('save_post', static function (int $post_id): void {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    // Yoast -> theme (Yoast is the primary UI when active).
    $yoast_kw = isset($_POST['yoast_wpseo_focuskw_text'])
        ? sanitize_text_field(wp_unslash((string) $_POST['yoast_wpseo_focuskw_text']))
        : (string) get_post_meta($post_id, '_yoast_wpseo_focuskw', true);
    if ($yoast_kw !== '') {
        $current = (string) get_post_meta($post_id, '_wla_focus_keyword', true);
        if ($current === '' || $current !== $yoast_kw) {
            // Only overwrite a theme value that was empty or previously mirrored.
            if ($current === '' || $current === (string) get_post_meta($post_id, '_wla_focus_keyword_prev', true)) {
                update_post_meta($post_id, '_wla_focus_keyword', $yoast_kw);
                update_post_meta($post_id, '_wla_focus_keyword_prev', $yoast_kw);
            }
        }
    }
    // Theme -> Yoast when the theme field was edited directly.
    $theme_kw = isset($_POST['wla']) && is_array($_POST['wla'])
        ? sanitize_text_field(wp_unslash((string) ($_POST['wla']['focus_keyword'] ?? '')))
        : '';
    if ($theme_kw !== '' && $theme_kw !== $yoast_kw) {
        update_post_meta($post_id, '_yoast_wpseo_focuskw', $theme_kw);
        update_post_meta($post_id, '_wla_focus_keyword_prev', $theme_kw);
    }
}, 20);

/**
 * Prefer Yoast's sitemap; only advertise the core sitemap when Yoast is off.
 * (The robots_txt filter in inc/seo.php is guarded by this helper as well.)
 */
add_filter('wpseo_sitemap_index_name', static function (string $name): string {
    return $name !== '' ? $name : __('Treatment sitemap', 'weight-loss-affordable');
});
