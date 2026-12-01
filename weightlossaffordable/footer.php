<?php
/**
 * Global footer: live category links, page links, newsletter, Heally handoff and legal copy.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
</main>

<footer class="wla-footer">
    <div class="wrap">
        <div class="wla-footer__grid">
            <div>
                <?php get_template_part('template-parts/logo', null, ['light' => true]); ?>
                <p class="about">
                    <?php esc_html_e('Fast, personal prescription health and wellness: weight loss, healthy aging, peptides, hormones and labwork, prescribed online and delivered to your door. All clinical care, prescribing and fulfillment are provided by our third-party partner', 'weight-loss-affordable'); ?>
                    <a href="<?php echo esc_url(wla_heally_url(null, 'consult')); ?>" target="_blank" rel="noopener noreferrer">Heally</a>.
                </p>
                <form class="newsletter" data-subscribe data-source="footer">
                    <input type="email" name="email" placeholder="<?php esc_attr_e('you@email.com', 'weight-loss-affordable'); ?>" aria-label="<?php esc_attr_e('Email address', 'weight-loss-affordable'); ?>">
                    <button type="submit" aria-label="<?php esc_attr_e('Subscribe', 'weight-loss-affordable'); ?>"><?php echo wla_icon('arrow'); ?></button>
                </form>
                <p class="fine" data-sub-msg hidden style="color:var(--lime);margin-top:8px"></p>
                <p class="fine--legal"><?php esc_html_e('By subscribing you agree to receive occasional email updates. One click unsubscribes you; we never sell your address.', 'weight-loss-affordable'); ?></p>
            </div>

            <?php foreach (wla_categories() as $slug => $cat) :
                $term  = get_term_by('slug', $slug, 'treatment_category');
                $items = wla_query_treatments(['category' => $slug, 'per_page' => 6]);
                ?>
                <div>
                    <h4><?php echo esc_html($cat['label']); ?></h4>
                    <ul>
                        <?php foreach ($items as $t) : ?>
                            <li><a href="<?php echo esc_url($t['permalink']); ?>"><?php echo esc_html($t['name']); ?></a></li>
                        <?php endforeach; ?>
                        <?php if ($term) : ?>
                            <li><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php esc_html_e('View all →', 'weight-loss-affordable'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endforeach; ?>

            <div>
                <h4><?php esc_html_e('Company', 'weight-loss-affordable'); ?></h4>
                <ul>
                    <?php foreach (wla_layout_pages() as $p) : ?>
                        <li><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['title']); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>"><?php esc_html_e('Full catalog', 'weight-loss-affordable'); ?></a></li>
                    <li><a href="<?php echo esc_url(wla_phone_href()); ?>"><?php echo esc_html(wla_phone()); ?></a></li>
                    <li><?php wla_open_button(__('Get started', 'weight-loss-affordable'), 'btn btn-white btn-xs', '', 'consult'); ?></li>
                </ul>
            </div>
        </div>

        <div class="wla-footer__trust">
            <span><?php echo wla_icon('shield', 'icon'); ?> <?php esc_html_e('Licensed in all 50 states', 'weight-loss-affordable'); ?></span>
            <span><?php echo wla_icon('pin', 'icon'); ?> <?php esc_html_e('US-licensed pharmacies only', 'weight-loss-affordable'); ?></span>
            <span><?php echo wla_icon('card', 'icon'); ?> <?php esc_html_e('FSA & HSA accepted', 'weight-loss-affordable'); ?></span>
            <span><?php echo wla_icon('check_circle', 'icon'); ?> <?php esc_html_e('Free first consultation', 'weight-loss-affordable'); ?></span>
        </div>

        <div class="wla-footer__legal">
            <p><?php echo esc_html(wla_opt('footer_disclaimer', 'Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Prescriptions are issued only after an online consultation with an independent licensed provider.')); ?></p>
            <p>© <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?> · <?php esc_html_e('Care provided by Heally', 'weight-loss-affordable'); ?> · <?php esc_html_e('All rights reserved.', 'weight-loss-affordable'); ?></p>
        </div>
    </div>
</footer>

<?php get_template_part('template-parts/modals'); ?>
<?php wp_footer(); ?>
</body>
</html>
