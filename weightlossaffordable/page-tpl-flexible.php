<?php
/**
 * Template Name: WLA - Modular Sections
 * Template Description: Custom split content blocks with an embedded live treatment grid.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
while (have_posts()) :
    the_post();
    wla_render_page_layout(get_the_ID(), 'flexible-canvas');
endwhile;
get_footer();
