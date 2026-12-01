<?php
/**
 * Treatment product card. Args: t (normalised treatment array), compare (bool), flip (bool).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t       = $args['t'];
$compare = !isset($args['compare']) || $args['compare'];
$flip    = !isset($args['flip']) || $args['flip'];
$form_text = strtolower($t['form'] . ' ' . $t['cadence']);
$bucket  = 'other';
if (preg_match('/injection|injector|subcutaneous|intramuscular/', $form_text)) {
    $bucket = 'injection';
} elseif (preg_match('/oral|tablet|capsule|troche/', $form_text)) {
    $bucket = 'oral';
}
$flip_id = 'flip-' . $t['slug'] . '-' . wp_unique_id();
$plans   = wla_plans($t);
$tone_class = 'chip--' . ($t['tone'] ?: 'lime');
?>
<article class="tcard reveal"
    data-cat="<?php echo esc_attr($t['category']); ?>"
    data-price="<?php echo esc_attr((string) $t['price']); ?>"
    data-form="<?php echo esc_attr($bucket); ?>"
    data-fda="<?php echo $t['fda_approved'] ? '1' : '0'; ?>"
    data-name="<?php echo esc_attr($t['name']); ?>"
    data-pop="<?php echo esc_attr((string) $t['popularity']); ?>"
    data-search="<?php echo esc_attr(strtolower($t['name'] . ' ' . $t['brands'] . ' ' . $t['tagline'] . ' ' . $t['summary'])); ?>">
    <div class="tcard__img">
        <a href="<?php echo esc_url($t['permalink']); ?>" tabindex="-1" aria-hidden="true">
            <img src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>" loading="lazy" decoding="async">
            <?php if (!empty($t['hover_image'])) : ?>
                <img class="tcard__img-hover" src="<?php echo esc_url($t['hover_image']); ?>" alt="" loading="lazy" decoding="async">
            <?php endif; ?>
        </a>
        <span class="chip <?php echo esc_attr($tone_class); ?> tcard__chip"><?php echo esc_html($t['category_label']); ?></span>
        <div class="tcard__btns">
            <button type="button" class="wla-iconbtn js-save" data-slug="<?php echo esc_attr($t['slug']); ?>" aria-pressed="false" aria-label="<?php echo esc_attr(sprintf(__('Save %s', 'weight-loss-affordable'), $t['name'])); ?>" style="width:34px;height:34px;background:#fff">
                <?php echo wla_icon('heart'); ?>
            </button>
            <?php if ($flip) : ?>
                <button type="button" class="wla-iconbtn" data-flip="<?php echo esc_attr($flip_id); ?>" aria-label="<?php esc_attr_e('View pricing options', 'weight-loss-affordable'); ?>" style="width:34px;height:34px;background:var(--ink);color:#fff;font-size:20px;font-weight:700">+</button>
            <?php endif; ?>
        </div>
    </div>

    <div class="tcard__body">
        <a href="<?php echo esc_url($t['permalink']); ?>"><h3 class="tcard__title"><?php echo esc_html($t['name']); ?> <sup>ᴿˣ</sup></h3></a>
        <?php if ($t['brands']) : ?><p class="tcard__brands"><?php echo esc_html($t['brands']); ?></p><?php endif; ?>
        <p class="tcard__sum"><?php echo esc_html($t['summary']); ?></p>

        <div class="tcard__stat">
            <div>
                <strong><?php echo esc_html($t['key_stat']['value']); ?></strong>
                <span><?php echo esc_html($t['key_stat']['label']); ?></span>
            </div>
            <span class="chip chip--white" style="font-size:10px"><?php echo esc_html($t['cadence']); ?></span>
        </div>

        <div class="tcard__foot">
            <div class="tcard__price">
                <small><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?></small>
                <strong><?php echo esc_html(wla_money($t['price'])); ?><em>/mo</em></strong>
            </div>
            <div class="tcard__actions">
                <?php if ($compare) : ?>
                    <button type="button" class="btn btn-outline btn-xs js-compare" data-slug="<?php echo esc_attr($t['slug']); ?>">Compare</button>
                <?php endif; ?>
                <?php wla_open_button(__('Start', 'weight-loss-affordable'), 'btn btn-primary btn-xs', $t['slug'], 'order'); ?>
            </div>
        </div>
    </div>

    <?php if ($flip) : ?>
        <div class="tcard-flip" id="<?php echo esc_attr($flip_id); ?>">
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong style="font-size:20px"><?php echo esc_html($t['name']); ?></strong>
                    <button type="button" class="wla-iconbtn" data-flip-close aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>" style="width:34px;height:34px">✕</button>
                </div>
                <p class="fine" style="margin-top:6px"><?php echo esc_html($t['fda']); ?></p>
                <?php foreach ($plans as $p) : ?>
                    <div class="plan">
                        <strong><span><?php echo esc_html($p['label']); ?></span><span><?php echo esc_html(wla_money($p['monthly'])); ?>/mo</span></strong>
                        <span class="fine"><?php echo esc_html($p['note']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php wla_open_button(__('Start treatment →', 'weight-loss-affordable'), 'btn btn-green btn-block', $t['slug'], 'order'); ?>
        </div>
    <?php endif; ?>
</article>
