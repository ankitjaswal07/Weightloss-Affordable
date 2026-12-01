<?php
/**
 * Layout 1 — Category Hub: live treatment grid (pinned first, then category), weight-loss tiles when relevant, content sections.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page  = get_query_var('wla_page');
$items = wla_page_treatments($page);
?>
<?php if ($page['category'] === 'weight-loss') : ?>
    <?php get_template_part('template-parts/sections/weight-loss'); ?>
<?php endif; ?>

<section class="section section--paper-2">
    <div class="wrap">
        <div class="reveal" style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
            <div>
                <span class="eyebrow eyebrow--white"><?php esc_html_e('Dynamic treatment grid', 'weight-loss-affordable'); ?></span>
                <h2 class="h-section" style="margin-top:16px"><?php echo esc_html(sprintf(_n('%d treatment available online', '%d treatments available online', count($items), 'weight-loss-affordable'), count($items))); ?></h2>
            </div>
            <a class="btn btn-outline btn-sm" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('Browse all treatments', 'weight-loss-affordable'); ?> →</a>
        </div>
        <div class="grid-cards is-4">
            <?php foreach ($items as $t) :
                get_template_part('template-parts/treatment/card', null, ['t' => $t]);
            endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/layouts/sections'); ?>
