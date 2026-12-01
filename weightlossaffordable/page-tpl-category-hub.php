<?php
/**
 * Template Name: WLA - Category Hub
 * Template Description: Hero, live treatment grid (pinned + category), weight-loss tiles and content sections.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'category-hub');
endwhile;
get_footer();
