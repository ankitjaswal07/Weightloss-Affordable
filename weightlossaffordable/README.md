# Weight Loss Affordable — WordPress Theme

A fully dynamic WordPress theme for telehealth weight loss, healthy aging, peptides, hormones and labwork.
Clinical care, prescribing and fulfillment are handed off to the third-party provider **Heally**.

## Requirements

- WordPress 6.4+
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+ (or any WordPress-supported database)
- Pretty permalinks enabled (Settings > Permalinks > Post name)

## Install

1. In WordPress go to **Appearance > Themes > Add New > Upload Theme** and upload `weightlossaffordable.zip`, or copy the `weightlossaffordable` folder into `wp-content/themes/`.
2. Activate **Weight Loss Affordable**. Activation imports the demo catalogue automatically:
   - **36 treatments** (Treatment custom post type with all structured fields)
   - **9 pages** built from the six layout templates
3. Go to **Settings > Permalinks** and click **Save Changes** once so `/treatments/` routes work.
4. The theme creates a dedicated **Home** page (`page-tpl-home.php`, “WLA - Home”) and points **Settings → Reading** at it automatically. Section copy, images, hover images, backgrounds and badges are edited in the **Homepage Sections** box on that page; the hero headline words live in **WLA Options**.
5. Open **WLA Options** in the admin menu to set the provider booking URL, visit type, phone, banner messages, homepage headline words and the Spanish SEO title/description.
6. Optional but recommended: install **Yoast SEO** — it becomes the primary title/meta/canonical/sitemap interface; the theme maps its own per-page fields onto Yoast automatically (`inc/yoast.php`).

## What is dynamic

### Treatments (custom post type `treatment`)
Every Heally protocol is a post. The editor has six tabs:

1. **General & Template** — title, slug, brand subtitle, tagline, card summary, popularity, badges, featured image, and the **Single Treatment Template** (`clinical-flagship`, `conversion-split`, `diagnostic-kit`).
2. **Pricing & Heally URL** — monthly price, 3-month rate (auto ~12% off if blank), price note, optional custom Heally booking link.
3. **Overview & Key Stat** — format, cadence, FDA status and on-label flag, key stat, overview paragraphs, clinical benefits.
4. **Mechanism & Protocol** — one line per step: `Title | Explanation` and `Phase | Window | Detail`.
5. **Trial Chart & Compare** — chart bars `Label | Value | Caption`, unit, footnote, comparison table (first line = columns, `|` separated).
6. **Safety, FAQs & SEO** — common and serious safety lists, footnote, FAQs (`Question | Answer`), related treatment slugs, SEO title and description.

Treatment categories use the `treatment_category` taxonomy (Weight Loss, Longevity, Peptides, Lab Testing, Men's Health, Women's Health, Everyday Wellness).

### Pages and layout templates
Any WordPress page can use one of six layout templates, selected either under **Page Attributes > Template** or in the **Page Layout Template** field:

| Template | Use it for |
|---|---|
| WLA - Category Hub | Category landing pages with a live, pinned treatment grid |
| WLA - Process & Care | "How it works" journeys with steps and a USP carousel |
| WLA - Transparent Pricing | Live price matrix with 3-month / monthly and HSA/FSA toggles |
| WLA - Health Calculators | Six interactive calculators plus the GLP-1 projection |
| WLA - Medical Advisory | Clinician carousel, pharmacy standards and member stories |
| WLA - Modular Sections | Custom split content blocks with an embedded treatment grid |

Each page also takes a hero (eyebrow, headline, subheadline, image, CTA, primary treatment), a treatment category filter, pinned treatment slugs, highlight cards, content sections (one per line: `Eyebrow | Heading | Body | Bullets (separate with ;) | Image URL | left or right`), and FAQs.

### Live front-end features
- **Treatment finder** on the archive and homepage: search, category pills, price slider, format filter, FDA-only toggle, sorting, and a reset button.
- **Flip pricing drawers** on every card (+ button) showing monthly and 3-month plans.
- **Compare** up to three treatments side by side.
- **Saved shortlist** (heart icon) stored in the browser.
- **⌘K search** across all treatments.
- **Four-step intake modal** (goal → eligibility with live BMI → treatment and plan → details). Each submission is stored privately and the visitor is handed to Heally.
- **Six health calculators** (BMI, BMR, TDEE, calorie target, protein, carbs) with a matched Heally protocol and "save my plan".
- **Weight-loss projection** with medication switcher and starting-weight slider.
- **Member stories** — listed from the database and submittable from the front end.
- **Newsletter signup** stored in the database, de-duplicated by email.

### Data stores
Leads, plans, subscribers and member stories are saved to private post types (`wla_lead`, `wla_review`) and appear under **Treatments** in the admin, so you can review intakes and moderate stories without extra plugins.

### REST API (read-only)
- `GET /wp-json/wla/v1/treatments?category=weight-loss&q=nad&max=300&fda=1`
- `GET /wp-json/wla/v1/treatments/{slug}`
- `GET /wp-json/wla/v1/categories`
- `GET /wp-json/wla/v1/reviews?slug=semaglutide`

## Language switcher (English ↔ Spanish)

A switcher sits at the top of every page. If **Weglot, WPML, Polylang or TranslatePress** is active the theme renders that plugin’s switcher (and defers content translation to it). Otherwise the built-in switcher toggles a cookie locale and:

