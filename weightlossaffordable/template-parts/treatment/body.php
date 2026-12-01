<?php
/**
 * Shared single-treatment body: overview, mechanism, protocol, results, comparison,
 * safety, reviews, FAQ and the sticky plan sidebar.
 * Args: t (normalised treatment array).
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$t          = $args['t'];
$is_diag    = $t['template'] === 'diagnostic-kit';
$sections   = [['overview', __('Overview', 'weight-loss-affordable')]];
$sections[] = ['how-it-works', $is_diag ? __("What's tested", 'weight-loss-affordable') : __('How it works', 'weight-loss-affordable')];
$sections[] = ['protocol', $is_diag ? __('3-step process', 'weight-loss-affordable') : __('Protocol', 'weight-loss-affordable')];
if ($t['results']) {
    $sections[] = ['results', $is_diag ? __('Biomarkers', 'weight-loss-affordable') : __('Results', 'weight-loss-affordable')];
}
if (!empty($t['comparison']['columns'])) {
    $sections[] = ['compare', __('Compare', 'weight-loss-affordable')];
}
$sections[] = ['safety', __('Safety', 'weight-loss-affordable')];
$sections[] = ['reviews', __('Reviews', 'weight-loss-affordable')];
$sections[] = ['faq', __('FAQ', 'weight-loss-affordable')];
$colors = ['var(--lime)', 'var(--sky)', 'var(--peach)'];
?>
<section class="section" style="padding-top:0">
    <div class="wrap">
        <nav class="filters" style="position:sticky;top:80px;padding:8px;border-radius:999px;display:flex;gap:4px;overflow-x:auto;scrollbar-width:none" aria-label="<?php esc_attr_e('Sections', 'weight-loss-affordable'); ?>">
            <?php foreach ($sections as [$id, $label]) : ?>
                <a href="#<?php echo esc_attr($id); ?>" style="flex-shrink:0;padding:10px 16px;border-radius:999px;font-size:13px;font-weight:700;color:var(--ink-70)"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="t-layout">
            <div class="t-body">
                <section id="overview" class="reveal">
                    <div class="t-card">
                        <h2><?php echo esc_html(sprintf(__('What %s is and who it suits', 'weight-loss-affordable'), $t['name'])); ?></h2>
                        <?php if ($t['seo_intro']) : ?>
                            <p class="lead" style="font-size:18px;color:var(--ink)"><?php echo esc_html($t['seo_intro']); ?></p>
                        <?php endif; ?>
                        <?php foreach ($t['overview'] as $p) : ?>
                            <p><?php echo esc_html($p); ?></p>
                        <?php endforeach; ?>
                        <?php if ($t['benefits']) : ?>
                            <h3 style="font-size:20px;margin-top:28px;letter-spacing:-.02em"><?php esc_html_e('Key clinical benefits', 'weight-loss-affordable'); ?></h3>
                            <ul class="bullet-list">
                                <?php foreach ($t['benefits'] as $b) : ?>
                                    <li><img src="<?php echo esc_url(wla_eden('check')); ?>" alt=""><span><?php echo esc_html($b); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </section>

                <section id="how-it-works" class="reveal">
                    <h2 class="t-h2"><?php echo $is_diag ? esc_html(sprintf(__('What %s measures', 'weight-loss-affordable'), $t['name'])) : esc_html(sprintf(__('How %s works in your body', 'weight-loss-affordable'), $t['name'])); ?></h2>
                    <div class="mech-grid">
                        <?php foreach ($t['mechanism'] as $i => $m) : ?>
                            <div class="mech">
                                <span class="mech__num" style="background:<?php echo esc_attr($colors[$i % 3]); ?>"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                                <h3><?php echo esc_html($m['title']); ?></h3>
                                <p><?php echo esc_html($m['body']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="protocol" class="reveal" style="margin-top:56px">
                    <h2 class="t-h2"><?php echo $is_diag ? esc_html__('3-step collection & physician review', 'weight-loss-affordable') : esc_html__('Your personalized titration timeline', 'weight-loss-affordable'); ?></h2>
                    <ol class="timeline">
                        <?php foreach ($t['protocol'] as $i => $p) : ?>
                            <li>
                                <span class="timeline__n"><?php echo esc_html((string) ($i + 1)); ?></span>
                                <div>
                                    <h3><?php echo esc_html($p['phase']); ?> <span class="chip chip--mint"><?php echo esc_html($p['window']); ?></span></h3>
                                    <p><?php echo esc_html($p['detail']); ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>

                <?php if ($t['results']) :
                    $palette = ['#1fa465', '#1d1d1f', '#84a9fa', '#ffe46b', '#fba69e', '#90dcf7'];
                    $max = max(array_map(static fn($r) => $r['value'], $t['results'])) ?: 1;
                    ?>
                    <section id="results" class="reveal" style="margin-top:56px">
                        <h2 class="t-h2"><?php echo $is_diag ? esc_html__('Biomarker panel coverage', 'weight-loss-affordable') : esc_html__('Published clinical trial outcomes', 'weight-loss-affordable'); ?></h2>
                        <div class="t-card">
                            <?php foreach ($t['results'] as $i => $r) : ?>
                                <div class="chart-row">
                                    <div class="chart-row__top"><span><?php echo esc_html($r['label']); ?></span><span class="chart-row__pill"><?php echo esc_html((string) $r['value']); ?><?php echo str_starts_with($t['results_unit'], '%') ? '%' : ''; ?></span></div>
                                    <div class="chart-row__bar"><div class="chart-row__fill" data-width="<?php echo esc_attr((string) round(($r['value'] / $max) * 100, 2)); ?>" style="background:<?php echo esc_attr($palette[$i % count($palette)]); ?>"></div></div>
                                    <div class="chart-row__cap"><?php echo esc_html($r['caption']); ?></div>
                                </div>
                            <?php endforeach; ?>
                            <?php if ($t['results_unit']) : ?><p class="chart-unit"><?php echo esc_html($t['results_unit']); ?></p><?php endif; ?>
                            <?php if ($t['results_note']) : ?><p class="fine" style="margin-top:10px"><?php echo esc_html($t['results_note']); ?></p><?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($t['comparison']['columns'])) : ?>
                    <section id="compare" class="reveal" style="margin-top:56px">
                        <h2 class="t-h2"><?php echo esc_html($t['comparison_caption'] ?: __('Head to head', 'weight-loss-affordable')); ?></h2>
                        <div class="table-wrap">
                            <table class="compare">
                                <thead><tr><?php foreach ($t['comparison']['columns'] as $c) : ?><th><?php echo esc_html($c); ?></th><?php endforeach; ?></tr></thead>
                                <tbody>
                                    <?php foreach ($t['comparison']['rows'] as $row) : ?>
                                        <tr><?php foreach ($row as $cell) : ?><td><?php echo esc_html($cell); ?></td><?php endforeach; ?></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endif; ?>

                <section id="safety" class="reveal" style="margin-top:56px">
                    <h2 class="t-h2"><?php esc_html_e('Important safety information', 'weight-loss-affordable'); ?></h2>
                    <div class="safety-grid">
                        <div class="safety-box safety-box--warn">
                            <h3><?php esc_html_e('Common considerations', 'weight-loss-affordable'); ?></h3>
                            <ul><?php foreach ($t['safety']['common'] as $s) : ?><li><?php echo esc_html($s); ?></li><?php endforeach; ?></ul>
                        </div>
                        <div class="safety-box safety-box--danger">
                            <h3><?php esc_html_e('Serious risks & warnings', 'weight-loss-affordable'); ?></h3>
                            <ul><?php foreach ($t['safety']['serious'] as $s) : ?><li><?php echo esc_html($s); ?></li><?php endforeach; ?></ul>
                        </div>
                    </div>
                    <?php if ($t['safety']['note']) : ?>
                        <p class="fine" style="margin-top:14px;background:#fff;border-radius:22px;padding:18px;box-shadow:var(--shadow-card)"><?php echo esc_html($t['safety']['note']); ?></p>
                    <?php endif; ?>
                </section>

                <section id="reviews" class="reveal" style="margin-top:56px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
                        <div>
                            <h2 class="t-h2" style="margin-bottom:6px"><?php echo esc_html(sprintf(__('Member experiences with %s', 'weight-loss-affordable'), $t['name'])); ?></h2>
                        </div>
                        <button type="button" class="btn btn-outline btn-sm" data-open-review><?php esc_html_e('+ Share your story', 'weight-loss-affordable'); ?></button>
                    </div>
                    <?php get_template_part('template-parts/reviews', null, ['slug' => $t['slug'], 'limit' => 3, 'story' => $t]); ?>
                </section>

                <?php if ($t['faqs']) : ?>
                    <section id="faq" class="reveal" style="margin-top:56px">
                        <h2 class="t-h2"><?php echo esc_html(sprintf(__('Frequently asked about %s', 'weight-loss-affordable'), $t['name'])); ?></h2>
                        <?php get_template_part('template-parts/faq', null, ['items' => $t['faqs']]); ?>
                    </section>
                <?php endif; ?>
            </div>

            <aside class="sticky-rail">
                <?php get_template_part('template-parts/treatment/plan-widget', null, ['t' => $t]); ?>
                <div class="facts">
                    <h3 style="font-size:18px;letter-spacing:-.02em"><?php esc_html_e('Clinical quick facts', 'weight-loss-affordable'); ?></h3>
                    <dl>
                        <div><dt><?php esc_html_e('Category', 'weight-loss-affordable'); ?></dt><dd><?php echo esc_html($t['category_label']); ?></dd></div>
                        <div><dt><?php esc_html_e('Format', 'weight-loss-affordable'); ?></dt><dd><?php echo esc_html($t['form']); ?></dd></div>
                        <div><dt><?php esc_html_e('Dosing schedule', 'weight-loss-affordable'); ?></dt><dd><?php echo esc_html($t['cadence']); ?></dd></div>
                        <div><dt><?php esc_html_e('FDA approved', 'weight-loss-affordable'); ?></dt><dd><?php echo esc_html($t['fda_approved'] ? __('Yes (on-label)', 'weight-loss-affordable') : __('Compounded / off-label', 'weight-loss-affordable')); ?></dd></div>
                        <div><dt><?php esc_html_e('Telehealth partner', 'weight-loss-affordable'); ?></dt><dd>Heally (50 states)</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</section>
