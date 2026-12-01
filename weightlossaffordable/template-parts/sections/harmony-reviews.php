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

$show_badges = !isset($args['show_badges']) || $args['show_badges'];
$rv_eyebrow = wla_hf('reviews', 'eyebrow', __('Pharmacy quality standards', 'weight-loss-affordable'));
$rv_heading = wla_hf('reviews', 'heading', __('Discover the harmony of science and nature', 'weight-loss-affordable'));
$rv_stories = wla_hf('reviews', 'stories_heading', __('Real results from members across all 50 states', 'weight-loss-affordable'));
$rv_bg      = wla_home_bg_class('reviews');
$badges = [
    [wla_eden('badge_hare'), __('Cruelty', 'weight-loss-affordable'), __('Free', 'weight-loss-affordable')],
    [wla_eden('badge_tree'), __('Eco', 'weight-loss-affordable'), __('Friendly', 'weight-loss-affordable')],
    [wla_eden('badge_leaf'), __('Paraben', 'weight-loss-affordable'), __('Free', 'weight-loss-affordable')],
    [wla_eden('badge_flask'), __('Silicone', 'weight-loss-affordable'), __('Free', 'weight-loss-affordable')],
    [wla_eden('badge_atom'), __('Sulphate', 'weight-loss-affordable'), __('Free', 'weight-loss-affordable')],
    [wla_eden('badge_wheat'), __('Gluten', 'weight-loss-affordable'), __('Free', 'weight-loss-affordable')],
];
?>
<section id="reviews-home" class="section <?php echo esc_attr($rv_bg); ?>">
    <div class="wrap">
        <?php if ($show_badges) : ?>
            <div class="nad-head reveal" style="margin-bottom:8px">
                <span class="eyebrow"><?php echo esc_html($rv_eyebrow); ?></span>
                <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($rv_heading); ?></h2>
                <div class="btn-row" style="justify-content:center;margin-top:24px">
                    <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-primary', '', 'consult'); ?>
                    <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline', '', 'eligible'); ?>
                </div>
            </div>
            <ul class="badges">
                <?php foreach ($badges as [$icon, $l1, $l2]) : ?>
                    <li class="badge-card reveal"><img src="<?php echo esc_url($icon); ?>" alt=""><strong><?php echo esc_html($l1); ?><br><?php echo esc_html($l2); ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div style="margin-top:72px;display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap" class="reveal">
            <div>
                <span class="eyebrow"><?php esc_html_e('Member stories', 'weight-loss-affordable'); ?></span>
                <h2 class="h-section" style="margin-top:14px"><?php echo esc_html($rv_stories); ?></h2>
            </div>
            <button type="button" class="btn btn-outline btn-sm" data-open-review><?php esc_html_e('+ Share your story', 'weight-loss-affordable'); ?></button>
        </div>
        <?php get_template_part('template-parts/reviews', null, ['slug' => $args['slug'] ?? '', 'limit' => 6]); ?>
    </div>
</section>
