<?php
/**
 * SEO layer: document titles, meta descriptions, canonical, robots, Open Graph,
 * Twitter cards, JSON-LD structured data (Organization, WebSite, Product, FAQPage,
 * BreadcrumbList, CollectionPage with ItemList) and sitemap discovery.
 *
 * Every field is editable per treatment and per page in the admin, with sensible fallbacks.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Document <title>. Deferred entirely to Yoast when it is active.
 */
add_filter('pre_get_document_title', static function (string $title): string {
    if (defined('WPSEO_VERSION')) {
        return $title; // Yoast owns titles.
    }
    $site = get_bloginfo('name');

    if (is_singular(['treatment', 'page'])) {
        $seo = (string) get_post_meta(get_queried_object_id(), '_wla_seo_title', true);
        if ($seo !== '') {
            return $seo;
        }
        if (is_singular('treatment')) {
            return get_the_title() . ' | ' . $site;
        }
        return $title;
    }
    if (is_front_page()) {
        return (string) wla_opt('seo_home_title', $site . ' | GLP-1 Weight Loss, Longevity & Hormone Care Online');
    }
    if (is_post_type_archive('treatment')) {
        return (string) wla_opt('seo_archive_title', 'All Treatments & Prices: GLP-1, Longevity, Peptides, Labs | ' . $site);
    }
    if (is_tax('treatment_category')) {
        $term = get_queried_object();
        $cats = wla_categories();
        $label = $cats[$term->slug]['label'] ?? $term->name;
        return $label . ' Treatments Online: Prices & Plans | ' . $site;
    }
    if (is_search()) {
        return sprintf(__('Search results for "%s" | %s', 'weight-loss-affordable'), get_search_query(), $site);
    }
    return $title;
});

/**
 * Current meta description, or an empty string when none applies.
 */
function wla_seo_description(): string
{
    if (is_singular('treatment')) {
        $id = get_queried_object_id();
        $d = (string) get_post_meta($id, '_wla_seo_description', true);
        if ($d !== '') {
            return $d;
        }
        return wp_trim_words((string) get_post_meta($id, '_wla_summary', true), 30, '…');
    }
    if (is_singular('page')) {
        $id = get_queried_object_id();
        $d = (string) get_post_meta($id, '_wla_seo_description', true);
        if ($d !== '') {
            return $d;
        }
        return wp_trim_words((string) get_post_meta($id, '_wla_hero_subheadline', true), 30, '…');
    }
    if (is_front_page()) {
        $default = (string) wla_opt('seo_home_description', 'Physician-led GLP-1 weight loss, healthy aging, peptides, hormones and at-home labs. Free first visit, licensed in all 50 states, shipped in 24–48 hours.');
        return function_exists('wla_seo_description_es') ? wla_seo_description_es($default) : $default;
    }
    if (is_post_type_archive('treatment')) {
        return (string) wla_opt('seo_archive_description', 'Compare every physician-led treatment: GLP-1 weight loss, NAD+ and longevity, peptides, hormone therapy and at-home labs. Transparent prices, free first visit.');
    }
    if (is_tax('treatment_category')) {
        $term = get_queried_object();
        $cats = wla_categories();
        $blurb = $cats[$term->slug]['blurb'] ?? $term->description;
        return wp_trim_words($blurb . ' Transparent monthly prices, free physician consultation and free shipping.', 30, '…');
    }
    return '';
}

/**
 * Canonical URL for the current view.
 */
function wla_seo_canonical(): string
{
    if (is_singular()) {
        return (string) get_permalink();
    }
    if (is_post_type_archive('treatment')) {
        return (string) get_post_type_archive_link('treatment');
    }
    if (is_tax('treatment_category')) {
        return (string) get_term_link(get_queried_object());
    }
    if (is_front_page()) {
        return home_url('/');
    }
    return '';
}

/**
 * Social share image: featured image, then the default brand image.
 */
function wla_seo_image(): string
{
    if (is_singular() && has_post_thumbnail()) {
        return (string) get_the_post_thumbnail_url(get_queried_object_id(), 'large');
    }
    if (is_singular('treatment')) {
        return wla_treatment_image(get_queried_object_id());
    }
    return (string) wla_opt('seo_og_image', wla_asset('images/hero-collage.jpg'));
}

/**
 * Robots directives. Search results are kept out of the index.
 */
add_filter('wp_robots', static function (array $robots): array {
    if (is_search()) {
        return ['noindex' => true, 'follow' => true];
    }
    return ['index' => true, 'follow' => true, 'max-image-preview' => 'large', 'max-snippet' => '-1', 'max-video-preview' => '-1'];
});

