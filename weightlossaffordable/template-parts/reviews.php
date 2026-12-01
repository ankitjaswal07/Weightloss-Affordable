<?php
/**
 * Member stories & experiences grid.
 * Args:
 *  - slug   (optional) treatment slug filter for real member stories
 *  - limit  (default 6) max real stories to show
 *  - story  (optional) normalised treatment array — when present, its
 *           one member story and three member experiences are rendered too.
 *
 * Compliance: real wla_review posts are published stories that came through the
 * front-end submission flow (moderated in wp-admin). Treatment-owned story and
 * experience entries are labelled "Illustrative example" unless an editor ticks
 * "Story is real & permissioned" in the treatment editor — unapproved copy is
 * never presented as a genuine testimonial.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$slug    = $args['slug'] ?? '';
$limit   = (int) ($args['limit'] ?? 6);
$t       = $args['story'] ?? null;
$query   = [
    'post_type'   => 'wla_review',
    'post_status' => 'publish',
    'numberposts' => $limit,
    'orderby'     => 'date',
    'order'       => 'DESC',
];
if ($slug !== '') {
    $query['meta_query'] = [['key' => '_wla_treatment_slug', 'value' => $slug]];
}
$reviews = get_posts($query);

if (!$reviews && $slug === '') {
    // Fall back to the most recent stories across the catalogue.
    unset($query['meta_query']);
    $reviews = get_posts($query);
}

$story       = $t['story'] ?? null;
$experiences = ($t['experiences'] ?? []);
$has_story   = $story && trim($story['quote'] . $story['title']) !== '';
$experiences = array_values(array_filter($experiences, static fn($e) => trim($e['text']) !== ''));
$experiences = array_slice($experiences, 0, 3);
?>
<div class="reviews">
    <?php if (!$reviews && !$has_story && !$experiences) : ?>
        <div class="review" style="grid-column:1/-1;text-align:center">
            <h4><?php esc_html_e('Be the first to share your story.', 'weight-loss-affordable'); ?></h4>
            <p><?php esc_html_e('Members can publish a short story after their visit.', 'weight-loss-affordable'); ?></p>
        </div>
    <?php endif; ?>

    <?php /* ---- 1. The treatment's member story ---- */ ?>
    <?php if ($has_story) :
        $approved = !empty($story['approved']);
        ?>
        <article class="review review--story">
            <div>
                <div class="review__label-row">
                    <span class="chip chip--mint"><?php esc_html_e('Member story', 'weight-loss-affordable'); ?></span>
                    <?php if ($approved) : ?>
                        <span class="story-flag story-flag--approved"><?php esc_html_e('Shared with permission', 'weight-loss-affordable'); ?></span>
                    <?php else : ?>
                        <span class="story-flag"><?php esc_html_e('Illustrative example — not a real testimonial', 'weight-loss-affordable'); ?></span>
                    <?php endif; ?>
                </div>
                <h4 style="margin-top:14px"><?php echo esc_html($story['title'] !== '' ? $story['title'] : ($t['name'] ?? '')); ?></h4>
                <p><?php echo esc_html($story['quote']); ?></p>
            </div>
            <div class="review__who">
                <div>
                    <strong><?php echo esc_html($story['name'] !== '' ? $story['name'] : __('A member', 'weight-loss-affordable')); ?></strong><?php if ($approved && $story['name'] !== '') : ?> ✓<?php endif; ?>
                    <?php if ($story['location'] !== '') : ?><div class="fine"><?php echo esc_html($story['location']); ?></div><?php endif; ?>
                </div>
                <div style="text-align:right">
                    <strong style="font-size:13px"><?php echo esc_html($t['name'] ?? ''); ?></strong>
                    <?php if (!empty($story['months'])) : ?><div class="fine"><?php echo esc_html(sprintf(__('%d mos · 100%% online', 'weight-loss-affordable'), (int) $story['months'])); ?></div><?php endif; ?>
                </div>
            </div>
        </article>
    <?php endif; ?>

    <?php /* ---- 2. Three member experiences ---- */ ?>
    <?php foreach ($experiences as $e) : ?>
        <article class="review review--exp">
            <div>
                <div class="review__label-row">
                    <span class="chip chip--white"><?php esc_html_e('Member experience', 'weight-loss-affordable'); ?></span>
                    <span class="story-flag"><?php esc_html_e('Illustrative example', 'weight-loss-affordable'); ?></span>
                </div>
                <h4 style="margin-top:12px"><?php echo esc_html($e['name']); ?></h4>
                <p><?php echo esc_html($e['text']); ?></p>
            </div>
        </article>
    <?php endforeach; ?>

    <?php /* ---- 3. Published member stories from the database ---- */ ?>
    <?php foreach ($reviews as $r) :
        $rating = (int) get_post_meta($r->ID, '_wla_rating', true) ?: 5;
        $name   = (string) get_post_meta($r->ID, '_wla_author_name', true);
        $loc    = (string) get_post_meta($r->ID, '_wla_location', true);
        $badge  = (string) get_post_meta($r->ID, '_wla_metric_badge', true);
        $tname  = (string) get_post_meta($r->ID, '_wla_treatment_name', true);
        $months = (int) get_post_meta($r->ID, '_wla_months_on_plan', true);
        ?>
        <article class="review">
            <div>
                <div class="review__label-row">
                    <span class="stars"><?php echo esc_html(str_repeat('★', $rating)); ?></span>
                    <?php if ($badge) : ?><span class="chip chip--mint"><?php echo esc_html($badge); ?></span><?php endif; ?>
                </div>
                <h4 style="margin-top:14px">“<?php echo esc_html(get_the_title($r)); ?>”</h4>
                <p><?php echo esc_html(wp_strip_all_tags($r->post_content)); ?></p>
            </div>
            <div class="review__who">
                <div>
                    <strong><?php echo esc_html($name); ?></strong> ✓
                    <div class="fine"><?php echo esc_html($loc); ?></div>
                </div>
                <div style="text-align:right">
                    <strong style="font-size:13px"><?php echo esc_html($tname); ?></strong>
                    <?php if ($months) : ?><div class="fine"><?php echo esc_html(sprintf(__('%d mos · 100%% online', 'weight-loss-affordable'), $months)); ?></div><?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
