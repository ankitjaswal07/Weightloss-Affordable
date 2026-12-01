<?php
/**
 * Fallback template: blog index and anything without a more specific template.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-display"><?php echo esc_html(is_home() ? get_bloginfo('name') : get_the_archive_title()); ?></h1>
    </div>
</section>
<section class="section section--paper" style="padding-top:24px">
    <div class="wrap">
        <?php if (have_posts()) : ?>
            <div class="grid-cards">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="card reveal" style="padding:28px">
                        <span class="chip chip--mint"><?php echo esc_html(get_the_date()); ?></span>
                        <h2 style="font-size:24px;letter-spacing:-.03em;margin-top:14px"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p class="fine" style="margin-top:10px;font-size:15px;color:var(--ink-70)"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
            <div class="btn-row" style="margin-top:30px"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <p class="lead"><?php esc_html_e('Nothing here yet.', 'weight-loss-affordable'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
