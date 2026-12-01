<?php
/**
 * Single-treatment hero. Chooses one of three layouts from the treatment's template field:
 *  - clinical-flagship (default)  editorial product hero
 *  - conversion-split             plan selector above the fold
 *  - diagnostic-kit               dark lab / diagnostic hero
 *
 * Args: t (normalised treatment array).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t        = $args['t'];
$template = $t['template'] ?: 'clinical-flagship';
$tpls     = wla_treatment_templates();
?>
<?php if ($template === 'diagnostic-kit') : ?>
    <section class="section diag-hero" style="padding-top:40px;padding-bottom:72px">
        <div class="wrap">
            <?php get_template_part('template-parts/treatment/breadcrumb', null, ['t' => $t]); ?>
            <div class="split" style="margin-top:36px">
                <div>
                    <span class="eyebrow eyebrow--lime">CLIA-Certified Diagnostic · Doctor Reviewed</span>
                    <h1 class="h-display" style="margin-top:16px"><?php echo esc_html($t['name']); ?></h1>
                    <?php if ($t['brands']) : ?><p style="margin-top:10px;font-size:13px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--lime)"><?php echo esc_html($t['brands']); ?></p><?php endif; ?>
                    <p class="lead" style="margin-top:18px;font-size:19px;max-width:580px"><?php echo esc_html($t['tagline']); ?></p>
                    <div class="diag-stats">
                        <div><strong><?php echo esc_html($t['key_stat']['value']); ?></strong><span><?php echo esc_html($t['key_stat']['label']); ?></span></div>
                        <div><strong><?php echo esc_html(wla_money($t['price'])); ?></strong><span><?php esc_html_e('MD review included', 'weight-loss-affordable'); ?></span></div>
                        <div><strong style="color:var(--sky)"><?php esc_html_e('At-home', 'weight-loss-affordable'); ?></strong><span><?php echo esc_html($t['form']); ?></span></div>
                    </div>
                    <div class="btn-row" style="margin-top:30px">
                        <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-lime', $t['slug'], 'order'); ?>
                        <?php wla_open_button(__('Free consultation', 'weight-loss-affordable'), 'btn btn-ghost-light', $t['slug'], 'consult'); ?>
                    </div>
                    <p class="fine" style="margin-top:14px;color:rgba(245,245,247,.5)"><?php esc_html_e('Or continue on Heally', 'weight-loss-affordable'); ?> → <a href="<?php echo esc_url(wla_heally_url((int) $t['id'], 'order')); ?>" style="color:var(--lime);text-decoration:underline" target="_blank" rel="noopener noreferrer">md.getheally.com</a></p>
                </div>
                <div style="background:rgba(255,255,255,.08);border-radius:32px;padding:14px">
                    <div class="img-swap" style="border-radius:24px;overflow:hidden">
                        <img class="img-swap__base" src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>" style="width:100%;height:440px;object-fit:cover;border-radius:24px">
                        <?php if (!empty($t['hover_image'])) : ?><img class="img-swap__hover" src="<?php echo esc_url($t['hover_image']); ?>" alt="" loading="lazy" style="border-radius:24px"><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($template === 'conversion-split') : ?>
    <section class="section" style="padding-top:40px;padding-bottom:0">
        <div class="wrap">
            <?php get_template_part('template-parts/treatment/breadcrumb', null, ['t' => $t]); ?>
            <div class="split" style="grid-template-columns:1fr;align-items:start;margin-top:32px">
                <div class="wl-feature" style="padding:36px;display:grid;gap:28px;grid-template-columns:1fr">
                    <div>
                        <div class="btn-row" style="gap:8px">
                            <span class="chip chip--<?php echo esc_attr($t['tone']); ?>"><?php echo esc_html($t['category_label']); ?></span>
                            <?php foreach ($t['badges'] as $b) : ?><span class="chip chip--white"><?php echo esc_html($b); ?></span><?php endforeach; ?>
                        </div>
                        <h1 class="h-display" style="margin-top:16px">
                            <?php echo esc_html($t['name']); ?> <sup style="font-size:.4em;color:var(--brand)">ᴿˣ</sup>
                        </h1>
                        <?php if ($t['brands']) : ?><p class="fine" style="margin-top:8px;text-transform:uppercase;letter-spacing:.14em;font-weight:700"><?php echo esc_html($t['brands']); ?></p><?php endif; ?>
                        <p class="lead" style="margin-top:14px;font-size:18px"><?php echo esc_html($t['tagline']); ?></p>
                        <div style="display:grid;gap:14px;grid-template-columns:1fr 1fr;margin-top:22px">
                            <div class="img-swap" style="border-radius:22px;overflow:hidden;background:var(--paper-2)">
                                <img class="img-swap__base" src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>" style="width:100%;height:200px;object-fit:cover;border-radius:22px;background:var(--paper-2)">
                                <?php if (!empty($t['hover_image'])) : ?><img class="img-swap__hover" src="<?php echo esc_url($t['hover_image']); ?>" alt="" loading="lazy" style="border-radius:22px"><?php endif; ?>
                            </div>
                            <div style="background:var(--mint);border-radius:22px;padding:20px;display:flex;flex-direction:column;justify-content:space-between">
                                <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php esc_html_e('Clinical highlight', 'weight-loss-affordable'); ?></span>
                                <div>
                                    <strong style="font-size:38px;letter-spacing:-.04em;display:block"><?php echo esc_html($t['key_stat']['value']); ?></strong>
                                    <span style="font-size:13px;font-weight:700"><?php echo esc_html($t['key_stat']['label']); ?></span>
                                    <span class="fine" style="display:block"><?php echo esc_html($t['key_stat']['source']); ?></span>
                                </div>
                            </div>
                        </div>
                        <ul class="bullet-list" style="grid-template-columns:1fr 1fr">
                            <?php foreach (array_slice($t['benefits'], 0, 4) as $b) : ?>
                                <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><span><?php echo esc_html($b); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div style="max-width:560px;margin:0 auto;width:100%">
                    <?php get_template_part('template-parts/treatment/plan-widget', null, ['t' => $t]); ?>
                </div>
            </div>
        </div>
    </section>

<?php else : ?>
    <section class="section" style="padding-top:40px;padding-bottom:0">
        <div class="wrap">
            <?php get_template_part('template-parts/treatment/breadcrumb', null, ['t' => $t]); ?>
            <div class="split" style="margin-top:28px">
                <div>
                    <div class="btn-row" style="gap:8px">
                        <span class="chip chip--<?php echo esc_attr($t['tone']); ?>"><?php echo esc_html($t['category_label']); ?></span>
                        <?php foreach ($t['badges'] as $b) : ?><span class="chip chip--white"><?php echo esc_html($b); ?></span><?php endforeach; ?>
                    </div>
                    <h1 class="h-display" style="margin-top:20px;font-size:clamp(2.7rem,5.6vw,3.9rem)">
                        <?php echo esc_html($t['name']); ?> <sup style="font-size:.35em;color:var(--brand)">ᴿˣ</sup>
                    </h1>
                    <?php if ($t['brands']) : ?><p class="fine" style="margin-top:10px;text-transform:uppercase;letter-spacing:.14em;font-weight:700"><?php echo esc_html($t['brands']); ?></p><?php endif; ?>
                    <p class="lead" style="margin-top:18px;font-size:20px;color:var(--ink-70)"><?php echo esc_html($t['tagline']); ?></p>

                    <div class="btn-row" style="margin-top:28px;gap:14px">
                        <div class="price-card">
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase"><?php esc_html_e('Starting at', 'weight-loss-affordable'); ?></span>
                            <div class="big"><?php echo esc_html(wla_money($t['price'])); ?><small>/mo</small></div>
                            <span class="fine"><?php echo esc_html($t['price_note']); ?></span>
                        </div>
                        <div class="stat-card">
                            <strong><?php echo esc_html($t['key_stat']['value']); ?></strong>
                            <span class="fine"><?php echo esc_html($t['key_stat']['label']); ?><br><?php echo esc_html($t['key_stat']['source']); ?></span>
                        </div>
                    </div>

                    <div class="btn-row" style="margin-top:26px">
                        <?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-primary', $t['slug'], 'order'); ?>
                        <?php wla_open_button(__('Free consultation', 'weight-loss-affordable'), 'btn btn-outline', $t['slug'], 'consult'); ?>
                    </div>
                    <p class="fine" style="margin-top:12px"><?php esc_html_e('Or continue on Heally', 'weight-loss-affordable'); ?> → <a href="<?php echo esc_url(wla_heally_url((int) $t['id'], 'order')); ?>" style="color:var(--brand-dark);font-weight:700;text-decoration:underline" target="_blank" rel="noopener noreferrer">Heally</a></p>

                    <div class="meta-list">
                        <div class="meta-item"><span class="meta-item__icon"><?php echo wla_icon('flask'); ?></span><div><small><?php esc_html_e('Format', 'weight-loss-affordable'); ?></small><strong><?php echo esc_html($t['form']); ?></strong></div></div>
                        <div class="meta-item"><span class="meta-item__icon"><?php echo wla_icon('clock'); ?></span><div><small><?php esc_html_e('Frequency', 'weight-loss-affordable'); ?></small><strong><?php echo esc_html($t['cadence']); ?></strong></div></div>
                        <div class="meta-item"><span class="meta-item__icon"><?php echo wla_icon('shield'); ?></span><div><small><?php esc_html_e('FDA status', 'weight-loss-affordable'); ?></small><strong><?php echo esc_html($t['fda']); ?></strong></div></div>
                        <div class="meta-item"><span class="meta-item__icon"><?php echo wla_icon('truck'); ?></span><div><small><?php esc_html_e('Fulfillment', 'weight-loss-affordable'); ?></small><strong><?php esc_html_e('US-licensed pharmacy via Heally · 24–48h', 'weight-loss-affordable'); ?></strong></div></div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-card__img img-swap">
                        <img class="img-swap__base" src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>">
                        <?php if (!empty($t['hover_image'])) : ?><img class="img-swap__hover" src="<?php echo esc_url($t['hover_image']); ?>" alt="" loading="lazy"><?php endif; ?>
                        <div class="product-card__float">
                            <span class="fine" style="font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand-dark)"><?php esc_html_e('Included with every Heally plan', 'weight-loss-affordable'); ?></span>
                            <ul class="bullet-list" style="margin-top:10px;grid-template-columns:1fr 1fr;gap:8px">
                                <?php foreach ([__('Free 15-min MD video visit', 'weight-loss-affordable'), __('US-licensed pharmacy shipping', 'weight-loss-affordable'), __('Same price at every dose', 'weight-loss-affordable'), __('24/7 provider messaging', 'weight-loss-affordable')] as $line) : ?>
                                    <li style="font-size:13px;color:var(--ink);font-weight:700"><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><span><?php echo esc_html($line); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
