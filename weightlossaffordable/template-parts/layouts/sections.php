<?php
/**
 * Modular content blocks (split image/copy). Reads sections from get_query_var('wla_page').
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page = get_query_var('wla_page');
if (empty($page['sections'])) {
    return;
}
?>
<section class="section section--paper">
    <div class="wrap" style="display:grid;gap:28px">
        <?php foreach ($page['sections'] as $i => $s) :
            $img = wla_img((string) $s['image']);
            $reverse = $s['layout'] === 'left';
            ?>
            <div class="wl-feature reveal" style="grid-template-columns:1fr;<?php echo $reverse ? '' : ''; ?>">
                <div class="split" style="margin-top:0;gap:40px;align-items:center;<?php echo $reverse ? 'direction:rtl' : ''; ?>">
                    <div style="direction:ltr">
                        <?php if ($s['eyebrow']) : ?><span class="eyebrow eyebrow--mint"><?php echo esc_html($s['eyebrow']); ?></span><?php endif; ?>
                        <h2 class="h-section" style="margin-top:16px"><?php echo esc_html($s['heading']); ?></h2>
                        <p class="lead" style="margin-top:16px"><?php echo esc_html($s['body']); ?></p>
                        <?php if ($s['bullets']) : ?>
                            <ul class="checklist">
                                <?php foreach ($s['bullets'] as $b) : ?>
                                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php echo esc_html($b); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <div class="btn-row" style="margin-top:26px">
                            <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-primary', $page['cta_slug'], 'order'); ?>
                        </div>
                    </div>
                    <?php if ($img) : ?>
                        <div class="wl-feature__img" style="direction:ltr">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($s['heading']); ?>" loading="lazy" style="height:380px">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
