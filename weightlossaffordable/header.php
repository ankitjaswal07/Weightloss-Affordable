<?php
/**
 * Global header: announcement banner with language switcher, sticky navigation
 * and actions.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content" style="position:absolute;left:-9999px"><?php esc_html_e('Skip to content', 'weight-loss-affordable'); ?></a>

<div class="wla-banner" role="region" aria-label="<?php esc_attr_e('Announcements', 'weight-loss-affordable'); ?>">
    <span class="wla-banner__tag"><?php esc_html_e('50-State Licensed Telehealth', 'weight-loss-affordable'); ?></span>
    <div style="flex:1;text-align:center">
        <?php foreach (wla_banner_messages() as $i => $msg) : ?>
            <button type="button" class="wla-banner-msg wla-banner__msg" <?php echo $i ? 'hidden' : ''; ?> data-banner-cta data-slug="">
                <span><?php echo esc_html($msg); ?></span>
                <span style="text-decoration:underline;text-underline-offset:2px"><?php esc_html_e('Get started →', 'weight-loss-affordable'); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    <div class="wla-banner__right">
        <?php wla_language_switcher('banner'); ?>
        <?php if (is_user_logged_in()) : ?>
            <a class="wla-banner__studio" href="<?php echo esc_url(admin_url()); ?>"><?php esc_html_e('Admin', 'weight-loss-affordable'); ?></a>
        <?php endif; ?>
    </div>
</div>

<header class="wla-header" id="site-header">
    <div class="wla-header__inner">
        <?php get_template_part('template-parts/logo'); ?>

        <?php get_template_part('template-parts/nav'); ?>

        <div class="wla-header__actions">
            <button type="button" class="wla-search-btn" data-open-search aria-label="<?php esc_attr_e('Search treatments', 'weight-loss-affordable'); ?>">
                <?php echo wla_icon('search'); ?>
                <span><?php esc_html_e('Search', 'weight-loss-affordable'); ?></span>
                <kbd class="wla-kbd">⌘K</kbd>
            </button>

            <button type="button" class="wla-iconbtn" data-open-saved aria-label="<?php esc_attr_e('Saved treatments', 'weight-loss-affordable'); ?>">
                <?php echo wla_icon('heart'); ?>
                <span class="wla-badge-count" data-saved-count hidden>0</span>
            </button>

            <?php wla_open_button(__("See if you're eligible", 'weight-loss-affordable'), 'btn btn-outline btn-sm btn-hide-sm', '', 'eligible'); ?>
            <?php wla_open_button(__('Get Started', 'weight-loss-affordable'), 'btn btn-primary btn-sm btn-hide-sm', '', 'consult'); ?>

            <button type="button" class="wla-iconbtn wla-burger" data-open-drawer aria-label="<?php esc_attr_e('Open menu', 'weight-loss-affordable'); ?>">
                <?php echo wla_icon('menu'); ?>
            </button>
        </div>
    </div>
</header>

<main id="content" class="site-main">
