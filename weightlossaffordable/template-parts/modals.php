<?php
/**
 * Global modals: 4-step intake (goal → eligibility → treatment → details), search,
 * saved shortlist, comparison and member story. All treatment data is emitted once as JSON.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

$all = wla_query_treatments();
$json = array_map(static fn(array $t): array => [
    'slug'        => $t['slug'],
    'name'        => $t['name'],
    'brands'      => $t['brands'],
    'category'    => $t['category'],
    'tagline'     => $t['tagline'],
    'summary'     => $t['summary'],
    'price'       => $t['price'],
    'quarterly'   => $t['quarterly'],
    'savePct'     => $t['save_pct'],
    'priceNote'   => $t['price_note'],
    'cadence'     => $t['cadence'],
    'form'        => $t['form'],
    'image'       => $t['image'],
    'permalink'   => $t['permalink'],
    'fdaApproved' => $t['fda_approved'],
    'keyStat'     => $t['key_stat'],
], $all);
?>
<script type="application/json" id="wla-treatments"><?php echo wp_json_encode($json, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES); ?></script>

<!-- Intake modal -->
<div class="wla-modal" id="wla-intake" role="dialog" aria-modal="true" aria-labelledby="wla-intake-title" aria-hidden="true">
    <div class="wla-modal__scrim"></div>
    <div class="wla-modal__box">
        <div class="wla-modal__head">
            <button type="button" class="wla-modal__close" data-close-modal aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>"><?php echo wla_icon('close'); ?></button>
            <span class="chip chip--lime" id="wla-intake-kicker"><?php esc_html_e('Free provider visit', 'weight-loss-affordable'); ?></span>
            <h3 id="wla-intake-title"><?php echo esc_html(wla_opt('consult_title', __('See if you are eligible in 60 seconds', 'weight-loss-affordable'))); ?></h3>
            <div class="wla-steps" aria-hidden="true">
                <?php foreach ([__('Goal', 'weight-loss-affordable'), __('Eligibility', 'weight-loss-affordable'), __('Treatment', 'weight-loss-affordable'), __('Provider visit', 'weight-loss-affordable')] as $i => $label) : ?>
                    <?php if ($i) : ?><span class="wla-steps__line"></span><?php endif; ?>
                    <span class="wla-steps__dot" data-go-step="<?php echo esc_attr((string) $i); ?>"><?php echo esc_html((string) ($i + 1)); ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="wla-modal__body">
            <form id="wla-intake-form" novalidate>
                <!-- Step 0: goal -->
                <div class="wla-step" data-step="0">
                    <p class="lead"><?php esc_html_e('What is your #1 health goal right now? Your provider can address several in one visit.', 'weight-loss-affordable'); ?></p>
                    <div class="wla-goals" style="margin-top:18px">
                        <?php foreach ([
                            ['lose-weight', __('Lose weight', 'weight-loss-affordable'), __('Semaglutide, Tirzepatide, Wegovy® & GLP-1s', 'weight-loss-affordable'), true],
                            ['energy-longevity', __('Energy & healthy aging', 'weight-loss-affordable'), __('NAD+ injections, nasal spray, Rapamycin, Sermorelin', 'weight-loss-affordable'), false],
                            ['peptides', __('Muscle & recovery peptides', 'weight-loss-affordable'), __('BPC-157, Wolverine Stack, MOTS-c, DSIP', 'weight-loss-affordable'), false],
                            ['hormones', __('Hormones & sexual health', 'weight-loss-affordable'), __('TRT, Enclomiphene, Perimenopause, PCOS', 'weight-loss-affordable'), false],
                            ['labs', __('Comprehensive labwork', 'weight-loss-affordable'), __('100-biomarker bloodwork, DUTCH, Gut Biome', 'weight-loss-affordable'), false],
                        ] as [$goal, $label, $hint, $sel]) : ?>
                            <button type="button" class="wla-goal<?php echo $sel ? ' is-selected' : ''; ?>" data-goal="<?php echo esc_attr($goal); ?>">
                                <strong><?php echo esc_html($label); ?></strong>
                                <span><?php echo esc_html($hint); ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Step 1: eligibility -->
                <div class="wla-step" data-step="1">
                    <p class="lead"><?php esc_html_e('Enter your current stats so we can calculate BMI and clinical pre-qualification.', 'weight-loss-affordable'); ?></p>
                    <div class="grid-3" style="margin-top:18px">
                        <div class="field">
                            <span class="field__label"><?php esc_html_e('Height (ft / in)', 'weight-loss-affordable'); ?></span>
                            <div class="field-row">
                                <input class="input" id="wla-ft" type="number" min="4" max="7" value="5" aria-label="<?php esc_attr_e('Feet', 'weight-loss-affordable'); ?>">
                                <input class="input" id="wla-in" type="number" min="0" max="11" value="7" aria-label="<?php esc_attr_e('Inches', 'weight-loss-affordable'); ?>">
                            </div>
                        </div>
                        <label class="field">
                            <span class="field__label"><?php esc_html_e('Current weight (lbs)', 'weight-loss-affordable'); ?></span>
                            <input class="input" id="wla-wt" type="number" min="90" max="500" value="205">
                        </label>
                        <label class="field">
                            <span class="field__label"><?php esc_html_e('Goal weight (lbs)', 'weight-loss-affordable'); ?></span>
                            <input class="input" id="wla-target" type="number" min="85" max="450" value="165">
                        </label>
                    </div>
                    <div class="bmi-readout" style="margin-top:18px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:center">
                        <div>
                            <span class="field__label"><?php esc_html_e('Instant BMI screening', 'weight-loss-affordable'); ?></span>
                            <p class="bmi-value" style="font-size:40px">BMI <span id="wla-bmi-value">0</span></p>
                            <p class="fine" id="wla-bmi-band" style="color:var(--brand-dark);font-weight:700"></p>
                        </div>
                        <span class="chip chip--white" id="wla-bmi-change"></span>
                    </div>
                    <div class="btn-row" style="justify-content:flex-end;margin-top:20px">
                        <button type="button" class="btn btn-primary" data-go-step="2"><?php esc_html_e('Continue to treatment match', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow'); ?></button>
                    </div>
                </div>

                <!-- Step 2: treatment -->
                <div class="wla-step" data-step="2">
                    <p class="lead"><?php esc_html_e('Choose a treatment, or let the provider recommend one during your visit.', 'weight-loss-affordable'); ?></p>
                    <div id="wla-treatment-pick" style="display:grid;gap:10px;margin-top:16px;max-height:36vh;overflow-y:auto"></div>
                    <div id="wla-plan-pick" hidden style="margin-top:18px">
                        <span class="field__label"><?php esc_html_e('Choose your plan cadence', 'weight-loss-affordable'); ?></span>
                        <div class="wla-plan-opts" id="wla-plan-opts"></div>
                    </div>
                </div>

                <!-- Step 3: details -->
                <div class="wla-step" data-step="3">
                    <div id="wla-summary" style="margin-bottom:16px"></div>
                    <div class="grid-2">
                        <label class="field"><span class="field__label"><?php esc_html_e('Full name *', 'weight-loss-affordable'); ?></span><input class="input" name="full_name" autocomplete="name" placeholder="Jordan Avery"></label>
                        <label class="field"><span class="field__label"><?php esc_html_e('Email *', 'weight-loss-affordable'); ?></span><input class="input" type="email" name="email" autocomplete="email" placeholder="you@email.com"></label>
                        <label class="field"><span class="field__label"><?php esc_html_e('Mobile phone', 'weight-loss-affordable'); ?></span><input class="input" type="tel" name="phone" autocomplete="tel" placeholder="(555) 010-2040"></label>
                        <label class="field"><span class="field__label"><?php esc_html_e('State', 'weight-loss-affordable'); ?></span>
                            <select class="select" name="state">
                                <option value=""><?php esc_html_e('Select your state (all 50 served)', 'weight-loss-affordable'); ?></option>
                                <?php foreach (['AL','AK','AZ','AR','CA','CO','CT','DE','FL','GA','HI','ID','IL','IN','IA','KS','KY','LA','ME','MD','MA','MI','MN','MS','MO','MT','NE','NV','NH','NJ','NM','NY','NC','ND','OH','OK','OR','PA','RI','SC','SD','TN','TX','UT','VT','VA','WA','WV','WI','WY'] as $st) : ?>
                                    <option value="<?php echo esc_attr($st); ?>"><?php echo esc_html($st); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <div style="margin-top:14px">
                        <span class="field__label"><?php esc_html_e('Preferred visit format', 'weight-loss-affordable'); ?></span>
                        <div class="btn-row" style="gap:8px">
                            <button type="button" class="chip chip--white" data-contact="video" style="border:0;cursor:pointer;font-size:13px;padding:10px 16px"><?php esc_html_e('15-min secure video', 'weight-loss-affordable'); ?></button>
                            <button type="button" class="chip chip--white" data-contact="phone" style="border:0;cursor:pointer;font-size:13px;padding:10px 16px"><?php esc_html_e('Phone consultation', 'weight-loss-affordable'); ?></button>
                            <button type="button" class="chip chip--white" data-contact="async" style="border:0;cursor:pointer;font-size:13px;padding:10px 16px"><?php esc_html_e('Message first', 'weight-loss-affordable'); ?></button>
                        </div>
                    </div>
                    <label class="field" style="margin-top:14px"><span class="field__label"><?php esc_html_e('Medical notes (optional)', 'weight-loss-affordable'); ?></span><textarea class="textarea" name="notes" rows="2" placeholder="<?php esc_attr_e('Current medications, allergies, timeline…', 'weight-loss-affordable'); ?>"></textarea></label>
                    <div class="consent">
                        <input type="checkbox" id="wla-consent" name="consent" value="1">
                        <label for="wla-consent"><?php esc_html_e('I agree that my information may be used to contact me about this request and arrange my consultation. It is stored privately, never sold, and I can ask for deletion at any time.', 'weight-loss-affordable'); ?></label>
                    </div>
                    <div class="alert alert--error" id="wla-intake-error" hidden style="margin-top:14px"></div>
                    <div class="btn-row" style="margin-top:18px">
                        <button type="submit" class="btn btn-green" id="wla-intake-submit"><?php esc_html_e('Save & continue to my plan', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow'); ?></button>
                        <button type="button" class="btn btn-outline" data-go-step="2"><?php esc_html_e('Back', 'weight-loss-affordable'); ?></button>
                    </div>
                    <p class="fine" style="margin-top:14px"><?php echo esc_html(wla_opt('handoff_note', '$0 due today for your first Heally consultation. Prescriptions are issued only if a licensed Heally clinician determines treatment is medically appropriate.')); ?></p>
                </div>
            </form>

            <!-- Result -->
            <div id="wla-intake-result" hidden style="text-align:center;padding:12px 0">
                <span class="eyebrow"><?php esc_html_e('Intake saved', 'weight-loss-affordable'); ?> · <span id="wla-ref"></span></span>
                <h3 style="font-size:30px;margin-top:14px"><?php esc_html_e("You're pre-qualified,", 'weight-loss-affordable'); ?> <span id="wla-result-name"></span>!</h3>
                <p class="lead" style="margin:14px auto 0;max-width:520px"><?php esc_html_e('Your profile is ready. Prescriptions, video consultations and pharmacy shipping are completed by our licensed third-party partner, Heally.', 'weight-loss-affordable'); ?></p>
                <div class="btn-row" style="justify-content:center;margin-top:24px">
                    <a class="btn btn-green" id="wla-heally-link" href="#" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Complete booking on Heally', 'weight-loss-affordable'); ?> <?php echo wla_icon('arrow_up'); ?></a>
                    <button type="button" class="btn btn-outline" data-close-modal><?php esc_html_e('Done', 'weight-loss-affordable'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="wla-modal" id="wla-search" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Search treatments', 'weight-loss-affordable'); ?>" aria-hidden="true" style="align-items:flex-start;padding-top:8vh">
    <div class="wla-modal__scrim"></div>
    <div class="wla-modal__box" style="max-width:720px;border-radius:28px;background:#fff">
        <div class="wla-search-row">
            <?php echo wla_icon('search'); ?>
            <input class="wla-search-input" id="wla-search-input" placeholder="<?php esc_attr_e('Search all treatments — semaglutide, NAD+, TRT, labs…', 'weight-loss-affordable'); ?>" autocomplete="off">
            <button type="button" class="btn btn-outline btn-xs" data-close-modal>ESC</button>
        </div>
        <div id="wla-search-results" style="max-height:60vh;overflow-y:auto;padding:10px"></div>
    </div>
</div>

<!-- Saved shortlist -->
<div class="wla-modal" id="wla-saved" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Saved treatments', 'weight-loss-affordable'); ?>" aria-hidden="true">
    <div class="wla-modal__scrim"></div>
    <div class="wla-modal__box" style="max-width:520px;max-height:90vh">
        <div class="wla-modal__head">
            <button type="button" class="wla-modal__close" data-close-modal aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>"><?php echo wla_icon('close'); ?></button>
            <span class="chip chip--lime"><?php esc_html_e('Your shortlist', 'weight-loss-affordable'); ?></span>
            <h3><?php esc_html_e('Saved treatments', 'weight-loss-affordable'); ?></h3>
        </div>
        <div class="wla-modal__body">
            <div id="wla-saved-list" style="display:grid;gap:10px"></div>
            <div style="margin-top:18px">
                <?php wla_open_button(__('Book free provider visit', 'weight-loss-affordable'), 'btn btn-green btn-block', '', 'consult'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Compare -->
<div class="wla-modal" id="wla-compare" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Compare treatments', 'weight-loss-affordable'); ?>" aria-hidden="true">
    <div class="wla-modal__scrim"></div>
    <div class="wla-modal__box" style="max-width:980px">
        <div class="wla-modal__head">
            <button type="button" class="wla-modal__close" data-close-modal aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>"><?php echo wla_icon('close'); ?></button>
            <span class="chip chip--lime"><?php esc_html_e('Side by side', 'weight-loss-affordable'); ?></span>
            <h3><?php esc_html_e('Compare treatments', 'weight-loss-affordable'); ?></h3>
        </div>
        <div class="wla-modal__body"><div class="table-wrap" id="wla-compare-table"></div></div>
    </div>
</div>

<!-- Member story -->
<div class="wla-modal" id="wla-review" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Share your story', 'weight-loss-affordable'); ?>" aria-hidden="true">
    <div class="wla-modal__scrim"></div>
    <div class="wla-modal__box" style="max-width:580px">
        <div class="wla-modal__head">
            <button type="button" class="wla-modal__close" data-close-modal aria-label="<?php esc_attr_e('Close', 'weight-loss-affordable'); ?>"><?php echo wla_icon('close'); ?></button>
            <span class="chip chip--lime"><?php esc_html_e('Member stories', 'weight-loss-affordable'); ?></span>
            <h3><?php esc_html_e('Share your experience', 'weight-loss-affordable'); ?></h3>
        </div>
        <div class="wla-modal__body">
            <form data-review-form data-slug="">
                <div class="grid-2">
                    <label class="field"><span class="field__label"><?php esc_html_e('Your name', 'weight-loss-affordable'); ?> *</span><input class="input" name="author_name" placeholder="Sarah M."></label>
                    <label class="field"><span class="field__label"><?php esc_html_e('City, State', 'weight-loss-affordable'); ?></span><input class="input" name="location" placeholder="Miami, FL"></label>
                    <label class="field"><span class="field__label"><?php esc_html_e('Treatment', 'weight-loss-affordable'); ?></span>
                        <select class="select" name="treatment_slug">
                            <?php foreach ($all as $t) : ?><option value="<?php echo esc_attr($t['slug']); ?>"><?php echo esc_html($t['name']); ?></option><?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field"><span class="field__label"><?php esc_html_e('Milestone', 'weight-loss-affordable'); ?></span><input class="input" name="metric_badge" placeholder="−24 lbs in 4 months"></label>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin:16px 0;background:#fff;border-radius:16px;padding:12px 16px">
                    <span class="field__label" style="margin:0"><?php esc_html_e('Rating', 'weight-loss-affordable'); ?></span>
                    <span style="display:flex;gap:4px;font-size:22px;cursor:pointer;color:var(--brand)">
                        <?php for ($i = 1; $i <= 5; $i++) : ?><span data-star="<?php echo $i; ?>">★</span><?php endfor; ?>
                    </span>
                    <label style="font-size:13px;font-weight:700"><input class="input" type="number" name="months_on_plan" value="3" min="1" max="36" style="width:72px;padding:8px"> <?php esc_html_e('mos', 'weight-loss-affordable'); ?></label>
                </div>
                <label class="field"><span class="field__label"><?php esc_html_e('Headline', 'weight-loss-affordable'); ?> *</span><input class="input" name="headline" placeholder="<?php esc_attr_e('Short summary of your experience', 'weight-loss-affordable'); ?>"></label>
                <label class="field" style="margin-top:12px"><span class="field__label"><?php esc_html_e('Your story', 'weight-loss-affordable'); ?> *</span><textarea class="textarea" name="body" rows="3"></textarea></label>
                <div class="consent">
                    <input type="checkbox" id="wla-review-consent" name="consent" value="1" required>
                    <label for="wla-review-consent"><?php esc_html_e('I have permission to share this story, it is my own experience, and I agree it may be published with my first name/initial and city.', 'weight-loss-affordable'); ?></label>
                </div>
                <div class="alert" data-review-msg hidden style="margin-top:12px"></div>
                <button type="submit" class="btn btn-green btn-block" style="margin-top:16px"><?php esc_html_e('Publish story', 'weight-loss-affordable'); ?></button>
            </form>
        </div>
    </div>
</div>

<!-- Compare tray -->
<div class="compare-bar" id="wla-compare-bar">
    <strong><span id="wla-compare-count">0</span> <?php esc_html_e('selected', 'weight-loss-affordable'); ?></strong>
    <button type="button" class="btn btn-lime btn-xs" id="wla-compare-open"><?php esc_html_e('Compare', 'weight-loss-affordable'); ?></button>
</div>
