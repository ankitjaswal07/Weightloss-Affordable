<?php
/**
 * Weight Loss Affordable theme bootstrap.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WLA_VERSION', '1.2.0');
define('WLA_DIR', get_template_directory());
define('WLA_URI', get_template_directory_uri());

require_once WLA_DIR . '/inc/helpers.php';
require_once WLA_DIR . '/inc/icons.php';
require_once WLA_DIR . '/inc/language.php';
require_once WLA_DIR . '/inc/setup.php';
require_once WLA_DIR . '/inc/post-types.php';
require_once WLA_DIR . '/inc/meta-boxes.php';
require_once WLA_DIR . '/inc/layouts.php';
require_once WLA_DIR . '/inc/homepage.php';
require_once WLA_DIR . '/inc/options.php';
require_once WLA_DIR . '/inc/ajax.php';
require_once WLA_DIR . '/inc/rest.php';
require_once WLA_DIR . '/inc/seo.php';
require_once WLA_DIR . '/inc/yoast.php';
require_once WLA_DIR . '/inc/privacy.php';
require_once WLA_DIR . '/inc/seed.php';
