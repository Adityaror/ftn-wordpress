<?php
/**
 * FIX THE NOISE (FTN) WordPress Theme Functions and Definitions
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FTN_THEME_VERSION', '1.2.0' );
define( 'FTN_THEME_DIR', get_template_directory() );
define( 'FTN_THEME_URI', get_template_directory_uri() );

require_once FTN_THEME_DIR . '/inc/customizer.php';

/**
 * Helper to return theme asset URL
 */
function ftn_asset( $relative_path ) {
    return esc_url( FTN_THEME_URI . '/assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Theme Setup
 */
function ftn_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 140,
            'width'       => 140,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Header Navigation', 'fix-the-noise' ),
            'footer'  => __( 'Footer Navigation', 'fix-the-noise' ),
        )
    );
}
add_action( 'after_setup_theme', 'ftn_theme_setup' );

/**
 * Enqueue Styles and Scripts
 */
function ftn_enqueue_assets() {
    wp_enqueue_style(
        'ftn-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'ftn-tailwind-style',
        FTN_THEME_URI . '/assets/css/tailwind.css',
        array( 'ftn-google-fonts' ),
        FTN_THEME_VERSION
    );

    wp_enqueue_style(
        'ftn-main-style',
        get_stylesheet_uri(),
        array( 'ftn-tailwind-style' ),
        FTN_THEME_VERSION
    );

    wp_enqueue_script(
        'ftn-theme-script',
        FTN_THEME_URI . '/assets/js/theme.js',
        array(),
        FTN_THEME_VERSION,
        true
    );

    wp_localize_script(
        'ftn-theme-script',
        'FTN_DATA',
        ftn_get_homepage_data()
    );
}
add_action( 'wp_enqueue_scripts', 'ftn_enqueue_assets' );

/**
 * Build Homepage Data dynamically from WordPress Customizer settings (ftn_mod).
 */
