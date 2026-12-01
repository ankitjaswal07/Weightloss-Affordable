<?php
/**
 * Homepage composition — shared by front-page.php and the WLA - Home page
 * template. Every section reads the Homepage Sections editor (all copy, cards,
 * images, links, backgrounds pre-filled with design defaults) and honours the
 * per-section Show/Hide toggle.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<?php if (wla_home_visible('hero')) : ?>
    <?php get_template_part('template-parts/sections/hero'); ?>
<?php endif; ?>

<?php if (wla_home_visible('weight_loss')) : ?>
    <?php get_template_part('template-parts/sections/weight-loss'); ?>
<?php endif; ?>

<?php if (wla_home_visible('catalog')) : ?>
<div id="treatments">
    <section class="section <?php echo esc_attr(wla_home_bg_class('catalog')); ?>" style="padding-top:0;padding-bottom:0">
        <div class="wrap">
            <div class="reveal" style="display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap">
                <div style="max-width:720px">
                    <span class="eyebrow"><?php echo esc_html(wla_home_field('catalog', 'eyebrow')); ?></span>
                    <h2 class="h-section" style="margin-top:16px"><?php echo esc_html(wla_home_field('catalog', 'heading')); ?></h2>
                    <p class="lead" style="margin-top:14px"><?php echo esc_html(wla_home_field('catalog', 'sub')); ?></p>
                </div>
                <a class="btn btn-outline" href="<?php echo esc_url(wla_home_field('catalog', 'cta_link')); ?>">
                    <?php echo esc_html(wla_home_field('catalog', 'cta_primary')); ?> <?php echo wla_icon('arrow'); ?>
                </a>
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/archive/treatments', null, [
        'category' => '',
        'title'    => '',
        'intro'    => '',
        'no_hero'  => true,
        'no_band'  => true,
    ]); ?>
</div>
<?php endif; ?>

<?php if (wla_home_visible('mens_health')) : ?>
    <?php get_template_part('template-parts/sections/mens-health'); ?>
<?php endif; ?>

<?php if (wla_home_visible('experts')) : ?>
    <?php get_template_part('template-parts/sections/usp-experts'); ?>
<?php endif; ?>

<?php if (wla_home_visible('calculators')) : ?>
    <?php get_template_part('template-parts/sections/calculators'); ?>
<?php endif; ?>

<?php if (wla_home_visible('reviews')) : ?>
    <?php get_template_part('template-parts/sections/harmony-reviews'); ?>
<?php endif; ?>

<?php if (wla_home_visible('faq')) : ?>
    <?php get_template_part('template-parts/sections/faq-guides'); ?>
<?php endif; ?>

<?php if (wla_home_visible('booking')) : ?>
    <?php get_template_part('template-parts/booking-band'); ?>
<?php endif; ?>
