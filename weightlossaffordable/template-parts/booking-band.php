<?php
/**
 * Final conversion band: order via Heally (third-party provider) or book a free consult.
 * Args: t (optional treatment array).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t     = $args['t'] ?? null;
$price = $t ? wla_money($t['price']) : wla_money(149);
$slug  = $t ? $t['slug'] : '';

// Homepage section overrides only apply to the generic band (no treatment
// context); treatment pages keep their personalised copy.
$bk_heading = $t ? sprintf(__('Start %s today', 'weight-loss-affordable'), $t['name']) : wla_hf('booking', 'heading', __('Get started in about 15 minutes', 'weight-loss-affordable'));
$bk_sub     = $t ? __('Your consultation, prescription and medication are handled end to end by our third-party clinical partner. Same-day provider visits, free and discreet shipping, and no insurance required.', 'weight-loss-affordable') : wla_hf('booking', 'sub', __('Your consultation, prescription and medication are handled end to end by our third-party clinical partner. Same-day provider visits, free and discreet shipping, and no insurance required.', 'weight-loss-affordable'));
$bk_cta     = $t ? sprintf(__('Order %s', 'weight-loss-affordable'), $t['name']) : wla_hf('booking', 'cta_primary', __('Find your treatment', 'weight-loss-affordable'));
?>
<section class="book-band" id="book">
    <div class="wrap book-band__grid">
        <div>
            <span class="eyebrow eyebrow--lime"><?php esc_html_e('Last step', 'weight-loss-affordable'); ?></span>
            <h2><?php echo esc_html($bk_heading); ?></h2>
            <p class="lead"><?php echo esc_html($bk_sub); ?></p>
            <ul class="checklist" style="margin-top:28px">
                <li><?php echo wla_icon('video'); ?> <?php esc_html_e('15-minute secure video visit', 'weight-loss-affordable'); ?></li>
                <li><?php echo wla_icon('shield'); ?> <?php esc_html_e('Independent licensed providers', 'weight-loss-affordable'); ?></li>
                <li><?php echo wla_icon('truck'); ?> <?php esc_html_e('Free expedited, discreet shipping', 'weight-loss-affordable'); ?></li>
                <li><?php echo wla_icon('clock'); ?> <?php esc_html_e('Same-day visits & prescriptions', 'weight-loss-affordable'); ?></li>
            </ul>
            <div class="btn-row" style="margin-top:34px">
                <?php wla_open_button($bk_cta, 'btn btn-lime', $slug, 'order'); ?>
                <a class="btn btn-ghost-light" href="<?php echo esc_url(wla_heally_url(null, 'order')); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Go to Heally', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow_up'); ?></a>
            </div>
            <p class="handoff"><?php esc_html_e('Prefer to talk first? Call', 'weight-loss-affordable'); ?> <a href="<?php echo esc_url(wla_phone_href()); ?>"><?php echo esc_html(wla_phone()); ?></a> — <?php esc_html_e('speaking with a care expert costs nothing.', 'weight-loss-affordable'); ?></p>
        </div>

        <div class="price-glass">
            <span class="eyebrow eyebrow--lime"><?php esc_html_e('Same price at every dose', 'weight-loss-affordable'); ?></span>
            <p class="big" style="margin-top:18px"><?php echo esc_html($price); ?><small>/mo</small></p>
            <p class="fine" style="color:rgba(245,245,247,.6);margin-top:8px"><?php echo esc_html($t ? $t['price_note'] : __('starting price · consultation included', 'weight-loss-affordable')); ?></p>
            <ul class="checklist" style="margin-top:24px;gap:12px">
                <?php foreach ([
                    __('Provider visit, prescription and free shipping included', 'weight-loss-affordable'),
                    __('FDA-approved and compounded options, clearly labeled', 'weight-loss-affordable'),
                    __('FSA & HSA eligible · Sezzle payment plans available', 'weight-loss-affordable'),
                    __('24/7 provider messaging and regular check-ins', 'weight-loss-affordable'),
                    __('Cancel any time — no membership or contract', 'weight-loss-affordable'),
                ] as $line) : ?>
                    <li style="font-size:14px;color:rgba(245,245,247,.9)"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><span><?php echo esc_html($line); ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
