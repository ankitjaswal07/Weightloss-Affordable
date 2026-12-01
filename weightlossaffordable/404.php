<?php
/**
 * 404 page with live suggestions.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$popular = array_slice(wla_query_treatments(), 0, 6);
?>
<section class="section section--paper not-found">
    <div class="wrap">
        <span class="eyebrow"><?php esc_html_e('Page not found', 'weight-loss-affordable'); ?></span>
        <h1 style="margin-top:20px"><?php esc_html_e("That page moved — the treatments didn't.", 'weight-loss-affordable'); ?></h1>
        <p class="lead" style="margin:18px auto 0;max-width:560px"><?php printf(esc_html__('Here are the treatments patients ask about most, or browse all %d options.', 'weight-loss-affordable'), count(wla_query_treatments())); ?></p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:28px">
            <?php foreach ($popular as $t) : ?>
                <a class="chip chip--white" href="<?php echo esc_url($t['permalink']); ?>" style="font-size:13px;letter-spacing:0;text-transform:none;padding:10px 16px"><?php echo esc_html($t['name']); ?> · $<?php echo esc_html((string) $t['price']); ?>/mo</a>
            <?php endforeach; ?>
        </div>
        <div class="btn-row" style="justify-content:center;margin-top:34px">
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to the homepage', 'weight-loss-affordable'); ?></a>
            <a class="btn btn-outline" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('All treatments', 'weight-loss-affordable'); ?></a>
        </div>
    </div>
</section>
<?php
get_footer();
