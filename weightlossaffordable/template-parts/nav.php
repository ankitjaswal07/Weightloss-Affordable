<?php
/**
 * Mega-menu navigation + mobile drawer. Every link is generated from live data:
 * treatment categories, treatment posts and layout pages.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$cats    = wla_categories();
$pages   = wla_layout_pages();
$calc    = get_page_by_path('calculators');
$menu_links = [
    'weight-loss' => [__('Health Calculators', 'weight-loss-affordable'), [
        [__('BMI Calculator', 'weight-loss-affordable'), $calc ? get_permalink($calc) . '#calculators' : '#calculators'],
        [__('BMR Calculator', 'weight-loss-affordable'), $calc ? get_permalink($calc) . '#calculators' : '#calculators'],
        [__('TDEE Calculator', 'weight-loss-affordable'), $calc ? get_permalink($calc) . '#calculators' : '#calculators'],
        [__('Protein Calculator', 'weight-loss-affordable'), $calc ? get_permalink($calc) . '#calculators' : '#calculators'],
    ]],
    'peptides'    => [__('Metabolic Support', 'weight-loss-affordable'), []],
    'longevity'   => [__('Baseline Diagnostics', 'weight-loss-affordable'), []],
    'mens-health' => [__('Performance & Labs', 'weight-loss-affordable'), []],
    'womens-health' => [__('Hormone & Energy', 'weight-loss-affordable'), []],
];

$feature_slug = [
    'weight-loss' => 'semaglutide',
    'peptides'    => 'sermorelin',
    'longevity'   => 'nad-injection',
    'mens-health' => 'trt-therapy',
    'womens-health' => 'perimenopause-treatment',
];

$nav_cats = ['weight-loss', 'peptides', 'longevity', 'mens-health', 'womens-health'];
?>
<nav class="wla-nav" aria-label="<?php esc_attr_e('Main navigation', 'weight-loss-affordable'); ?>">
    <?php foreach ($nav_cats as $slug) :
        $cat   = $cats[$slug];
        $items = wla_query_treatments(['category' => $slug, 'per_page' => 8]);
        $feat  = wla_get_treatment_by_slug($feature_slug[$slug] ?? '') ?: ($items[0] ?? null);
        $term  = get_term_by('slug', $slug, 'treatment_category');
        $term_link = $term ? get_term_link($term) : get_post_type_archive_link('treatment');
        $secondary = $menu_links[$slug] ?? [__('Explore', 'weight-loss-affordable'), []];
        ?>
        <div class="wla-nav__item">
            <button type="button" class="wla-nav__btn" aria-expanded="false" aria-haspopup="true">
                <?php echo esc_html($cat['label']); ?>
                <?php echo wla_icon('chevron'); ?>
            </button>
            <div class="wla-mega" role="menu">
                <div>
                    <h4><?php echo esc_html($cat['label']); ?></h4>
                    <p class="fine" style="font-size:14px;line-height:1.6;color:var(--ink-50)"><?php echo esc_html($cat['blurb']); ?></p>
                    <a class="btn btn-outline btn-xs" style="margin-top:18px" href="<?php echo esc_url($term_link); ?>">
                        <?php esc_html_e('Open category', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow'); ?>
                    </a>
                </div>
                <div>
                    <p class="wla-mega__label">ᴿˣ <?php esc_html_e('Treatments', 'weight-loss-affordable'); ?></p>
                    <ul>
                        <?php foreach ($items as $t) : ?>
                            <li><a href="<?php echo esc_url($t['permalink']); ?>"><span><?php echo esc_html($t['name']); ?></span><small>$<?php echo esc_html((string) $t['price']); ?>/mo</small></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <p class="wla-mega__label"><?php echo esc_html($secondary[0]); ?></p>
                    <ul>
                        <?php foreach ($secondary[1] as $link) : ?>
                            <li><a href="<?php echo esc_url($link[1]); ?>"><span><?php echo esc_html($link[0]); ?></span><small><?php esc_html_e('Live tool', 'weight-loss-affordable'); ?></small></a></li>
                        <?php endforeach; ?>
                        <?php if ($slug !== 'weight-loss') : ?>
                            <li><a href="<?php echo esc_url($term_link); ?>"><span><?php esc_html_e('All in this category', 'weight-loss-affordable'); ?></span><small><?php echo esc_html((string) count($items)); ?></small></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php if ($feat) : ?>
                    <div class="wla-mega__feature">
                        <img src="<?php echo esc_url($feat['image']); ?>" alt="<?php echo esc_attr($feat['name']); ?>" loading="lazy">
                        <div class="shade"></div>
                        <div class="body">
                            <span class="chip chip--lime">$<?php echo esc_html((string) $feat['price']); ?>/mo</span>
                            <p style="margin-top:10px;font-size:13px;font-weight:700;opacity:.8"><?php echo esc_html($feat['category_label']); ?></p>
                            <p style="font-size:24px;font-weight:700;letter-spacing:-.03em;line-height:1.1"><?php echo esc_html($feat['name']); ?></p>
                            <?php wla_open_button(__('Get Started', 'weight-loss-affordable'), 'btn btn-white btn-xs', $feat['slug'], 'order'); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($pages) : ?>
        <div class="wla-nav__item">
            <button type="button" class="wla-nav__btn" aria-expanded="false" aria-haspopup="true">
                <?php esc_html_e('Pages', 'weight-loss-affordable'); ?> <?php echo wla_icon('chevron'); ?>
            </button>
            <div class="wla-mega" role="menu" style="grid-template-columns:260px 1fr 300px">
                <div>
                    <p class="wla-mega__label"><?php esc_html_e('Dynamic page templates', 'weight-loss-affordable'); ?></p>
                    <h4><?php echo esc_html(sprintf(_n('%d page', '%d pages', count($pages), 'weight-loss-affordable'), count($pages))); ?></h4>
                    <p class="fine" style="font-size:14px;line-height:1.6;color:var(--ink-50)"><?php esc_html_e('Every page is assembled from the same content fields and layout templates.', 'weight-loss-affordable'); ?></p>
                </div>
                <div>
                    <ul style="grid-template-columns:1fr 1fr;display:grid;gap:4px">
                        <?php foreach ($pages as $p) : ?>
                            <li><a href="<?php echo esc_url($p['url']); ?>"><span><?php echo esc_html($p['title']); ?></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="wla-mega__feature" style="min-height:0">
                    <div class="body" style="position:relative;left:auto;right:auto;bottom:auto;padding:22px">
                        <p style="font-size:20px;font-weight:700"><?php esc_html_e('Care & delivery', 'weight-loss-affordable'); ?></p>
                        <p style="font-size:14px;opacity:.8;margin-top:6px"><?php esc_html_e('Free first provider visit, 50-state licensing, 24–48h delivery.', 'weight-loss-affordable'); ?></p>
                        <a class="btn btn-lime btn-xs" style="margin-top:14px" href="<?php echo esc_url(home_url('/how-it-works/')); ?>"><?php esc_html_e('How it works', 'weight-loss-affordable'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <a class="wla-nav__link" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>">
        <?php printf(esc_html__('All %d treatments', 'weight-loss-affordable'), count(wla_query_treatments())); ?>
    </a>
</nav>

<div class="wla-drawer" id="wla-drawer" aria-hidden="true">
    <div class="wla-drawer__scrim" data-close-drawer></div>
    <div class="wla-drawer__panel">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <?php get_template_part('template-parts/logo'); ?>
            <button type="button" class="wla-iconbtn" data-close-drawer aria-label="<?php esc_attr_e('Close menu', 'weight-loss-affordable'); ?>"><?php echo wla_icon('close'); ?></button>
        </div>
        <div style="margin-top:24px">
            <?php foreach ($cats as $slug => $cat) :
                $term = get_term_by('slug', $slug, 'treatment_category');
                ?>
                <a class="row" href="<?php echo esc_url($term ? get_term_link($term) : '#'); ?>"><span><?php echo esc_html($cat['label']); ?></span><?php echo wla_icon('arrow'); ?></a>
            <?php endforeach; ?>
            <?php foreach ($pages as $p) : ?>
                <a class="row" href="<?php echo esc_url($p['url']); ?>"><span><?php echo esc_html($p['title']); ?></span><?php echo wla_icon('arrow'); ?></a>
            <?php endforeach; ?>
            <a class="row" style="background:var(--mint)" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><span><?php esc_html_e('All treatments', 'weight-loss-affordable'); ?></span><?php echo wla_icon('arrow'); ?></a>
        </div>
        <div class="btn-row" style="margin-top:24px;flex-direction:column;align-items:stretch">
            <?php wla_open_button(__('Get Started', 'weight-loss-affordable'), 'btn btn-primary btn-block', '', 'consult'); ?>
            <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline btn-block', '', 'eligible'); ?>
            <a class="btn btn-outline btn-block" href="<?php echo esc_url(wla_phone_href()); ?>"><?php echo esc_html(wla_phone()); ?></a>
        </div>
    </div>
</div>
