<?php
/**
 * Template Name: WLA - Medical Advisory
 * Template Description: Board-certified clinicians, pharmacy standards and member stories.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'medical-team');
endwhile;
get_footer();
