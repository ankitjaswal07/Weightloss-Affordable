<?php
/**
 * Theme setup: supports, menus, assets and localised runtime config.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('weight-loss-affordable', WLA_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', ['height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus([
        'primary' => __('Primary Navigation', 'weight-loss-affordable'),
        'footer'  => __('Footer Navigation', 'weight-loss-affordable'),
    ]);

    add_image_size('wla-card', 720, 480, true);
    add_image_size('wla-hero', 1280, 900, false);
});

/**
 * Content width for embeds and images.
 */
add_action('after_setup_theme', static function (): void {
    $GLOBALS['content_width'] = 1280;
}, 0);

/**
 * Enqueue theme styles and scripts.
 */
add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style('wla-fonts', 'https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900,401,501,701&display=swap', [], null);
    wp_enqueue_style('wla-theme', WLA_URI . '/assets/css/theme.css', ['wla-fonts'], WLA_VERSION);
    wp_enqueue_script('wla-theme', WLA_URI . '/assets/js/theme.js', [], WLA_VERSION, true);

    wp_localize_script('wla-theme', 'WLA', [
        'ajaxUrl'   => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('wla_public'),
        'restBase'  => esc_url_raw(rest_url('wla/v1')),
        'states'    => [
            'AL','AK','AZ','AR','CA','CO','CT','DE','FL','GA','HI','ID','IL','IN','IA','KS','KY','LA','ME','MD',
            'MA','MI','MN','MS','MO','MT','NE','NV','NH','NJ','NM','NY','NC','ND','OH','OK','OR','PA','RI','SC',
            'SD','TN','TX','UT','VT','VA','WA','WV','WI','WY',
        ],
        'strings'   => [
            'required'      => __('Please add your name and email so a provider can reach you.', 'weight-loss-affordable'),
            'badEmail'      => __('Please enter a valid email address.', 'weight-loss-affordable'),
            'error'         => __('We could not save your request. You can still continue directly to the provider.', 'weight-loss-affordable'),
            'consent'       => __('Please tick the consent box so we know how to use your information.', 'weight-loss-affordable'),
            'reviewConsent' => __('Please confirm you have permission to share this story.', 'weight-loss-affordable'),
            'reviewSent'    => __('Thank you — your story has been submitted for review.', 'weight-loss-affordable'),
            'continueLabel' => __('Save & continue', 'weight-loss-affordable'),
            'saving'        => __('Saving your profile…', 'weight-loss-affordable'),
            'saved'         => __('Saved', 'weight-loss-affordable'),
            'savedShort'    => __('Saved to shortlist', 'weight-loss-affordable'),
        ],
    ]);
});

/**
 * Admin styles for the meta boxes.
 */
add_action('admin_head', static function (): void {
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->id, ['treatment', 'page', 'toplevel_page_wla-options'], true)) {
        return;
    }
    echo '<style>
        .wla-meta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 22px}
        .wla-meta-grid .full{grid-column:1/-1}
        .wla-meta-grid label{display:block;font-weight:600;margin-bottom:4px}
        .wla-meta-grid .hint{color:#646970;font-size:12px;margin:4px 0 0}
        .wla-tabs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}
        .wla-tabs button{border:1px solid #c3c4c7;background:#f6f7f7;border-radius:999px;padding:6px 14px;cursor:pointer;font-weight:600}
        .wla-tabs button.is-active{background:#1d1d1f;color:#c7e9ab;border-color:#1d1d1f}
        .wla-tabs button:focus-visible{outline:2px solid #2271b1;outline-offset:2px}
        .wla-tab-panel{display:none}.wla-tab-panel.is-active{display:block}
        .wla-meta-grid .hint{color:#646970;font-size:12px;margin:4px 0 0;line-height:1.45}
        .wla-meta-grid label{line-height:1.35}
    </style>';
});

/**
 * Backend tab switching for the treatment editor, page layout fields and the
 * Homepage Sections editor (previously the tab buttons had no handler).
 */
add_action('admin_footer', static function (): void {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || !in_array($screen->id, ['treatment', 'page', 'post', 'toplevel_page_wla-options'], true)) {
        return;
    }
    ?>
    <script>
    (function () {
        function activate(btn) {
            var key = btn.getAttribute('data-wla-tab');
            if (!key) return;
            var scope = btn.parentElement;
            while (scope && !scope.querySelector('[data-wla-panel="' + key + '"]')) {
                scope = scope.parentElement;
            }
            if (!scope) return;
            scope.querySelectorAll('[data-wla-tab]').forEach(function (b) {
                var on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            scope.querySelectorAll('[data-wla-panel]').forEach(function (p) {
                p.classList.toggle('is-active', p.getAttribute('data-wla-panel') === key);
            });
        }
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-wla-tab]') : null;
            if (btn) activate(btn);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            var btn = e.target.closest ? e.target.closest('[data-wla-tab]') : null;
            if (!btn) return;
            var tabs = Array.prototype.slice.call(btn.parentElement.querySelectorAll('[data-wla-tab]'));
            var i = tabs.indexOf(btn);
            if (i < 0) return;
            e.preventDefault();
            var next = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
            next.focus();
            activate(next);
        });
    })();
    </script>
    <?php
});

/**
 * Body classes so CSS can target page templates.
 */
add_filter('body_class', static function (array $classes): array {
    if (is_singular('treatment')) {
        $classes[] = 'wla-single-treatment';
    }
    if (is_page_template()) {
        $classes[] = 'wla-' . sanitize_html_class(str_replace('.php', '', basename((string) get_page_template_slug())));
    }
    return $classes;
});

/**
 * Register a few image URLs that the Gutenberg editor can use for quick picks.
 */
add_filter('image_size_names_choose', static function (array $sizes): array {
    return $sizes + ['wla-card' => __('WLA Card', 'weight-loss-affordable'), 'wla-hero' => __('WLA Hero', 'weight-loss-affordable')];
});

/**
 * Keep the editor tidy for treatment posts (classic editor metaboxes handled separately).
 */
add_action('admin_init', static function (): void {
    add_post_type_support('treatment', 'thumbnail');
    add_post_type_support('treatment', 'excerpt');
});
