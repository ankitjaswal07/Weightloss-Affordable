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

if (wla_on_home() && !wla_home_visible('faq')) {
    return;
}

/* Every question/answer and guide card comes from the Homepage editor. */
$faqs = [];
for ($i = 1; $i <= 7; $i++) {
    $faqs[] = [
        wla_home_field('faq', 'faq' . $i . '_q'),
        wla_home_field('faq', 'faq' . $i . '_a'),
    ];
}

$fq_heading = wla_home_field('faq', 'heading');
$fq_sub     = wla_home_field('faq', 'sub');
$fq_cta     = wla_home_field('faq', 'cta_primary');
$fq_phone   = wla_home_field('faq', 'phone_line');
$fq_bg      = wla_home_bg_class('faq');

$guides = [
    [wla_home_field('faq', 'guide1_title'), wla_home_field('faq', 'guide1_copy'), wla_home_field('faq', 'guide1_image'), wla_home_field('faq', 'guide1_link')],
    [wla_home_field('faq', 'guide2_title'), wla_home_field('faq', 'guide2_copy'), wla_home_field('faq', 'guide2_image'), wla_home_field('faq', 'guide2_link')],
    [wla_home_field('faq', 'guide3_title'), wla_home_field('faq', 'guide3_copy'), wla_home_field('faq', 'guide3_image'), wla_home_field('faq', 'guide3_link')],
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
                <p class="fine" style="margin-top:16px"><?php echo esc_html($fq_phone); ?></p>
            </div>
            <div>
                <?php get_template_part('template-parts/faq', null, ['items' => array_map(static fn($f) => ['q' => $f[0], 'a' => $f[1]], $faqs), 'search' => true]); ?>
            </div>
        </div>

        <div class="guides" style="margin-top:48px">
            <?php foreach ($guides as [$title, $copy, $img, $href]) : ?>
                <a class="guide reveal" href="<?php echo esc_url($href); ?>">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                    <p><?php echo esc_html($copy); ?></p>
                    <span class="pill-w"><?php echo esc_html($title); ?> <?php echo wla_icon('arrow_up'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
