<?php
/**
 * Treatment archive with live filters. Args: category (term slug or ''), title, intro.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$active_cat = $args['category'] ?? '';
$items      = wla_query_treatments(['category' => $active_cat ?: 'all']);
$all_count  = count(wla_query_treatments());
$terms      = get_terms(['taxonomy' => 'treatment_category', 'hide_empty' => false]);
$max_price  = $items ? max(array_map(static fn($t) => $t['price'], $items)) : 600;
$max_price  = max(300, (int) ceil($max_price / 25) * 25);
?>
<?php if (empty($args['no_hero'])) : ?>
<section class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'weight-loss-affordable'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'weight-loss-affordable'); ?></a>
            <span>/</span>
            <?php if ($active_cat) : ?>
                <a href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('Treatments', 'weight-loss-affordable'); ?></a>
                <span>/</span><span style="color:var(--ink)"><?php echo esc_html($args['title']); ?></span>
            <?php else : ?>
                <span style="color:var(--ink)"><?php printf(esc_html__('Treatments (%d)', 'weight-loss-affordable'), $all_count); ?></span>
            <?php endif; ?>
        </nav>
        <h1 class="h-display" style="margin-top:22px;max-width:900px"><?php echo esc_html($args['title']); ?></h1>
        <p class="lead" style="margin-top:18px;max-width:720px"><?php echo esc_html($args['intro']); ?></p>
        <div class="meta-list" style="grid-template-columns:repeat(2,1fr);margin-top:30px;max-width:720px">
            <?php foreach ([[__('Licensed in all 50 states', 'weight-loss-affordable'), 'shield'], [__('Same-day provider visits', 'weight-loss-affordable'), 'check_circle'], [__('Free & discreet shipping', 'weight-loss-affordable'), 'truck'], [__('FSA & HSA eligible', 'weight-loss-affordable'), 'card']] as [$label, $icon]) : ?>
                <div class="meta-item" style="padding:12px 14px"><span class="meta-item__icon"><?php echo wla_icon($icon); ?></span><strong><?php echo esc_html($label); ?></strong></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--paper-2" style="padding-top:<?php echo empty($args['no_hero']) ? '40px' : '0'; ?>">
    <div class="wrap">
        <div data-finder class="explorer">
            <div class="filters">
                <div class="filters__row">
                    <div class="filters__search">
                        <?php echo wla_icon('search'); ?>
                        <input type="text" data-f-q placeholder="<?php esc_attr_e('Search semaglutide, NAD+, testosterone, labs…', 'weight-loss-affordable'); ?>" aria-label="<?php esc_attr_e('Search treatments', 'weight-loss-affordable'); ?>">
                    </div>
                    <label class="chip chip--white" style="padding:10px 14px;gap:10px;font-size:12px;letter-spacing:0;text-transform:none">
                        <span data-f-max-label>Up to $<?php echo esc_html((string) $max_price); ?></span>
                        <input type="range" data-f-max min="50" max="<?php echo esc_attr((string) $max_price); ?>" step="25" value="<?php echo esc_attr((string) $max_price); ?>" class="range" style="width:120px">
                    </label>
                    <select data-f-form aria-label="<?php esc_attr_e('Format', 'weight-loss-affordable'); ?>">
                        <option value="all"><?php esc_html_e('Any format', 'weight-loss-affordable'); ?></option>
                        <option value="injection"><?php esc_html_e('Injection', 'weight-loss-affordable'); ?></option>
                        <option value="oral"><?php esc_html_e('Pill / oral', 'weight-loss-affordable'); ?></option>
                        <option value="other"><?php esc_html_e('Spray, test & wearable', 'weight-loss-affordable'); ?></option>
                    </select>
                    <select data-f-sort aria-label="<?php esc_attr_e('Sort', 'weight-loss-affordable'); ?>">
                        <option value="popular"><?php esc_html_e('Most popular', 'weight-loss-affordable'); ?></option>
                        <option value="price-asc"><?php esc_html_e('Price: low to high', 'weight-loss-affordable'); ?></option>
                        <option value="price-desc"><?php esc_html_e('Price: high to low', 'weight-loss-affordable'); ?></option>
                        <option value="az"><?php esc_html_e('A – Z', 'weight-loss-affordable'); ?></option>
                    </select>
                    <button type="button" class="chip chip--white" data-f-fda style="border:0;cursor:pointer;padding:12px 16px;font-size:13px;letter-spacing:0;text-transform:none"><?php esc_html_e('FDA-approved only', 'weight-loss-affordable'); ?></button>
                </div>

                <?php if (!$active_cat && $terms) : ?>
                    <div class="filters__cats">
                        <button type="button" class="cat-pill is-on" data-cat-pill="all"><?php printf(esc_html__('All (%d)', 'weight-loss-affordable'), $all_count); ?></button>
                        <?php foreach ($terms as $term) :
                            $count = count(wla_query_treatments(['category' => $term->slug]));
                            if (!$count) continue;
                            ?>
                            <button type="button" class="cat-pill" data-cat-pill="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?> (<?php echo esc_html((string) $count); ?>)</button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="filters__meta">
                    <span><strong data-f-count><?php echo esc_html((string) count($items)); ?></strong> <?php esc_html_e('treatments match your filters', 'weight-loss-affordable'); ?></span>
                    <button type="button" data-f-reset style="border:0;background:none;font-weight:700;text-decoration:underline;cursor:pointer;font-size:13px"><?php esc_html_e('Reset filters', 'weight-loss-affordable'); ?></button>
                </div>
            </div>

            <div class="grid-cards" data-f-grid>
                <?php foreach ($items as $t) :
                    get_template_part('template-parts/treatment/card', null, ['t' => $t]);
                endforeach; ?>
            </div>

            <div class="empty-state" data-f-empty hidden>
                <h3><?php esc_html_e('No treatments match that.', 'weight-loss-affordable'); ?></h3>
                <p class="lead" style="margin:12px auto 0;max-width:460px"><?php esc_html_e('Try widening the price range or clearing the format filter, or let a Heally provider match you at a free consultation.', 'weight-loss-affordable'); ?></p>
                <div class="btn-row" style="justify-content:center;margin-top:22px">
                    <button type="button" class="btn btn-primary" data-f-reset><?php esc_html_e('Reset filters', 'weight-loss-affordable'); ?></button>
                    <?php wla_open_button(__('Ask a provider instead', 'weight-loss-affordable'), 'btn btn-outline', '', 'consult'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (empty($args['no_band'])) { get_template_part('template-parts/booking-band'); } ?>
