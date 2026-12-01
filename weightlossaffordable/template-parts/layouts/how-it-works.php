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
    ['01', wla_page_text($page['id'], 'howto_step1_title'), wla_page_text($page['id'], 'howto_step1_body'), 'clipboard'],
    ['02', wla_page_text($page['id'], 'howto_step2_title'), wla_page_text($page['id'], 'howto_step2_body'), 'video'],
    ['03', wla_page_text($page['id'], 'howto_step3_title'), wla_page_text($page['id'], 'howto_step3_body'), 'truck'],
];
?>
<section class="section section--paper-3">
    <div class="wrap">
        <div class="reveal" style="max-width:760px">
            <span class="eyebrow"><?php echo esc_html(wla_page_text($page['id'], 'howto_eyebrow')); ?></span>
            <h2 class="h-section" style="margin-top:16px"><?php echo esc_html(wla_page_text($page['id'], 'howto_heading')); ?></h2>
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
            <h2 class="h-section"><?php echo esc_html(wla_page_text($page['id'], 'howto_heading2')); ?></h2>
            <a class="btn btn-outline btn-sm" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php echo esc_html(wla_page_text($page['id'], 'howto_cta')); ?> →</a>
        </div>
        <div class="grid-cards is-4">
            <?php foreach ($items as $t) : get_template_part('template-parts/treatment/card', null, ['t' => $t]); endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/layouts/sections'); ?>
