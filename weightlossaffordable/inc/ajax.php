<?php
/**
 * Front-end AJAX endpoints: intake, saved plans, member stories, subscribers.
 * Every request is nonce-protected and saved to the private wla_lead / wla_review types.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register public + logged-in handlers.
 */
add_action('wp_ajax_wla_intake', 'wla_ajax_intake');
add_action('wp_ajax_nopriv_wla_intake', 'wla_ajax_intake');
add_action('wp_ajax_wla_save_plan', 'wla_ajax_save_plan');
add_action('wp_ajax_nopriv_wla_save_plan', 'wla_ajax_save_plan');
add_action('wp_ajax_wla_submit_review', 'wla_ajax_submit_review');
add_action('wp_ajax_nopriv_wla_submit_review', 'wla_ajax_submit_review');
add_action('wp_ajax_wla_subscribe', 'wla_ajax_subscribe');
add_action('wp_ajax_nopriv_wla_subscribe', 'wla_ajax_subscribe');

add_action('admin_post_wla_import_demo', 'wla_handle_import_demo');

/**
 * Verify the public nonce and return a clean string from the request.
 */
function wla_req(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? sanitize_text_field(wp_unslash((string) $_POST[$key])) : $default;
}

function wla_check_nonce(): void
{
    if (!check_ajax_referer('wla_public', 'nonce', false)) {
        wp_send_json_error(['message' => __('Your session expired. Please refresh the page and try again.', 'weight-loss-affordable')], 403);
    }
}

/**
 * Create a private lead record with meta.
 */
function wla_create_lead(string $type, string $title, array $meta): int
{
    $id = wp_insert_post([
        'post_type'   => 'wla_lead',
        'post_status' => 'private',
        'post_title'  => $title,
    ], true);

    if (is_wp_error($id)) {
        return 0;
    }
    update_post_meta($id, '_wla_lead_type', $type);
    update_post_meta($id, '_wla_lead_status', 'requested');
    foreach ($meta as $k => $v) {
        update_post_meta($id, '_wla_' . $k, $v);
    }
    return (int) $id;
}

/**
 * Consultation intake from the 4-step modal.
 */
function wla_ajax_intake(): void
{
    wla_check_nonce();

    $name  = wla_req('full_name');
    $email = sanitize_email(wla_req('email'));
    if ($name === '' || $email === '') {
        wp_send_json_error(['message' => __('Name and email are required.', 'weight-loss-affordable')], 400);
    }
    if (!is_email($email)) {
        wp_send_json_error(['message' => __('Please enter a valid email address.', 'weight-loss-affordable')], 400);
    }
    if (wla_req('consent') !== '1') {
        wp_send_json_error(['message' => __('Please agree to the consent statement before continuing.', 'weight-loss-affordable')], 400);
    }

    $slug       = sanitize_title(wla_req('treatment_slug'));
    $treatment  = $slug ? wla_get_treatment_by_slug($slug) : null;
    $treatment_name = $treatment ? $treatment['name'] : wla_req('treatment_name', 'Provider-Recommended Plan');
    $bmi        = (float) wla_req('bmi', '0');

    $id = wla_create_lead('consultation', $name . ' — ' . $treatment_name, [
        'full_name'       => $name,
        'email'           => $email,
        'phone'           => wla_req('phone'),
        'state'           => strtoupper(substr(wla_req('state'), 0, 2)),
        'treatment_slug'  => $slug,
        'treatment_name'  => $treatment_name,
        'goal'            => wla_req('goal'),
        'bmi'             => $bmi > 0 ? number_format($bmi, 1, '.', '') : '',
        'starting_weight' => (string) absint(wla_req('starting_weight', '0')),
        'target_weight'   => (string) absint(wla_req('target_weight', '0')),
        'plan_cadence'    => wla_req('plan_cadence', 'monthly'),
        'contact_pref'    => wla_req('contact_preference', 'video'),
        'notes'           => sanitize_textarea_field(wp_unslash((string) ($_POST['notes'] ?? ''))),
        'consent'         => '1',
        'consent_at'      => current_time('mysql'),
        'consent_text'    => __('Contact consent ticked at intake (see site privacy policy).', 'weight-loss-affordable'),
    ]);

    if (!$id) {
        wp_send_json_error(['message' => __('We could not save your request. Please continue directly to Heally.', 'weight-loss-affordable')], 500);
    }

    /**
     * Fires after a consultation intake is stored. Hook CRM / email here.
     */
    do_action('wla_consultation_saved', $id, $email, $treatment);

    wp_send_json_success([
        'id'        => $id,
        'reference' => 'WLA-' . (1000 + $id),
        'heallyUrl' => wla_heally_url($treatment ? (int) $treatment['id'] : null, 'order'),
    ]);
}

/**
 * Save a BMI / calculator plan with an email for a later Heally visit.
 */
