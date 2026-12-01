<?php
/**
 * Default page. If the page has a "Page Layout Template" set, the layout engine renders it;
 * otherwise the standard editor content is shown in the theme's page shell.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    $layout = wla_page_layout_key(get_the_ID());
    if ($layout !== '') {
        wla_render_page_layout(get_the_ID(), $layout);
        continue;
    }
    ?>
    <section class="page-hero">
        <div class="wrap" style="max-width:920px">
            <nav class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'weight-loss-affordable'); ?></a><span>/</span><span style="color:var(--ink)"><?php the_title(); ?></span></nav>
            <h1 class="h-display" style="margin-top:20px"><?php the_title(); ?></h1>
        </div>
    </section>
    <section class="section section--paper" style="padding-top:24px">
        <div class="wrap" style="max-width:920px">
            <div class="t-card content-prose">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/booking-band');
endwhile;
get_footer();
