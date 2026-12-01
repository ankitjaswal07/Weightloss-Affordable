<?php
/**
 * Template Name: WLA - Health Calculators
 * Template Description: Six interactive calculators, GLP-1 projection and content sections.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'calculators-suite');
endwhile;
get_footer();
