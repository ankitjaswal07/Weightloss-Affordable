<?php
/**
 * Homepage (static front page). The markup lives in template-parts/home.php
 * so the dedicated Home page template and this file stay in sync.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
get_template_part('template-parts/home');
get_footer();
