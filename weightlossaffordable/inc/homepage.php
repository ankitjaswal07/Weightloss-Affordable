<?php
/**
 * Dedicated Home page + section-by-section homepage content editor.
 *
 * - Creates a "Home" page using the WLA - Home template and points
 *   Settings > Reading at it on activation.
 * - Every homepage section exposes EVERY piece of copy/card content in the
 *   "Homepage Sections" editor — pre-filled with the live design defaults so
 *   no field is ever blank — plus a Show/Hide toggle per section.
 * - wla_home_field() is the single source of truth: templates read overrides
 *   from post meta and fall back to the same defaults the editor displays.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Homepage sections and every field each one exposes.
 * field key => [label, type, default]
 *   type: text|textarea|url|background|visibility|divider
 *   default: string, or Closure for values computed at render time.
 */
function wla_home_sections_schema(): array
{
    $text = 'text';
    $area = 'textarea';
    $url  = 'url';
    $bg   = 'background';
    $vis  = 'visibility';
    $div  = 'divider';

    return [
        /* ---------------------------------------------------- 1. HERO --- */
        'hero' => [
            'label'  => '1. Hero',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'words'          => ['Rotating headline words (one per line)', $area, "Weight Loss\nMuscle growth\nAnti-aging\nHormones\nLab testing\nLongevity"],
                'suffix'         => ['Headline suffix (after the rotating word)', $text, static fn() => (string) wla_opt('home_hero_suffix', 'tailored to you')],
                'sub'            => ['Subheadline', $area, static fn() => (string) wla_opt('home_hero_sub', 'Look, feel and perform your best every day.')],
                'cta_primary'    => ['Primary button text', $text, 'Get started'],
                'cta_secondary'  => ['Secondary button text', $text, "See if you're eligible"],
                'usp_1'          => ['USP item 1', $text, '250,000+ patients served'],
                'usp_2'          => ['USP item 2', $text, 'Free expedited shipping'],
                'usp_3'          => ['USP item 3', $text, 'FSA & HSA eligible with all plans'],
                'learn_label'    => ['Card link label', $text, 'Learn More'],
                'divider_1' => ['Featured cards (bento)', $div, ''],
                'card1_top'      => ['Card 1 — small line', $text, 'Personalized'],
                'card1_main'     => ['Card 1 — main line', $text, 'GLP-1 Treatments'],
                'card1_sub'      => ['Card 1 — description', $text, 'for weight loss'],
                'card1_image'    => ['Card 1 — image (normal)', $url, static fn() => wla_eden('hero_1')],
                'card1_hover'    => ['Card 1 — image (hover)', $url, static fn() => wla_eden('hero_1_hover')],
                'card2_top'      => ['Card 2 — small line', $text, 'Men’s health'],
                'card2_main'     => ['Card 2 — main line', $text, 'Testosterone Care'],
                'card2_sub'      => ['Card 2 — description', $text, 'for energy, strength & libido'],
                'card2_image'    => ['Card 2 — image (normal)', $url, static fn() => wla_eden('hero_2')],
                'card2_hover'    => ['Card 2 — image (hover)', $url, static fn() => wla_eden('hero_2_hover')],
                'card3_top'      => ['Card 3 — small line', $text, ''],
                'card3_main'     => ['Card 3 — main line', $text, 'Tirzepatide'],
                'card3_sub'      => ['Card 3 — description', $text, 'for clinical weight loss'],
                'card3_image'    => ['Card 3 — image (normal)', $url, static fn() => wla_eden('hero_3')],
                'card3_hover'    => ['Card 3 — image (hover)', $url, static fn() => wla_eden('hero_3_hover')],
                'divider_2' => ['Small cards', $div, ''],
                'sub1_title'     => ['Small card 1 — title', $text, 'GLP-1 Pills'],
                'sub1_line'      => ['Small card 1 — description', $text, 'daily oral options'],
                'sub1_image'     => ['Small card 1 — image', $url, static fn() => wla_eden('sub_1')],
                'sub2_title'     => ['Small card 2 — title', $text, 'Male Fertility'],
                'sub2_line'      => ['Small card 2 — description', $text, 'testosterone & fertility care'],
                'sub2_image'     => ['Small card 2 — image', $url, static fn() => wla_eden('sub_2')],
                'sub3_title'     => ['Small card 3 — title', $text, 'B12 + Metabolic'],
                'sub3_line'      => ['Small card 3 — description', $text, 'for mood and energy'],
                'sub3_image'     => ['Small card 3 — image', $url, static fn() => wla_eden('sub_3')],
                'sub4_title'     => ['Small card 4 — title', $text, '100-Biomarker Labs'],
                'sub4_line'      => ['Small card 4 — description', $text, 'doctor-reviewed baseline'],
                'sub4_image'     => ['Small card 4 — image', $url, static fn() => wla_eden('sub_4')],
                'divider_3' => ['Ticker strip (one item per line)', $div, ''],
                'ticker'         => ['Ticker items', $area, implode("\n", [
                    '250,000+ patients served', 'Personalized support', '100% entirely online',
                    'FSA & HSA eligible', 'Free & discreet shipping with all plans',
                    'FDA-registered labs', '24/7 provider messaging', 'Customized to your needs',
                    'Same-day provider visits & prescriptions', 'Compounded in the USA',
                ])],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* ------------------------------------------ 2. WEIGHT LOSS ------ */
        'weight_loss' => [
            'label'  => '2. Medical Weight Loss',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'eyebrow'        => ['Eyebrow badge', $text, 'Medical weight loss'],
                'heading'        => ['Heading', $text, 'Lose weight with a plan made just for you'],
                'check_1'        => ['Checklist item 1', $text, 'Same-day provider visits and prescriptions'],
                'check_2'        => ['Checklist item 2', $text, 'Access Ozempic®, Wegovy®, Zepbound®, and other GLP-1s'],
                'check_3'        => ['Checklist item 3', $text, 'FSA & HSA eligible with all plans'],
                'cta_primary'    => ['Primary button text', $text, 'Get started'],
                'cta_secondary'  => ['Secondary button text', $text, "See if you're eligible"],
                'disclaimer'     => ['Clinical footnote', $area, '*Members on GLP-1 injections reported an average weight loss of 14.9%–20.9% in published clinical trials when combined with a reduced-calorie diet and increased physical activity. Individual results vary.'],
                'image'          => ['Feature image (normal)', $url, static fn() => wla_eden('woman')],
                'hover_image'    => ['Feature image (hover)', $url, ''],
                'chip_label'     => ['Image chip — small label', $text, 'GLP-1 program'],
                'chip_value'     => ['Image chip — price line', $text, static fn() => sprintf('%s/mo Semaglutide · %s/mo Tirzepatide', wla_money(149), wla_money(299))],
                'badge'          => ['Image chip — badge', $text, 'Free MD visit'],
                'divider_4' => ['Interactive tiles', $div, ''],
                'tile1_heading'  => ['BMI tile — heading', $text, 'Check your BMI'],
                'tile1_sub'      => ['BMI tile — sub-line', $text, 'Enter your height and weight below'],
                'tile1_button'   => ['BMI tile — button', $text, 'Calculate BMI & view options'],
                'tile2_chip'     => ['Video tile — chip', $text, 'Tailored formulations'],
                'tile2_heading'  => ['Video tile — heading', $text, 'Injections, daily tablets & metabolic support'],
                'tile2_body'     => ['Video tile — description', $area, 'Your provider matches your biology and schedule to the right weekly pen or needle-free pill.'],
                'tile2_button'   => ['Video tile — button', $text, 'Find my match'],
                'tile3_label'    => ['Projection tile — label', $text, 'You could lose'],
                'tile3_cta'      => ['Projection tile — button', $text, static fn() => sprintf(__('Start %1$s (%2$s/mo)', 'weight-loss-affordable'), 'Tirzepatide', wla_money(299))],
                'footer_note'    => ['Section footnote', $area, 'Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Charts are for illustrative purposes only.'],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* --------------------------------------------- 3. CATALOG ------- */
        'catalog' => [
            'label'  => '3. Treatment Catalog',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'eyebrow'        => ['Eyebrow badge', $text, 'Treatment catalog'],
                'heading'        => ['Heading', $text, static fn() => sprintf(__('Explore all %d personalized treatments', 'weight-loss-affordable'), count(wla_query_treatments()))],
                'sub'            => ['Paragraph', $area, 'Search, filter by format or monthly budget, tap + on any card to flip pricing tiers, save favorites to your shortlist, or compare up to three treatments side by side.'],
                'cta_primary'    => ['Button text', $text, 'Full treatment archive'],
                'cta_link'       => ['Button link', $url, static fn() => (string) get_post_type_archive_link('treatment')],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* ------------------------------------------ 4. MEN'S HEALTH ----- */
        'mens_health' => [
            'label'  => '4. Men’s Health',
            'fields' => [
                'visible'          => ['Section visibility', $vis, '1'],
                'eyebrow'          => ['Eyebrow badge', $text, 'Men’s health collection'],
                'heading'          => ['Heading', $text, 'Performance, testosterone & men’s health care'],
                'cta_primary'      => ['Top button text', $text, 'Get started'],
                'cta_secondary'    => ['Top button text 2', $text, "See if you're eligible"],
                'divider_5' => ['Feature card', $div, ''],
                'callout_heading'  => ['Card heading', $text, 'More than a prescription — a full men’s health plan'],
                'callout_sub'      => ['Card paragraph', $area, 'Physician-led testosterone, fertility and performance care: TRT therapy, enclomiphene, 3-in-1 sexual treatment and male fertility testing — reviewed by a licensed provider and shipped from US-licensed pharmacies.'],
                'check_1'          => ['Card checklist item 1', $text, 'TRT and enclomiphene with lab-guided dosing'],
                'check_2'          => ['Card checklist item 2', $text, 'Male fertility testing and sperm-count panels'],
                'check_3'          => ['Card checklist item 3', $text, 'Discreet daily tablets and injections, delivered free'],
                'callout_cta'      => ['Card button text', $text, 'Get started'],
                'browse_label'     => ['Browse button text', $text, 'Browse men’s health treatments'],
                'image'            => ['Card image (normal)', $url, static fn() => wla_eden('usp_pens')],
                'hover_image'      => ['Card image (hover)', $url, ''],
                'divider_6' => ['Anchor tile', $div, ''],
                'anchor_chip'      => ['Anchor tile — chip', $text, 'Physician supervised'],
                'anchor_heading'   => ['Anchor tile — heading', $text, 'Testosterone done right'],
                'anchor_sub'       => ['Anchor tile — description', $text, 'Baseline labs, tailored dosing and ongoing check-ins'],
                'footer_note'      => ['Section footnote', $area, 'Compounded medications are not approved by the FDA and have not been reviewed for safety, effectiveness, or quality. Prescription products require an online consultation with a licensed provider.'],
                'background'       => ['Background', $bg, 'default'],
            ],
        ],

        /* ------------------------------------ 5. USP & MEDICAL EXPERTS --- */
        'experts' => [
            'label'  => '5. USP & Medical Experts',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'eyebrow'        => ['Eyebrow badge', $text, '100% online care'],
                'heading'        => ['Heading', $text, 'Completely online on your schedule'],
                'cta_primary'    => ['Button text', $text, 'Get started'],
                'cta_secondary'  => ['Secondary button text', $text, "See if you're eligible"],
                'divider_7' => ['USP cards', $div, ''],
                'usp1_title'     => ['USP 1 — title', $text, '24/7 provider support'],
                'usp1_body'      => ['USP 1 — description', $area, 'Direct messaging and 15-minute video check-ins with licensed clinicians'],
                'usp2_title'     => ['USP 2 — title', $text, 'Easily manage treatments'],
                'usp2_body'      => ['USP 2 — description', $area, 'Refills, dose adjustments and lab results in one secure patient portal'],
                'usp3_title'     => ['USP 3 — title', $text, 'Access to FDA-approved medication options'],
                'usp3_body'      => ['USP 3 — description', $area, 'Wegovy®, Zepbound®, Ozempic®, Mounjaro® and clearly labeled compounded options'],
                'usp4_title'     => ['USP 4 — title', $text, 'Free expedited shipping'],
                'usp4_body'      => ['USP 4 — description', $area, 'Discreet, temperature-controlled delivery in 24–48 hours from US pharmacies'],
                'usp5_title'     => ['USP 5 — title', $text, '100-biomarker at-home labs'],
                'usp5_body'      => ['USP 5 — description', $area, 'Know your metabolic and hormonal baseline before changing a thing'],
                'usp1_image'     => ['USP 1 — image', $url, static fn() => wla_eden('usp_support')],
                'usp2_image'     => ['USP 2 — image', $url, static fn() => wla_eden('usp_app')],
                'usp3_image'     => ['USP 3 — image', $url, static fn() => wla_eden('usp_pens')],
                'usp4_image'     => ['USP 4 — image', $url, static fn() => wla_eden('usp_box')],
                'usp5_image'     => ['USP 5 — image', $url, static fn() => wla_img('/images/lab-kit.jpg')],
                'disclaimer'     => ['USP footnote', $area, 'Compounded medications are not FDA-approved. Prescriptions are issued only after an online consultation with an independent licensed provider. Medications are dispensed by state-licensed pharmacies.'],
                'divider_8' => ['Medical experts', $div, ''],
                'team_eyebrow'   => ['Team eyebrow badge', $text, 'Clinical oversight'],
                'team_heading'   => ['Team heading', $text, 'Trusted by leading medical experts, personalized to you'],
                'doc1_name'      => ['Expert 1 — name', $text, 'Dr. Halland Chen, M.D.'],
                'doc1_role'      => ['Expert 1 — role', $text, 'Chief Medical Innovation Advisor'],
                'doc1_bio'       => ['Expert 1 — bio', $area, 'Longevity medicine, regenerative medicine, NAD therapy, functional medicine and anti-aging.'],
                'doc2_name'      => ['Expert 2 — name', $text, 'Dr. Rebecca Emch, Pharm.D.'],
                'doc2_role'      => ['Expert 2 — role', $text, 'VP of Pharmacy Standards'],
                'doc2_bio'       => ['Expert 2 — bio', $area, 'Non-sterile compounding oversight, functional medicine, telehealth pharmacy operations and regulatory compliance.'],
                'doc3_name'      => ['Expert 3 — name', $text, 'Dr. Matthew Bennett, M.D.'],
                'doc3_role'      => ['Expert 3 — role', $text, 'Medical Advisory Board'],
                'doc3_bio'       => ['Expert 3 — bio', $area, 'Anti-aging and regenerative medicine, metabolic health, nutrition and movement science.'],
                'doc4_name'      => ['Expert 4 — name', $text, 'Dr. William Lee, M.D.'],
                'doc4_role'      => ['Expert 4 — role', $text, 'Medical Advisory Board'],
                'doc4_bio'       => ['Expert 4 — bio', $area, 'Cardiology, metabolic health, chronic disease prevention and lifestyle-based care.'],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* ------------------------------------------ 6. CALCULATORS ------ */
        'calculators' => [
            'label'  => '6. Health Calculators',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'eyebrow'        => ['Eyebrow badge', $text, 'Interactive metabolic suite'],
                'heading'        => ['Heading', $text, '6 clinical health calculators, personalized to your body'],
                'sub'            => ['Paragraph', $area, 'Switch between BMI, BMR, TDEE, calorie deficit, protein and carb targets, then save your numbers before meeting your physician.'],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* --------------------------------- 7. STANDARDS & STORIES ------- */
        'reviews' => [
            'label'  => '7. Standards & Member Stories',
            'fields' => [
                'visible'         => ['Section visibility', $vis, '1'],
                'eyebrow'         => ['Standards eyebrow badge', $text, 'Pharmacy quality standards'],
                'heading'         => ['Standards heading', $text, 'Discover the harmony of science and nature'],
                'cta_primary'     => ['Standards button 1', $text, 'Get started'],
                'cta_secondary'   => ['Standards button 2', $text, "See if you're eligible"],
                'divider_9' => ['Quality badges', $div, ''],
                'badge_1'         => ['Badge 1', $text, 'Cruelty Free'],
                'badge_2'         => ['Badge 2', $text, 'Eco Friendly'],
                'badge_3'         => ['Badge 3', $text, 'Paraben Free'],
                'badge_4'         => ['Badge 4', $text, 'Silicone Free'],
                'badge_5'         => ['Badge 5', $text, 'Sulphate Free'],
                'badge_6'         => ['Badge 6', $text, 'Gluten Free'],
                'stories_heading' => ['Member stories heading', $text, 'Real results from members across all 50 states'],
                'stories_eyebrow' => ['Member stories eyebrow', $text, 'Member stories'],
                'stories_cta'     => ['Member stories button', $text, '+ Share your story'],
                'disclaimer'      => ['Stories disclaimer', $area, 'Individual experiences vary. Weight-loss results depend on adherence, dosage, and clinical factors. Shared with member permission.'],
                'background'      => ['Background', $bg, 'default'],
            ],
        ],

        /* --------------------------------------------- 8. FAQ ----------- */
        'faq' => [
            'label'  => '8. FAQ & Guides',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'heading'        => ['Heading', $text, 'Frequently asked questions'],
                'sub'            => ['Paragraph', $area, 'Everything you need to know about GLP-1 weight loss, men’s health, longevity care and booking your free first visit.'],
                'cta_primary'    => ['Button text', $text, 'Speak with a care expert free →'],
                'phone_line'     => ['Phone line (below button)', $text, static fn() => wla_phone()],
                'divider_10' => ['FAQ items', $div, ''],
                'faq1_q'         => ['Question 1', $text, 'Is this legitimate medical care, or just a storefront?'],
                'faq1_a'         => ['Answer 1', $area, 'It is real medical care. Clinical services are provided by an independent licensed telehealth partner. Your physician holds a license in your state and prescribes only when treatment is medically appropriate. Prescriptions are filled by US-licensed pharmacies.'],
                'faq2_q'         => ['Question 2', $text, 'What states do you serve?'],
                'faq2_a'         => ['Answer 2', $area, 'Our clinical partner is licensed in all 50 states. Every program, from weight loss to men’s health, healthy aging, peptides, hormones and labwork, is available nationwide.'],
                'faq3_q'         => ['Question 3', $text, 'Do you take insurance?'],
                'faq3_a'         => ['Answer 3', $area, 'No, and you do not need it. Every treatment is available at a flat self-pay price. You can use an HSA or FSA card for most visits and prescriptions, and payment plans are available through Sezzle.'],
                'faq4_q'         => ['Question 4', $text, 'What medications do your clinicians prescribe?'],
                'faq4_a'         => ['Answer 4', $area, 'Partner physicians may prescribe FDA-approved medications such as Wegovy®, Zepbound®, Ozempic® and Mounjaro®, plus compounded alternatives, peptide therapies, and medications that support metabolism, recovery or performance, based on clinical suitability. Compounded medications are not reviewed or approved by the FDA for safety or effectiveness.'],
                'faq5_q'         => ['Question 5', $text, "What is the 'Same Price at Every Dose' guarantee?"],
                'faq5_a'         => ['Answer 5', $area, 'Pricing stays consistent for every dose of a given medication rather than rising as you titrate. Same-dose pricing may not apply during promotional periods or discounts.'],
                'faq6_q'         => ['Question 6', $text, 'Do plans include the provider visit and shipping?'],
                'faq6_a'         => ['Answer 6', $area, 'Yes. Your first 15-minute video consultation is free, and prescribed medication ships free in discreet, temperature-controlled packaging, usually within 24 to 48 hours.'],
                'faq7_q'         => ['Question 7', $text, 'How does the online ordering work?'],
                'faq7_a'         => ['Answer 7', $area, 'This site helps you explore treatments, check your BMI and compare pricing. When you are ready to order or book, you are handed to our licensed third-party telehealth partner to complete your video visit and receive any prescription.'],
                'divider_11' => ['Guide cards', $div, ''],
                'guide1_title'   => ['Guide 1 — title', $text, 'Weight Loss'],
                'guide1_copy'    => ['Guide 1 — description', $area, 'Explore personalized weight loss treatments, plans and advice.'],
                'guide1_link'    => ['Guide 1 — link', $url, static fn() => wla_term_link_or_archive('weight-loss')],
                'guide2_title'   => ['Guide 2 — title', $text, 'Men’s Health'],
                'guide2_copy'    => ['Guide 2 — description', $area, 'Testosterone, fertility and performance care with provider oversight.'],
                'guide2_link'    => ['Guide 2 — link', $url, static fn() => wla_term_link_or_archive('mens-health')],
                'guide3_title'   => ['Guide 3 — title', $text, 'Healthy Aging'],
                'guide3_copy'    => ['Guide 3 — description', $area, 'Boost cellular energy and learn about healthy aging treatments.'],
                'guide3_link'    => ['Guide 3 — link', $url, static fn() => wla_term_link_or_archive('longevity')],
                'guide1_image'   => ['Guide 1 — image', $url, static fn() => wla_eden('guide_wl')],
                'guide2_image'   => ['Guide 2 — image', $url, static fn() => wla_eden('guide_hormones')],
                'guide3_image'   => ['Guide 3 — image', $url, static fn() => wla_eden('guide_aging')],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],

        /* ------------------------------------------ 9. BOOKING ---------- */
        'booking' => [
            'label'  => '9. Booking Band (final CTA)',
            'fields' => [
                'visible'        => ['Section visibility', $vis, '1'],
                'eyebrow'        => ['Eyebrow badge', $text, 'Last step'],
                'heading'        => ['Heading', $text, 'Get started in about 15 minutes'],
                'sub'            => ['Paragraph', $area, 'Your consultation, prescription and medication are handled end to end by our third-party clinical partner. Same-day provider visits, free and discreet shipping, and no insurance required.'],
                'check_1'        => ['Checklist item 1', $text, '15-minute secure video visit'],
                'check_2'        => ['Checklist item 2', $text, 'Independent licensed providers'],
                'check_3'        => ['Checklist item 3', $text, 'Free expedited, discreet shipping'],
                'check_4'        => ['Checklist item 4', $text, 'Same-day visits & prescriptions'],
                'cta_primary'    => ['Primary button text', $text, 'Find your treatment'],
                'cta_link'       => ['Secondary button link', $url, static fn() => wla_heally_url(null, 'order')],
                'cta_secondary'  => ['Secondary button text', $text, 'Go to provider'],
                'handoff_before' => ['Handoff line — before phone', $text, 'Prefer to talk first? Call'],
                'handoff_after'  => ['Handoff line — after phone', $text, 'speaking with a care expert costs nothing.'],
                'divider_12' => ['Price card', $div, ''],
                'price_eyebrow'  => ['Price card — eyebrow', $text, 'Same price at every dose'],
                'price_note'     => ['Price card — note', $text, 'starting price · consultation included'],
                'bullet_1'       => ['Price card — bullet 1', $text, 'Provider visit, prescription and free shipping included'],
                'bullet_2'       => ['Price card — bullet 2', $text, 'FDA-approved and compounded options, clearly labeled'],
                'bullet_3'       => ['Price card — bullet 3', $text, 'FSA & HSA eligible · Sezzle payment plans available'],
                'bullet_4'       => ['Price card — bullet 4', $text, '24/7 provider messaging and regular check-ins'],
                'bullet_5'       => ['Price card — bullet 5', $text, 'Cancel any time — no membership or contract'],
                'background'     => ['Background', $bg, 'default'],
            ],
        ],
    ];
}

/** Term permalink helper used by guide-link defaults. */
function wla_term_link_or_archive(string $slug): string
{
    $term = get_term_by('slug', $slug, 'treatment_category');
    if ($term) {
        $link = get_term_link($term);
        if (!is_wp_error($link)) {
            return (string) $link;
        }
    }
    return (string) get_post_type_archive_link('treatment');
}

/**
 * Default value for one field (evaluates Closure defaults).
 */
function wla_home_default(string $section, string $field): string
{
    $schema = wla_home_sections_schema();
    $default = $schema[$section]['fields'][$field][2] ?? '';
    if ($default instanceof Closure) {
        $default = $default();
    }
    return (string) $default;
}

/**
 * Read a homepage section field: stored override, else the design default.
 * On non-homepage views the default is always returned (shared sections).
 */
function wla_home_field(string $section, string $field): string
{
    if (!wla_on_home()) {
        return wla_translate_default(wla_home_default($section, $field));
    }
    $id = wla_home_id();
    if ($id) {
        $value = (string) get_post_meta($id, '_wla_home_' . $section . '_' . $field, true);
        if ($value !== '') {
            return $value;
        }
    }
    return wla_translate_default(wla_home_default($section, $field));
}

/**
 * Pass a schema default through the built-in dictionary so Spanish
 * visitors see translated copy even when no override is stored.
 * Stored (editor-entered) values are never touched.
 *
 * @param string $value Default text or URL.
 * @return string
 */
function wla_translate_default(string $value): string
{
    if ($value === '' || !function_exists('wla_is_spanish') || !wla_is_spanish()) {
        return $value;
    }
    return __($value, 'weight-loss-affordable');
}

/** Show/hide toggle (homepage only; other pages always show). */
function wla_home_visible(string $section): bool
{
    if (!wla_on_home()) {
        return true;
    }
    return wla_home_field($section, 'visible') !== '0';
}

/**
 * Resolve the Home page ID (front page, /home slug, or the queried page).
 */
function wla_home_id(): int
{
    $front = (int) get_option('page_on_front');
    if ($front && get_post_status($front) === 'publish') {
        return $front;
    }
    $home = get_page_by_path('home');
    if ($home) {
        return (int) $home->ID;
    }
    return (int) get_queried_object_id();
}

/** Are we rendering the homepage? */
function wla_on_home(): bool
{
    if (function_exists('is_front_page') && is_front_page()) {
        return true;
    }
    return function_exists('is_page') && is_page() && get_queried_object_id() === wla_home_id();
}

/** Back-compat wrapper (explicit default) — prefer wla_home_field(). */
function wla_hf(string $section, string $field, string $default = ''): string
{
    if (!wla_on_home()) {
        return $default;
    }
    $id = wla_home_id();
    if (!$id) {
        return $default;
    }
    $value = (string) get_post_meta($id, '_wla_home_' . $section . '_' . $field, true);
    return $value === '' ? $default : $value;
}

/** Section background override → modifier class (empty = theme default). */
function wla_home_bg_class(string $section): string
{
    $map = [
        ''          => '', 'default' => '', 'white' => 'section--white',
        'paper'     => 'section--paper-2', 'paper-3' => 'section--paper-3',
        'mint'      => 'section--mint', 'mint-flat' => 'section--mint-flat',
        'dark'      => 'section--dark',
    ];
    return $map[wla_home_field($section, 'background')] ?? '';
}

/** Inline background style for non-.section wrappers (hero, booking band). */
function wla_home_bg_style(string $section): string
{
    $map = [
        'white'     => 'background:#fff',
        'paper'     => 'background:var(--paper-2)',
        'paper-3'   => 'background:var(--paper-3)',
        'mint'      => 'background:linear-gradient(180deg,var(--paper-3),var(--mint) 50%,var(--paper-3))',
        'mint-flat' => 'background:var(--mint)',
        'dark'      => 'background:var(--ink);color:var(--paper)',
    ];
    return $map[wla_home_field($section, 'background')] ?? '';
}

/**
 * Create the Home page (once) and make it the static homepage.
 */
function wla_ensure_home_page(): int
{
    $existing = get_page_by_path('home');
    if ($existing) {
        $page_id = (int) $existing->ID;
    } else {
        $page_id = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Home',
            'post_name'    => 'home',
            'post_content' => '',
        ]);
        if (is_wp_error($page_id) || !$page_id) {
            return 0;
        }
        $page_id = (int) $page_id;
    }

    update_post_meta($page_id, '_wp_page_template', 'page-tpl-home.php');
    update_post_meta($page_id, '_wla_page_template_key', 'home');

    if (get_option('show_on_front') !== 'page' || (int) get_option('page_on_front') !== $page_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_id);
    }

    return $page_id;
}

add_action('after_switch_theme', static function (): void {
    wla_ensure_home_page();
}, 30);

/**
 * Homepage Sections meta box — every field pre-filled with its live default.
 */
add_action('add_meta_boxes', static function (): void {
    add_meta_box(
        'wla_home_sections',
        __('Homepage Sections (every field, show/hide)', 'weight-loss-affordable'),
        'wla_render_home_sections_box',
        'page',
        'normal',
        'high'
    );
});

function wla_render_home_sections_box(WP_Post $post): void
{
    $tpl = get_page_template_slug($post->ID);
    $key = (string) get_post_meta($post->ID, '_wla_page_template_key', true);
    if ($key !== 'home' && $tpl !== 'page-tpl-home.php' && (int) get_option('page_on_front') !== $post->ID) {
        echo '<p class="description">' . esc_html__('This editor applies to the Home page (WLA - Home template). Select that template under Page Attributes to enable it.', 'weight-loss-affordable') . '</p>';
        return;
    }

    wp_nonce_field('wla_save_home_sections', 'wla_home_nonce');
    $schema = wla_home_sections_schema();
    $first  = true;
    ?>
    <p class="description"><?php esc_html_e('Every heading, description, button, link, image, badge and card below is editable. Fields are pre-filled with the current design — leave them as they are to keep the default look. Use the visibility switch at the top of each tab to show or hide the whole section on the homepage.', 'weight-loss-affordable'); ?></p>
    <div class="wla-tabs" role="tablist">
        <?php foreach ($schema as $sec => $section) : ?>
            <button type="button" role="tab" data-wla-tab="home-<?php echo esc_attr($sec); ?>" class="<?php echo $first ? 'is-active' : ''; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>">
                <?php echo esc_html($section['label']); ?>
            </button>
            <?php $first = false; ?>
        <?php endforeach; ?>
    </div>
    <?php
    $first = true;
    foreach ($schema as $sec => $section) :
        ?>
        <div class="wla-tab-panel <?php echo $first ? 'is-active' : ''; ?>" data-wla-panel="home-<?php echo esc_attr($sec); ?>">
            <div class="wla-meta-grid">
                <?php foreach ($section['fields'] as $field => [$label, $type, $default]) :
                    if ($type === 'divider') {
                        echo '<div class="full"><h4 style="margin:10px 0 2px;padding-top:10px;border-top:1px solid #e2e4e7">' . esc_html($label) . '</h4></div>';
                        continue;
                    }
                    $meta  = '_wla_home_' . $sec . '_' . $field;
                    $value = (string) get_post_meta($post->ID, $meta, true);
                    if ($value === '') {
                        $value = $default instanceof Closure ? (string) $default() : (string) $default;
                    }
                    $id    = 'wla_home_' . $sec . '_' . $field;
                    $name  = 'wlasec[' . $sec . '][' . $field . ']';
                    $full  = in_array($type, ['textarea', 'background', 'visibility'], true);
                    ?>
                    <div class="<?php echo $full ? 'full' : ''; ?>">
                        <label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label>
                        <?php if ($type === 'visibility') : ?>
                            <select id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>">
                                <option value="1" <?php selected($value !== '0', true); ?>><?php esc_html_e('Show section', 'weight-loss-affordable'); ?></option>
                                <option value="0" <?php selected($value, '0'); ?>><?php esc_html_e('Hide section', 'weight-loss-affordable'); ?></option>
                            </select>
                        <?php elseif ($type === 'textarea') : ?>
                            <textarea class="widefat" rows="4" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"><?php echo esc_textarea($value); ?></textarea>
                        <?php elseif ($type === 'background') : ?>
                            <select id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>">
                                <?php foreach ([
                                    'default'   => __('Default (theme design)', 'weight-loss-affordable'),
                                    'white'     => __('White', 'weight-loss-affordable'),
                                    'paper'     => __('Light grey', 'weight-loss-affordable'),
                                    'paper-3'   => __('Soft grey', 'weight-loss-affordable'),
                                    'mint'      => __('Mint gradient', 'weight-loss-affordable'),
                                    'mint-flat' => __('Mint flat', 'weight-loss-affordable'),
                                    'dark'      => __('Dark', 'weight-loss-affordable'),
                                ] as $opt => $opt_label) : ?>
                                    <option value="<?php echo esc_attr($opt); ?>" <?php selected($value ?: 'default', $opt); ?>><?php echo esc_html($opt_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else : ?>
                            <input type="<?php echo $type === 'url' ? 'url' : 'text'; ?>" class="widefat" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>" />
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        $first = false;
    endforeach;
}

/** Save homepage section fields. */
add_action('save_post_page', static function (int $post_id): void {
    if (!isset($_POST['wla_home_nonce']) || !wp_verify_nonce($_POST['wla_home_nonce'], 'wla_save_home_sections')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    $input = isset($_POST['wlasec']) && is_array($_POST['wlasec']) ? wp_unslash($_POST['wlasec']) : [];
    foreach ($input as $section => $fields) {
        if (!is_array($fields)) {
            continue;
        }
        $section = sanitize_key((string) $section);
        foreach ($fields as $field => $value) {
            $field = sanitize_key((string) $field);
            $meta  = '_wla_home_' . $section . '_' . $field;
            $clean = in_array($field, ['image', 'hover_image', 'cta_link'], true) || str_ends_with($field, '_image') || str_ends_with($field, '_link') || str_ends_with($field, '_hover')
                ? esc_url_raw((string) $value)
                : sanitize_textarea_field((string) $value);
            update_post_meta($post_id, $meta, $clean);
        }
    }
});