/**
 * Head tags: description, canonical, Open Graph, Twitter, JSON-LD.
 * When Yoast SEO is active it emits the meta/canonical/OG/Twitter tags itself —
 * the theme only contributes its structured data (Product, MedicalWebPage,
 * FAQPage, Breadcrumb, CollectionPage) which the free version of Yoast lacks.
 */
add_action('wp_head', static function (): void {
    $yoast  = defined('WPSEO_VERSION');
    $desc   = wla_seo_description();
    $url    = wla_seo_canonical();
    $title  = wp_get_document_title();
    $image  = wla_seo_image();
    $type   = is_singular(['treatment', 'page']) ? 'article' : 'website';

    if (!$yoast) {
        if ($desc !== '') {
            printf('<meta name="description" content="%s" />' . "\n", esc_attr($desc));
        }
        if (!is_singular() && $url !== '') {
            printf('<link rel="canonical" href="%s" />' . "\n", esc_url($url));
        }

        printf('<meta property="og:locale" content="%s" />' . "\n", esc_attr(function_exists('wla_og_locale') ? wla_og_locale() : 'en_US'));
        printf('<meta property="og:type" content="%s" />' . "\n", esc_attr($type));
        printf('<meta property="og:site_name" content="%s" />' . "\n", esc_attr(get_bloginfo('name')));
        printf('<meta property="og:title" content="%s" />' . "\n", esc_attr($title));
        if ($desc !== '') {
            printf('<meta property="og:description" content="%s" />' . "\n", esc_attr($desc));
        }
        if ($url !== '') {
            printf('<meta property="og:url" content="%s" />' . "\n", esc_url($url));
        }
        if ($image !== '') {
            printf('<meta property="og:image" content="%s" />' . "\n", esc_url($image));
            printf('<meta property="og:image:alt" content="%s" />' . "\n", esc_attr($title));
        }

        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        printf('<meta name="twitter:title" content="%s" />' . "\n", esc_attr($title));
        if ($desc !== '') {
            printf('<meta name="twitter:description" content="%s" />' . "\n", esc_attr($desc));
        }
        if ($image !== '') {
            printf('<meta name="twitter:image" content="%s" />' . "\n", esc_url($image));
        }
    }

    wla_json_ld();
}, 2);

/**
 * Build and print the JSON-LD @graph for the current request.
 */