- translates every theme UI string (nav, buttons, forms, FAQ copy, section headings) through `languages/es.json`,
- sets `<html lang="es">`, hreflang alternates and `og:locale`,
- swaps the homepage SEO title/description to the Spanish variants in **WLA Options**.

## Yoast SEO

With Yoast active the theme defers titles, meta descriptions, canonicals, Open Graph and sitemaps to Yoast, while still supplying its Product / MedicalWebPage / FAQPage / Breadcrumb JSON-LD (structures the free Yoast does not generate). Per-treatment and per-page SEO fields are mirrored into Yoast, and the focus keyword stays in sync between the theme field and Yoast’s field.

## Heally handoff

Every booking, order and eligibility button builds a tracked Heally URL:

```
https://md.getheally.com/f/vshop-book_appt?visit_type_first=true&visit_type_id=17343
  &utm_source=weightlossaffordable&utm_medium=partner_referral&utm_campaign=order
  &utm_content={treatment-slug}&treatment={treatment-slug}
```

Change the base URL and visit type in **WLA Options**. A treatment can also carry its own Heally URL in its pricing tab.

## SEO

The demo content ships fully optimised:

- **All 36 treatments** have a focus keyword, an SEO title (about 50–60 characters), a meta description (120–160 characters), and a keyword-led intro paragraph shown at the top of the overview.
- **All 9 pages** have a focus keyword, SEO title and description, an H1 and subheadline written around the keyword, three highlight cards, content sections, and FAQs with long-tail questions.
- **Output** (`inc/seo.php`): document titles, meta descriptions, canonical URLs, robots directives (search results are `noindex`), Open Graph and Twitter Card tags, and JSON-LD structured data: Organization, WebSite with sitelinks search box, Product with price offers on treatments, MedicalWebPage, FAQPage, BreadcrumbList, and CollectionPage with an ItemList for archives and categories.
- **Sitemap:** WordPress core sitemap at `/wp-sitemap.xml`, advertised in `robots.txt`.
- **Editing:** every field is editable per treatment (SEO tab) and per page (Page Layout Template box). The data lives in `data/seo-treatments.json` and `data/seo-pages.json`.

Before launch, set your own Google Search Console property, submit the sitemap, and replace the sample phone number and logo in WLA Options.

## Re-importing demo content

**WLA Options > Import / refresh demo content** re-imports the 36 treatments and nine pages. Items are matched by slug and updated rather than duplicated.

## Files

```
weightlossaffordable/
├── style.css                     theme header and stylesheet entry
├── functions.php                 bootstrap
├── inc/
│   ├── helpers.php               field schema, data access, Heally URLs, plans
│   ├── homepage.php              Home page bootstrap + Homepage Sections editor
│   ├── language.php              EN/ES switcher (plugin-aware + built-in fallback)
│   ├── yoast.php                 Yoast SEO integration
│   ├── privacy.php               consent, policy snippet, data exporter/eraser
│   ├── setup.php                 supports, menus, assets, runtime config
│   ├── post-types.php            treatment CPT, treatment_category, lead and review types
│   ├── meta-boxes.php            tabbed treatment editor and page template fields
│   ├── layouts.php               page layout engine
│   ├── options.php               WLA Options panel
│   ├── ajax.php                  intake, saved plans, stories, subscribers, demo import
│   ├── rest.php                  read-only REST API
│   ├── seo.php                   titles, meta, Open Graph, JSON-LD, robots
│   ├── seed.php                  demo content importer
│   └── icons.php                 inline SVG icon set
├── header.php / footer.php       global shell (banner, mega-menu, modals)
├── front-page.php                homepage (delegates to template-parts/home.php)
├── page-tpl-home.php             WLA - Home page template
├── archive-treatment.php         /treatments/
├── taxonomy-treatment_category.php
├── single-treatment.php          single treatment (3 layouts)
├── page.php / index.php / search.php / 404.php
├── page-tpl-*.php                six page layout templates
├── template-parts/               cards, plan widget, sections, layouts, modals
├── assets/css/theme.css          Eden design system + site-wide polish layer
├── assets/js/theme.js            interactive layer (no build step)
├── assets/images/                bundled artwork
├── languages/es.json             Spanish UI dictionary for the built-in switcher
├── data/                         demo treatments.json and pages.json
└── CHANGES.md                    v1.2.0 requirements → changes map
```

## Verify after install

1. **Backend tabs** — open any treatment: all 7 tabs switch; open the Home page: the Homepage Sections tabs switch.
2. **Homepage** — Settings → Reading shows the Home page; every section respects its editor fields (blank = default design).
3. **Language** — top-right EN/ES pill toggles the whole UI to Spanish and back; check `lang`/hreflang in view-source.
4. **Mega menu** — hover/click a top-level item: the panel is centred on the viewport and never overflows; Escape closes it.
5. **FAQ** — expand/collapse with mouse and keyboard (Tab + Enter), on desktop and mobile widths.
6. **Stories** — each treatment page shows 1 story + 3 experiences with the illustrative label until approved.
7. **Privacy** — tick-boxes block submission when left empty; leads appear privately under Treatments → Leads.
8. **QA pass** — desktop/tablet/mobile: icons, spacing, badges, hover images, broken links, Yoast fields.

## Notes

- Compounded medications are not FDA-approved. Keep the disclaimers in place and have a licensed physician review all copy before publishing.
- The theme loads Satoshi from Fontshare and artwork from the Eden CDN. Replace `wla_eden()` URLs in `inc/helpers.php` with your own media library if you prefer local copies.
