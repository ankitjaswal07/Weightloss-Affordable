<?php
/**
 * Template Name: WLA - Process & Care
 * Template Description: Three-step online journey, USP carousel, top treatments and content sections.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'how-it-works');
endwhile;
get_footer();
