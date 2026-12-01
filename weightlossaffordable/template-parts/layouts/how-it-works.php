<?php
/**
 * Layout 2 — Process & Care: three-step journey, USP carousel, top treatments and content sections.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page  = get_query_var('wla_page');
$items = array_slice(wla_page_treatments($page), 0, 4);
$steps = [
    ['01', __('Five-minute online health profile', 'weight-loss-affordable'), __('Check your BMI, compare transparent pricing across every treatment, and share your health goals.', 'weight-loss-affordable'), 'clipboard'],
    ['02', __('Free 15-minute provider video visit', 'weight-loss-affordable'), __('Meet a state-licensed clinician who reviews your history and labs, and prescribes when medically appropriate.', 'weight-loss-affordable'), 'video'],
    ['03', __('24–48h discreet pharmacy shipping', 'weight-loss-affordable'), __('Your prescription ships free from a US-licensed pharmacy, with ongoing refills and 24/7 messaging.', 'weight-loss-affordable'), 'truck'],
];
?>
<section class="section section--paper-3">
    <div class="wrap">
        <div class="reveal" style="max-width:760px">
            <span class="eyebrow"><?php esc_html_e('How online care works', 'weight-loss-affordable'); ?></span>
            <h2 class="h-section" style="margin-top:16px"><?php esc_html_e('Three steps. About 15 minutes of your time.', 'weight-loss-affordable'); ?></h2>
        </div>
        <div class="grid-cards" style="margin-top:36px">
            <?php foreach ($steps as [$n, $title, $body, $icon]) : ?>
                <div class="card reveal" style="padding:30px;position:relative;overflow:hidden">
                    <span style="position:absolute;right:18px;top:6px;font-size:90px;font-weight:700;letter-spacing:-.06em;color:var(--paper-3)"><?php echo esc_html($n); ?></span>
                    <span class="meta-item__icon" style="width:48px;height:48px;background:var(--ink);color:var(--lime)"><?php echo wla_icon($icon); ?></span>
                    <h3 style="font-size:22px;letter-spacing:-.03em;margin-top:22px;position:relative"><?php echo esc_html($title); ?></h3>
                    <p class="fine" style="font-size:15px;color:var(--ink-70);margin-top:10px;line-height:1.6;position:relative"><?php echo esc_html($body); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/sections/usp-experts'); ?>

<section class="section section--paper">
    <div class="wrap">
        <div class="reveal" style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
            <h2 class="h-section"><?php esc_html_e('Most requested treatments to start with', 'weight-loss-affordable'); ?></h2>
            <a class="btn btn-outline btn-sm" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('All treatments', 'weight-loss-affordable'); ?> →</a>
        </div>
        <div class="grid-cards is-4">
            <?php foreach ($items as $t) : get_template_part('template-parts/treatment/card', null, ['t' => $t]); endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/layouts/sections'); ?>
