<?php
/**
 * "Completely online" USP carousel followed by the clinical experts carousel.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$usps = [
    [wla_home_field('experts', 'usp1_title'), wla_home_field('experts', 'usp1_body'), wla_home_field('experts', 'usp1_image')],
    [wla_home_field('experts', 'usp2_title'), wla_home_field('experts', 'usp2_body'), wla_home_field('experts', 'usp2_image')],
    [wla_home_field('experts', 'usp3_title'), wla_home_field('experts', 'usp3_body'), wla_home_field('experts', 'usp3_image')],
    [wla_home_field('experts', 'usp4_title'), wla_home_field('experts', 'usp4_body'), wla_home_field('experts', 'usp4_image')],
    [wla_home_field('experts', 'usp5_title'), wla_home_field('experts', 'usp5_body'), wla_home_field('experts', 'usp5_image')],
];

$doctors = [
    [wla_home_field('experts', 'doc1_name'), wla_home_field('experts', 'doc1_role'), wla_home_field('experts', 'doc1_bio'), wla_eden('doc_chen'), [[wla_eden('school_miami'), 'University of Miami Miller School of Medicine'], [wla_eden('school_einstein'), 'Albert Einstein College of Medicine']]],
    [wla_home_field('experts', 'doc2_name'), wla_home_field('experts', 'doc2_role'), wla_home_field('experts', 'doc2_bio'), wla_eden('doc_emch'), [[wla_eden('school_mercer'), 'Mercer University School of Pharmacy'], [wla_eden('school_csu'), 'Columbus State University']]],
    [wla_home_field('experts', 'doc3_name'), wla_home_field('experts', 'doc3_role'), wla_home_field('experts', 'doc3_bio'), wla_eden('doc_bennett'), [[wla_eden('school_upstate'), 'Upstate Medical University'], [wla_eden('school_cornell'), 'Cornell University']]],
    [wla_home_field('experts', 'doc4_name'), wla_home_field('experts', 'doc4_role'), wla_home_field('experts', 'doc4_bio'), wla_eden('doc_lee'), [[wla_eden('school_pitt'), 'University of Pittsburgh']]],
];
$ux_eyebrow = wla_home_field('experts', 'eyebrow');
$ux_heading = wla_home_field('experts', 'heading');
$ux_team    = wla_home_field('experts', 'team_heading');
$ux_team_eyebrow = wla_home_field('experts', 'team_eyebrow');
$ux_cta     = wla_home_field('experts', 'cta_primary');
$ux_cta2    = wla_home_field('experts', 'cta_secondary');
$ux_disclaimer = wla_home_field('experts', 'disclaimer');
$ux_bg      = wla_home_bg_class('experts') ?: 'section--paper-2';
if (wla_on_home() && !wla_home_visible('experts')) {
    return;
}


?>
<section class="section <?php echo esc_attr($ux_bg); ?>">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--mint"><?php echo esc_html($ux_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($ux_heading); ?></h2>
            <div class="btn-row" style="justify-content:center;margin-top:24px">
                <?php wla_open_button($ux_cta, 'btn btn-primary', '', 'consult'); ?>
                <?php wla_open_button($ux_cta2, 'btn btn-outline', '', 'eligible'); ?>
            </div>
        </div>

        <div class="carousel reveal" data-carousel style="margin-top:44px">
            <div class="carousel__track">
                <?php foreach ($usps as [$title, $body, $img]) : ?>
                    <article class="usp-card">
                        <img src="<?php echo esc_url($img); ?>" alt="" loading="lazy">
                        <h3><?php echo esc_html($title); ?></h3>
                        <p><?php echo esc_html($body); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="carousel__nav">
                <button type="button" class="round-btn" data-carousel-prev aria-label="<?php esc_attr_e('Previous', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_prev')); ?>" alt=""></button>
                <button type="button" class="round-btn" data-carousel-next aria-label="<?php esc_attr_e('Next', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_next')); ?>" alt=""></button>
            </div>
        </div>
        <p class="fine" style="margin-top:14px;max-width:760px"><?php echo esc_html($ux_disclaimer); ?></p>
    </div>
</section>

<section id="team" class="section section--paper-3">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--white"><?php echo esc_html($ux_team_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($ux_team); ?></h2>
        </div>
        <div class="carousel reveal" data-carousel style="margin-top:44px">
            <div class="carousel__track">
                <?php foreach ($doctors as [$name, $role, $bio, $img, $schools]) : ?>
                    <article class="expert">
                        <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
                        <div class="expert__body">
                            <h3><?php echo esc_html($name); ?></h3>
                            <p class="role"><?php echo esc_html($role); ?></p>
                            <p><?php echo esc_html($bio); ?></p>
                            <ul>
                                <?php foreach ($schools as [$logo, $school]) : ?>
                                    <li><img src="<?php echo esc_url($logo); ?>" alt=""><?php echo esc_html($school); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="carousel__nav">
                <button type="button" class="round-btn" data-carousel-prev aria-label="<?php esc_attr_e('Previous', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_prev')); ?>" alt=""></button>
                <button type="button" class="round-btn" data-carousel-next aria-label="<?php esc_attr_e('Next', 'weight-loss-affordable'); ?>"><img src="<?php echo esc_url(wla_eden('arrow_next')); ?>" alt=""></button>
            </div>
        </div>
    </div>
</section>
