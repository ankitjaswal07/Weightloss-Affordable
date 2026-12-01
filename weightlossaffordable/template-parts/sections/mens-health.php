<?php
/**
 * Men's Health collection (replaces the old longevity block on the homepage):
 * feature callout + anchor tile + flip-to-price carousel of men's health
 * treatments. All copy/images come from the Homepage Sections editor.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

if (wla_on_home() && !wla_home_visible('mens_health')) {
    return;
}

$items = wla_query_treatments(['category' => 'mens-health', 'per_page' => 6]);
if (!$items) {
    $items = array_values(array_filter(array_map('wla_get_treatment_by_slug', ['trt-therapy', 'enclomiphene', 'three-in-one-sexual-treatment', 'oxytocin-treatment', 'male-fertility-test'])));
}
$anchor = wla_get_treatment_by_slug('trt-therapy') ?: ($items[0] ?? null);

/* Optional per-treatment carousel captions: slug => [tagline, subtitle]. */
$art = [
    'trt-therapy'                   => [__('Testosterone support', 'weight-loss-affordable'), __('Lab-guided TRT therapy', 'weight-loss-affordable')],
    'enclomiphene'                  => [__('Fertility & T boost', 'weight-loss-affordable'), __('Oral, testosterone-friendly', 'weight-loss-affordable')],
    'three-in-one-sexual-treatment' => [__('3-in-1 performance', 'weight-loss-affordable'), __('Daily tablets, discreet delivery', 'weight-loss-affordable')],
    'oxytocin-treatment'            => [__('Connection & libido', 'weight-loss-affordable'), __('Peptide therapy, provider led', 'weight-loss-affordable')],
    'male-fertility-test'           => [__('Fertility baseline', 'weight-loss-affordable'), __('At-home sperm count panel', 'weight-loss-affordable')],
];

