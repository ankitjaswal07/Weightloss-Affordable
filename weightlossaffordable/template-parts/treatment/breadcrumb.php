<?php
/**
 * Breadcrumb for treatments. Args: t.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t    = $args['t'];
$term = get_term_by('slug', $t['category'], 'treatment_category');
?>
<nav class="breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'weight-loss-affordable'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'weight-loss-affordable'); ?></a>
    <span>/</span>
    <a href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('Treatments', 'weight-loss-affordable'); ?></a>
    <?php if ($term) : ?>
        <span>/</span>
        <a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($t['category_label']); ?></a>
    <?php endif; ?>
    <span>/</span>
    <span style="color:var(--ink)"><?php echo esc_html($t['name']); ?></span>
</nav>
