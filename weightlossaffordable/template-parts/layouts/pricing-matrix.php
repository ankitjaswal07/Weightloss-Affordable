<?php
/**
 * Layout 3 — Transparent Pricing: live price matrix grouped by category with
 * monthly / 3-month and HSA/FSA toggles.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page = get_query_var('wla_page');
$all  = wla_query_treatments();
?>
<section class="section section--paper-2">
    <div class="wrap" data-price-matrix>
        <div class="price-toolbar reveal">
            <div>
                <strong style="font-size:20px;letter-spacing:-.02em"><?php printf(esc_html__('Live price matrix (%d published treatments)', 'weight-loss-affordable'), count($all)); ?></strong>
                <p class="fine" style="margin-top:4px"><?php esc_html_e('Prices update automatically from the treatment post type.', 'weight-loss-affordable'); ?></p>
            </div>
            <div class="btn-row" style="gap:10px">
                <div class="seg">
                    <button type="button" class="is-on" data-price-mode="3m"><?php esc_html_e('3-month · save ~12%', 'weight-loss-affordable'); ?></button>
                    <button type="button" data-price-mode="monthly"><?php esc_html_e('Monthly', 'weight-loss-affordable'); ?></button>
                </div>
                <button type="button" class="chip chip--mint" data-price-fsa style="border:0;cursor:pointer;padding:10px 16px;font-size:12px;letter-spacing:0;text-transform:none"><?php esc_html_e('Simulate HSA/FSA savings', 'weight-loss-affordable'); ?></button>
            </div>
        </div>

        <div class="price-grid">
            <?php foreach (wla_categories() as $slug => $cat) :
                $items = array_values(array_filter($all, static fn($t) => $t['category'] === $slug));
                usort($items, static fn($a, $b) => $a['price'] <=> $b['price']);
                if (!$items) continue;
                ?>
                <div class="price-cat reveal">
                    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(29,29,31,.1);padding-bottom:14px">
                        <div>
                            <h3><?php echo esc_html($cat['label']); ?></h3>
                            <p class="fine"><?php echo esc_html($cat['blurb']); ?></p>
                        </div>
                        <span class="chip chip--mint"><?php echo esc_html(sprintf(_n('%d option', '%d options', count($items), 'weight-loss-affordable'), count($items))); ?></span>
                    </div>
                    <?php foreach ($items as $t) : ?>
                        <div class="price-row">
                            <div style="min-width:0">
                                <a href="<?php echo esc_url($t['permalink']); ?>"><?php echo esc_html($t['name']); ?> <sup style="color:var(--ink-50)">ᴿˣ</sup></a>
                                <small><?php echo esc_html($t['form']); ?> · <?php echo esc_html($t['cadence']); ?></small>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px">
                                <b>
                                    <span data-price-val data-monthly="<?php echo esc_attr((string) $t['price']); ?>" data-quarterly="<?php echo esc_attr((string) $t['quarterly']); ?>">$<?php echo esc_html((string) $t['quarterly']); ?></span><span style="font-size:12px;color:var(--ink-50)">/mo</span>
                                </b>
                                <?php wla_open_button(__('Start', 'weight-loss-affordable'), 'btn btn-primary btn-xs', $t['slug'], 'order'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/layouts/sections'); ?>
