<?php
/**
 * Shared page hero for every layout template.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$page = get_query_var('wla_page');
$cta_t = $page['cta_slug'] ? wla_get_treatment_by_slug($page['cta_slug']) : null;
?>
<section class="page-hero">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <nav class="breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'weight-loss-affordable'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'weight-loss-affordable'); ?></a>
                <span>/</span><span style="color:var(--ink)"><?php echo esc_html($page['title']); ?></span>
            </nav>
            <?php if (current_user_can('edit_page', $page['id'])) : ?>
                <a class="chip chip--white" href="<?php echo esc_url(get_edit_post_link($page['id'])); ?>"><?php esc_html_e('Edit page ↗', 'weight-loss-affordable'); ?></a>
            <?php endif; ?>
        </div>

        <div class="split" style="margin-top:28px">
            <div class="reveal">
                <span class="eyebrow"><?php echo esc_html($page['eyebrow']); ?></span>
                <h1 class="h-display" style="margin-top:18px"><?php echo esc_html($page['headline']); ?></h1>
                <?php if ($page['sub']) : ?><p class="lead" style="margin-top:18px;font-size:18px"><?php echo esc_html($page['sub']); ?></p><?php endif; ?>
                <div class="btn-row" style="margin-top:30px">
                    <?php wla_open_button($page['cta'], 'btn btn-primary', $page['cta_slug'], 'order'); ?>
                    <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline', $page['cta_slug'], 'eligible'); ?>
                </div>
                <ul class="checklist" style="margin-top:26px;gap:10px">
                    <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('First provider visit $0', 'weight-loss-affordable'); ?></li>
                    <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('All 50 US states', 'weight-loss-affordable'); ?></li>
                    <li style="font-size:14px"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><?php esc_html_e('FSA & HSA eligible', 'weight-loss-affordable'); ?></li>
                </ul>
            </div>

            <div class="product-card reveal">
                <div class="product-card__img">
                    <img src="<?php echo esc_url($page['image']); ?>" alt="<?php echo esc_attr($page['title']); ?>">
                    <?php if ($cta_t) : ?>
                        <div class="product-card__float" style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                            <div>
                                <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php esc_html_e('Featured protocol', 'weight-loss-affordable'); ?></span>
                                <strong style="display:block;font-size:16px"><?php echo esc_html($cta_t['name']); ?> · <?php echo esc_html(wla_money($cta_t['price'])); ?>/mo</strong>
                            </div>
                            <a class="btn btn-primary btn-xs" href="<?php echo esc_url($cta_t['permalink']); ?>"><?php esc_html_e('View guide', 'weight-loss-affordable'); ?> →</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($page['highlights']) : ?>
            <div class="grid-cards" style="margin-top:36px">
                <?php foreach ($page['highlights'] as $i => $h) : ?>
                    <div class="card reveal" style="padding:28px;display:grid;gap:14px;<?php echo count($page['highlights']) >= 3 ? 'grid-template-columns:1fr' : ''; ?>">
                        <?php if ($h['stat']) : ?>
                            <span class="chip <?php echo esc_attr(['chip--lime', 'chip--sky', 'chip--peach'][$i % 3]); ?>" style="align-self:flex-start;font-size:13px;letter-spacing:0;text-transform:none"><?php echo esc_html($h['stat']); ?></span>
                        <?php endif; ?>
                        <div>
                            <h3 style="font-size:20px;letter-spacing:-.02em"><?php echo esc_html($h['title']); ?></h3>
                            <p class="fine" style="font-size:14.5px;color:var(--ink-70);margin-top:8px;line-height:1.6"><?php echo esc_html($h['body']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
