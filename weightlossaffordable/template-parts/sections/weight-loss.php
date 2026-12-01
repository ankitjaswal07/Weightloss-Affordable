<?php
/**
 * Weight-loss feature split + three interactive tiles (BMI, video, projection).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$meds = [];
foreach (['tirzepatide' => 0.209, 'semaglutide' => 0.149, 'wegovy-pills' => 0.136] as $slug => $pct) {
    $t = wla_get_treatment_by_slug($slug);
    if ($t) {
        $meds[] = ['slug' => $slug, 'label' => $t['name'], 'pct' => $pct, 'price' => $t['price']];
    }
}
$first = $meds[0] ?? ['slug' => 'semaglutide', 'label' => 'Semaglutide', 'pct' => 0.149, 'price' => 149];

$wl_eyebrow = wla_hf('weight_loss', 'eyebrow', __('Medical weight loss', 'weight-loss-affordable'));
$wl_heading = wla_hf('weight_loss', 'heading', __('Lose weight with a plan made just for you', 'weight-loss-affordable'));
$wl_cta1    = wla_hf('weight_loss', 'cta_primary', __('Get started', 'weight-loss-affordable'));
$wl_cta2    = wla_hf('weight_loss', 'cta_secondary', __("See if you're eligible", 'weight-loss-affordable'));
$wl_img     = wla_hf('weight_loss', 'image', wla_eden('woman'));
$wl_hover   = wla_hf('weight_loss', 'hover_image');
$wl_badge   = wla_hf('weight_loss', 'badge', __('Free MD visit', 'weight-loss-affordable'));
$wl_bg      = wla_home_bg_class('weight_loss') ?: 'section--paper-2';
?>
<section id="weight-loss" class="section <?php echo esc_attr($wl_bg); ?>">
    <div class="wrap">
        <div class="wl-feature reveal">
            <div>
                <span class="eyebrow eyebrow--mint"><?php echo esc_html($wl_eyebrow); ?></span>
                <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($wl_heading); ?></h2>
                <ul class="checklist">
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('Same-day provider visits and prescriptions', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('Access Ozempic®, Wegovy®, Zepbound®, and other GLP-1s', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('FSA & HSA eligible with all plans', 'weight-loss-affordable'); ?></li>
                </ul>
                <div class="btn-row" style="margin-top:30px">
                    <?php wla_open_button($wl_cta1, 'btn btn-primary', $first['slug'], 'order'); ?>
                    <?php wla_open_button($wl_cta2, 'btn btn-outline', $first['slug'], 'eligible'); ?>
                </div>
                <p class="fine" style="margin-top:22px;max-width:520px">
                    <?php esc_html_e('*Members on GLP-1 injections reported an average weight loss of 14.9%–20.9% in published clinical trials when combined with a reduced-calorie diet and increased physical activity. Individual results vary.', 'weight-loss-affordable'); ?>
                </p>
            </div>
            <div class="wl-feature__img img-swap">
                <img class="img-swap__base" src="<?php echo esc_url($wl_img); ?>" alt="<?php esc_attr_e('A woman smiling confidently on her personalized weight loss plan', 'weight-loss-affordable'); ?>" loading="lazy">
                <?php if ($wl_hover !== '') : ?>
                    <img class="img-swap__hover" src="<?php echo esc_url($wl_hover); ?>" alt="" loading="lazy">
                <?php endif; ?>
                <div class="wl-feature__chip">
                    <div>
                        <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php esc_html_e('GLP-1 program', 'weight-loss-affordable'); ?></span>
                        <strong style="display:block;font-size:15px"><?php echo esc_html(wla_money($meds[1]['price'] ?? 149)); ?>/mo Semaglutide · <?php echo esc_html(wla_money($meds[0]['price'] ?? 299)); ?>/mo Tirzepatide</strong>
                    </div>
                    <span class="chip chip--mint"><?php echo esc_html($wl_badge); ?></span>
                </div>
            </div>
        </div>

        <div class="tiles">
            <!-- Tile 1: BMI -->
            <div class="tile reveal" data-bmi-tile>
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                        <div>
                            <h3><?php esc_html_e('Check your BMI', 'weight-loss-affordable'); ?></h3>
                            <p class="fine"><?php esc_html_e('Enter your height and weight below', 'weight-loss-affordable'); ?></p>
                        </div>
                        <span class="chip chip--peach" data-bmi-band><?php esc_html_e('Overweight', 'weight-loss-affordable'); ?></span>
                    </div>
                    <div class="bmi-readout" style="margin-top:18px">
                        <div style="display:flex;justify-content:space-between;align-items:baseline">
                            <span class="bmi-value" data-bmi-out>0</span>
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase"><?php esc_html_e('Your BMI', 'weight-loss-affordable'); ?></span>
                        </div>
                        <div class="rainbow"><span class="rainbow__dot" data-bmi-dot style="left:50%"></span></div>
                        <div class="rainbow-scale"><span>18.5</span><span>25</span><span>30</span><span>35+</span></div>
                    </div>
                    <div style="display:grid;gap:12px;margin-top:18px">
                        <div class="field-row">
                            <label class="unit-input"><input type="number" min="3" max="7" value="5" data-bmi-ft aria-label="<?php esc_attr_e('Feet', 'weight-loss-affordable'); ?>"><span>ft</span></label>
                            <label class="unit-input"><input type="number" min="0" max="11" value="6" data-bmi-in aria-label="<?php esc_attr_e('Inches', 'weight-loss-affordable'); ?>"><span>in</span></label>
                        </div>
                        <label class="unit-input"><input type="number" min="80" max="550" value="198" data-bmi-wt aria-label="<?php esc_attr_e('Weight in pounds', 'weight-loss-affordable'); ?>"><span>lbs</span></label>
                        <p class="fine" data-bmi-note></p>
                    </div>
                </div>
                <button type="button" class="btn btn-primary btn-block" data-bmi-open><?php esc_html_e('Calculate BMI & view options', 'weight-loss-affordable'); ?></button>
            </div>

            <!-- Tile 2: looping product video -->
            <div class="tile tile--video reveal">
                <video autoplay loop muted playsinline poster="<?php echo esc_url(wla_eden('usp_pens')); ?>" id="wla-hero-video">
                    <source src="<?php echo esc_url(wla_eden('video_webm')); ?>" type="video/webm">
                    <source src="<?php echo esc_url(wla_eden('video_mp4')); ?>" type="video/mp4">
                </video>
                <div class="overlay">
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <span class="chip" style="background:rgba(255,255,255,.2);color:#fff;backdrop-filter:blur(8px)"><?php esc_html_e('Tailored formulations', 'weight-loss-affordable'); ?></span>
                        <button type="button" class="chip" data-video-toggle="#wla-hero-video" style="background:rgba(255,255,255,.2);color:#fff;border:0;cursor:pointer"><?php esc_html_e('Pause ❚❚', 'weight-loss-affordable'); ?></button>
                    </div>
                    <div>
                        <h3 style="font-size:26px;letter-spacing:-.03em;color:#fff"><?php esc_html_e('Injections, daily tablets & metabolic support', 'weight-loss-affordable'); ?></h3>
                        <p style="color:rgba(255,255,255,.8);font-size:14px;margin-top:10px"><?php esc_html_e('Your provider matches your biology and schedule to the right weekly pen or needle-free pill.', 'weight-loss-affordable'); ?></p>
                        <button type="button" class="btn btn-lime btn-xs" style="margin-top:16px" data-wla-open data-slug="" data-mode="eligible"><?php esc_html_e('Find my match', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow'); ?></button>
                    </div>
                </div>
            </div>

            <!-- Tile 3: projection -->
            <div class="tile reveal" data-wl data-start="210">
                <div>
                    <div class="med-pills" role="group" aria-label="<?php esc_attr_e('Medication', 'weight-loss-affordable'); ?>">
                        <?php foreach ($meds as $i => $m) : ?>
                            <button type="button" class="med-pill<?php echo $i === 0 ? ' is-on' : ''; ?>" data-med data-slug="<?php echo esc_attr($m['slug']); ?>" data-pct="<?php echo esc_attr((string) $m['pct']); ?>" data-price="<?php echo esc_attr((string) $m['price']); ?>"><?php echo esc_html($m['label']); ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="lose-number" style="margin-top:22px">
                        <p class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase"><?php esc_html_e('You could lose', 'weight-loss-affordable'); ?></p>
                        <strong style="display:block;margin-top:6px"><span data-wl-lose>0</span><span style="font-size:22px;color:var(--ink-50);margin-left:6px">lbs</span></strong>
                    </div>
                    <div class="trajectory" style="margin-top:18px">
                        <svg viewBox="0 0 280 92" preserveAspectRatio="none" aria-hidden="true">
                            <defs><linearGradient id="wlArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1fa465" stop-opacity=".32"/><stop offset="100%" stop-color="#1fa465" stop-opacity="0"/></linearGradient></defs>
                            <path d="M10 16 C90 20, 165 62, 270 76 L270 88 L10 88 Z" fill="url(#wlArea)"/>
                            <path d="M10 16 C90 20, 165 62, 270 76" fill="none" stroke="#008060" stroke-width="3.5" stroke-linecap="round"/>
                            <circle cx="10" cy="16" r="5" fill="#111413"/>
                            <circle cx="270" cy="76" r="6" fill="#008060" stroke="#fff" stroke-width="2.5"/>
                        </svg>
                        <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;color:var(--ink-70)">
                            <span data-wl-start></span><span data-wl-goal style="color:var(--brand-dark)"></span>
                        </div>
                    </div>
                    <div style="margin-top:20px">
                        <div style="display:flex;justify-content:space-between;align-items:baseline">
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase"><?php esc_html_e('Starting weight', 'weight-loss-affordable'); ?></span>
                            <strong data-wl-value style="font-size:20px">210</strong>
                        </div>
                        <input type="range" class="range" min="125" max="400" value="210" data-wl-slider aria-label="<?php esc_attr_e('Starting weight', 'weight-loss-affordable'); ?>" style="margin-top:10px">
                    </div>
                </div>
                <button type="button" class="btn btn-green btn-block" data-wl-cta data-wla-open data-slug="<?php echo esc_attr($first['slug']); ?>" data-mode="order"><?php echo esc_html(sprintf(__('Start %1$s (%2$s/mo)', 'weight-loss-affordable'), $first['label'], wla_money($first['price']))); ?></button>
            </div>
        </div>
        <p class="fine" style="text-align:center;margin-top:22px"><?php esc_html_e('Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Charts are for illustrative purposes only.', 'weight-loss-affordable'); ?></p>
    </div>
</section>
