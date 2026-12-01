<?php
/**
 * Site logo: custom logo if set in Customizer, otherwise the built-in mark.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}
$light = !empty($args['light']);
?>
<a class="wla-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
    <?php else : ?>
        <span class="wla-logo__mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="26" height="26"><path d="M6.5 19.5c3 0 4.2-8.4 6.3-8.4s2.4 11.4 4.7 11.4 2.8-8 4.7-8 1.7 2.8 3.2 2.8" fill="none" stroke="#c7e9ab" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="wla-logo__text">
            <span class="wla-logo__name" <?php echo $light ? 'style="color:var(--paper-2)"' : ''; ?>>weightloss<em>affordable</em></span>
            <span class="wla-logo__sub" <?php echo $light ? 'style="color:rgba(245,245,247,.5)"' : ''; ?>><?php esc_html_e('Online care', 'weight-loss-affordable'); ?></span>
        </span>
    <?php endif; ?>
</a>
