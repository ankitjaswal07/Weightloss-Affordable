<?php
/**
 * Sticky plan selector: monthly vs 3-month, HSA/FSA estimate, Heally handoff.
 * Args: t (normalised treatment array).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t     = $args['t'];
$plans = wla_plans($t);
?>
<div class="plan-widget" data-plan-widget>
    <span class="eyebrow eyebrow--mint"><?php esc_html_e('Fulfilled by Heally', 'weight-loss-affordable'); ?></span>
    <h3 class="plan-widget__title"><?php echo esc_html(sprintf(__('Choose your %s plan', 'weight-loss-affordable'), $t['name'])); ?></h3>

    <div style="display:grid;gap:10px;margin-top:16px">
        <?php foreach ($plans as $i => $p) : ?>
            <button type="button" class="wla-plan" data-plan-choice
                data-monthly="<?php echo esc_attr((string) $p['monthly']); ?>"
                data-quarterly="<?php echo esc_attr((string) $p['monthly']); ?>"
                style="width:100%;border:0;cursor:pointer;text-align:left;background:var(--paper-2);border-radius:18px;padding:14px 16px">
                <span style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                    <strong><?php echo esc_html($p['label']); ?></strong>
                    <span class="chip chip--white" style="font-size:10px"><?php echo esc_html($p['badge']); ?></span>
                </span>
                <span style="display:flex;justify-content:space-between;align-items:baseline;margin-top:6px">
                    <span data-plan-price data-monthly="<?php echo esc_attr((string) $p['monthly']); ?>" style="font-size:26px;font-weight:700;letter-spacing:-.035em"><?php echo esc_html(wla_money($p['monthly'])); ?>/mo</span>
                    <span class="fine"><?php echo esc_html($p['cadence']); ?></span>
                </span>
            </button>
        <?php endforeach; ?>
    </div>

    <button type="button" class="plan-toggle" style="margin-top:14px;width:100%;border:0;background:var(--paper-2);border-radius:16px;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;font-weight:700;font-size:13.5px" data-fsa-toggle>
        <span><?php esc_html_e('Estimate ~28% HSA / FSA pre-tax savings', 'weight-loss-affordable'); ?></span>
        <span class="switch" data-fsa></span>
    </button>

    <div class="plan-total" style="margin-top:18px;padding-top:18px;border-top:1px solid rgba(29,29,31,.1)">
        <span class="fine" data-plan-fsa-note><?php esc_html_e('Transparent self-pay rate', 'weight-loss-affordable'); ?></span>
        <div class="big" data-plan-total style="font-size:34px;font-weight:700;letter-spacing:-.04em;margin-top:4px"><?php echo esc_html(wla_money($plans[0]['monthly'])); ?>/mo</div>
    </div>

    <ul class="checklist" style="gap:10px;margin-top:16px">
        <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""> <?php esc_html_e('First 15-min provider video visit: $0', 'weight-loss-affordable'); ?></li>
        <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""> <?php esc_html_e('Same price at every dose · no hidden membership', 'weight-loss-affordable'); ?></li>
        <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""> <?php esc_html_e('Free expedited shipping in 24–48 hours', 'weight-loss-affordable'); ?></li>
    </ul>

    <div style="display:grid;gap:10px;margin-top:20px">
        <?php wla_open_button(sprintf(__('Start %s consultation', 'weight-loss-affordable'), $t['name']), 'btn btn-green btn-block', $t['slug'], 'order'); ?>
        <a class="btn btn-outline btn-block" href="<?php echo esc_url(wla_heally_url((int) $t['id'], 'order')); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Book directly on Heally', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow_up'); ?>
        </a>
    </div>
</div>
