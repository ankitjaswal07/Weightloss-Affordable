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
    [__('24/7 provider support', 'weight-loss-affordable'), __('Direct messaging and 15-minute video check-ins with licensed clinicians', 'weight-loss-affordable'), wla_eden('usp_support')],
    [__('Easily manage treatments', 'weight-loss-affordable'), __('Refills, dose adjustments and lab results in one secure patient portal', 'weight-loss-affordable'), wla_eden('usp_app')],
    [__('Access to FDA-approved medication options', 'weight-loss-affordable'), __('Wegovy®, Zepbound®, Ozempic®, Mounjaro® and clearly labeled compounded options', 'weight-loss-affordable'), wla_eden('usp_pens')],
    [__('Free expedited shipping', 'weight-loss-affordable'), __('Discreet, temperature-controlled delivery in 24–48 hours from US pharmacies', 'weight-loss-affordable'), wla_eden('usp_box')],
    [__('100-biomarker at-home labs', 'weight-loss-affordable'), __('Know your metabolic and hormonal baseline before changing a thing', 'weight-loss-affordable'), wla_img('/images/lab-kit.jpg')],
];

$doctors = [
    ['Dr. Halland Chen, M.D.', __('Chief Medical Innovation Advisor', 'weight-loss-affordable'), __('Longevity medicine, regenerative medicine, NAD therapy, functional medicine and anti-aging.', 'weight-loss-affordable'), wla_eden('doc_chen'), [[wla_eden('school_miami'), 'University of Miami Miller School of Medicine'], [wla_eden('school_einstein'), 'Albert Einstein College of Medicine']]],
    ['Dr. Rebecca Emch, Pharm.D.', __('VP of Pharmacy Standards', 'weight-loss-affordable'), __('Non-sterile compounding oversight, functional medicine, telehealth pharmacy operations and regulatory compliance.', 'weight-loss-affordable'), wla_eden('doc_emch'), [[wla_eden('school_mercer'), 'Mercer University School of Pharmacy'], [wla_eden('school_csu'), 'Columbus State University']]],
    ['Dr. Matthew Bennett, M.D.', __('Medical Advisory Board', 'weight-loss-affordable'), __('Anti-aging and regenerative medicine, metabolic health, nutrition and movement science.', 'weight-loss-affordable'), wla_eden('doc_bennett'), [[wla_eden('school_upstate'), 'Upstate Medical University'], [wla_eden('school_cornell'), 'Cornell University']]],
    ['Dr. William Lee, M.D.', __('Medical Advisory Board', 'weight-loss-affordable'), __('Cardiology, metabolic health, chronic disease prevention and lifestyle-based care.', 'weight-loss-affordable'), wla_eden('doc_lee'), [[wla_eden('school_pitt'), 'University of Pittsburgh']]],
];
$ux_eyebrow = wla_hf('experts', 'eyebrow', __('100% online care', 'weight-loss-affordable'));
$ux_heading = wla_hf('experts', 'heading', __('Completely online on your schedule', 'weight-loss-affordable'));
$ux_team    = wla_hf('experts', 'team_heading', __('Trusted by leading medical experts, personalized to you', 'weight-loss-affordable'));
$ux_cta     = wla_hf('experts', 'cta_primary', __('Get started', 'weight-loss-affordable'));
$ux_bg      = wla_home_bg_class('experts') ?: 'section--paper-2';
?>
<section class="section <?php echo esc_attr($ux_bg); ?>">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--mint"><?php echo esc_html($ux_eyebrow); ?></span>
            <h2 class="h-section" style="margin-top:18px"><?php echo esc_html($ux_heading); ?></h2>
            <div class="btn-row" style="justify-content:center;margin-top:24px">
                <?php wla_open_button($ux_cta, 'btn btn-primary', '', 'consult'); ?>
                <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline', '', 'eligible'); ?>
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
        <p class="fine" style="margin-top:14px;max-width:760px"><?php esc_html_e('Compounded medications are not FDA-approved. Prescriptions are issued only after an online consultation with an independent licensed Heally provider. Medications are dispensed by state-licensed pharmacies.', 'weight-loss-affordable'); ?></p>
    </div>
</section>

<section id="team" class="section section--paper-3">
    <div class="wrap">
        <div class="nad-head reveal">
            <span class="eyebrow eyebrow--white"><?php esc_html_e('Clinical oversight', 'weight-loss-affordable'); ?></span>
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
