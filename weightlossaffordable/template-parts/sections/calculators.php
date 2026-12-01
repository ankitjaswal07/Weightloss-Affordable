<?php
/**
 * Six interactive health calculators (BMI, BMR, TDEE, calorie target, protein, carbs)
 * with a live macro dashboard, matched Heally treatment and a save-plan form.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$tabs = [
    'bmi'     => 'BMI',
    'bmr'     => 'BMR',
    'tdee'    => 'TDEE',
    'calorie' => __('Calorie deficit', 'weight-loss-affordable'),
    'protein' => __('Protein', 'weight-loss-affordable'),
    'carb'    => __('Daily carbs', 'weight-loss-affordable'),
];
$rec = wla_get_treatment_by_slug('tirzepatide');

$ca_eyebrow = wla_hf('calculators', 'eyebrow', __('Interactive metabolic suite', 'weight-loss-affordable'));
$ca_heading = wla_hf('calculators', 'heading', __('6 clinical health calculators, personalized to your body', 'weight-loss-affordable'));
$ca_sub     = wla_hf('calculators', 'sub', __('Switch between BMI, BMR, TDEE, calorie deficit, protein and carb targets, then save your numbers before meeting your physician.', 'weight-loss-affordable'));
$ca_bg      = wla_home_bg_class('calculators');
?>
<section id="calculators" class="section <?php echo esc_attr($ca_bg); ?>">
    <div class="wrap">
        <div class="reveal" style="max-width:780px">
            <span class="eyebrow"><?php echo esc_html($ca_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:16px"><?php echo esc_html($ca_heading); ?></h2>
            <p class="lead" style="margin-top:14px"><?php echo esc_html($ca_sub); ?></p>
        </div>

        <div data-calc>
            <div class="calc-tabs" role="tablist">
                <?php $first = true; foreach ($tabs as $key => $label) : ?>
                    <button type="button" class="calc-tab<?php echo $first ? ' is-on' : ''; ?>" data-calc-tab="<?php echo esc_attr($key); ?>" role="tab"><?php echo esc_html($label); ?> <?php esc_html_e('Calculator', 'weight-loss-affordable'); ?></button>
                <?php $first = false; endforeach; ?>
            </div>

            <div class="calc">
                <div class="calc-panel reveal">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                        <div>
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php esc_html_e('Inputs', 'weight-loss-affordable'); ?></span>
                            <h3 style="font-size:22px;letter-spacing:-.02em;margin-top:4px"><?php esc_html_e('Your body stats', 'weight-loss-affordable'); ?></h3>
                        </div>
                        <div class="seg">
                            <button type="button" data-calc-sex="female" class="is-on"><?php esc_html_e('Female', 'weight-loss-affordable'); ?></button>
                            <button type="button" data-calc-sex="male"><?php esc_html_e('Male', 'weight-loss-affordable'); ?></button>
                        </div>
                    </div>

                    <div style="margin-top:26px">
                        <div class="slider-row">
                            <div class="slider-row__head"><span><?php esc_html_e('Height', 'weight-loss-affordable'); ?></span><span data-calc-h-val></span></div>
                            <input type="range" class="range" min="54" max="80" value="66" data-calc-h aria-label="<?php esc_attr_e('Height in inches', 'weight-loss-affordable'); ?>">
                        </div>
                        <div class="slider-row">
                            <div class="slider-row__head"><span><?php esc_html_e('Current weight', 'weight-loss-affordable'); ?></span><span data-calc-w-val></span></div>
                            <input type="range" class="range" min="105" max="400" value="204" data-calc-w aria-label="<?php esc_attr_e('Weight in pounds', 'weight-loss-affordable'); ?>">
                        </div>
                        <div class="slider-row">
                            <div class="slider-row__head"><span><?php esc_html_e('Age', 'weight-loss-affordable'); ?></span><span data-calc-a-val></span></div>
                            <input type="range" class="range" min="18" max="80" value="38" data-calc-a aria-label="<?php esc_attr_e('Age', 'weight-loss-affordable'); ?>">
                        </div>
                        <div class="field-row" style="margin-top:6px">
                            <label class="field"><span class="field__label"><?php esc_html_e('Activity level', 'weight-loss-affordable'); ?></span>
                                <select class="select" data-calc-act>
                                    <option value="1.2"><?php esc_html_e('Sedentary (desk job)', 'weight-loss-affordable'); ?></option>
                                    <option value="1.375" selected><?php esc_html_e('Lightly active (1–2 workouts/wk)', 'weight-loss-affordable'); ?></option>
                                    <option value="1.55"><?php esc_html_e('Moderately active (3–5 workouts/wk)', 'weight-loss-affordable'); ?></option>
                                    <option value="1.725"><?php esc_html_e('Very active (6–7 workouts/wk)', 'weight-loss-affordable'); ?></option>
                                </select>
                            </label>
                            <label class="field"><span class="field__label"><?php esc_html_e('Daily calorie deficit', 'weight-loss-affordable'); ?></span>
                                <select class="select" data-calc-def>
                                    <option value="250"><?php esc_html_e('Gentle (−250 kcal/day)', 'weight-loss-affordable'); ?></option>
                                    <option value="500" selected><?php esc_html_e('Standard (−500 kcal/day)', 'weight-loss-affordable'); ?></option>
                                    <option value="750"><?php esc_html_e('Accelerated (−750 kcal/day)', 'weight-loss-affordable'); ?></option>
                                </select>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="calc-result reveal">
                    <div>
                        <span class="chip chip--lime"><?php esc_html_e('Live result', 'weight-loss-affordable'); ?></span>
                        <p class="big" data-calc-big style="margin-top:18px">0</p>
                        <p style="color:rgba(255,255,255,.75);margin-top:10px;font-size:14px" data-calc-note></p>
                    </div>
                    <div class="metric-grid">
                        <div class="metric"><small>BMR</small><strong data-m-bmr>—</strong></div>
                        <div class="metric"><small>TDEE</small><strong data-m-tdee>—</strong></div>
                        <div class="metric"><small><?php esc_html_e('Target', 'weight-loss-affordable'); ?></small><strong data-m-target style="color:var(--lime)">—</strong></div>
                        <div class="metric"><small><?php esc_html_e('Protein', 'weight-loss-affordable'); ?></small><strong data-m-protein style="color:var(--sky)">—</strong></div>
                        <div class="metric"><small><?php esc_html_e('Carbs', 'weight-loss-affordable'); ?></small><strong data-m-carbs style="color:var(--peach)">—</strong></div>
                        <div class="metric"><small><?php esc_html_e('Fats', 'weight-loss-affordable'); ?></small><strong data-m-fat style="color:var(--coral)">—</strong></div>
                    </div>
                    <div style="background:rgba(255,255,255,.1);border-radius:20px;padding:16px;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
                        <div>
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--lime)"><?php esc_html_e('Matched protocol', 'weight-loss-affordable'); ?></span>
                            <strong style="display:block;font-size:17px" data-calc-rec><?php echo esc_html($rec ? $rec['name'] . ' · ' . wla_money($rec['price']) . '/mo' : ''); ?></strong>
                        </div>
                        <button type="button" class="btn btn-lime btn-xs" data-calc-rec-btn data-wla-open data-slug="<?php echo esc_attr($rec['slug'] ?? ''); ?>" data-mode="order"><?php esc_html_e('Start plan', 'weight-loss-affordable'); ?> →</button>
                    </div>
                    <form class="save-form" data-calc-save>
                        <input type="hidden" data-calc-summary>
                        <input type="hidden" data-calc-payload>
                        <input type="email" placeholder="<?php esc_attr_e('Enter email to save your numbers…', 'weight-loss-affordable'); ?>" required aria-label="<?php esc_attr_e('Email', 'weight-loss-affordable'); ?>">
                        <button type="submit" class="btn btn-white btn-sm"><?php esc_html_e('Save plan', 'weight-loss-affordable'); ?></button>
                        <p class="fine" data-calc-msg hidden style="color:var(--danger);width:100%;margin:0"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