function wla_json_ld(): void
{
    $home  = home_url('/');
    $graph = [];

    // Yoast emits Organization + WebSite itself; only add them as a fallback.
    if (!defined('WPSEO_VERSION')) {
        $graph[] = [
            '@type'       => 'Organization',
            '@id'         => $home . '#organization',
            'name'        => get_bloginfo('name'),
            'url'         => $home,
            'logo'        => ['@type' => 'ImageObject', 'url' => (string) wla_opt('seo_logo_url', wla_asset('images/glp1-pen.jpg'))],
            'description' => 'Physician-led online weight loss, healthy aging, peptide, hormone and at-home lab care. Clinical services are provided by an independent licensed telehealth provider.',
            'contactPoint' => [
                '@type'            => 'ContactPoint',
                'telephone'        => wla_phone(),
                'contactType'      => 'customer service',
                'areaServed'       => 'US',
                'availableLanguage'=> 'English',
            ],
        ];
        $graph[] = [
            '@type'           => 'WebSite',
            '@id'             => $home . '#website',
            'url'             => $home,
            'name'            => get_bloginfo('name'),
            'inLanguage'      => wla_is_spanish() ? 'es-ES' : 'en-US',
            'publisher'       => ['@id' => $home . '#organization'],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}'],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    if (is_singular('treatment')) {
        $t   = wla_treatment(get_queried_object_id());
        $url = $t['permalink'];
        $desc = wla_seo_description();
        $crumbs = [
            ['name' => __('Home', 'weight-loss-affordable'), 'item' => $home],
            ['name' => __('Treatments', 'weight-loss-affordable'), 'item' => get_post_type_archive_link('treatment')],
            ['name' => $t['category_label'], 'item' => (($cat_term = get_term_by('slug', $t['category'], 'treatment_category')) ? get_term_link($cat_term) : $home)],
            ['name' => $t['name'], 'item' => $url],
        ];

        $graph[] = [
            '@type'       => 'Product',
            '@id'         => $url . '#product',
            'name'        => $t['name'],
            'description' => $desc,
            'image'       => $t['image'],
            'category'    => $t['category_label'],
            'url'         => $url,
            'offers'      => [
                '@type'              => 'Offer',
                'url'                => $url,
                'priceCurrency'      => 'USD',
                'price'              => (string) $t['price'],
                'availability'       => 'https://schema.org/InStock',
                'priceSpecification' => [
                    '@type'             => 'UnitPriceSpecification',
                    'price'             => (string) $t['price'],
                    'priceCurrency'     => 'USD',
                    'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => 1, 'unitText' => 'MONTH'],
                ],
            ],
        ];
        $graph[] = [
            '@type'      => 'MedicalWebPage',
            '@id'        => $url . '#webpage',
            'url'        => $url,
            'name'       => wp_get_document_title(),
            'description'=> $desc,
            'inLanguage' => 'en-US',
            'isPartOf'   => ['@id' => $home . '#website'],
            'about'      => ['@id' => $url . '#product'],
            'breadcrumb' => ['@id' => $url . '#breadcrumb'],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $t['image']],
        ];
        if ($t['faqs']) {
            $graph[] = wla_faq_schema($url . '#faq', $t['faqs']);
        }
        $graph[] = wla_breadcrumb_schema($url . '#breadcrumb', $crumbs);
    } elseif (is_singular('page')) {
        $id   = get_queried_object_id();
        $url  = get_permalink($id);
        $desc = wla_seo_description();
        $graph[] = [
            '@type'       => 'WebPage',
            '@id'         => $url . '#webpage',
            'url'         => $url,
            'name'        => wp_get_document_title(),
            'description' => $desc,
            'inLanguage'  => 'en-US',
            'isPartOf'    => ['@id' => $home . '#website'],
            'about'       => ['@id' => $home . '#organization'],
            'breadcrumb'  => ['@id' => $url . '#breadcrumb'],
        ];
        $faqs = function_exists('wla_page_faqs') ? wla_page_faqs($id) : [];
        if ($faqs) {
            $graph[] = wla_faq_schema($url . '#faq', $faqs);
        }
        $graph[] = wla_breadcrumb_schema($url . '#breadcrumb', [
            ['name' => __('Home', 'weight-loss-affordable'), 'item' => $home],
            ['name' => get_the_title($id), 'item' => $url],
        ]);
    } elseif (is_post_type_archive('treatment') || is_tax('treatment_category') || is_front_page()) {
        $url   = wla_seo_canonical() ?: $home;
        $items = wla_query_treatments(is_tax('treatment_category') ? ['category' => get_queried_object()->slug] : []);
        $list  = [];
        foreach ($items as $i => $t) {
            $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => $t['permalink'], 'name' => $t['name']];
        }
        $graph[] = [
            '@type'       => 'CollectionPage',
            '@id'         => $url . '#webpage',
            'url'         => $url,
            'name'        => wp_get_document_title(),
            'description' => wla_seo_description(),
            'inLanguage'  => 'en-US',
            'isPartOf'    => ['@id' => $home . '#website'],
            'mainEntity'  => ['@type' => 'ItemList', 'numberOfItems' => count($list), 'itemListElement' => $list],
        ];
        if (!is_front_page()) {
            $crumbs = [['name' => __('Home', 'weight-loss-affordable'), 'item' => $home], ['name' => __('Treatments', 'weight-loss-affordable'), 'item' => get_post_type_archive_link('treatment')]];
            if (is_tax('treatment_category')) {
                $crumbs[] = ['name' => get_queried_object()->name, 'item' => $url];
            }
            $graph[] = wla_breadcrumb_schema($url . '#breadcrumb', $crumbs);
        }
    }

    $json = wp_json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
    );
    echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
}

/**
 * FAQPage node.
 */
function wla_faq_schema(string $id, array $faqs): array
{
    return [
        '@type'      => 'FAQPage',
        '@id'        => $id,
        'mainEntity' => array_map(static fn(array $f): array => [
            '@type'          => 'Question',
            'name'           => wp_strip_all_tags($f['q']),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($f['a'])],
        ], $faqs),
    ];
}

/**
 * BreadcrumbList node.
 */
function wla_breadcrumb_schema(string $id, array $crumbs): array
{
    $items = [];
    foreach (array_values($crumbs) as $i => $c) {
        if (empty($c['item'])) {
            continue;
        }
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['item']];
    }
    return ['@type' => 'BreadcrumbList', '@id' => $id, 'itemListElement' => $items];
}

/**
 * Advertise the core XML sitemap in robots.txt.
 */
add_filter('robots_txt', static function (string $output): string {
    if (defined('WPSEO_VERSION')) {
        return $output; // Yoast advertises its own sitemap.
    }
    return rtrim($output) . "\n\nSitemap: " . home_url('/wp-sitemap.xml') . "\n";
});

/**
 * Keep the default title tag handler; the pre_get_document_title filter above supplies SEO titles.
 * Make sure image uploads get a readable alt text fallback when editors leave it blank.
 */
add_filter('wp_get_attachment_image_attributes', static function (array $attr, $attachment): array {
    if (empty($attr['alt'])) {
        $attr['alt'] = get_the_title($attachment);
    }
    return $attr;
}, 10, 2);
