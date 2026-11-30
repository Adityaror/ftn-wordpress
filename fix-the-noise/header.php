<?php
/**
 * Theme Header Template (Direct On-Page Visual Customizer Support)
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ftn_data        = ftn_get_homepage_data();
$brand_assets    = $ftn_data['brandAssets'];
$nav_items       = $ftn_data['navigationItems'];
$is_products_pg  = ftn_is_products_page();
$products_pg_url = ftn_products_page_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" type="image/png" href="<?php echo esc_url( $brand_assets['headerLogo'] ); ?>" />
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#FEF8F4] text-[#282828] antialiased selection:bg-[#D3322A] selection:text-white' ); ?>>
<?php wp_body_open(); ?>

<div class="min-h-screen flex flex-col bg-[#FEF8F4] text-[#282828]">
    <!-- Sticky Transparent-to-Solid Obsidian Header with Official FIX THE NOISE Logo & Multi-Level Flyout Dropdowns -->
    <header
        id="ftn-header"
        data-force-solid="<?php echo $is_products_pg ? 'true' : 'false'; ?>"
        class="fixed top-0 left-0 right-0 z-50 h-[78px] xl:h-[92.5px] transition-colors duration-200 <?php echo $is_products_pg ? 'bg-[#121212] text-white shadow-[0_6px_24px_rgba(0,0,0,0.35)] border-b border-[#262626]' : 'bg-gradient-to-b from-black/80 via-black/40 to-transparent text-white'; ?>"
    >
        <div class="max-w-[1600px] mx-auto h-full px-5 md:px-10 flex items-center justify-between">
            <!-- Mobile Left Hamburger + Official FIX THE NOISE Logo -->
            <div class="flex items-center gap-3.5">
                <button
                    type="button"
                    id="ftn-mobile-menu-open"
                    aria-label="Open navigation menu"
                    class="xl:hidden p-1.5 -ml-1.5 text-white hover:opacity-80 transition-opacity"
                >
                    <svg width="22" height="16" viewBox="0 0 22 16" fill="none">
                        <path d="M0 1H22M0 8H22M0 15H22" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                </button>

                <a
                    href="<?php echo esc_url( home_url( '/' ) ); ?>"
                    class="flex items-center gap-3 shrink-0 cursor-pointer"
                >
                    <img
                        src="<?php echo esc_url( $brand_assets['headerLogo'] ); ?>"
                        alt="<?php echo esc_attr( ftn_mod( 'brand_name' ) ); ?> Logo"
                        data-ftn-src="header_logo"
                        data-ftn-img-key="header_logo"
                        class="ftn-editable-image-container w-[54px] sm:w-[64px] xl:w-[70px] h-[54px] sm:h-[64px] xl:h-[70px] object-contain"
                    />
                    <div class="hidden sm:flex flex-col leading-none">
                        <span
                            data-ftn-setting="brand_name"
                            class="font-infiniBold text-[15px] tracking-[2.2px] text-white"
                        ><?php echo esc_html( ftn_mod( 'brand_name' ) ); ?></span>
                        <span
                            data-ftn-setting="brand_tagline"
                            class="font-infini text-[10px] uppercase tracking-[2px] text-[#D3322A] mt-1"
                        ><?php echo esc_html( ftn_mod( 'brand_tagline' ) ); ?></span>
                    </div>
                </a>
            </div>

            <!-- Center Desktop Navigation (8 Items with Multi-Level Flyout Dropdowns) -->
            <nav class="hidden xl:flex items-center justify-center gap-7 2xl:gap-8 h-full" id="ftn-desktop-nav">
                <?php foreach ( $nav_items as $item ) :
                    $has_dropdown = ! empty( $item['children'] );
                ?>
                    <div
                        class="relative h-full flex items-center ftn-nav-item"
                        data-has-dropdown="<?php echo $has_dropdown ? 'true' : 'false'; ?>"
                    >
                        <a
                            href="<?php echo esc_url( $products_pg_url ); ?>"
                            class="font-heroine text-[15px] tracking-[0.2px] text-white py-1 link-animated cursor-pointer ftn-nav-trigger"
                        >
                            <span data-ftn-setting="<?php echo esc_attr( $item['setting_key'] ); ?>"><?php echo esc_html( $item['label'] ); ?></span>
                        </a>

                        <?php if ( $has_dropdown ) : ?>
                            <!-- Level 1 Dropdown Panel (#FEF8F4 Warm Cream Card) -->
                            <div class="ftn-dropdown-panel hidden absolute top-full left-0 w-[280px] bg-[#FEF8F4] text-[#282828] py-4 shadow-[0_14px_32px_rgba(0,0,0,0.18)] border border-[#DED9D5]/60 z-50">
                                <ul class="flex flex-col">
                                    <?php foreach ( $item['children'] as $sub ) :
                                        $has_nested = ! empty( $sub['children'] );
                                    ?>
                                        <li
                                            class="relative ftn-sub-item"
                                            data-has-nested="<?php echo $has_nested ? 'true' : 'false'; ?>"
                                        >
                                            <a
                                                href="<?php echo esc_url( $products_pg_url ); ?>"
                                                class="ftn-sub-trigger w-full text-left flex items-center justify-between px-6 py-2.5 text-[14px] font-infini leading-[1.45] transition-colors text-[#282828]/85 hover:text-[#121212] hover:bg-[#F5EFEA]/60"
                                            >
                                                <span class="flex items-center">
                                                    <span data-ftn-setting="<?php echo esc_attr( $sub['setting_key'] ); ?>"><?php echo esc_html( $sub['label'] ); ?></span>
                                                    <?php if ( isset( $sub['badge'] ) && '' !== $sub['badge'] ) : ?>
                                                        <span
                                                            data-ftn-setting="<?php echo esc_attr( $sub['badge_key'] ); ?>"
                                                            class="ml-2 bg-[#D3322A] text-white text-[10px] font-infini leading-none px-2 py-0.5 rounded-full"
                                                        ><?php echo esc_html( $sub['badge'] ); ?></span>
                                                    <?php endif; ?>
                                                </span>

                                                <?php if ( $has_nested ) : ?>
                                                    <svg width="7" height="11" viewBox="0 0 7 11" fill="none" class="ml-3 shrink-0 opacity-70">
                                                        <path d="M1 1L5.5 5.5L1 10" stroke="currentColor" stroke-width="1.3" />
                                                    </svg>
                                                <?php endif; ?>
                                            </a>

                                            <?php if ( $has_nested ) : ?>
                                                <!-- Level 2 Nested Flyout Panel -->
                                                <div class="ftn-nested-panel hidden absolute top-[-16px] left-full w-[265px] bg-[#FEF8F4] text-[#282828] py-4 shadow-[0_14px_32px_rgba(0,0,0,0.18)] border border-[#DED9D5]/60 z-50">
                                                    <ul class="flex flex-col">
                                                        <?php foreach ( $sub['children'] as $leaf ) : ?>
                                                            <li>
                                                                <a
                                                                    href="<?php echo esc_url( $products_pg_url ); ?>"
                                                                    class="w-full text-left block px-6 py-2.5 text-[14px] font-infini text-[#282828]/85 hover:text-[#D3322A] hover:bg-[#F5EFEA]/60 transition-colors"
                                                                >
                                                                    <span data-ftn-setting="<?php echo esc_attr( $leaf['setting_key'] ); ?>"><?php echo esc_html( $leaf['label'] ); ?></span>
                                                                </a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>

            <!-- Right Utility Icons (Catalog Search, B2B Dealer Portal, RFQ Enquiry List) -->
            <div class="flex items-center gap-5 sm:gap-6">
                <button
                    type="button"
                    data-action="open-search"
                    aria-label="Search Cable Catalog"
                    class="text-white hover:opacity-75 transition-opacity p-1"
                >
                    <svg width="19" height="19" viewBox="0 0 20 20" fill="none">
                        <circle cx="9" cy="9" r="7" stroke="currentColor" stroke-width="1.6" />
                        <path d="M14.2 14.2L18 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                    </svg>
                </button>

                <button
                    type="button"
                    data-action="open-account"
                    aria-label="B2B Dealer & OEM Portal"
                    class="relative text-white hover:opacity-75 transition-opacity p-1"
                >
                    <svg width="22" height="22" viewBox="0 0 29 29" fill="none">
                        <path
                            d="M4.833 25.375V22.958C4.833 21.677 5.343 20.447 6.249 19.541C7.155 18.634 8.385 18.125 9.667 18.125H14.5"
                            stroke="currentColor"
                            stroke-width="1.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M14.5 13.292C17.169 13.292 19.333 11.128 19.333 8.458C19.333 5.789 17.169 3.625 14.5 3.625C11.831 3.625 9.667 5.789 9.667 8.458C9.667 11.128 11.831 13.292 14.5 13.292Z"
                            stroke="currentColor"
                            stroke-width="1.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M21.5 15.5L17.8 20.8H21.3L20.4 25.5L24.5 19.9H21L21.5 15.5Z"
                            fill="#D3322A"
                            stroke="#D3322A"
                            stroke-width="0.6"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

                <button
                    type="button"
                    data-action="open-cart"
                    aria-label="B2B Quote List"
                    class="relative text-white hover:opacity-75 transition-opacity p-1 flex items-center"
                >
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M3.5 6.5H16.5L15.5 17.5H4.5L3.5 6.5Z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M6.8 6.5V4.8C6.8 3.2536 8.0536 2 9.6 2H10.4C11.9464 2 13.2 3.2536 13.2 4.8V6.5" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span
                        id="ftn-header-cart-count"
                        class="ml-1.5 w-[18px] h-[18px] rounded-full bg-[#D3322A] text-white font-infini text-[11px] font-bold flex items-center justify-center leading-none"
                    >1</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile & Tablet Navigation Drawer (< 1280px) -->
    <div id="ftn-mobile-menu-drawer" class="hidden fixed inset-0 z-[60] xl:hidden flex">
        <div
            id="ftn-mobile-menu-backdrop"
            class="fixed inset-0 bg-black/60 backdrop-blur-[1px] transition-opacity"
        ></div>

        <div class="relative w-[86vw] max-w-[380px] bg-[#FEF8F4] text-[#282828] h-full flex flex-col z-10 shadow-2xl">
            <div class="flex items-center justify-between px-6 py-4 bg-[#121212] text-white">
                <div class="flex items-center gap-3">
                    <img
                        src="<?php echo esc_url( $brand_assets['headerLogo'] ); ?>"
                        alt="<?php echo esc_attr( ftn_mod( 'brand_name' ) ); ?>"
                        data-ftn-src="header_logo"
                        data-ftn-img-key="header_logo"
                        class="ftn-editable-image-container w-[48px] h-[48px] object-contain"
                    />
                    <span
                        data-ftn-setting="brand_name"
                        class="font-infiniBold text-[13px] tracking-[2px] uppercase"
                    ><?php echo esc_html( ftn_mod( 'brand_name' ) ); ?></span>
                </div>
                <button
                    type="button"
                    id="ftn-mobile-menu-close"
                    aria-label="Close menu"
                    class="p-2 text-white/80 hover:text-white"
                >
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M1 1L15 15M15 1L1 15" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-[#DED9D5] px-6 py-2">
                <?php foreach ( $nav_items as $item ) :
                    $has_children = ! empty( $item['children'] );
                ?>
                    <div class="py-3.5 ftn-mobile-accordion-item">
                        <div class="flex items-center justify-between">
                            <a
                                href="<?php echo esc_url( $products_pg_url ); ?>"
                                class="ftn-mobile-acc-link font-heroine text-[18px] text-[#282828] text-left"
                            >
                                <span data-ftn-setting="<?php echo esc_attr( $item['setting_key'] ); ?>"><?php echo esc_html( $item['label'] ); ?></span>
                            </a>
                            <?php if ( $has_children ) : ?>
                                <button
                                    type="button"
                                    class="ftn-mobile-acc-trigger p-1.5 text-[#282828]"
                                    data-has-children="true"
                                    aria-label="Toggle <?php echo esc_attr( $item['label'] ); ?>"
                                >
                                    <span class="ftn-mobile-acc-icon text-[18px] leading-none font-infini">+</span>
                                </button>
                            <?php endif; ?>
                        </div>

                        <?php if ( $has_children ) : ?>
                            <ul class="ftn-mobile-acc-panel hidden mt-2.5 pl-3 space-y-2 border-l border-[#DED9D5]">
                                <?php foreach ( $item['children'] as $sub ) :
                                    $has_sub_children = ! empty( $sub['children'] );
                                ?>
                                    <li class="py-1 ftn-mobile-sub-accordion-item">
                                        <div class="flex items-center justify-between">
                                            <a
                                                href="<?php echo esc_url( $products_pg_url ); ?>"
                                                class="text-[14px] font-infini text-[#282828]/90 flex items-center text-left"
                                            >
                                                <span data-ftn-setting="<?php echo esc_attr( $sub['setting_key'] ); ?>"><?php echo esc_html( $sub['label'] ); ?></span>
                                                <?php if ( isset( $sub['badge'] ) && '' !== $sub['badge'] ) : ?>
                                                    <span
                                                        data-ftn-setting="<?php echo esc_attr( $sub['badge_key'] ); ?>"
                                                        class="ml-2 bg-[#D3322A] text-white text-[10px] px-2 py-0.5 rounded-full"
                                                    ><?php echo esc_html( $sub['badge'] ); ?></span>
                                                <?php endif; ?>
                                            </a>

                                            <?php if ( $has_sub_children ) : ?>
                                                <button
                                                    type="button"
                                                    class="ftn-mobile-sub-trigger px-2 py-0.5 text-[14px] text-[#282828]/70"
                                                    data-has-sub-children="true"
                                                >
                                                    <span class="ftn-mobile-sub-icon">+</span>
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ( $has_sub_children ) : ?>
                                            <ul class="ftn-mobile-sub-panel hidden mt-2 pl-3 space-y-1.5 border-l border-[#DED9D5]/70">
                                                <?php foreach ( $sub['children'] as $leaf ) : ?>
                                                    <li>
                                                        <a
                                                            href="<?php echo esc_url( $products_pg_url ); ?>"
                                                            class="ftn-mobile-leaf-close block py-1 text-[13px] font-infini text-[#282828]/75 hover:text-[#121212] text-left"
                                                        >
                                                            <span data-ftn-setting="<?php echo esc_attr( $leaf['setting_key'] ); ?>"><?php echo esc_html( $leaf['label'] ); ?></span>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="p-6 border-t border-[#DED9D5] bg-[#FAF4F0] flex items-center justify-between text-[13px] font-infini uppercase tracking-[1.5px]">
                <button
                    type="button"
                    data-action="mobile-open-account"
                    class="flex items-center gap-2 text-[#282828] font-semibold"
                >
                    <span data-ftn-setting="mobile_dealer_login_text"><?php echo esc_html( ftn_mod( 'mobile_dealer_login_text' ) ); ?></span>
                </button>
                <button
                    type="button"
                    data-action="mobile-open-cart"
                    class="text-[#D3322A] font-semibold underline"
                >
                    <span data-ftn-setting="mobile_request_quote_text"><?php echo esc_html( ftn_mod( 'mobile_request_quote_text' ) ); ?></span>
                </button>
            </div>
        </div>
    </div>