function ftn_get_homepage_data() {
    $nav_tree = ftn_get_default_nav_structure();
    $nav_data = array();

    foreach ( $nav_tree as $i => $item ) {
        $entry = array(
            'label'       => ftn_mod( "nav_{$i}_label" ),
            'setting_key' => "nav_{$i}_label",
            'href'        => '#',
        );

        if ( ! empty( $item['children'] ) ) {
            $entry['children'] = array();
            foreach ( $item['children'] as $j => $sub ) {
                $sub_entry = array(
                    'label'       => ftn_mod( "nav_{$i}_sub_{$j}_label" ),
                    'setting_key' => "nav_{$i}_sub_{$j}_label",
                    'href'        => '#',
                );
                if ( isset( $sub['badge'] ) ) {
                    $sub_entry['badge']     = ftn_mod( "nav_{$i}_sub_{$j}_badge" );
                    $sub_entry['badge_key'] = "nav_{$i}_sub_{$j}_badge";
                }
                if ( ! empty( $sub['children'] ) ) {
                    $sub_entry['children'] = array();
                    foreach ( $sub['children'] as $k => $leaf ) {
                        $sub_entry['children'][] = array(
                            'label'       => ftn_mod( "nav_{$i}_sub_{$j}_leaf_{$k}_label" ),
                            'setting_key' => "nav_{$i}_sub_{$j}_leaf_{$k}_label",
                            'href'        => '#',
                        );
                    }
                }
                $entry['children'][] = $sub_entry;
            }
        }
        $nav_data[] = $entry;
    }

    $products_schema = ftn_get_default_products_schema();
    $tab_products    = array(
        'studio-stage'    => array(),
        'bulk-oem'        => array(),
        'engineer-choice' => array(),
    );

    foreach ( $products_schema as $pkey => $pdata ) {
        $tab_products[ $pdata['tab'] ][] = array(
            'key'            => $pkey,
            'id'             => $pdata['id'],
            'title'          => ftn_mod( "prod_{$pkey}_title" ),
            'primaryImage'   => ftn_mod( "prod_{$pkey}_primary_image" ),
            'hoverImage'     => ftn_mod( "prod_{$pkey}_hover_image" ),
            'specBadge'      => ftn_mod( "prod_{$pkey}_spec_badge" ),
            'shieldingTag'   => ftn_mod( "prod_{$pkey}_shielding_tag" ),
            'netWeight'      => ftn_mod( "prod_{$pkey}_net_weight" ),
            'priceNumber'    => $pdata['price_number'],
            'priceFormatted' => ftn_mod( "prod_{$pkey}_price_formatted" ),
            'subSpec'        => ftn_mod( "prod_{$pkey}_sub_spec" ),
        );
    }

    return array(
        'brandAssets'          => array(
            'headerLogo'          => ftn_mod( 'header_logo' ),
            'footerLogo'          => ftn_mod( 'footer_logo' ),
            'parchmentBoxTexture' => ftn_mod( 'craft_parchment_bg' ),
            'modalParchmentBg'    => ftn_mod( 'spec_modal_bg' ),
            'heroVideo'           => ftn_mod( 'hero_video_url' ),
            'heroPoster'          => ftn_mod( 'hero_poster_image' ),
        ),
        'navigationItems'      => $nav_data,
        'heroSlides'           => array(
            array(
                'num'          => 1,
                'id'           => 'slide-1',
                'eyebrow'      => ftn_mod( 'hero_s1_eyebrow' ),
                'title'        => ftn_mod( 'hero_s1_title' ),
                'subtitle'     => ftn_mod( 'hero_s1_subtitle' ),
                'badges'       => array(
                    ftn_mod( 'hero_s1_badge_1' ),
                    ftn_mod( 'hero_s1_badge_2' ),
                    ftn_mod( 'hero_s1_badge_3' ),
                ),
                'ctaPrimary'   => ftn_mod( 'hero_s1_cta_primary' ),
                'ctaSecondary' => ftn_mod( 'hero_s1_cta_secondary' ),
                'video'        => ftn_mod( 'hero_video_url' ),
                'desktopImage' => ftn_mod( 'hero_s1_image' ),
                'mobileImage'  => ftn_mod( 'hero_s1_image' ),
            ),
            array(
                'num'          => 2,
                'id'           => 'slide-2',
                'eyebrow'      => ftn_mod( 'hero_s2_eyebrow' ),
                'title'        => ftn_mod( 'hero_s2_title' ),
                'subtitle'     => ftn_mod( 'hero_s2_subtitle' ),
                'badges'       => array(
                    ftn_mod( 'hero_s2_badge_1' ),
                    ftn_mod( 'hero_s2_badge_2' ),
                    ftn_mod( 'hero_s2_badge_3' ),
                ),
                'ctaPrimary'   => ftn_mod( 'hero_s2_cta_primary' ),
                'ctaSecondary' => ftn_mod( 'hero_s2_cta_secondary' ),
                'video'        => ftn_mod( 'hero_video_url' ),
                'desktopImage' => ftn_mod( 'hero_s2_image' ),
                'mobileImage'  => ftn_mod( 'hero_s2_image' ),
            ),
        ),
        'bentoCollections'     => array(
            'instrument' => array(
                'id'         => 'instrument',
                'title'      => ftn_mod( 'bento_instrument_title' ),
                'subtitle'   => ftn_mod( 'bento_instrument_subtitle' ),
                'ctaText'    => ftn_mod( 'bento_instrument_cta' ),
                'image'      => ftn_mod( 'bento_instrument_image' ),
                'layoutSlot' => 'left-tall',
            ),
            'microphone' => array(
                'id'         => 'microphone',
                'title'      => ftn_mod( 'bento_microphone_title' ),
                'subtitle'   => ftn_mod( 'bento_microphone_subtitle' ),
                'ctaText'    => ftn_mod( 'bento_microphone_cta' ),
                'image'      => ftn_mod( 'bento_microphone_image' ),
                'layoutSlot' => 'right-top',
            ),
            'patch'      => array(
                'id'         => 'patch',
                'title'      => ftn_mod( 'bento_patch_title' ),
                'subtitle'   => ftn_mod( 'bento_patch_subtitle' ),
                'ctaText'    => ftn_mod( 'bento_patch_cta' ),
                'image'      => ftn_mod( 'bento_patch_image' ),
                'layoutSlot' => 'right-middle',
            ),
            'multicore'  => array(
                'id'         => 'multicore',
                'title'      => ftn_mod( 'bento_multicore_title' ),
                'subtitle'   => ftn_mod( 'bento_multicore_subtitle' ),
                'ctaText'    => ftn_mod( 'bento_multicore_cta' ),
                'image'      => ftn_mod( 'bento_multicore_image' ),
                'layoutSlot' => 'left-bottom',
            ),
            'pedalboard' => array(
                'id'         => 'pedalboard',
                'title'      => ftn_mod( 'bento_pedalboard_title' ),
                'subtitle'   => ftn_mod( 'bento_pedalboard_subtitle' ),
                'ctaText'    => ftn_mod( 'bento_pedalboard_cta' ),
                'image'      => ftn_mod( 'bento_pedalboard_image' ),
                'layoutSlot' => 'right-bottom',
            ),
        ),
        'manifestoData'        => array(
            'backgroundImage' => ftn_mod( 'manifesto_bg_image' ),
            'heading'         => ftn_mod( 'manifesto_heading' ),
            'paragraphs'      => array(
                ftn_mod( 'manifesto_p1' ),
                ftn_mod( 'manifesto_p2' ),
            ),
            'ctaText'         => ftn_mod( 'manifesto_cta' ),
        ),
        'discoverTabs'         => array(
            array(
                'num'      => 1,
                'id'       => 'studio-stage',
                'label'    => ftn_mod( 'discover_tab_1_label' ),
                'products' => $tab_products['studio-stage'],
            ),
            array(
                'num'      => 2,
                'id'       => 'bulk-oem',
                'label'    => ftn_mod( 'discover_tab_2_label' ),
                'products' => $tab_products['bulk-oem'],
            ),
            array(
                'num'      => 3,
                'id'       => 'engineer-choice',
                'label'    => ftn_mod( 'discover_tab_3_label' ),
                'products' => $tab_products['engineer-choice'],
            ),
        ),
        'craftTimelineSteps'   => array(
            array(
                'num'         => 1,
                'id'          => 'conductor',
                'tabLabel'    => ftn_mod( 'craft_s1_tab_label' ),
                'heading'     => ftn_mod( 'craft_s1_heading' ),
                'description' => ftn_mod( 'craft_s1_description' ),
                'imageUrl'    => ftn_mod( 'craft_s1_image' ),
            ),
            array(
                'num'         => 2,
                'id'          => 'shielding',
                'tabLabel'    => ftn_mod( 'craft_s2_tab_label' ),
                'heading'     => ftn_mod( 'craft_s2_heading' ),
                'description' => ftn_mod( 'craft_s2_description' ),
                'imageUrl'    => ftn_mod( 'craft_s2_image' ),
            ),
            array(
                'num'         => 3,
                'id'          => 'termination',
                'tabLabel'    => ftn_mod( 'craft_s3_tab_label' ),
                'heading'     => ftn_mod( 'craft_s3_heading' ),
                'description' => ftn_mod( 'craft_s3_description' ),
                'imageUrl'    => ftn_mod( 'craft_s3_image' ),
            ),
            array(
                'num'         => 4,
                'id'          => 'testing',
                'tabLabel'    => ftn_mod( 'craft_s4_tab_label' ),
                'heading'     => ftn_mod( 'craft_s4_heading' ),
                'description' => ftn_mod( 'craft_s4_description' ),
                'imageUrl'    => ftn_mod( 'craft_s4_image' ),
            ),
        ),
        'industryEndorsements' => array(
            array(
                'num'           => 1,
                'id'            => 'studio',
                'metricBadge'   => ftn_mod( 'bench_1_badge' ),
                'metricCaption' => ftn_mod( 'bench_1_caption' ),
                'quote'         => ftn_mod( 'bench_1_quote' ),
                'attribution'   => ftn_mod( 'bench_1_attribution' ),
            ),
            array(
                'num'           => 2,
                'id'            => 'live-sound',
                'metricBadge'   => ftn_mod( 'bench_2_badge' ),
                'metricCaption' => ftn_mod( 'bench_2_caption' ),
                'quote'         => ftn_mod( 'bench_2_quote' ),
                'attribution'   => ftn_mod( 'bench_2_attribution' ),
            ),
            array(
                'num'           => 3,
                'id'            => 'broadcast',
                'metricBadge'   => ftn_mod( 'bench_3_badge' ),
                'metricCaption' => ftn_mod( 'bench_3_caption' ),
                'quote'         => ftn_mod( 'bench_3_quote' ),
                'attribution'   => ftn_mod( 'bench_3_attribution' ),
            ),
            array(
                'num'           => 4,
                'id'            => 'musicians',
                'metricBadge'   => ftn_mod( 'bench_4_badge' ),
                'metricCaption' => ftn_mod( 'bench_4_caption' ),
                'quote'         => ftn_mod( 'bench_4_quote' ),
                'attribution'   => ftn_mod( 'bench_4_attribution' ),
            ),
        ),
        'facilitySlides'       => array(
            array(
                'id'    => 'facility-1',
                'image' => ftn_mod( 'karkhana_slide_1_image' ),
                'alt'   => ftn_mod( 'karkhana_slide_1_alt' ),
            ),
            array(
                'id'    => 'facility-2',
                'image' => ftn_mod( 'karkhana_slide_2_image' ),
                'alt'   => ftn_mod( 'karkhana_slide_2_alt' ),
            ),
        ),
        'footerData'           => array(
            'productLinks'     => array(
                1 => ftn_mod( 'footer_prod_link_1' ),
                2 => ftn_mod( 'footer_prod_link_2' ),
                3 => ftn_mod( 'footer_prod_link_3' ),
                4 => ftn_mod( 'footer_prod_link_4' ),
                5 => ftn_mod( 'footer_prod_link_5' ),
                6 => ftn_mod( 'footer_prod_link_6' ),
            ),
            'engineeringLinks' => array(
                1 => ftn_mod( 'footer_eng_link_1' ),
                2 => ftn_mod( 'footer_eng_link_2' ),
                3 => ftn_mod( 'footer_eng_link_3' ),
            ),
            'supportLinks'     => array(
                1 => ftn_mod( 'footer_sup_link_1' ),
                2 => ftn_mod( 'footer_sup_link_2' ),
                3 => ftn_mod( 'footer_sup_link_3' ),
                4 => ftn_mod( 'footer_sup_link_4' ),
            ),
            'divisions'        => array(
                1 => array(
                    'name'   => ftn_mod( 'footer_div_1_name' ),
                    'detail' => ftn_mod( 'footer_div_1_detail' ),
                    'spec'   => ftn_mod( 'footer_div_1_spec' ),
                ),
                2 => array(
                    'name'   => ftn_mod( 'footer_div_2_name' ),
                    'detail' => ftn_mod( 'footer_div_2_detail' ),
                    'spec'   => ftn_mod( 'footer_div_2_spec' ),
                ),
                3 => array(
                    'name'   => ftn_mod( 'footer_div_3_name' ),
                    'detail' => ftn_mod( 'footer_div_3_detail' ),
                    'spec'   => ftn_mod( 'footer_div_3_spec' ),
                ),
            ),
        ),
        'uiStrings'            => array(
            'search_heading_default'  => ftn_mod( 'search_heading_default' ),
            'search_heading_matching' => ftn_mod( 'search_heading_matching' ),
            'cart_title_prefix'       => ftn_mod( 'cart_title_prefix' ),
            'cart_oem_btn'            => ftn_mod( 'cart_oem_btn' ),
            'cart_brief_add_text'     => ftn_mod( 'cart_brief_add_text' ),
        ),
    );
}
