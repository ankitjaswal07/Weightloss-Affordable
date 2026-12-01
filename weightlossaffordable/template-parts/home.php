<?php
/**
 * Homepage composition — shared by front-page.php and the WLA - Home page
 * template. Every section honours the Homepage Sections editor fields
 * (headings, paragraphs, buttons, links, images, hover images, backgrounds,
 * badges) and falls back to the default design content when left blank.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$bg = static fn(string $section): string => wla_home_bg_class($section);
?>
<?php get_template_part('template-parts/sections/hero'); ?>

<?php get_template_part('template-parts/sections/weight-loss'); ?>

<div id="treatments">
    <section class="section <?php echo esc_attr($bg('catalog')); ?>" style="padding-top:0;padding-bottom:0">
        <div class="wrap">
            <div class="reveal" style="display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap">
                <div style="max-width:720px">
                    <span class="eyebrow"><?php echo esc_html(wla_hf('catalog', 'eyebrow', __('Treatment catalog', 'weight-loss-affordable'))); ?></span>
                    <h2 class="h-section" style="margin-top:16px"><?php echo esc_html(wla_hf('catalog', 'heading', sprintf(__('Explore all %d personalized treatments', 'weight-loss-affordable'), count(wla_query_treatments())))); ?></h2>
                    <p class="lead" style="margin-top:14px"><?php echo esc_html(wla_hf('catalog', 'sub', __('Search, filter by format or monthly budget, tap + on any card to flip pricing tiers, save favorites to your shortlist, or compare up to three treatments side by side.', 'weight-loss-affordable'))); ?></p>
                </div>
                <?php
                $catalog_cta = wla_hf('catalog', 'cta_primary', __('Full treatment archive', 'weight-loss-affordable'));
                $catalog_url = wla_hf('catalog', 'cta_link', (string) get_post_type_archive_link('treatment'));
                ?>
                <a class="btn btn-outline" href="<?php echo esc_url($catalog_url); ?>"><?php echo esc_html($catalog_cta); ?> <?php echo wla_icon('arrow'); ?></a>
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

<?php get_template_part('template-parts/sections/longevity'); ?>

<?php get_template_part('template-parts/sections/usp-experts'); ?>

<?php get_template_part('template-parts/sections/calculators'); ?>

<?php get_template_part('template-parts/sections/harmony-reviews'); ?>

<?php get_template_part('template-parts/sections/faq-guides'); ?>

<?php get_template_part('template-parts/booking-band'); ?>
