<?php
/**
 * Template Name: WLA - Transparent Pricing
 * Template Description: Live price matrix grouped by category with monthly, 3-month and HSA/FSA toggles.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'pricing-matrix');
endwhile;
get_footer();
