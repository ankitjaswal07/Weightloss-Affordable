<?php
/**
 * Accordion FAQ — accessible, compact, consistent across every page.
 * Args: items (array of ['q' => ..., 'a' => ...]), search (bool).
 *
 * Keyboard: each question is a real <button>, so Enter/Space toggle it.
 * Screen readers get aria-expanded + aria-controls wired to each panel.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$items  = $args['items'] ?? [];
$search = !empty($args['search']);
$uid    = wp_unique_id('faq-');
?>
<?php if ($search) : ?>
    <div class="faq-search">
        <input type="search" data-faq-search placeholder="<?php esc_attr_e('Filter questions (insurance, shipping, states…)', 'weight-loss-affordable'); ?>" aria-label="<?php esc_attr_e('Filter questions', 'weight-loss-affordable'); ?>">
    </div>
<?php endif; ?>
<div class="faq-list">
    <?php foreach ($items as $i => $item) : ?>
        <?php
        $qid = $uid . '-q-' . $i;
        $aid = $uid . '-a-' . $i;
        ?>
        <div class="faq-item<?php echo $i === 0 ? ' is-open' : ''; ?>" data-faq-item>
            <h3 class="faq-item__h">
                <button type="button" class="faq-item__q" id="<?php echo esc_attr($qid); ?>"
                        aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        aria-controls="<?php echo esc_attr($aid); ?>">
                    <span><?php echo esc_html($item['q']); ?></span>
                    <span class="faq-item__icon" aria-hidden="true">+</span>
                </button>
            </h3>
            <div class="faq-item__a" id="<?php echo esc_attr($aid); ?>" role="region" aria-labelledby="<?php echo esc_attr($qid); ?>">
                <div><p><?php echo esc_html($item['a']); ?></p></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
