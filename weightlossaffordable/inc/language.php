<?php
/**
 * English ↔ Spanish language switching.
 *
 * Uses a third-party translation plugin when one is active (Weglot, WPML,
 * Polylang or TranslatePress) and renders its native switcher. When no plugin
 * is active, a lightweight built-in switcher translates every theme UI string
 * through a JSON dictionary (languages/es.json), sets <html lang>, emits
 * hreflang alternates and localises SEO metadata.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Supported locales: language code => [locale, native label]. */
function wla_languages(): array
{
    return [
        'en' => ['locale' => 'en_US', 'label' => 'English', 'short' => 'EN'],
        'es' => ['locale' => 'es_ES', 'label' => 'Español', 'short' => 'ES'],
    ];
}

/** Which third-party switcher, if any, is in charge. */
function wla_language_provider(): string
{
    if (defined('WEGLOT_VERSION') || function_exists('weglot_get_languages')) {
        return 'weglot';
    }
    if (defined('ICL_SITEPRESS_VERSION') || function_exists('icl_get_languages')) {
        return 'wpml';
    }
    if (function_exists('pll_the_languages') || function_exists('pll_current_language')) {
        return 'polylang';
    }
    if (function_exists('trp_get_languages') || class_exists('TRP_Translate_Press')) {
        return 'translatepress';
    }
    return 'theme';
}

/**
 * Current language code for the built-in switcher ('en' when a plugin owns it).
 */
function wla_current_lang(): string
{
    $provider = wla_language_provider();
    if ($provider === 'polylang' && function_exists('pll_current_language')) {
        $code = (string) pll_current_language('slug');
        return in_array($code, ['en', 'es'], true) ? $code : 'en';
    }
    if ($provider === 'wpml' && function_exists('icl_get_current_language')) {
        $code = substr((string) icl_get_current_language(), 0, 2);
        return $code === 'es' ? 'es' : 'en';
    }
    if ($provider === 'theme') {
        $code = is_string($_COOKIE['wla_lang'] ?? null) ? (string) $_COOKIE['wla_lang'] : '';
        if (!isset(wla_languages()[$code])) {
            $code = 'en';
        }
        return $code;
    }
    return 'en';
}

/** Spanish is active for this request? */
function wla_is_spanish(): bool
{
    return wla_current_lang() === 'es';
}

/**
 * Switch the built-in language: set cookie + transient, redirect back cleanly.
 */
