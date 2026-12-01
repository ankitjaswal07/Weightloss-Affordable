<?php
/**
 * Homepage hero: rotating headline, USP row, seven-card bento grid and ticker.
 * Every string, card and image comes from the Homepage Sections editor.
 * Featured cards highlight the two priority categories: weight loss and
 * men's health.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

if (wla_on_home() && !wla_home_visible('hero')) {
    return;
}

$words  = wla_lines(wla_home_field('hero', 'words'));
$suffix = wla_home_field('hero', 'suffix');
$sub    = wla_home_field('hero', 'sub');
$cta1   = wla_home_field('hero', 'cta_primary');
$cta2   = wla_home_field('hero', 'cta_secondary');
$learn  = wla_home_field('hero', 'learn_label');
$hero_bg = wla_home_bg_style('hero');

/* Featured cards — weight loss + men's health first. */
$tall = [
    ['semaglutide', 'card1', wla_home_field('hero', 'card1_image'), wla_home_field('hero', 'card1_hover')],
    ['trt-therapy', 'card2', wla_home_field('hero', 'card2_image'), wla_home_field('hero', 'card2_hover')],
    ['tirzepatide', 'card3', wla_home_field('hero', 'card3_image'), wla_home_field('hero', 'card3_hover')],
];
/* Small cards — GLP-1 pills, men's fertility, metabolic support, labs. */
$subs = [
    ['wegovy-pills',    'sub1', wla_home_field('hero', 'sub1_image')],
    ['enclomiphene',    'sub2', wla_home_field('hero', 'sub2_image')],
    ['b12-injection',   'sub3', wla_home_field('hero', 'sub3_image')],
    ['all-lab-tests',   'sub4', wla_home_field('hero', 'sub4_image')],
];
$ticker = wla_lines(wla_home_field('hero', 'ticker'));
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
                    <li><img src="<?php echo esc_url(wla_eden('usp_people')); ?>" alt=""><?php echo esc_html(wla_home_field('hero', 'usp_1')); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('usp_truck')); ?>" alt=""><?php echo esc_html(wla_home_field('hero', 'usp_2')); ?></li>
                    <li><img src="<?php echo esc_url(wla_eden('usp_shield')); ?>" alt=""><?php echo esc_html(wla_home_field('hero', 'usp_3')); ?></li>
                </ul>
                <div class="btn-row">
                    <?php wla_open_button($cta1, 'btn btn-primary', '', 'consult'); ?>
                    <?php wla_open_button($cta2, 'btn btn-outline', '', 'eligible'); ?>
                </div>
            </div>
        </div>

        <div class="hero__bento">
            <div class="hero__top">
                <?php foreach ($tall as [$slug, $key, $img, $hover]) :
                    $t = wla_get_treatment_by_slug($slug);
                    if (!$t) {
                        continue;
                    }
                    $top  = wla_home_field('hero', $key . '_top');
                    $main = wla_home_field('hero', $key . '_main');
                    $line = wla_home_field('hero', $key . '_sub');
                    ?>
                    <a class="tall-card reveal" href="<?php echo esc_url($t['permalink']); ?>">
                        <img class="base" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy">
                        <img class="hover" src="<?php echo esc_url($hover); ?>" alt="" loading="lazy">
                        <span class="pill-light"><?php echo esc_html(sprintf(__('From %s/mo', 'weight-loss-affordable'), wla_money($t['price']))); ?></span>
                        <div>
                            <h2><?php if ($top !== '') : ?><span style="display:block"><?php echo esc_html($top); ?></span><?php endif; ?><span style="display:block"><?php echo esc_html($main); ?></span></h2>
                            <p><?php echo esc_html($line); ?></p>
                        </div>
                        <span class="learn"><?php echo esc_html($learn); ?> <?php echo wla_icon('arrow'); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="hero__sub">
                <?php foreach ($subs as [$slug, $key, $img]) :
                    $t = wla_get_treatment_by_slug($slug);
                    if (!$t) {
                        continue;
                    }
                    ?>
                    <a class="sub-card reveal" href="<?php echo esc_url($t['permalink']); ?>">
                        <div>
                            <h3><?php echo esc_html(wla_home_field('hero', $key . '_title')); ?></h3>
                            <p><?php echo esc_html(wla_home_field('hero', $key . '_line')); ?></p>
                        </div>
                        <span class="from"><?php echo esc_html(sprintf(__('From %s/mo', 'weight-loss-affordable'), wla_money($t['price']))); ?></span>
                        <img class="thumb" src="<?php echo esc_url($img); ?>" alt="" loading="lazy">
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
