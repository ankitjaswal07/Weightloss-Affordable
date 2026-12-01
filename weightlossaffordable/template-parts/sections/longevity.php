<?php
/**
 * Longevity / NAD+ collection: callout card + anchor tile + flip-to-price carousel.
 * Args: slugs (array of treatment slugs for the carousel).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$slugs = $args['slugs'] ?? ['nad-injection', 'nad-nasal-spray', 'glutathione-injection', 'sermorelin', 'rapamycin', 'methylene-blue'];
$items = array_values(array_filter(array_map('wla_get_treatment_by_slug', $slugs)));
$art   = [
    'nad-injection'         => ['wla_eden:nad_vial', __('Age with confidence', 'weight-loss-affordable'), __('Fast-acting cellular energy', 'weight-loss-affordable')],
    'nad-nasal-spray'       => ['wla_eden:nad_spray', __('Improve mental clarity', 'weight-loss-affordable'), __('Needle-free, daily', 'weight-loss-affordable')],
    'glutathione-injection' => ['wla_eden:product_2', __('Cellular detox & glow', 'weight-loss-affordable'), __('Master antioxidant support', 'weight-loss-affordable')],
    'sermorelin'            => ['wla_eden:nad_portrait', __('Deep sleep & recovery', 'weight-loss-affordable'), __('Nightly GHRH peptide', 'weight-loss-affordable')],
    'rapamycin'             => ['wla_eden:nad_cream', __('Healthspan longevity', 'weight-loss-affordable'), __('Intermittent mTOR protocol', 'weight-loss-affordable')],
    'methylene-blue'        => ['wla_eden:product_1', __('Mitochondrial focus', 'weight-loss-affordable'), __('USP pharmaceutical grade', 'weight-loss-affordable')],
];
$lg_eyebrow = wla_hf('longevity', 'eyebrow', __('Longevity & NAD+ collection', 'weight-loss-affordable'));
$lg_heading = wla_hf('longevity', 'heading', __('Increased cellular energy is here', 'weight-loss-affordable'));
$lg_sub     = wla_hf('longevity', 'sub', __('Experience deeper energy, sharper focus and healthy-aging support through physician-led NAD+ and longevity protocols: subcutaneous injections, a needle-free nasal spray, antioxidants and peptide care.', 'weight-loss-affordable'));
$lg_cta     = wla_hf('longevity', 'cta_primary', __('Get started', 'weight-loss-affordable'));
$lg_img     = wla_hf('longevity', 'image', wla_eden('nad_portrait'));
$lg_hover   = wla_hf('longevity', 'hover_image');
$lg_badge   = wla_hf('longevity', 'badge', __('Physician supervised', 'weight-loss-affordable'));
$lg_bg      = wla_home_bg_class('longevity') ?: 'section--paper-3';
?>
<section id="longevity" class="section <?php echo esc_attr($lg_bg); ?>">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--white"><?php echo esc_html($lg_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($lg_heading); ?></h2>
            <div class="btn-row" style="justify-content:center;margin-top:24px">
                <?php wla_open_button($lg_cta, 'btn btn-primary', 'nad-injection', 'order'); ?>
                <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline', 'nad-injection', 'eligible'); ?>
            </div>
        </div>

        <div class="callout reveal">
            <div class="callout__copy">
                <h3 style="font-size:clamp(1.8rem,3vw,2.5rem);letter-spacing:-.035em"><?php esc_html_e("It's more than cellular energy, it's vitality", 'weight-loss-affordable'); ?></h3>
                <p class="lead" style="margin-top:16px"><?php echo esc_html($lg_sub); ?></p>
                <ul class="checklist">
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('Fast-acting NAD+ injections for improved energy and focus', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('Sermorelin, Glutathione & Rapamycin for daily cellular support', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('Nasal spray for mental clarity anytime', 'weight-loss-affordable'); ?></li>
                </ul>
                <div class="btn-row" style="margin-top:28px">
                    <?php wla_open_button($lg_cta, 'btn btn-primary', 'nad-injection', 'order'); ?>
                    <a class="btn btn-outline" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>?category=longevity"><?php esc_html_e('Browse longevity protocols', 'weight-loss-affordable'); ?></a>
                </div>
            </div>
            <div class="callout__img img-swap">
                <img class="img-swap__base" src="<?php echo esc_url($lg_img); ?>" alt="<?php esc_attr_e('Vibrant healthy aging with NAD+ therapy', 'weight-loss-affordable'); ?>" loading="lazy">
                <?php if ($lg_hover !== '') : ?><img class="img-swap__hover" src="<?php echo esc_url($lg_hover); ?>" alt="" loading="lazy"><?php endif; ?>
            </div>
        </div>

        <div class="nad-layout">
            <div class="nad-anchor reveal">
                <img src="<?php echo esc_url(wla_eden('nad_tile')); ?>" alt="" loading="lazy">
                <div>
                    <span class="chip chip--lime"><?php echo esc_html($lg_badge); ?></span>
                </div>
                <div>
                    <h3 style="font-size:30px;letter-spacing:-.03em;color:#fff"><?php esc_html_e('Age with confidence', 'weight-loss-affordable'); ?></h3>
                    <p style="color:rgba(255,255,255,.85);margin-top:6px"><?php esc_html_e('Baseline labs and tailored longevity dosing', 'weight-loss-affordable'); ?></p>
                    <p style="font-size:13px;font-weight:700;color:rgba(255,255,255,.7);margin-top:18px;letter-spacing:.12em;text-transform:uppercase"><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?></p>
                    <p style="font-size:28px;font-weight:700;letter-spacing:-.03em"><?php echo esc_html(wla_money(75)); ?>–<?php echo esc_html(wla_money(175)); ?>/mo</p>
                </div>
            </div>

            <div class="carousel reveal" data-carousel>
                <div class="carousel__track">
                    <?php foreach ($items as $t) :
                        $a = $art[$t['slug']] ?? [null, $t['name'], $t['tagline']];
                        $img = $a[0] ? wla_eden(substr($a[0], strlen('wla_eden:'))) : $t['image'];
                        $flip_id = 'nadflip-' . $t['slug'];
                        $plans = wla_plans($t);
                        ?>
                        <div class="carousel__slide">
                            <article class="slide-card">
                                <button type="button" class="flip" data-flip="<?php echo esc_attr($flip_id); ?>" aria-label="<?php echo esc_attr(sprintf(__('View %s pricing', 'weight-loss-affordable'), $t['name'])); ?>">+</button>
                                <p class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php echo esc_html($a[2]); ?></p>
                                <h4 style="margin-top:6px"><?php echo esc_html($t['name']); ?></h4>
                                <div class="art"><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy"></div>
                                <p style="font-size:15px;font-weight:700"><?php echo esc_html($a[1]); ?></p>
                                <p class="fine" style="margin-top:4px"><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?> <strong style="color:var(--ink)"><?php echo esc_html(wla_money($t['price'])); ?>/mo</strong> · <?php echo esc_html($t['cadence']); ?></p>
                                <div class="btn-row" style="margin-top:auto;padding-top:14px;gap:8px">
                                    <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-primary btn-xs', $t['slug'], 'order'); ?>
                                    <a class="btn btn-outline btn-xs" href="<?php echo esc_url($t['permalink']); ?>"><?php esc_html_e('Guide', 'weight-loss-affordable'); ?></a>
                                </div>
                                <div class="flip-panel" id="<?php echo esc_attr($flip_id); ?>">
                                    <div>
                                        <div style="display:flex;justify-content:space-between;align-items:center"><strong style="font-size:18px"><?php echo esc_html($t['name']); ?></strong><button type="button" class="wla-iconbtn" data-flip-close style="width:32px;height:32px" aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>">✕</button></div>
                                        <p class="fine" style="margin-top:6px"><?php echo esc_html($t['fda']); ?></p>
                                        <?php foreach ($plans as $p) : ?>
                                            <div class="plan" style="background:var(--paper-2);border-radius:14px;padding:12px 14px;margin-top:10px">
                                                <strong style="display:flex;justify-content:space-between;font-size:14px"><span><?php echo esc_html($p['label']); ?></span><span><?php echo esc_html(wla_money($p['monthly'])); ?>/mo</span></strong>
                                                <span class="fine"><?php echo esc_html($p['note']); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php wla_open_button(__('Start via Heally →', 'weight-loss-affordable'), 'btn btn-green btn-block', $t['slug'], 'order'); ?>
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
        <p class="fine" style="margin-top:22px;max-width:760px"><?php esc_html_e('Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Actual product packaging may appear differently than shown.', 'weight-loss-affordable'); ?></p>
    </div>
</section>
