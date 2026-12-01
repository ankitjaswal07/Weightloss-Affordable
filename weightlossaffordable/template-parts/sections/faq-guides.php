<?php
/**
 * Searchable FAQ (editable through the theme options FAQ list, falling back to defaults)
 * and the three visual guide cards linking to live category archives.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$faqs = [
    [__('Is this legitimate medical care, or just a storefront?', 'weight-loss-affordable'), __('It is real medical care. Clinical services are provided by an independent licensed telehealth partner. Your physician holds a license in your state and prescribes only when treatment is medically appropriate. Prescriptions are filled by US-licensed pharmacies.', 'weight-loss-affordable')],
    [__('What states do you serve?', 'weight-loss-affordable'), __('Our clinical partner is licensed in all 50 states. Every program, from weight loss to healthy aging, peptides, hormones and labwork, is available nationwide.', 'weight-loss-affordable')],
    [__('Do you take insurance?', 'weight-loss-affordable'), __('No, and you do not need it. Every treatment is available at a flat self-pay price. You can use an HSA or FSA card for most visits and prescriptions, and payment plans are available through Sezzle.', 'weight-loss-affordable')],
    [__('What medications do your clinicians prescribe?', 'weight-loss-affordable'), __('Partner physicians may prescribe FDA-approved medications such as Wegovy®, Zepbound®, Ozempic® and Mounjaro®, plus compounded alternatives, peptide therapies, and medications that support metabolism, recovery or performance, based on clinical suitability. Compounded medications are not reviewed or approved by the FDA for safety or effectiveness.', 'weight-loss-affordable')],
    [__("What is the 'Same Price at Every Dose' guarantee?", 'weight-loss-affordable'), __('Pricing stays consistent for every dose of a given medication rather than rising as you titrate. Same-dose pricing may not apply during promotional periods or discounts.', 'weight-loss-affordable')],
    [__('Do plans include the provider visit and shipping?', 'weight-loss-affordable'), __('Yes. Your first 15-minute video consultation is free, and prescribed medication ships free in discreet, temperature-controlled packaging, usually within 24 to 48 hours.', 'weight-loss-affordable')],
    [__('How does the online ordering work?', 'weight-loss-affordable'), __('This site helps you explore treatments, check your BMI and compare pricing. When you are ready to order or book, you are handed to our licensed third-party telehealth partner to complete your video visit and receive any prescription.', 'weight-loss-affordable')],
];

$fq_heading = wla_hf('faq', 'heading', __('Frequently asked questions', 'weight-loss-affordable'));
$fq_sub     = wla_hf('faq', 'sub', __('Everything you need to know about GLP-1 weight loss, longevity care and booking your free first visit.', 'weight-loss-affordable'));
$fq_cta     = wla_hf('faq', 'cta_primary', __('Speak with a care expert free →', 'weight-loss-affordable'));
$fq_bg      = wla_home_bg_class('faq');

$guides = [
    [__('Weight Loss', 'weight-loss-affordable'), __('Explore personalized weight loss treatments, plans and advice.', 'weight-loss-affordable'), wla_eden('guide_wl'), 'weight-loss'],
    [__('Healthy Aging', 'weight-loss-affordable'), __('Boost cellular energy and learn about healthy aging treatments.', 'weight-loss-affordable'), wla_eden('guide_aging'), 'longevity'],
    [__('Hormones & Vitality', 'weight-loss-affordable'), __('Restore balance with TRT, perimenopause, PCOS and peptide care.', 'weight-loss-affordable'), wla_eden('guide_hormones'), 'mens-health'],
];
?>
<section id="faq" class="section <?php echo esc_attr($fq_bg ?: 'section--paper-2'); ?>">
    <div class="wrap">
        <div class="faq-wrap">
            <div class="reveal">
                <h2 class="h-section"><?php echo esc_html($fq_heading); ?></h2>
                <p class="lead" style="margin-top:16px"><?php echo esc_html($fq_sub); ?></p>
                <div class="btn-row" style="margin-top:26px">
                    <?php wla_open_button($fq_cta, 'btn btn-primary', '', 'consult'); ?>
                </div>
                <p class="fine" style="margin-top:16px"><?php echo esc_html(wla_phone()); ?></p>
            </div>
            <div>
                <?php get_template_part('template-parts/faq', null, ['items' => array_map(static fn($f) => ['q' => $f[0], 'a' => $f[1]], $faqs), 'search' => true]); ?>
            </div>
        </div>

        <div class="guides" style="margin-top:88px">
            <?php foreach ($guides as [$title, $copy, $img, $cat]) :
                $term = get_term_by('slug', $cat, 'treatment_category');
                $href = $term ? get_term_link($term) : get_post_type_archive_link('treatment');
                ?>
                <a class="guide reveal" href="<?php echo esc_url($href); ?>">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                    <p><?php echo esc_html($copy); ?></p>
                    <span class="pill-w"><?php echo esc_html($title); ?> <?php echo wla_icon('arrow_up'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