function wla_ajax_save_plan(): void
{
    wla_check_nonce();

    $email = sanitize_email(wla_req('email'));
    if ($email === '' || !is_email($email)) {
        wp_send_json_error(['message' => __('Please enter a valid email address.', 'weight-loss-affordable')], 400);
    }

    $slug = sanitize_title(wla_req('recommended_slug'));
    $id = wla_create_lead('plan', 'Plan — ' . $email, [
        'email'            => $email,
        'calculator_type'  => wla_req('calculator_type', 'bmi'),
        'bmi'              => wla_req('bmi'),
        'bmr'              => (string) absint(wla_req('bmr', '0')),
        'tdee'             => (string) absint(wla_req('tdee', '0')),
        'target_calories'  => (string) absint(wla_req('target_calories', '0')),
        'protein_grams'    => (string) absint(wla_req('protein_grams', '0')),
        'treatment_slug'   => $slug,
        'summary'          => wla_req('summary'),
    ]);

    wp_send_json_success([
        'id'        => $id,
        'heallyUrl' => wla_heally_url(null, 'eligible') . ($slug ? '&treatment=' . rawurlencode($slug) : ''),
    ]);
}

/**
 * Member story submission (published immediately, moderated from the admin list).
 */
function wla_ajax_submit_review(): void
{
    wla_check_nonce();

    $author   = wla_req('author_name');
    $headline = wla_req('headline');
    $body     = sanitize_textarea_field(wp_unslash((string) ($_POST['body'] ?? '')));
    if ($author === '' || $headline === '' || $body === '') {
        wp_send_json_error(['message' => __('Name, headline, and story are required.', 'weight-loss-affordable')], 400);
    }
    if (wla_req('consent') !== '1') {
        wp_send_json_error(['message' => __('Please confirm you have permission to share this story.', 'weight-loss-affordable')], 400);
    }

    $slug    = sanitize_title(wla_req('treatment_slug'));
    $post    = $slug ? get_page_by_path($slug, OBJECT, 'treatment') : null;
    $tname   = $post ? get_the_title($post) : wla_req('treatment_name', 'Personalized Plan');
    $rating  = min(5, max(1, (int) wla_req('rating', '5')));

    // Stories are held for editorial review (pending) so only real, permissioned
    // testimonials are ever published — never auto-"verified" claims.
    $id = wp_insert_post([
        'post_type'    => 'wla_review',
        'post_status'  => 'pending',
        'post_title'   => $headline,
        'post_content' => $body,
    ], true);

    if (is_wp_error($id)) {
        wp_send_json_error(['message' => __('Could not submit your story right now.', 'weight-loss-affordable')], 500);
    }

    update_post_meta($id, '_wla_author_name', $author);
    update_post_meta($id, '_wla_location', wla_req('location', 'United States'));
    update_post_meta($id, '_wla_treatment_slug', $slug);
    update_post_meta($id, '_wla_treatment_name', $tname);
    update_post_meta($id, '_wla_rating', (string) $rating);
    update_post_meta($id, '_wla_metric_badge', wla_req('metric_badge', ''));
    update_post_meta($id, '_wla_months_on_plan', (string) max(1, min(36, (int) wla_req('months_on_plan', '3'))));
    update_post_meta($id, '_wla_consent', '1');
    update_post_meta($id, '_wla_consent_at', current_time('mysql'));
    update_post_meta($id, '_wla_pending_review', 1);

    wp_send_json_success(['id' => $id]);
}

/**
 * Newsletter subscription, de-duplicated by email.
 */
function wla_ajax_subscribe(): void
{
    wla_check_nonce();

    $email = sanitize_email(wla_req('email'));
    if ($email === '' || !is_email($email)) {
        wp_send_json_error(['message' => __('Enter a valid email address.', 'weight-loss-affordable')], 400);
    }

    $existing = get_posts([
        'post_type'   => 'wla_lead',
        'post_status' => 'private',
        'meta_query'  => [
            ['key' => '_wla_lead_type', 'value' => 'subscriber'],
            ['key' => '_wla_email', 'value' => $email],
        ],
        'fields'      => 'ids',
        'numberposts' => 1,
    ]);

    if (!$existing) {
        wla_create_lead('subscriber', 'Subscriber — ' . $email, ['email' => $email, 'source' => wla_req('source', 'footer')]);
    }
    wp_send_json_success(['message' => __('You are on the list.', 'weight-loss-affordable')]);
}

/**
 * Admin-post handler for the demo importer.
 */
function wla_handle_import_demo(): void
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Not allowed.', 'weight-loss-affordable'));
    }
    check_admin_referer('wla_import_demo');

    $counts = wla_import_demo_content();
    if (function_exists('wla_ensure_home_page')) {
        wla_ensure_home_page();
    }
    wp_safe_redirect(add_query_arg([
        'page'         => 'wla-options',
        'wla_imported' => $counts['treatments'],
        'wla_pages'    => $counts['pages'],
    ], admin_url('admin.php')));
    exit;
}
