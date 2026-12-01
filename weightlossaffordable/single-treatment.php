<?php
/**
 * Single treatment (Advanced Treatment CPT). Layout is chosen per post via the
 * "Single Treatment Template" field (clinical-flagship, conversion-split, diagnostic-kit).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $t = wla_treatment(get_the_ID());
    $related = $t['related'] ? wla_query_treatments(['category' => '']) : [];
    $by_slug = [];
    foreach ($related as $r) {
        $by_slug[$r['slug']] = $r;
    }
    $picks = [];
    foreach ($t['related'] as $slug) {
        if (isset($by_slug[$slug]) && $slug !== $t['slug']) {
            $picks[] = $by_slug[$slug];
        }
    }
    if (count($picks) < 3) {
        foreach (wla_query_treatments(['category' => $t['category'], 'per_page' => 6]) as $r) {
            if ($r['slug'] !== $t['slug'] && count($picks) < 3 && !in_array($r['slug'], array_column($picks, 'slug'), true)) {
                $picks[] = $r;
            }
        }
    }
    ?>

    <section class="page-hero" style="padding-bottom:0;background:none"></section>
    <?php get_template_part('template-parts/treatment/hero', null, ['t' => $t]); ?>
    <?php get_template_part('template-parts/treatment/body', null, ['t' => $t]); ?>

    <section class="section section--paper-2">
        <div class="wrap">
            <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px">
                <h2 class="h-section"><?php esc_html_e('Alternatives worth comparing', 'weight-loss-affordable'); ?></h2>
                <a class="btn btn-outline btn-sm" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php printf(esc_html__('All %d treatments', 'weight-loss-affordable'), count(wla_query_treatments())); ?></a>
            </div>
            <div class="grid-cards is-4">
                <?php foreach (array_slice($picks, 0, 3) as $i => $r) :
                    get_template_part('template-parts/treatment/card', null, ['t' => $r, 'flip' => true, 'compare' => true]);
                endforeach; ?>
            </div>
        </div>
    </section>

    <?php get_template_part('template-parts/booking-band', null, ['t' => $t]); ?>

    <?php
endwhile;

get_footer();
