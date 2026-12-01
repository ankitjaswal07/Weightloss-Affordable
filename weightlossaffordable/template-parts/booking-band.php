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
if (wla_on_home() && !$t && !wla_home_visible('booking')) {
    return;
}
$bk_heading  = $t ? sprintf(__('Start %s today', 'weight-loss-affordable'), $t['name']) : wla_home_field('booking', 'heading');
$bk_sub      = $t ? __('Your consultation, prescription and medication are handled end to end by our third-party clinical partner. Same-day provider visits, free and discreet shipping, and no insurance required.', 'weight-loss-affordable') : wla_home_field('booking', 'sub');
$bk_cta      = $t ? sprintf(__('Order %s', 'weight-loss-affordable'), $t['name']) : wla_home_field('booking', 'cta_primary');
$bk_eyebrow  = wla_home_field('booking', 'eyebrow');
$bk_cta2     = wla_home_field('booking', 'cta_secondary');
$bk_cta2_url = wla_home_field('booking', 'cta_link');
$bk_checks   = [
    wla_home_field('booking', 'check_1'),
    wla_home_field('booking', 'check_2'),
    wla_home_field('booking', 'check_3'),
    wla_home_field('booking', 'check_4'),
];
$bk_handoff_before = wla_home_field('booking', 'handoff_before');
$bk_handoff_after  = wla_home_field('booking', 'handoff_after');
$bk_price_eyebrow  = wla_home_field('booking', 'price_eyebrow');
$bk_price_note     = $t ? $t['price_note'] : wla_home_field('booking', 'price_note');
$bk_bullets = [
    wla_home_field('booking', 'bullet_1'),
    wla_home_field('booking', 'bullet_2'),
    wla_home_field('booking', 'bullet_3'),
    wla_home_field('booking', 'bullet_4'),
    wla_home_field('booking', 'bullet_5'),
];
?>
<section class="book-band" id="book">
    <div class="wrap book-band__grid">
        <div>
            <span class="eyebrow eyebrow--lime"><?php echo esc_html($bk_eyebrow); ?></span>
            <h2><?php echo esc_html($bk_heading); ?></h2>
            <p class="lead"><?php echo esc_html($bk_sub); ?></p>
            <ul class="checklist" style="margin-top:28px">
                <?php $bk_icons = ['video', 'shield', 'truck', 'clock']; foreach ($bk_checks as $i => $bk_check) : ?>
                    <li><?php echo wla_icon($bk_icons[$i] ?? 'check'); ?> <?php echo esc_html($bk_check); ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="btn-row" style="margin-top:34px">
                <?php wla_open_button($bk_cta, 'btn btn-lime', $slug, 'order'); ?>
                <a class="btn btn-ghost-light" href="<?php echo esc_url($bk_cta2_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($bk_cta2); ?> <?php echo wla_icon('arrow_up'); ?></a>
            </div>
            <p class="handoff"><?php echo esc_html($bk_handoff_before); ?> <a href="<?php echo esc_url(wla_phone_href()); ?>"><?php echo esc_html(wla_phone()); ?></a> — <?php echo esc_html($bk_handoff_after); ?></p>
        </div>

        <div class="price-glass">
            <span class="eyebrow eyebrow--lime"><?php echo esc_html($bk_price_eyebrow); ?></span>
            <p class="big" style="margin-top:18px"><?php echo esc_html($price); ?><small>/mo</small></p>
            <p class="fine" style="color:rgba(245,245,247,.6);margin-top:8px"><?php echo esc_html($bk_price_note); ?></p>
            <ul class="checklist" style="margin-top:24px;gap:12px">
                <?php foreach ($bk_bullets as $line) : ?>
                    <li style="font-size:14px;color:rgba(245,245,247,.9)"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><span><?php echo esc_html($line); ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
