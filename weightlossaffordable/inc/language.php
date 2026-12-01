<?php
/**
 * Language: EN / ES.
 *
 * Built-in switcher renders in the header (unless a third-party plugin
 * registers its own). Language resolution order:
 *
 *   1. Third-party translators (WPML → Polylang → TranslatePress)
 *   2. `?lang=` URL parameter (shareable links; writes the cookie)
 *   3. `wla_lang` cookie
 *   4. Site default (en)
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Available languages (code => native label).
 *
 * @return array<string,string>
 */
function wla_languages(): array {
    return apply_filters('wla_languages', ['en' => 'EN', 'es' => 'ES']);
}

/**
 * Resolve the active language.
 *
 * Third-party plugins win when they report a language; then `?lang=`,
 * then the cookie; finally English.
 *
 * @return string Two-letter code.
 */
function wla_current_lang(): string {
    /* WPML */
    if (defined('ICL_LANGUAGE_CODE')) {
        $code = substr((string) ICL_LANGUAGE_CODE, 0, 2);
        if (isset(wla_languages()[$code])) {
            return $code;
        }
    }

    /* Polylang */
    if (function_exists('pll_current_language')) {
        $code = (string) pll_current_language();
        if ($code !== '' && isset(wla_languages()[$code])) {
            return $code;
        }
    }

    /* TranslatePress */
    if (function_exists('trp_get_current_language')) {
        $trp  = trp_get_current_language();
        $code = is_array($trp) ? (string) ($trp['language'] ?? '') : (string) $trp;
        if ($code !== '' && isset(wla_languages()[$code])) {
            return $code;
        }
    }

    /* URL parameter: ?lang=es (shareable; persists to the cookie). */
    if (isset($_GET['lang'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $code = strtolower(sanitize_key(wp_unslash($_GET['lang']))); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset(wla_languages()[$code])) {
            if (!headers_sent()) {
                setcookie('wla_lang', $code, time() + MONTH_IN_SECONDS, '/');
            }
            return $code;
        }
    }

    /* Cookie */
    if (isset($_COOKIE['wla_lang'])) {
        $code = strtolower(sanitize_key(wp_unslash($_COOKIE['wla_lang'])));
        if (isset(wla_languages()[$code])) {
            return $code;
        }
    }

    return 'en';
}

/**
 * Convenience getter used by templates.
 *
 * @return string
 */
function wla_lang(): string {
    return wla_current_lang();
}

/**
 * Whether the Spanish locale is active.
 *
 * @return bool
 */
function wla_is_spanish(): bool {
    return 'es' === wla_current_lang();
}

/**
 * Translate a string through the built-in dictionary.
 *
 * Accepts the WP gettext callback signature —
 * `($translation, $text, $domain)` — because it is hooked to
 * `gettext`, `gettext_with_context`, `ngettext`, and
 * `ngettext_with_context`. The previous implementation swapped the
 * arguments ($domain in $text's position), so the Spanish dictionary
 * never fired.
 *
 * @param string $translation    Translated text (or original).
 * @param string $text           Original English text.
 * @param string $domain         Text domain.
 * @param string $context        Optional context (gettext_with_context).
 * @return string
 */
function wla_translate($translation, $text, $domain = 'weight-loss-affordable', $context = '') {
    if ('weight-loss-affordable' !== $domain || 'es' !== wla_current_lang() || !is_string($text) || '' === $text) {
        return $translation;
    }

    $dict = wla_get_translation_dict();
    if (!$dict) {
        return $translation;
    }

    /* Context-aware lookup first, then plain. */
    if (is_string($context) && '' !== $context) {
        $key = $context . "\x04" . $text;
        if (isset($dict[$key])) {
            return $dict[$key];
        }
    }

    return $dict[$text] ?? $translation;
}

/**
 * Load languages/es.json once per request.
 *
 * @return array<string,string>
 */
function wla_get_translation_dict(): array {
    static $dict = null;
    if (null !== $dict) {
        return $dict;
    }

    $dict  = [];
    $file = get_template_directory() . '/languages/es.json';
    if (file_exists($file)) {
        $json = json_decode((string) file_get_contents($file), true);
        if (is_array($json)) {
            $dict = $json;
        }
    }

    $dict = apply_filters('wla_translation_dict', $dict);
    return $dict;
}

/*
 * Hook with the correct argument order for every gettext variant.
 * WordPress passes ($translation, $text, $domain[, $context]).
 */
add_filter('gettext', 'wla_translate', 10, 3);
add_filter('gettext_with_context', 'wla_translate', 10, 4);
add_filter('ngettext', 'wla_translate', 10, 3);
add_filter('ngettext_with_context', 'wla_translate', 10, 4);

/**
 * Header language switcher.
 *
 * Always renders (EN | ES) unless filtered off. Works standalone via
 * `?lang=` and cooperates with WPML / Polylang / TranslatePress, which
 * take over language detection when active.
 *
 * @return void
 */
function wla_language_switcher(): void {
    if (!apply_filters('wla_show_language_switcher', true)) {
        return;
    }

    $current = wla_current_lang();
    $langs   = wla_languages();
    if (count($langs) < 2) {
        return;
    }

    /* Link each language to itself with ?lang= so it is shareable;
       third-party plugins rewrite these URLs when they are active. */
    echo '<div class="wla-lang" role="group" aria-label="' . esc_attr__('Language', 'weight-loss-affordable') . '">';
    foreach ($langs as $code => $label) {
        $href  = esc_url(add_query_arg('lang', $code, remove_query_arg(['lang', 'paged'])));
        $is_on = $code === $current;
        echo '<a class="wla-lang__item' . ($is_on ? ' is-on' : '') . '" href="' . $href . '" hreflang="' . esc_attr($code) . '"' . ($is_on ? ' aria-current="true"' : '') . '>' . esc_html($label) . '</a>';
    }
    echo '</div>';
}
