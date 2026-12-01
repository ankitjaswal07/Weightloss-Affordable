<?php
/**
 * Pharmacy-standards badge row ("Harmony of science & nature") and live member stories.
 * Args: show_badges (bool, default true), slug (optional treatment filter).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

if (wla_on_home() && !wla_home_visible('reviews')) {
    return;
}

$show_badges = !isset($args['show_badges']) || $args['show_badges'];
$rv_eyebrow  = wla_home_field('reviews', 'eyebrow');
$rv_heading  = wla_home_field('reviews', 'heading');
$rv_cta1     = wla_home_field('reviews', 'cta_primary');
$rv_cta2     = wla_home_field('reviews', 'cta_secondary');
$rv_stories  = wla_home_field('reviews', 'stories_heading');
$rv_stories_eyebrow = wla_home_field('reviews', 'stories_eyebrow');
$rv_stories_cta     = wla_home_field('reviews', 'stories_cta');
$rv_disclaimer      = wla_home_field('reviews', 'disclaimer');
$rv_bg      = wla_home_bg_class('reviews');
$badges = [
    [wla_eden('badge_hare'), wla_home_field('reviews', 'badge_1')],
    [wla_eden('badge_tree'), wla_home_field('reviews', 'badge_2')],
    [wla_eden('badge_leaf'), wla_home_field('reviews', 'badge_3')],
    [wla_eden('badge_flask'), wla_home_field('reviews', 'badge_4')],
    [wla_eden('badge_atom'), wla_home_field('reviews', 'badge_5')],
    [wla_eden('badge_wheat'), wla_home_field('reviews', 'badge_6')],
];
?>
<section id="reviews-home" class="section <?php echo esc_attr($rv_bg); ?>">
    <div class="wrap">
        <?php if ($show_badges) : ?>
            <div class="nad-head reveal" style="margin-bottom:8px">
                <span class="eyebrow"><?php echo esc_html($rv_eyebrow); ?></span>
                <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($rv_heading); ?></h2>
                <div class="btn-row" style="justify-content:center;margin-top:24px">
                    <?php wla_open_button($rv_cta1, 'btn btn-primary', '', 'consult'); ?>
                    <?php wla_open_button($rv_cta2, 'btn btn-outline', '', 'eligible'); ?>
                </div>
            </div>
            <ul class="badges">
                <?php foreach ($badges as [$icon, $label]) :
                    $bits = preg_split('/\s+/', trim($label), 2);
                    $l1   = $bits[0];
                    $l2   = $bits[1] ?? '';
                    ?>
                    <li class="badge-card reveal"><img src="<?php echo esc_url($icon); ?>" alt=""><strong><?php echo esc_html($l1); ?><?php if ($l2 !== '') : ?><br><?php echo esc_html($l2); endif; ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div style="margin-top:44px;display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap" class="reveal">
            <div>
                <span class="eyebrow"><?php echo esc_html($rv_stories_eyebrow); ?></span>
                <h2 class="h-section" style="margin-top:14px"><?php echo esc_html($rv_stories); ?></h2>
                <p class="fine" style="color:var(--ink-50);max-width:720px;margin-top:12px"><?php echo esc_html($rv_disclaimer); ?></p>
            </div>
            <button type="button" class="btn btn-outline btn-sm" data-open-review><?php echo esc_html($rv_stories_cta); ?></button>
        </div>
        <?php get_template_part('template-parts/reviews', null, ['slug' => $args['slug'] ?? '', 'limit' => 6]); ?>
    </div>
</section>