$mh_eyebrow   = wla_home_field('mens_health', 'eyebrow');
$mh_heading   = wla_home_field('mens_health', 'heading');
$mh_cta1      = wla_home_field('mens_health', 'cta_primary');
$mh_cta2      = wla_home_field('mens_health', 'cta_secondary');
$mh_call_h    = wla_home_field('mens_health', 'callout_heading');
$mh_call_sub  = wla_home_field('mens_health', 'callout_sub');
$mh_checks    = [
    wla_home_field('mens_health', 'check_1'),
    wla_home_field('mens_health', 'check_2'),
    wla_home_field('mens_health', 'check_3'),
];
$mh_call_cta  = wla_home_field('mens_health', 'callout_cta');
$mh_browse    = wla_home_field('mens_health', 'browse_label');
$mh_img       = wla_home_field('mens_health', 'image');
$mh_hover     = wla_home_field('mens_health', 'hover_image');
$mh_chip      = wla_home_field('mens_health', 'anchor_chip');
$mh_anchor_h  = wla_home_field('mens_health', 'anchor_heading');
$mh_anchor_s  = wla_home_field('mens_health', 'anchor_sub');
$mh_note      = wla_home_field('mens_health', 'footer_note');
$mh_bg        = wla_home_bg_class('mens_health') ?: 'section--paper-3';
?>
<section id="mens-health" class="section <?php echo esc_attr($mh_bg); ?>">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--white"><?php echo esc_html($mh_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($mh_heading); ?></h2>
            <div class="btn-row" style="justify-content:center;margin-top:24px">
                <?php wla_open_button($mh_cta1, 'btn btn-primary', 'trt-therapy', 'order'); ?>
                <?php wla_open_button($mh_cta2, 'btn btn-outline', 'trt-therapy', 'eligible'); ?>
            </div>
        </div>

        <div class="callout reveal">
            <div class="callout__copy">
                <h3 style="font-size:clamp(1.8rem,3vw,2.5rem);letter-spacing:-.035em"><?php echo esc_html($mh_call_h); ?></h3>
                <p class="lead" style="margin-top:16px"><?php echo esc_html($mh_call_sub); ?></p>
                <ul class="checklist">
                    <?php foreach ($mh_checks as $check) : ?>
                        <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php echo esc_html($check); ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="btn-row" style="margin-top:28px">
                    <?php wla_open_button($mh_call_cta, 'btn btn-primary', 'trt-therapy', 'order'); ?>
                    <a class="btn btn-outline" href="<?php echo esc_url(wla_term_link_or_archive('mens-health')); ?>"><?php echo esc_html($mh_browse); ?></a>
                </div>
            </div>
            <div class="callout__img img-swap">
                <img class="img-swap__base" src="<?php echo esc_url($mh_img); ?>" alt="<?php esc_attr_e('Men’s health treatments reviewed by licensed providers', 'weight-loss-affordable'); ?>" loading="lazy">
                <?php if ($mh_hover !== '') : ?><img class="img-swap__hover" src="<?php echo esc_url($mh_hover); ?>" alt="" loading="lazy"><?php endif; ?>
            </div>
        </div>

        <div class="nad-layout">
            <?php if ($anchor) : ?>
                <div class="nad-anchor reveal">
                    <img src="<?php echo esc_url($anchor['image']); ?>" alt="" loading="lazy">
                    <div><span class="chip chip--lime"><?php echo esc_html($mh_chip); ?></span></div>
                    <div>
                        <h3 style="font-size:30px;letter-spacing:-.03em;color:#fff"><?php echo esc_html($mh_anchor_h); ?></h3>
                        <p style="color:rgba(255,255,255,.85);margin-top:6px"><?php echo esc_html($mh_anchor_s); ?></p>
                        <p style="font-size:13px;font-weight:700;color:rgba(255,255,255,.7);margin-top:18px;letter-spacing:.12em;text-transform:uppercase"><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?></p>
                        <p style="font-size:28px;font-weight:700;letter-spacing:-.03em"><?php echo esc_html(wla_money($anchor['price'])); ?>/mo</p>
                        <div style="margin-top:14px">
                            <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-lime btn-xs', $anchor['slug'], 'order'); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="carousel reveal" data-carousel>
                <div class="carousel__track">
                    <?php foreach ($items as $t) :
                        $a    = $art[$t['slug']] ?? [__('Men’s health care', 'weight-loss-affordable'), $t['tagline']];
                        $flip_id = 'mhflip-' . $t['slug'];
                        $plans = wla_plans($t);
                        ?>
                        <div class="carousel__slide">
                            <article class="slide-card">
                                <button type="button" class="flip" data-flip="<?php echo esc_attr($flip_id); ?>" aria-label="<?php echo esc_attr(sprintf(__('View %s pricing', 'weight-loss-affordable'), $t['name'])); ?>">+</button>
                                <p class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php echo esc_html($a[1]); ?></p>
                                <h4 style="margin-top:6px"><?php echo esc_html($t['name']); ?></h4>
                                <div class="art"><img src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy"></div>
                                <p style="font-size:15px;font-weight:700"><?php echo esc_html($a[0]); ?></p>
                                <p class="fine" style="margin-top:4px"><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?> <strong style="color:var(--ink)"><?php echo esc_html(wla_money($t['price'])); ?>/mo</strong> · <?php echo esc_html($t['cadence']); ?></p>
                                <div class="btn-row" style="margin-top:auto;padding-top:14px;gap:8px">
                                    <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-primary btn-xs', $t['slug'], 'order'); ?>
                                    <a class="btn btn-outline btn-xs" href="<?php echo esc_url($t['permalink']); ?>"><?php esc_html_e('Guide', 'weight-loss-affordable'); ?></a>
                                </div>
                                <div class="flip-panel" id="<?php echo esc_attr($flip_id); ?>">
                                    <div>
                                        <div style="display:flex;justify-content:space-between;align-items:center">
                                            <strong style="font-size:18px"><?php echo esc_html($t['name']); ?></strong>
                                            <button type="button" class="wla-iconbtn" data-flip-close style="width:32px;height:32px" aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>">✕</button>
                                        </div>
                                        <p class="fine" style="margin-top:6px"><?php echo esc_html($t['fda']); ?></p>
                                        <?php foreach ($plans as $p) : ?>
                                            <div class="plan" style="background:var(--paper-2);border-radius:14px;padding:12px 14px;margin-top:10px">
                                                <strong style="display:flex;justify-content:space-between;font-size:14px"><span><?php echo esc_html($p['label']); ?></span><span><?php echo esc_html(wla_money($p['monthly'])); ?>/mo</span></strong>
                                                <span class="fine"><?php echo esc_html($p['note']); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php wla_open_button(__('Start treatment →', 'weight-loss-affordable'), 'btn btn-green btn-block', $t['slug'], 'order'); ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="carousel__nav">
                    <button type="button" class="round-btn" data-carousel-prev aria-label="<?php esc_attr_e('Previous', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_prev')); ?>" alt=""></button>
                    <button type="button" class="round-btn" data-carousel-next aria-label="<?php esc_attr_e('Next', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_next')); ?>" alt=""></button>
                </div>
            </div>
        </div>
        <p class="fine" style="margin-top:22px;max-width:760px"><?php echo esc_html($mh_note); ?></p>
    </div>
</section>
