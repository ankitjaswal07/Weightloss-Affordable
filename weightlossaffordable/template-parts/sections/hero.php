<?php
/**
 * Homepage hero: rotating headline, USP row, seven-card bento grid and marquee.
 * Headline words, suffix and subheadline come from Theme Options.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$words = wla_lines((string) wla_opt('home_hero_words', "Weight Loss\nMuscle growth\nAnti-aging\nHormones\nLab testing\nLongevity"));
$suffix = (string) wla_opt('home_hero_suffix', 'tailored to you');
$sub    = wla_hf('hero', 'sub', (string) wla_opt('home_hero_sub', 'Look, feel and perform your best every day.'));
$cta_primary   = wla_hf('hero', 'cta_primary', __('Get started', 'weight-loss-affordable'));
$cta_secondary = wla_hf('hero', 'cta_secondary', __("See if you're eligible", 'weight-loss-affordable'));
$hero_img      = wla_hf('hero', 'image');
$hero_hover    = wla_hf('hero', 'hover_image');
$hero_bg       = wla_home_bg_style('hero');

$tall = [
    ['semaglutide', 'Personalized', 'GLP-1 Treatments', 'for weight loss', 'hero_1', 'hero_1_hover'],
    ['sermorelin', '', 'Sermorelin', 'for muscle & recovery support', 'hero_2', 'hero_2_hover'],
    ['nad-injection', '', 'NAD+', 'for energy and longevity', 'hero_3', 'hero_3_hover'],
];
$subs = [
    ['b12-injection', 'B12 + Metabolic', 'for mood and energy', 'sub_1', 'sub_1_shadow'],
    ['perimenopause-treatment', 'Hormone Therapy', 'for women & men', 'sub_2', 'sub_2_shadow'],
    ['glutathione-injection', 'Glutathione', 'for antioxidant support', 'sub_3', 'sub_3_shadow'],
    ['all-lab-tests', '100-Biomarker Labs', 'doctor-reviewed baseline', 'sub_4', 'sub_4_shadow'],
];
$ticker = [
    __('250,000+ patients served', 'weight-loss-affordable'), __('Personalized support', 'weight-loss-affordable'),
    __('100% entirely online', 'weight-loss-affordable'), __('FSA & HSA eligible', 'weight-loss-affordable'),
    __('Free & discreet shipping with all plans', 'weight-loss-affordable'), __('FDA-registered labs', 'weight-loss-affordable'),
    __('24/7 provider messaging', 'weight-loss-affordable'), __('Customized to your needs', 'weight-loss-affordable'),
    __('Same-day provider visits & prescriptions', 'weight-loss-affordable'), __('Compounded in the USA', 'weight-loss-affordable'),
];
?>
<section class="hero" <?php echo $hero_bg !== '' ? 'style="' . esc_attr($hero_bg) . '"' : ''; ?>>
    <div class="wrap">
        <div class="hero__head">
            <div>
                <h1 class="hero__title">
                    <span class="hero__rotor" aria-live="polite"><span class="hero__rotor-word" data-rotor="<?php echo esc_attr(wp_json_encode($words)); ?>"><?php echo esc_html($words[0] ?? ''); ?></span></span>
                    <span class="hero__tail"><?php echo esc_html($suffix); ?></span>
                </h1>
                <p class="lead" style="margin-top:16px;font-size:19px"><?php echo esc_html($sub); ?></p>
            </div>
            <div style="display:flex;flex-direction:column;gap:18px;align-items:flex-start">
                <ul class="hero__usps">
                    <li><img src="<?php echo esc_url(wla_eden('usp_people')); ?>" alt=""><?php esc_html_e('250,000+ patients served', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('usp_truck')); ?>" alt=""><?php esc_html_e('Free expedited shipping', 'weight-loss-affordable'); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('usp_shield')); ?>" alt=""><?php esc_html_e('FSA & HSA eligible with all plans', 'weight-loss-affordable'); ?></li>
                </ul>
                <div class="btn-row">
                    <?php wla_open_button($cta_primary, 'btn btn-primary', '', 'consult'); ?>
                    <?php wla_open_button($cta_secondary, 'btn btn-outline', '', 'eligible'); ?>
                </div>
            </div>
        </div>

        <div class="hero__bento">
            <div class="hero__top">
                <?php foreach ($tall as $i => [$slug, $top, $main, $sub_line, $img, $hover]) :
                    $t = wla_get_treatment_by_slug($slug);
                    if (!$t) continue;
                    $base_url  = ($i === 0 && $hero_img !== '') ? $hero_img : wla_eden($img);
                    $hover_url = ($i === 0 && $hero_hover !== '') ? $hero_hover : wla_eden($hover);
                    ?>
                    <a class="tall-card reveal" href="<?php echo esc_url($t['permalink']); ?>">
                        <img class="base" src="<?php echo esc_url($base_url); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy">
                        <img class="hover" src="<?php echo esc_url($hover_url); ?>" alt="" loading="lazy">
                        <span class="pill-light">From <?php echo esc_html(wla_money($t['price'])); ?>/mo</span>
                        <div>
                            <h2><?php if ($top) : ?><span style="display:block"><?php echo esc_html($top); ?></span><?php endif; ?><span style="display:block"><?php echo esc_html($main); ?></span></h2>
                            <p><?php echo esc_html($sub_line); ?></p>
                        </div>
                        <span class="learn">Learn More <?php echo wla_icon('arrow'); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="hero__sub">
                <?php foreach ($subs as [$slug, $title, $line, $img, $shadow]) :
                    $t = wla_get_treatment_by_slug($slug);
                    if (!$t) continue;
                    ?>
                    <a class="sub-card reveal" href="<?php echo esc_url($t['permalink']); ?>">
                        <div>
                            <h3><?php echo esc_html($title); ?></h3>
                            <p><?php echo esc_html($line); ?></p>
                        </div>
                        <span class="from">From <?php echo esc_html(wla_money($t['price'])); ?>/mo</span>
                        <img class="thumb" src="<?php echo esc_url(wla_eden($img)); ?>" alt="" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="marquee" aria-hidden="true">
        <div class="marquee__track">
            <?php foreach ([0, 1] as $dup) : foreach ($ticker as $item) : ?>
                <span class="marquee__item"><?php echo esc_html($item); ?></span>
            <?php endforeach; endforeach; ?>
        </div>
    </div>
</section>
