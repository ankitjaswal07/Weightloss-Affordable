<?php
/**
 * Search results: treatments first, then pages and posts.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$term = get_search_query();
$treatments = $term !== '' ? wla_query_treatments(['search' => $term]) : [];
?>
<section class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'weight-loss-affordable'); ?></a><span>/</span><span style="color:var(--ink)"><?php esc_html_e('Search', 'weight-loss-affordable'); ?></span></nav>
        <h1 class="h-display" style="margin-top:20px"><?php printf(esc_html__('Results for “%s”', 'weight-loss-affordable'), esc_html($term)); ?></h1>
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="margin-top:22px;max-width:560px">
            <input type="search" class="input" name="s" value="<?php echo esc_attr($term); ?>" placeholder="<?php esc_attr_e('Search treatments and pages…', 'weight-loss-affordable'); ?>">
        </form>
    </div>
</section>
<section class="section section--paper" style="padding-top:24px">
    <div class="wrap">
        <?php if ($treatments) : ?>
            <h2 class="h-section"><?php esc_html_e('Treatments', 'weight-loss-affordable'); ?></h2>
            <div class="grid-cards is-4">
                <?php foreach ($treatments as $t) : get_template_part('template-parts/treatment/card', null, ['t' => $t]); endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            <h2 class="h-section" style="margin-top:56px"><?php esc_html_e('Pages & articles', 'weight-loss-affordable'); ?></h2>
            <ul style="margin-top:20px;display:grid;gap:12px">
                <?php while (have_posts()) : the_post(); ?>
                    <li class="card" style="padding:20px 24px"><a href="<?php the_permalink(); ?>" style="font-weight:700;font-size:18px"><?php the_title(); ?></a></li>
                <?php endwhile; ?>
            </ul>
        <?php elseif (!$treatments) : ?>
            <p class="lead"><?php esc_html_e('No results. Try another search or browse all treatments.', 'weight-loss-affordable'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
