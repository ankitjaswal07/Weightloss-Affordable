<?php
/**
 * Shared bottom of every layout: page FAQs and the Heally booking band.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page = get_query_var('wla_page');
if (!empty($page['faqs'])) : ?>
    <section class="section section--paper">
        <div class="wrap" style="max-width:1000px">
            <h2 class="h-section reveal" style="text-align:center"><?php esc_html_e('Frequently asked questions', 'weight-loss-affordable'); ?></h2>
            <div style="margin-top:30px">
                <?php get_template_part('template-parts/faq', null, ['items' => $page['faqs']]); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_template_part('template-parts/booking-band'); ?>
