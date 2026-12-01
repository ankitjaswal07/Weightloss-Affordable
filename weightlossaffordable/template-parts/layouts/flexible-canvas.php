<?php
/**
 * Layout 6 — Modular Sections: custom content blocks plus an embedded treatment grid.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page  = get_query_var('wla_page');
$items = array_slice(wla_page_treatments($page), 0, 6);
?>
<?php get_template_part('template-parts/layouts/sections'); ?>

<?php if ($items) : ?>
    <section class="section section--paper-2">
        <div class="wrap">
            <h2 class="h-section reveal"><?php echo esc_html(wla_page_text($page['id'], 'featured_heading')); ?></h2>
            <div class="grid-cards is-4">
                <?php foreach ($items as $t) : get_template_part('template-parts/treatment/card', null, ['t' => $t]); endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
