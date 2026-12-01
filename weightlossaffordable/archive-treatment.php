<?php
/**
 * Treatment archive (/treatments/).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
get_template_part('template-parts/archive/treatments', null, [
    'category' => '',
    'title'    => wla_opt('archive_title', __('Choose your treatment. Get your prescription online, same day.', 'weight-loss-affordable')),
    'intro'    => __('Explore physician-led protocols across GLP-1 weight loss, healthy aging, peptides, hormones and labwork. Every plan includes a free first Heally video consultation and free shipping.', 'weight-loss-affordable'),
]);
get_footer();