add_action('init', static function (): void {
    if (wla_language_provider() !== 'theme') {
        return;
    }
    $requested = isset($_GET['wla_lang']) ? sanitize_key(wp_unslash((string) $_GET['wla_lang'])) : '';
    if ($requested === '' || !isset(wla_languages()[$requested])) {
        return;
    }
    setcookie('wla_lang', $requested, [
        'expires'  => time() + YEAR_IN_SECONDS,
        'path'     => '/',
        'secure'   => is_ssl(),
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['wla_lang'] = $requested;

    $clean = remove_query_arg('wla_lang', wp_unslash((string) ($_SERVER['REQUEST_URI'] ?? '/')));
    wp_safe_redirect(home_url($clean));
    exit;
}, 1);

/**
 * Locale for core strings/dates when Spanish is active.
 */
add_filter('locale', static function (string $locale): string {
    if (wla_language_provider() === 'theme' && wla_is_spanish()) {
        return 'es_ES';
    }
    return $locale;
});

/**
 * Translate theme UI strings from languages/es.json (msgid => es string).
 */
add_filter('gettext', static function (string $translation, string $domain, string $message): string {
    if ($domain !== 'weight-loss-affordable' || !wla_is_spanish() || wla_language_provider() !== 'theme') {
        return $translation;
    }
    $dict = wla_spanish_dictionary();
    return $dict[$message] ?? $translation;
}, 10, 3);

/** Cached Spanish dictionary. */
function wla_spanish_dictionary(): array
{
    static $dict = null;
    if ($dict === null) {
        $path = WLA_DIR . '/languages/es.json';
        $data = is_readable($path) ? json_decode((string) file_get_contents($path), true) : [];
        $dict = is_array($data) ? $data : [];
    }
    return $dict;
}

/**
 * <html lang="…"> reflects the active language.
 */
add_filter('language_attributes', static function (string $output): string {
    if (wla_language_provider() === 'theme' && wla_is_spanish()) {
        $output = preg_replace('/lang="[^"]*"/', 'lang="es"', $output) ?? $output;
        if (strpos($output, 'dir=') === false) {
            $output .= ' dir="ltr"';
        }
    }
    return $output;
});

/**
 * hreflang alternates (self-referencing + the other language) for indexability.
 */
add_action('wp_head', static function (): void {
    if (wla_language_provider() !== 'theme') {
        return;
    }
    $base = wla_clean_current_url();
    printf('<link rel="alternate" hreflang="en" href="%s" />' . "\n", esc_url($base));
    printf('<link rel="alternate" hreflang="es" href="%s" />' . "\n", esc_url(add_query_arg('wla_lang', 'es', $base)));
    printf('<link rel="alternate" hreflang="x-default" href="%s" />' . "\n", esc_url($base));
}, 1);

/** Current permalink without language query args. */
function wla_clean_current_url(): string
{
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $uri = remove_query_arg(['wla_lang', 'lang', 'wpml_lang'], $uri);
    return home_url($uri);
}

/**
 * Render the switcher. Third-party plugins render their own UI; otherwise the
 * built-in EN/ES pill group is printed.
 */
function wla_language_switcher(string $context = 'banner'): void
{
    $provider = wla_language_provider();

    if ($provider === 'weglot') {
        // Weglot injects its own floating/injected switcher; reserve the slot.
        echo '<div class="wla-lang-plugin wla-lang-plugin--weglot" aria-hidden="false"></div>';
        return;
    }
    if ($provider === 'polylang' && function_exists('pll_the_languages')) {
        echo '<div class="wla-lang-plugin wla-lang-plugin--polylang">';
        pll_the_languages(['show_names' => 0, 'show_flags' => 1, 'hide_if_no_translation' => 0]);
        echo '</div>';
        return;
    }
    if ($provider === 'wpml' && function_exists('icl_get_languages')) {
        $langs = (array) icl_get_languages('skip_missing=0&hide_if_no_translation=0');
        if ($langs) {
            echo '<div class="wla-lang wla-lang--' . esc_attr($context) . '" role="group" aria-label="' . esc_attr__('Language', 'weight-loss-affordable') . '">';
            foreach ($langs as $lang) {
                $code   = substr((string) ($lang['language_code'] ?? 'en'), 0, 2);
                $active = !empty($lang['active']);
                printf(
                    '<a class="wla-lang__opt%s" href="%s" hreflang="%s" lang="%s"%s>%s</a>',
                    $active ? ' is-on' : '',
                    esc_url((string) ($lang['url'] ?? home_url('/'))),
                    esc_attr($code),
                    esc_attr($code),
                    $active ? ' aria-current="true"' : '',
                    esc_html(strtoupper($code))
                );
            }
            echo '</div>';
            return;
        }
    }
    if ($provider === 'translatepress' && function_exists('trp_get_languages')) {
        $langs = (array) trp_get_languages(['render' => 'array']);
        if ($langs) {
            echo '<div class="wla-lang wla-lang--' . esc_attr($context) . '" role="group" aria-label="' . esc_attr__('Language', 'weight-loss-affordable') . '">';
            foreach ($langs as $lang) {
                $code   = substr((string) ($lang['code'] ?? 'en'), 0, 2);
                $active = !empty($lang['current']);
                printf(
                    '<a class="wla-lang__opt%s" href="%s" hreflang="%s" lang="%s"%s>%s</a>',
                    $active ? ' is-on' : '',
                    esc_url((string) ($lang['url'] ?? home_url('/'))),
                    esc_attr($code),
                    esc_attr($code),
                    $active ? ' aria-current="true"' : '',
                    esc_html(strtoupper($code))
                );
            }
            echo '</div>';
            return;
        }
    }

    // Built-in switcher.
    $current = wla_current_lang();
    $base    = wla_clean_current_url();
    echo '<div class="wla-lang wla-lang--' . esc_attr($context) . '" role="group" aria-label="' . esc_attr__('Language / Idioma', 'weight-loss-affordable') . '">';
    foreach (wla_languages() as $code => $info) {
        $href = $code === 'en' ? $base : add_query_arg('wla_lang', $code, $base);
        $on   = $code === $current;
        printf(
            '<a class="wla-lang__opt%s" href="%s" hreflang="%s" lang="%s"%s>%s</a>',
            $on ? ' is-on' : '',
            esc_url($href),
            esc_attr($code),
            esc_attr($code),
            $on ? ' aria-current="true"' : '',
            esc_html($info['short'])
        );
    }
    echo '</div>';
}

/**
 * Language-specific SEO metadata: Spanish homepage title/description when the
 * built-in switcher is active (Yoast reads the same values via inc/yoast.php).
 */
add_filter('pre_get_document_title', static function (string $title): string {
    if (wla_language_provider() !== 'theme' || !wla_is_spanish()) {
        return $title;
    }
    if (is_front_page()) {
        $es = (string) wla_opt('seo_home_title_es', '');
        if ($es !== '') {
            return $es;
        }
    }
    return $title;
}, 20);

/** Spanish meta description for the homepage (and fallback for other views). */
function wla_seo_description_es(string $default): string
{
    if (wla_language_provider() !== 'theme' || !wla_is_spanish()) {
        return $default;
    }
    if (is_front_page()) {
        $es = (string) wla_opt('seo_home_description_es', '');
        if ($es !== '') {
            return $es;
        }
    }
    // Translate known theme strings through the dictionary when possible.
    $dict = wla_spanish_dictionary();
    return $dict[$default] ?? $default;
}

/**
 * Open Graph locale for the active language.
 */
function wla_og_locale(): string
{
    return wla_is_spanish() ? 'es_ES' : 'en_US';
}
