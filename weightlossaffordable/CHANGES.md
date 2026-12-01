# Changelog — v1.2.0 (full dynamic content, Men's Health, translator fix)

Second pass on top of v1.1.0, driven by review feedback:

## 1. Homepage editor exposes every field

- `inc/homepage.php` rewritten: each of the 9 section tabs now lists **every** visible string, card, checklist line, button, link, image and hover image in that section (hero bento cards + subs + ticker, weight-loss tiles/checklist/chips, catalog copy, men's health callout + anchor, USP cards + 5 expert profiles, calculator copy, standards badges + member-stories copy, all 7 FAQ items + 3 guide cards, booking bullets + price card).
- Every field is **prefilled with the current design default** in the editor — nothing is ever blank; front end falls back to the same default through `wla_home_field()` → `wla_home_default()`.
- **Show/Hide switch** (`visible`) per section tab; `wla_home_visible()` gates every section in `template-parts/home.php` and inside each section file.
- Schema defaults pass through the gettext dictionary (`wla_translate_default()`), so Spanish visitors get translated copy with no stored override.

## 2. Men's Health section replaces Longevity on the homepage

- New `template-parts/sections/mens-health.php`: feature callout + TRT anchor tile + flip-to-price carousel sourced from the `mens-health` category (trt-therapy, three-in-one-sexual-treatment, enclomiphene, oxytocin-treatment, male-fertility-test).
- Hero bento now emphasises the two major treatment lines: tall cards semaglutide / trt-therapy / tirzepatide, small cards wegovy-pills / enclomiphene / b12-injection / all-lab-tests — all linking to treatment guides.

## 3. Third-party language translator fixed

- `inc/language.php`: the gettext callback previously received arguments in the wrong order (`$domain`/`$message` swapped), so the built-in ES dictionary **never fired**. Now hooked correctly to `gettext`, `gettext_with_context`, `ngettext` and `ngettext_with_context`.
- Language resolution order: **WPML → Polylang → TranslatePress → `?lang=` (shareable, writes cookie) → `wla_lang` cookie → English**.
- Built-in EN | ES switcher always renders (filterable) and cooperates with the third-party plugins when they are active.
- `languages/es.json` grown to **594 entries** (all homepage/page defaults + new UI strings).

## 4. Page templates: every text/button/link dynamic

- New page fields: `hero_cta_link` (custom primary CTA URL), `hero_cta2_text`, hero checklist ×3, featured-card label/button.
- New layout fields with shared defaults (`wla_page_field_defaults()`): treatment-grid eyebrow/browse button, FAQ heading, featured-treatments heading, how-it-works eyebrow/headings/steps ×3/button, pricing title/note/toggles — all prefilled in the **Page Template Fields** editor.

## 5. Layout width & spacing corrections

- `--wrap: min(97vw, 1400px)` — content **and** `.wla-header__inner` cap at 1400px everywhere.
- Removed the extra `.section .btn-row { margin-top }` rule (no added margin).
- Trimmed oversized inline gaps: guides 88px → 48px, member stories 72px → 44px. No other padding/margin/font-size increases.

# Changelog — v1.1.0 (site-wide polish & compliance pass)

Every item from the project requirements list, mapped to what changed.

## 1. Global UI & styling

| Fix | Where |
|---|---|
| Icon alignment/sizing standardised (`svg.icon` box, footer/button/newsletter/meta icons) | `assets/css/theme.css` (base rules + polish layer), `footer.php`, `header.php` |
| Consistent spacing, margins, padding, typography, alignment | Fluid scale in `:root` (`--fs-*`, `--space-*`, `--gutter`), `.section`, `.btn`, `.chip`, `.lead` all use `clamp()` with mobile/desktop min+max |
| Main content max width **97vw** (v1.2.0: capped at **1400px**) | `--wrap: min(97vw, 1400px)`, `.wrap`, `.wla-header__inner` |
| Responsive vw-based sizing everywhere | `clamp(vw …)` on titles, cards, badges, FAQ, buttons, section padding |
| Consistent colour palette | Single `:root` token set documented as the source of truth; stray hexes mapped to vars |
| Badge-card styling (position, colour, border, spacing, type) | `.badge-card` rebuilt: uniform min-height, centred artwork, border, hover |
| Submenu centred horizontally on screen | `.wla-mega` + JS `centerMega()` (viewport-centred, clamped, max-height, re-centred on scroll/resize) |
| Whitespace/section balance | `#treatments` rhythm, `.faq-list` gap, tightened `.reviews/.guides` margins |
| Keyboard focus visible site-wide | `:focus-visible` outline on all interactive elements |

## 2. WordPress homepage & page templates

- New **`page-tpl-home.php`** (`Template Name: WLA - Home`) applying the homepage design.
- Shared markup extracted to **`template-parts/home.php`**; `front-page.php` uses the same part so both paths stay in sync.
- `wla_ensure_home_page()` creates/updates the **Home** page, sets its template and points **Settings → Reading** at it (runs on activation and on demo import).
- Homepage SEO metadata: options `seo_home_title`, `seo_home_description`, `home_focus_keyword` + Spanish variants (see §5); Yoast takes over when active (§10).

## 3. Dynamic content management

- New **Homepage Sections** meta box on the Home page: 9 tabs (hero, weight loss, catalog, **men's health**, experts, calculators, reviews, FAQ, booking), each exposing **every** heading, paragraph, card, checklist item, button, link, image/hover-image, badge and footnote — prefilled with the live design defaults (never blank) plus a per-section **Show/Hide** switch (v1.2.0).
- `wla_hf()` / `wla_home_bg_class()` helpers read the fields; every homepage section template consumes them with design defaults as fallback. Overrides apply **only** on the homepage (shared sections on other pages keep default copy).
- Normal and hover images are independent fields everywhere they appear (hero bento card, feature images, treatment cards, treatment hero).
- Treatment editor: **new tab 6 “Member Stories & Experiences”** (story headline/body/name/location/months, approval flag, 3 experiences). All 7 tabs now actually switch — backend tab JS was missing and has been added (`inc/setup.php` → `admin_footer`), with arrow-key support.
- Hover image added to the treatment **General & Template** tab and rendered on cards/heroes.

## 5. Language switcher (third-party + fallback)

- New `inc/language.php`: detects **Weglot / WPML / Polylang / TranslatePress** and renders the plugin's native switcher when active; otherwise a built-in **EN | ES** pill switcher at the top of the site (banner row).
- Built-in mode: cookie-based locale, `<html lang>`, `hreflang` alternates, Spanish homepage SEO title/description, `og:locale`.
- `languages/es.json` (427 entries) translates navigation, buttons, forms, section headings, FAQs (including the static homepage FAQ list, now wrapped in `__()`), category labels and UI copy. Placeholders (`%s`, `%d`) preserved.
- With a translation plugin active, its content translation covers DB content; theme strings still pass through the same gettext filter where relevant.

## 6. Treatment pages & publishing

- All **36 treatments verified published** across all 7 categories (11 weight-loss, 6 longevity, 6 peptides, 5 men's health, 3 women's health, 3 lab, 2 wellness) with images, key stats and FAQs present (validated by the QA script).
- Treatment cards link to canonical permalinks; flip drawers, compare and save buttons verified wired.
- Template selection (3 single-treatment layouts) works from the editor (tab JS fix above).

## 7. Member stories & experiences

- Each treatment page renders **1 member story + 3 member experiences** (`template-parts/reviews.php`).
- Compliance: unapproved entries are publicly labelled **“Illustrative example — not a real testimonial”**; ticking *“Story is real & permissioned”* in the editor switches the label to *“Shared with permission”*.
- Seeded copy is process-focused (visit → shipping → check-ins) with **no invented outcomes or medical claims**.
- Front-end story submissions now require a permission/consent checkbox and are stored as **`pending`** for editorial review — nothing auto-publishes with a “verified” badge.

## 8. FAQ section

- Compact accordion: 10px gaps, fluid padding/type, tighter answer padding, consistent icon size/rotation, focus rings.
- Full a11y: real `<button>` questions with `aria-expanded` + `aria-controls`, panel `role="region"` + `aria-labelledby`, heading wrapper without default margins.
- Search filter kept; expand/collapse JS verified (also updates `aria-expanded`).

## 9. Navigation & submenus

- Mega-menu panel centred on the **viewport** (JS), clamped to stay on screen, vertical max-height + scroll, re-centres on scroll/resize.
- Keyboard: Escape closes, ArrowDown opens into the panel, focus-out closes; touch uses tap-to-toggle; hover only on fine pointers.
- Nav labels i18n-wrapped; “Heally Care” card renamed **Care & delivery**.

## 10. SEO & content management

- New `inc/yoast.php`: when Yoast is active it is the **primary interface** — theme maps `_wla_seo_title` / `_wla_seo_description` / canonical / focus keyword onto Yoast filters, suppresses duplicate theme tags, skips its own robots sitemap line, and syncs the focus keyword both ways.
- When Yoast is absent, the theme's SEO layer runs unchanged (fallback), with an admin recommendation notice.
- Image alt text fallback kept; JSON-LD de-duplicated against Yoast (Organization/WebSite only emitted by the theme when Yoast is off).
- Homepage managed through the dedicated Home page (§2).

## 11. Calls to action & user journey

- Unnecessary brand mentions softened in general content (cards “Start treatment →”, menus, calculators, USP copy, logo tagline “Online care”, banner “First provider visit $0”, page templates, FAQ copy).
- Necessary disclosures kept where users hand off to the third-party provider (footer disclaimer, intake handoff note, “Complete booking on Heally”, fulfillment eyebrow).
- Journey ends at the provider handoff with transparent labelling; UTM-tagged provider URLs unchanged.

## 12. User data & privacy

- Intake form now shows a **required consent statement** (stored with the record: consent + timestamp); server-side enforcement on intake and story submissions.
- Newsletter fine print added in the footer.
- New `inc/privacy.php`: privacy-policy snippet for Settings → Privacy, **personal-data exporter & eraser** for leads/stories, REST endpoint guards for private types, search restricted to public types.
- No PII in URLs/analytics/logs (BMI etc. stay in POST bodies); leads remain in the private `wla_lead` CPT (admin-only).

## 13. Testing & QA

- Static QA script results: PHP brace/string balance OK on all 62 files; `node --check` on `theme.js` OK; all JSON valid; all `wla_icon()` / `wla_eden()` / `get_template_part()` references resolve; 36/36 treatments published with complete fields; CSS braces balanced.
- Manual/runtime checks (WP admin tabs, language switcher, mega menu, FAQ, hover images) require a WordPress install — see README “Verify after install”.

## Files added

```
inc/homepage.php        Home page + Homepage Sections editor
inc/language.php        EN/ES switcher (plugin integration + fallback)
inc/yoast.php           Yoast SEO integration
inc/privacy.php         Consent, policy snippet, exporter/eraser
page-tpl-home.php       WLA - Home template
template-parts/home.php Shared homepage composition
languages/es.json       Spanish UI dictionary (427 strings)
CHANGES.md              This file
```
