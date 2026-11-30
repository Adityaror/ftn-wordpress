<?php
/**
 * Front Page Template (Direct On-Page Visual Customizer Line-by-Line Editing)
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ftn_data        = ftn_get_homepage_data();
$brand_assets    = $ftn_data['brandAssets'];
$hero_slides     = $ftn_data['heroSlides'];
$bento           = $ftn_data['bentoCollections'];
$manifesto       = $ftn_data['manifestoData'];
$discover_tabs   = $ftn_data['discoverTabs'];
$craft_steps     = $ftn_data['craftTimelineSteps'];
$endorsements    = $ftn_data['industryEndorsements'];
$facility_slides = $ftn_data['facilitySlides'];
$has_hero_video  = ! empty( $brand_assets['heroVideo'] );

get_header();
?>

<main class="flex-1">
    <!-- ======================================================================= -->
    <!-- SECTION 1: FULL-BLEED RESPONSIVE HERO CAMPAIGN SLIDESHOW WITH VIDEO     -->
    <!-- ======================================================================= -->
    <section
        id="ftn-hero-slideshow"
        aria-label="FIX THE NOISE Flagship Audio Cables"
        data-ftn-img-key="hero_video_url"
        class="ftn-editable-image-container relative w-full overflow-hidden bg-[#121212] select-none"
    >
        <div class="relative w-full min-h-[580px] sm:min-h-[660px] lg:min-h-[88vh]">
            <!-- Fallback Per-Slide Background Images (Visible if Hero Video is cleared) -->
            <img
                src="<?php echo esc_url( $hero_slides[0]['desktopImage'] ); ?>"
                alt="<?php echo esc_attr( $hero_slides[0]['title'] ); ?>"
                data-ftn-src="hero_s1_image"
                class="ftn-hero-bg-img absolute inset-0 w-full h-full object-cover object-center z-0 pointer-events-none opacity-100 transition-opacity duration-700"
            />
            <img
                src="<?php echo esc_url( $hero_slides[1]['desktopImage'] ); ?>"
                alt="<?php echo esc_attr( $hero_slides[1]['title'] ); ?>"
                data-ftn-src="hero_s2_image"
                class="ftn-hero-bg-img absolute inset-0 w-full h-full object-cover object-center z-0 pointer-events-none opacity-0 transition-opacity duration-700"
            />

            <!-- Full-Bleed Hero Background Video -->
            <video
                src="<?php echo esc_url( $brand_assets['heroVideo'] ); ?>"
                poster="<?php echo esc_url( $brand_assets['heroPoster'] ); ?>"
                data-ftn-src="hero_video_url"
                data-ftn-poster="hero_poster_image"
                autoplay
                loop
                muted
                playsinline
                class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none z-[1] <?php echo $has_hero_video ? '' : 'hidden'; ?>"
            ></video>

            <!-- Multi-Stage Editorial Gradient Overlay for High-Contrast Typography -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B0B0B]/90 via-[#0B0B0B]/65 to-black/25 pointer-events-none z-[2]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B0B0B]/75 via-transparent to-black/40 pointer-events-none z-[2]"></div>

            <?php foreach ( $hero_slides as $index => $slide ) :
                $is_active = ( 0 === $index );
                $s_num     = $slide['num'];
            ?>
                <div
                    class="ftn-hero-slide w-full min-h-[580px] sm:min-h-[660px] lg:min-h-[88vh] transition-opacity duration-700 ease-out flex items-center <?php echo $is_active ? 'opacity-100 relative z-10' : 'opacity-0 absolute inset-0 pointer-events-none z-0'; ?>"
                    data-slide-index="<?php echo esc_attr( $index ); ?>"
                >
                    <div class="relative z-10 max-w-[1600px] mx-auto w-full px-5 md:px-10 pt-24 pb-16">
                        <div class="max-w-[700px] text-white">
                            <div class="inline-flex items-center gap-2.5 mb-4">
                                <span class="w-2.5 h-2.5 bg-[#D3322A] inline-block"></span>
                                <span
                                    data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_eyebrow"
                                    class="font-infiniBold text-[11px] sm:text-[12px] uppercase tracking-[2.4px] text-[#EDE2D5]"
                                ><?php echo esc_html( $slide['eyebrow'] ); ?></span>
                            </div>

                            <h1
                                data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_title"
                                class="font-heroine text-[34px] sm:text-[48px] lg:text-[60px] leading-[1.06] tracking-[-1px] text-white mb-5"
                            ><?php echo esc_html( $slide['title'] ); ?></h1>

                            <p
                                data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_subtitle"
                                class="font-infini text-[15px] sm:text-[16px] leading-[1.7] text-white/85 max-w-[600px] mb-6"
                            ><?php echo esc_html( $slide['subtitle'] ); ?></p>

                            <!-- Technical Specification Bullets -->
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mb-8 font-infiniBold text-[11px] sm:text-[12px] uppercase tracking-[1.8px] text-[#FFF2DC]">
                                <?php foreach ( $slide['badges'] as $b_idx => $badge ) :
                                    $b_num = $b_idx + 1;
                                ?>
                                    <span class="flex items-center gap-2">
                                        <span class="text-[#D3322A]">•</span>
                                        <span data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_badge_<?php echo esc_attr( $b_num ); ?>"><?php echo esc_html( $badge ); ?></span>
                                    </span>
                                <?php endforeach; ?>
                            </div>

                            <!-- Dual Sharp-Cornered CTAs (0px border-radius) -->
                            <div class="flex flex-wrap items-center gap-4">
                                <a
                                    href="<?php echo esc_url( ftn_products_page_url() ); ?>"
                                    class="inline-flex items-center justify-center h-[48px] sm:h-[52px] px-8 bg-[#D3322A] hover:bg-[#b82821] text-white font-infini text-[12px] sm:text-[13px] font-semibold uppercase tracking-[2px] transition-colors rounded-none cursor-pointer"
                                >
                                    <span data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_cta_primary"><?php echo esc_html( $slide['ctaPrimary'] ); ?></span>
                                </a>
                                <a
                                    href="#footer"
                                    data-action="open-cart"
                                    class="inline-flex items-center justify-center h-[48px] sm:h-[52px] px-8 bg-white/10 hover:bg-white hover:text-[#121212] border border-white/40 text-white font-infini text-[12px] sm:text-[13px] font-semibold uppercase tracking-[2px] transition-colors rounded-none backdrop-blur-[2px] cursor-pointer"
                                >
                                    <span data-ftn-setting="hero_s<?php echo esc_attr( $s_num ); ?>_cta_secondary"><?php echo esc_html( $slide['ctaSecondary'] ); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Minimalist Bottom-Center Progress Bars -->
        <div class="absolute bottom-5 md:bottom-7 left-1/2 -translate-x-1/2 z-20 flex items-center gap-3">
            <?php foreach ( $hero_slides as $idx => $slide ) :
                $is_active = ( 0 === $idx );
            ?>
                <button
                    type="button"
                    class="ftn-hero-indicator group py-2 focus:outline-none"
                    data-slide-to="<?php echo esc_attr( $idx ); ?>"
                    aria-label="Go to slide <?php echo esc_attr( $idx + 1 ); ?>"
                >
                    <span class="block w-11 md:w-14 h-[2px] bg-white/35 overflow-hidden relative">
                        <span
                            class="ftn-hero-indicator-bar block h-full bg-[#D3322A] transition-all duration-500 <?php echo $is_active ? 'w-full' : 'w-0 group-hover:w-1/2'; ?>"
                        ></span>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 2: EXPLORE OUR CABLE ARCHITECTURES (2-Column Asymmetric Bento)  -->
    <!-- ======================================================================= -->
    <section
        id="collections"
        class="bg-[#FEF8F4] py-14 md:py-20 lg:py-24 px-5 md:px-10"
    >
        <div class="max-w-[1600px] mx-auto">
            <header class="text-center mb-10 md:mb-14">
                <h2
                    data-ftn-setting="bento_eyebrow"
                    class="font-infini text-[11px] md:text-[12px] uppercase tracking-[2px] text-[#D3322A] font-semibold mb-2"
                ><?php echo esc_html( ftn_mod( 'bento_eyebrow' ) ); ?></h2>
                <h3
                    data-ftn-setting="bento_heading"
                    class="font-heroine text-[28px] sm:text-[36px] lg:text-[44px] leading-[1.08] tracking-[-1px] text-[#282828]"
                ><?php echo esc_html( ftn_mod( 'bento_heading' ) ); ?></h3>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-6">
                <!-- Left Column: Tall Instrument Card + Multi-Core Card -->
                <div class="flex flex-col gap-5 md:gap-6">
                    <?php
                    $left_cards = array(
                        array( 'key' => 'instrument', 'card' => $bento['instrument'], 'height' => 'h-[360px] sm:h-[460px] lg:h-[640px] xl:h-[724px]' ),
                        array( 'key' => 'multicore', 'card' => $bento['multicore'], 'height' => 'h-[240px] sm:h-[290px] lg:h-[316px] xl:h-[350px]' ),
                    );
                    foreach ( $left_cards as $item ) :
                        $card = $item['card'];
                        $ckey = $item['key'];
                    ?>
                        <div
                            data-ftn-img-key="bento_<?php echo esc_attr( $ckey ); ?>_image"
                            data-navigate-url="<?php echo esc_url( ftn_products_page_url() ); ?>"
                            class="ftn-bento-card ftn-editable-image-container group relative block w-full overflow-hidden bg-[#121212] cursor-pointer <?php echo esc_attr( $item['height'] ); ?>"
                        >
                            <img
                                src="<?php echo esc_url( $card['image'] ); ?>"
                                alt="<?php echo esc_attr( $card['title'] ); ?>"
                                data-ftn-src="bento_<?php echo esc_attr( $ckey ); ?>_image"
                                loading="lazy"
                                class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-[1.04]"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-black/20 transition-opacity duration-500 group-hover:from-black/80 pointer-events-none"></div>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 text-white z-10">
                                <h4
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_title"
                                    class="font-heroineMed text-[24px] sm:text-[28px] lg:text-[32px] leading-[1.15] tracking-[-0.5px] mb-1.5 drop-shadow-sm"
                                ><?php echo esc_html( $card['title'] ); ?></h4>
                                <p
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_subtitle"
                                    class="font-infini text-[13px] sm:text-[14px] text-white/80 mb-3 max-w-[380px]"
                                ><?php echo esc_html( $card['subtitle'] ); ?></p>
                                <span
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_cta"
                                    class="font-infini text-[11px] sm:text-[12px] uppercase tracking-[2px] font-semibold link-underlined text-[#FFF2DC]"
                                ><?php echo esc_html( $card['ctaText'] ); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Right Column: 3 Equal Landscape Cards -->
                <div class="flex flex-col gap-5 md:gap-6">
                    <?php
                    $right_cards = array(
                        array( 'key' => 'microphone', 'card' => $bento['microphone'], 'height' => 'h-[240px] sm:h-[290px] lg:h-[312px] xl:h-[349px]' ),
                        array( 'key' => 'patch', 'card' => $bento['patch'], 'height' => 'h-[240px] sm:h-[290px] lg:h-[312px] xl:h-[349px]' ),
                        array( 'key' => 'pedalboard', 'card' => $bento['pedalboard'], 'height' => 'h-[240px] sm:h-[290px] lg:h-[312px] xl:h-[350px]' ),
                    );
                    foreach ( $right_cards as $item ) :
                        $card = $item['card'];
                        $ckey = $item['key'];
                    ?>
                        <div
                            data-ftn-img-key="bento_<?php echo esc_attr( $ckey ); ?>_image"
                            data-navigate-url="<?php echo esc_url( ftn_products_page_url() ); ?>"
                            class="ftn-bento-card ftn-editable-image-container group relative block w-full overflow-hidden bg-[#121212] cursor-pointer <?php echo esc_attr( $item['height'] ); ?>"
                        >
                            <img
                                src="<?php echo esc_url( $card['image'] ); ?>"
                                alt="<?php echo esc_attr( $card['title'] ); ?>"
                                data-ftn-src="bento_<?php echo esc_attr( $ckey ); ?>_image"
                                loading="lazy"
                                class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-[1.04]"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-black/20 transition-opacity duration-500 group-hover:from-black/80 pointer-events-none"></div>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 text-white z-10">
                                <h4
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_title"
                                    class="font-heroineMed text-[24px] sm:text-[28px] lg:text-[32px] leading-[1.15] tracking-[-0.5px] mb-1.5 drop-shadow-sm"
                                ><?php echo esc_html( $card['title'] ); ?></h4>
                                <p
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_subtitle"
                                    class="font-infini text-[13px] sm:text-[14px] text-white/80 mb-3 max-w-[380px]"
                                ><?php echo esc_html( $card['subtitle'] ); ?></p>
                                <span
                                    data-ftn-setting="bento_<?php echo esc_attr( $ckey ); ?>_cta"
                                    class="font-infini text-[11px] sm:text-[12px] uppercase tracking-[2px] font-semibold link-underlined text-[#FFF2DC]"
                                ><?php echo esc_html( $card['ctaText'] ); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 3: ENGINEERING MANIFESTO                                        -->
    <!-- ======================================================================= -->
    <section
        id="manifesto"
        data-ftn-img-key="manifesto_bg_image"
        class="ftn-editable-image-container relative w-full bg-[#FEF8F4] overflow-hidden"
    >
        <div class="relative w-full min-h-[420px] sm:min-h-[540px] lg:min-h-[680px] xl:min-h-[760px]">
            <img
                src="<?php echo esc_url( $manifesto['backgroundImage'] ); ?>"
                alt="FIX THE NOISE Engineering Manifesto"
                data-ftn-src="manifesto_bg_image"
                loading="lazy"
                class="w-full h-[420px] sm:h-[560px] lg:h-full lg:absolute lg:inset-0 object-cover object-center"
            />

            <!-- Floating Bottom-Right Warm Parchment Card (#FFF2DC) -->
            <div class="max-w-[1600px] mx-auto px-5 md:px-10 lg:min-h-[680px] xl:min-h-[760px] flex items-end justify-end pb-8 lg:pb-14 pt-0 lg:pt-14">
                <div class="relative z-10 w-full lg:max-w-[540px] bg-[#FFF2DC] text-[#000000] p-7 sm:p-10 md:p-12 lg:p-[52px] -mt-16 sm:-mt-20 lg:mt-0 shadow-[0_12px_35px_rgba(0,0,0,0.08)]">
                    <h2
                        data-ftn-setting="manifesto_heading"
                        class="font-infiniBold text-[24px] sm:text-[28px] lg:text-[34px] leading-[1.18] lg:leading-[40px] font-bold uppercase text-[#000000] mb-5"
                    ><?php echo esc_html( $manifesto['heading'] ); ?></h2>

                    <div class="space-y-4 font-infini text-[14px] md:text-[15px] leading-[1.733] text-[#121212]/90 mb-8">
                        <p data-ftn-setting="manifesto_p1"><?php echo esc_html( $manifesto['paragraphs'][0] ); ?></p>
                        <p data-ftn-setting="manifesto_p2"><?php echo esc_html( $manifesto['paragraphs'][1] ); ?></p>
                    </div>

                    <a
                        href="#our-craft"
                        class="inline-flex items-center justify-center bg-[#282828] text-white font-infini text-[12px] md:text-[13px] font-semibold uppercase tracking-[2px] h-[48px] md:h-[52px] px-9 hover:bg-[#121212] transition-colors rounded-none cursor-pointer"
                    >
                        <span data-ftn-setting="manifesto_cta"><?php echo esc_html( $manifesto['ctaText'] ); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 4: DISCOVER COLLECTION (3-Tab Interactive 4-Column Product Grid) -->
    <!-- ======================================================================= -->
    <section
        id="discover"
        class="bg-[#FEF8F4] py-16 md:py-24 px-5 md:px-10"
    >
        <div class="max-w-[1600px] mx-auto">
            <header class="text-center mb-10 md:mb-12">
                <h2
                    data-ftn-setting="discover_eyebrow"
                    class="font-infini text-[11px] md:text-[12px] uppercase tracking-[2px] text-[#D3322A] font-semibold mb-2"
                ><?php echo esc_html( ftn_mod( 'discover_eyebrow' ) ); ?></h2>
                <h3
                    data-ftn-setting="discover_heading"
                    class="font-heroine text-[28px] sm:text-[36px] lg:text-[44px] leading-[1.08] tracking-[-1px] text-[#282828]"
                ><?php echo esc_html( ftn_mod( 'discover_heading' ) ); ?></h3>

                <!-- 3-Tab Filter Bar with Animated Crimson Active Indicator -->
                <div
                    role="tablist"
                    aria-label="Discover audio cable categories"
                    class="mt-8 flex flex-wrap items-center justify-center gap-6 sm:gap-10 border-b border-[#DED9D5]/80 pb-0"
                >
                    <?php foreach ( $discover_tabs as $t_idx => $tab ) :
                        $is_active = ( 0 === $t_idx );
                        $tab_num   = $tab['num'];
                    ?>
                        <div
                            role="tab"
                            tabindex="0"
                            aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                            data-discover-tab="<?php echo esc_attr( $tab['id'] ); ?>"
                            class="ftn-discover-tab-btn pb-3.5 font-infini text-[11px] sm:text-[12px] uppercase tracking-[1.8px] transition-all relative cursor-pointer <?php echo $is_active ? 'text-[#282828] font-bold' : 'text-[#282828]/60 hover:text-[#282828]'; ?>"
                        >
                            <span data-ftn-setting="discover_tab_<?php echo esc_attr( $tab_num ); ?>_label"><?php echo esc_html( $tab['label'] ); ?></span>
                            <span
                                class="ftn-discover-tab-bar absolute bottom-0 left-0 right-0 h-[2px] bg-[#D3322A] transition-transform duration-300 <?php echo $is_active ? 'scale-x-100' : 'scale-x-0'; ?>"
                            ></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </header>

            <!-- 4-Column Product Grid Panels -->
            <?php foreach ( $discover_tabs as $t_idx => $tab ) :
                $is_active = ( 0 === $t_idx );
            ?>
                <div
                    class="ftn-discover-panel grid grid-cols-2 lg:grid-cols-4 gap-x-4 sm:gap-x-6 gap-y-10 sm:gap-y-12 <?php echo $is_active ? '' : 'hidden'; ?>"
                    data-discover-panel="<?php echo esc_attr( $tab['id'] ); ?>"
                >
                    <?php foreach ( $tab['products'] as $product ) :
                        $pkey = $product['key'];
                    ?>
                        <article class="group flex flex-col">
                            <!-- 1:1 Square Product Media Box -->
                            <div
                                data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                data-ftn-img-key="prod_<?php echo esc_attr( $pkey ); ?>_primary_image"
                                class="ftn-product-media-box ftn-editable-image-container relative w-full aspect-square overflow-hidden bg-[#F5F2EE] mb-4 cursor-pointer"
                            >
                                <img
                                    src="<?php echo esc_url( $product['primaryImage'] ); ?>"
                                    alt="<?php echo esc_attr( $product['title'] ); ?>"
                                    data-ftn-src="prod_<?php echo esc_attr( $pkey ); ?>_primary_image"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-center transition-opacity duration-500 group-hover:opacity-0"
                                />
                                <img
                                    src="<?php echo esc_url( $product['hoverImage'] ); ?>"
                                    alt="<?php echo esc_attr( $product['title'] . ' detail view' ); ?>"
                                    data-ftn-src="prod_<?php echo esc_attr( $pkey ); ?>_hover_image"
                                    loading="lazy"
                                    class="absolute inset-0 w-full h-full object-cover object-center opacity-0 transition-opacity duration-500 group-hover:opacity-100 group-hover:scale-[1.03]"
                                />

                                <!-- Top-Left Technical Spec Badge -->
                                <div
                                    data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_spec_badge"
                                    class="absolute top-3 left-3 z-10 bg-[#121212]/90 text-white px-2.5 py-1 font-infiniBold text-[10px] uppercase tracking-[1.4px]"
                                ><?php echo esc_html( $product['specBadge'] ); ?></div>

                                <!-- Desktop Hover Quick-Add Bar -->
                                <div class="hidden lg:block absolute inset-x-3 bottom-3 z-20 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                    <button
                                        type="button"
                                        data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                        class="w-full h-[44px] bg-[#FEF8F4]/95 hover:bg-[#121212] text-[#282828] hover:text-white border border-[#282828] font-infini text-[12px] font-semibold uppercase tracking-[1.8px] transition-colors"
                                    >
                                        <span data-ftn-setting="discover_card_cta"><?php echo esc_html( ftn_mod( 'discover_card_cta' ) ); ?></span>
                                    </button>
                                </div>

                                <!-- Mobile/Tablet Touch Quick-Add Button -->
                                <button
                                    type="button"
                                    data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                    aria-label="Add <?php echo esc_attr( $product['title'] ); ?> to B2B quote"
                                    class="lg:hidden absolute bottom-2.5 right-2.5 z-20 w-9 h-9 bg-[#FEF8F4]/95 border border-[#DED9D5] flex items-center justify-center text-[#282828] shadow-sm active:bg-[#121212] active:text-white"
                                >
                                    <span class="text-[18px] leading-none font-infini">+</span>
                                </button>
                            </div>

                            <!-- Left-Aligned Technical Metadata Block -->
                            <div class="flex flex-col text-left">
                                <span
                                    data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_shielding_tag"
                                    class="font-infiniBold text-[10px] uppercase tracking-[1.5px] text-[#D3322A] mb-1"
                                ><?php echo esc_html( $product['shieldingTag'] ); ?></span>
                                <h4 class="font-heroineMed text-[16px] sm:text-[17px] leading-[1.35] text-[#282828] mb-1 group-hover:text-[#D3322A] transition-colors">
                                    <button
                                        type="button"
                                        data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                        class="text-left"
                                    >
                                        <span data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_title"><?php echo esc_html( $product['title'] ); ?></span>
                                    </button>
                                </h4>
                                <p
                                    data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_net_weight"
                                    class="font-infini text-[12px] text-[#282828]/70 mb-1.5"
                                ><?php echo esc_html( $product['netWeight'] ); ?></p>
                                <p class="font-infini text-[12px] sm:text-[13px] text-[#282828]">
                                    <span data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_price_formatted" class="font-bold"><?php echo esc_html( $product['priceFormatted'] ); ?></span>
                                    <span data-ftn-setting="discover_oem_suffix" class="text-[11px] text-[#282828]/60 font-normal ml-1"><?php echo esc_html( ftn_mod( 'discover_oem_suffix' ) ); ?></span>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 5: OUR MANUFACTURING CRAFT (Interactive 4-Step Timeline)        -->
    <!-- ======================================================================= -->
    <section
        id="our-craft"
        class="bg-[#121212] text-[#F5F5F5] py-16 md:py-24 px-5 md:px-10 relative overflow-hidden"
    >
        <div class="max-w-[1600px] mx-auto relative">
            <header class="mb-10 md:mb-14">
                <h2
                    data-ftn-setting="craft_eyebrow"
                    class="font-infini text-[11px] md:text-[12px] uppercase tracking-[2px] text-[#D3322A] font-semibold mb-2"
                ><?php echo esc_html( ftn_mod( 'craft_eyebrow' ) ); ?></h2>
                <h3
                    data-ftn-setting="craft_heading"
                    class="font-heroine text-[28px] sm:text-[36px] lg:text-[44px] leading-[1.08] tracking-[-1px] text-[#F5F5F5]"
                ><?php echo esc_html( ftn_mod( 'craft_heading' ) ); ?></h3>
            </header>

            <div class="relative flex flex-col lg:flex-row items-center justify-center">
                <!-- Split Card Container (Max 920px) -->
                <div class="w-full max-w-[920px] mx-auto grid grid-cols-1 md:grid-cols-2 bg-[#EDE2D5] shadow-2xl">
                    <div
                        id="ftn-craft-image-box"
                        data-ftn-img-key="craft_s1_image"
                        class="ftn-editable-image-container relative w-full aspect-square bg-[#1E1E1E] overflow-hidden"
                    >
                        <img
                            id="ftn-craft-image"
                            src="<?php echo esc_url( $craft_steps[0]['imageUrl'] ); ?>"
                            alt="<?php echo esc_attr( $craft_steps[0]['heading'] ); ?>"
                            data-ftn-src="craft_s1_image"
                            class="w-full h-full object-cover transition-transform duration-700 hover:scale-105"
                        />
                        <div
                            id="ftn-craft-badge"
                            data-ftn-setting="craft_s1_tab_label"
                            class="absolute top-4 left-4 bg-[#121212]/85 text-white px-3 py-1 font-infiniBold text-[11px] uppercase tracking-[1.8px]"
                        ><?php echo esc_html( $craft_steps[0]['tabLabel'] ); ?></div>
                    </div>

                    <div
                        class="relative w-full md:aspect-square p-8 sm:p-10 lg:p-14 flex flex-col justify-end text-[#282828] bg-[#EDE2D5] bg-cover bg-center"
                        data-ftn-bg="craft_parchment_bg"
                        style="background-image: url('<?php echo esc_url( $brand_assets['parchmentBoxTexture'] ); ?>');"
                    >
                        <div class="mt-auto">
                            <span class="inline-block w-8 h-[2px] bg-[#D3322A] mb-4"></span>
                            <h4
                                id="ftn-craft-heading"
                                data-ftn-setting="craft_s1_heading"
                                class="font-infiniBold text-[18px] sm:text-[20px] lg:text-[22px] leading-[1.3] uppercase text-[#282828] mb-3.5"
                            ><?php echo esc_html( $craft_steps[0]['heading'] ); ?></h4>
                            <p
                                id="ftn-craft-description"
                                data-ftn-setting="craft_s1_description"
                                class="font-infini text-[14px] sm:text-[15px] leading-[1.733] text-[#282828]/90"
                            ><?php echo esc_html( $craft_steps[0]['description'] ); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Right-Edge Vertically Stacked Square Prev / Next Buttons -->
                <div class="flex lg:flex-col items-center gap-2 mt-6 lg:mt-0 lg:absolute lg:right-0 lg:top-1/2 lg:-translate-y-1/2">
                    <button
                        type="button"
                        id="ftn-craft-prev"
                        aria-label="Previous manufacturing step"
                        class="w-[48px] h-[48px] md:w-[52px] md:h-[52px] bg-[#FEF8F4] text-[#282828] flex items-center justify-center hover:bg-[#D3322A] hover:text-white transition-colors"
                    >
                        <svg width="16" height="12" viewBox="0 0 16 12" fill="none">
                            <path d="M6 1L1 6L6 11M1 6H15" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        id="ftn-craft-next"
                        aria-label="Next manufacturing step"
                        class="w-[48px] h-[48px] md:w-[52px] md:h-[52px] bg-[#FEF8F4] text-[#282828] flex items-center justify-center hover:bg-[#D3322A] hover:text-white transition-colors"
                    >
                        <svg width="16" height="12" viewBox="0 0 16 12" fill="none">
                            <path d="M10 1L15 6L10 11M15 6H1" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Bottom 4-Column Timeline Progress Stepper -->
            <div class="mt-14 md:mt-20 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php foreach ( $craft_steps as $index => $step ) :
                    $is_active = ( 0 === $index );
                    $c_num     = $step['num'];
                ?>
                    <div
                        role="button"
                        tabindex="0"
                        data-craft-step="<?php echo esc_attr( $index ); ?>"
                        class="ftn-craft-step-btn text-left group pt-4 relative focus:outline-none cursor-pointer"
                    >
                        <span class="absolute top-0 left-0 right-0 h-[1.5px] bg-[#363636]">
                            <span
                                class="ftn-craft-step-bar block h-full bg-[#D3322A] transition-all duration-300 <?php echo $is_active ? 'w-full' : 'w-0 group-hover:w-1/2'; ?>"
                            ></span>
                        </span>

                        <span
                            data-ftn-setting="craft_s<?php echo esc_attr( $c_num ); ?>_tab_label"
                            class="ftn-craft-step-label block text-center font-infini text-[11px] sm:text-[12px] uppercase tracking-[2px] transition-colors <?php echo $is_active ? 'text-white font-semibold' : 'text-white/50 group-hover:text-white/80'; ?>"
                        ><?php echo esc_html( $step['tabLabel'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 6: ACOUSTIC BENCHMARKS & APPLICATION STANDARDS                  -->
    <!-- ======================================================================= -->
    <section class="bg-[#FEF8F4] py-16 md:py-24 px-5 md:px-10">
        <div class="max-w-[1440px] mx-auto">
            <h2
                data-ftn-setting="benchmarks_heading"
                class="ftn-benchmarks-heading text-center font-infiniBold text-[12px] md:text-[13px] uppercase tracking-[2px] text-[#D3322A] mb-10 md:mb-14"
            ><?php echo esc_html( ftn_mod( 'benchmarks_heading' ) ); ?></h2>

            <!-- 4 Clickable Engineering Benchmark Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-14 md:mb-20">
                <?php foreach ( $endorsements as $idx => $item ) :
                    $is_selected = ( 0 === $idx );
                    $b_num       = $item['num'];
                ?>
                    <div
                        role="button"
                        tabindex="0"
                        data-quote-index="<?php echo esc_attr( $idx ); ?>"
                        class="ftn-quote-card p-5 sm:p-6 text-left border transition-all duration-300 cursor-pointer <?php echo $is_selected ? 'bg-[#121212] text-white border-[#121212] shadow-lg' : 'bg-[#FAF4F0] text-[#282828] border-[#DED9D5] hover:border-[#282828]'; ?>"
                    >
                        <span
                            data-ftn-setting="bench_<?php echo esc_attr( $b_num ); ?>_badge"
                            class="ftn-quote-card-badge block font-heroine text-[24px] sm:text-[30px] leading-none mb-1.5 <?php echo $is_selected ? 'text-[#D3322A]' : 'text-[#282828]'; ?>"
                        ><?php echo esc_html( $item['metricBadge'] ); ?></span>
                        <span
                            data-ftn-setting="bench_<?php echo esc_attr( $b_num ); ?>_caption"
                            class="ftn-quote-card-caption block font-infiniBold text-[11px] uppercase tracking-[1.6px] <?php echo $is_selected ? 'text-white/90' : 'text-[#282828]/70'; ?>"
                        ><?php echo esc_html( $item['metricCaption'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Editorial Pull-Quote Container with Oversized Signal Crimson Quotation Mark -->
            <div class="max-w-[1140px] mx-auto relative">
                <div class="flex flex-col md:flex-row items-start gap-4 md:gap-8 min-h-[180px] sm:min-h-[200px]">
                    <svg
                        viewBox="0 0 68 54"
                        fill="none"
                        class="w-10 sm:w-14 md:w-16 h-auto shrink-0 select-none text-[#D3322A]"
                    >
                        <path
                            d="M26.4 0C11.2 6.8 0 20.4 0 36.8C0 47.2 6.8 54 16 54C24.4 54 30.4 48 30.4 39.6C30.4 31.2 24 25.6 16.4 25.6C15.2 25.6 13.6 26 12.8 26.4C14.8 17.6 22 10 30.4 6L26.4 0ZM63.6 0C48.4 6.8 37.2 20.4 37.2 36.8C37.2 47.2 44 54 53.2 54C61.6 54 67.6 48 67.6 39.6C67.6 31.2 61.2 25.6 53.6 25.6C52.4 25.6 50.8 26 50 26.4C52 17.6 59.2 10 67.6 6L63.6 0Z"
                            fill="currentColor"
                        />
                    </svg>

                    <blockquote class="flex-1">
                        <p
                            id="ftn-quote-text"
                            data-ftn-setting="bench_1_quote"
                            class="font-heroineMed text-[22px] sm:text-[30px] md:text-[36px] lg:text-[40px] leading-[1.24] tracking-[-0.5px] text-[#282828] transition-all duration-300 mb-4"
                        ><?php echo esc_html( $endorsements[0]['quote'] ); ?></p>
                        <footer class="font-infiniBold text-[12px] uppercase tracking-[2px] text-[#D3322A]">
                            — <span id="ftn-quote-attribution" data-ftn-setting="bench_1_attribution"><?php echo esc_html( $endorsements[0]['attribution'] ); ?></span>
                        </footer>
                    </blockquote>
                </div>

                <!-- Bottom Centered Square Pagination Arrows -->
                <div class="mt-10 md:mt-12 flex items-center justify-center gap-3">
                    <button
                        type="button"
                        id="ftn-quote-prev"
                        aria-label="Previous benchmark quote"
                        class="w-[44px] h-[44px] border border-[#DED9D5] bg-[#FEF8F4] text-[#282828] flex items-center justify-center hover:border-[#282828] transition-colors"
                    >
                        <svg width="16" height="12" viewBox="0 0 16 12" fill="none">
                            <path d="M6 1L1 6L6 11M1 6H15" stroke="currentColor" stroke-width="1.4" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        id="ftn-quote-next"
                        aria-label="Next benchmark quote"
                        class="w-[44px] h-[44px] border border-[#DED9D5] bg-[#FEF8F4] text-[#282828] flex items-center justify-center hover:border-[#282828] transition-colors"
                    >
                        <svg width="16" height="12" viewBox="0 0 16 12" fill="none">
                            <path d="M10 1L15 6L10 11M15 6H1" stroke="currentColor" stroke-width="1.4" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================================= -->
    <!-- SECTION 7: FTN CABLE FOUNDRY & ACOUSTIC QC LAB                          -->
    <!-- ======================================================================= -->
    <section
        id="karkhana"
        data-ftn-img-key="karkhana_slide_1_image"
        class="ftn-editable-image-container relative w-full bg-[#FEF8F4] overflow-hidden"
    >
        <div class="relative w-full min-h-[440px] sm:min-h-[560px] lg:min-h-[680px] xl:min-h-[750px]">
            <div class="relative w-full h-[420px] sm:h-[540px] lg:h-full lg:absolute lg:inset-0 bg-[#121212]">
                <?php foreach ( $facility_slides as $idx => $slide ) :
                    $is_active = ( 0 === $idx );
                    $f_num     = $idx + 1;
                ?>
                    <img
                        src="<?php echo esc_url( $slide['image'] ); ?>"
                        alt="<?php echo esc_attr( $slide['alt'] ); ?>"
                        data-ftn-src="karkhana_slide_<?php echo esc_attr( $f_num ); ?>_image"
                        loading="lazy"
                        class="ftn-facility-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 <?php echo $is_active ? 'opacity-100 z-10' : 'opacity-0 z-0'; ?>"
                    />
                <?php endforeach; ?>
                <div class="absolute inset-0 bg-black/30 z-10 pointer-events-none"></div>
            </div>

            <!-- Floating Bottom-Left Sand/Parchment Card (#EDE2D5) -->
            <div class="max-w-[1600px] mx-auto px-5 md:px-10 lg:min-h-[680px] xl:min-h-[750px] flex items-end justify-start pb-8 lg:pb-14 pt-0 lg:pt-14">
                <div class="relative z-20 w-full lg:max-w-[590px] bg-[#EDE2D5] text-[#282828] p-7 sm:p-10 md:p-12 -mt-16 sm:-mt-20 lg:mt-0 shadow-[0_12px_35px_rgba(0,0,0,0.18)]">
                    <span
                        data-ftn-setting="karkhana_eyebrow"
                        class="inline-block font-infiniBold text-[11px] uppercase tracking-[2px] text-[#D3322A] mb-2"
                    ><?php echo esc_html( ftn_mod( 'karkhana_eyebrow' ) ); ?></span>
                    <h2 class="font-infiniBold text-[24px] sm:text-[28px] lg:text-[34px] leading-[1.18] lg:leading-[40px] font-bold uppercase text-[#282828] mb-4">
                        <span data-ftn-setting="karkhana_heading_1"><?php echo esc_html( ftn_mod( 'karkhana_heading_1' ) ); ?></span>
                        <br />
                        <span data-ftn-setting="karkhana_heading_2"><?php echo esc_html( ftn_mod( 'karkhana_heading_2' ) ); ?></span>
                    </h2>

                    <p
                        data-ftn-setting="karkhana_description"
                        class="font-infini text-[14px] md:text-[15px] leading-[1.733] text-[#282828]/90 mb-6"
                    ><?php echo esc_html( ftn_mod( 'karkhana_description' ) ); ?></p>

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <p
                            data-ftn-setting="karkhana_tagline"
                            class="font-infiniBold text-[13px] md:text-[14px] font-bold uppercase tracking-[1px] text-[#282828]"
                        ><?php echo esc_html( ftn_mod( 'karkhana_tagline' ) ); ?></p>

                        <a
                            href="#footer"
                            data-action="open-cart"
                            class="inline-flex items-center justify-center bg-[#121212] hover:bg-[#D3322A] text-white font-infini text-[12px] font-semibold uppercase tracking-[2px] px-6 py-3.5 transition-colors cursor-pointer"
                        >
                            <span data-ftn-setting="karkhana_cta"><?php echo esc_html( ftn_mod( 'karkhana_cta' ) ); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
