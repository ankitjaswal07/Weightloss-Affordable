<?php
/**
 * Template Name: WLA - Home
 *
 * Applies the homepage design to a dedicated WordPress page. Settings >
 * Reading should point "Your homepage displays" at this page; the theme also
 * configures that automatically on activation. All section content is edited
 * in the Homepage Sections box (and Theme Options for the hero headline).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
get_template_part('template-parts/home');
get_footer();
