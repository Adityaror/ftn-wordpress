<?php
/**
 * Template Name: FTN Products Collection Page
 * Template Post Type: page
 *
 * Dedicated Products Collection Page Template
 * Exact Manam /collections/diwali-2026 UI for FIX THE NOISE Audio Cable Products
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ftn_data            = ftn_get_homepage_data();
$collection_products = $ftn_data['collectionProducts'];

get_header();
?>

<main class="flex-1 bg-[#FEF8F4] pt-[78px] xl:pt-[92.5px]">
    <!-- 1. Exact Manam Collection Banner (1800x446 aspect ratio + Floating Breadcrumb) -->
    <section
        aria-label="Flagship Audio Cable Collection Banner"
        data-ftn-img-key="col_banner_image"
        class="ftn-editable-image-container relative w-full overflow-hidden bg-[#121212]"
    >
        <div class="relative w-full pb-[38%] sm:pb-[28%] lg:pb-[24.78%]">
            <img
                src="<?php echo esc_url( ftn_mod( 'col_banner_image' ) ); ?>"
                alt="<?php echo esc_attr( ftn_mod( 'col_breadcrumb_current' ) ); ?>"
                data-ftn-src="col_banner_image"
                class="absolute inset-0 w-full h-full object-cover object-center"
            />
        </div>

        <div class="max-w-[1560px] mx-auto px-5 md:px-10">
            <nav
                aria-label="Breadcrumb"
                class="absolute top-4 sm:top-6 z-10 text-[11px] sm:text-[12px] font-infini tracking-[1.2px] text-white/90"
            >
                <ol class="flex items-center gap-2 bg-black/35 backdrop-blur-[2px] px-3 py-1">
                    <li>
                        <a
                            href="<?php echo esc_url( home_url( '/' ) ); ?>"
                            class="hover:text-white transition-colors underline-offset-4 hover:underline"
                        >
                            <span data-ftn-setting="col_breadcrumb_home"><?php echo esc_html( ftn_mod( 'col_breadcrumb_home' ) ); ?></span>
                        </a>
                    </li>
                    <li class="text-white/60">/</li>
                    <li>
                        <span aria-current="page" data-ftn-setting="col_breadcrumb_current" class="text-white font-semibold">
                            <?php echo esc_html( ftn_mod( 'col_breadcrumb_current' ) ); ?>
                        </span>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- 2. Main Collection Facet Container (.product-facet) -->
    <section class="max-w-[1560px] mx-auto px-5 md:px-10 pt-7 md:pt-10 pb-16 md:pb-24">
        <!-- Exact Manam Product-Facet Meta Bar (Product Count + Top-Bar Price Range Slider + Sort By Popover) -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 mb-7 border-b border-[#DED9D5]/60">
            <!-- Left: Product Count -->
            <span
                role="status"
                class="font-meridian font-bold text-[13px] sm:text-[14px] uppercase tracking-[1.4px] text-[#282828]"
            >
                <span id="ftn-collection-product-count-num"><?php echo count( $collection_products ); ?></span>
                <span id="ftn-collection-product-count-label" data-ftn-setting="col_count_suffix"><?php echo esc_html( ftn_mod( 'col_count_suffix' ) ); ?></span>
            </span>

            <!-- Right: Apply Button + Top-Bar Price Range Slider + Sort By Popover -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-5 sm:gap-7 lg:min-w-[58%] justify-end">
                <!-- Top-Bar Price Range with APPLY Button (.top-bar-price-range) -->
                <div class="flex items-center gap-3.5 flex-1 max-w-[520px]">
                    <button
                        type="button"
                        id="ftn-price-apply-btn"
                        class="h-[34px] px-4 bg-[#282828] text-white border border-[#282828] hover:bg-[#D3322A] hover:border-[#D3322A] font-meridian font-bold text-[12px] uppercase tracking-[1.4px] transition-colors shrink-0 rounded-none cursor-pointer"
                    >
                        <span id="ftn-price-apply-label" data-ftn-setting="col_price_apply_btn"><?php echo esc_html( ftn_mod( 'col_price_apply_btn' ) ); ?></span>
                    </button>

                    <button
                        type="button"
                        id="ftn-price-reset-btn"
                        class="hidden font-meridian text-[11px] uppercase tracking-[1px] text-[#D3322A] underline underline-offset-4 hover:text-[#282828] shrink-0"
                    >
                        <span data-ftn-setting="col_price_reset_btn"><?php echo esc_html( ftn_mod( 'col_price_reset_btn' ) ); ?></span>
                    </button>

                    <span
                        data-ftn-setting="col_price_label"
                        class="font-meridian font-bold text-[13px] uppercase tracking-[1.2px] text-[#282828]/70 shrink-0"
                    ><?php echo esc_html( ftn_mod( 'col_price_label' ) ); ?></span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-baseline justify-between mb-1 font-meridian">
                            <span
                                data-ftn-setting="col_range_label"
                                class="text-[11px] uppercase tracking-[1.2px] text-[#282828]/50"
                            ><?php echo esc_html( ftn_mod( 'col_range_label' ) ); ?></span>
                            <span
                                id="ftn-price-range-display"
                                data-ftn-setting="col_range_value_text"
                                class="text-[13px] font-bold text-[#282828]"
                            ><?php echo esc_html( ftn_mod( 'col_range_value_text' ) ); ?></span>
                        </div>
                        <input
                            type="range"
                            id="ftn-price-range-slider"
                            min="1850"
                            max="18900"
                            step="50"
                            value="18900"
                            aria-label="Filter by maximum price"
                            class="w-full h-[3px] bg-[#DED9D5] accent-[#282828] cursor-pointer"
                        />
                    </div>
                </div>

                <!-- Sort By Popover (.product-facet__meta-bar-item--sort) -->
                <div class="relative flex items-center">
                    <span
                        data-ftn-setting="col_sort_label"
                        class="font-meridian font-bold text-[13px] uppercase tracking-[1.2px] text-[#282828]/65 pr-2"
                    ><?php echo esc_html( ftn_mod( 'col_sort_label' ) ); ?></span>
                    <button
                        type="button"
                        id="ftn-sort-popover-trigger"
                        aria-expanded="false"
                        class="inline-flex items-center font-meridian font-bold text-[13px] uppercase tracking-[1.2px] text-[#282828] py-1"
                    >
                        <span id="ftn-sort-selected-label" data-ftn-setting="col_sort_opt_1"><?php echo esc_html( ftn_mod( 'col_sort_opt_1' ) ); ?></span>
                        <svg
                            id="ftn-sort-chevron"
                            focusable="false"
                            width="12"
                            height="8"
                            viewBox="0 0 12 8"
                            class="ml-2.5 transition-transform duration-200"
                        >
                            <path fill="none" d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.2" />
                        </svg>
                    </button>

                    <div
                        id="ftn-sort-popover-menu"
                        class="hidden absolute right-0 top-full mt-2 w-[230px] bg-[#FEF8F4] border border-[#DED9D5] shadow-[0_14px_32px_rgba(0,0,0,0.14)] z-40 py-2"
                    >
                        <div class="flex items-center justify-between px-4 py-2 border-b border-[#DED9D5]/60">
                            <span
                                data-ftn-setting="col_sort_label"
                                class="font-meridian font-bold text-[11px] uppercase tracking-[1.6px] text-[#282828]/70"
                            ><?php echo esc_html( ftn_mod( 'col_sort_label' ) ); ?></span>
                            <button
                                type="button"
                                id="ftn-sort-popover-close"
                                aria-label="Close sort menu"
                                class="p-1 text-[#282828]/70 hover:text-[#282828]"
                            >
                                <svg width="12" height="12" viewBox="0 0 14 14">
                                    <path d="M13 13L1 1M13 1L1 13" stroke="currentColor" stroke-width="1.2" fill="none" />
                                </svg>
                            </button>
                        </div>
                        <div class="py-1">
                            <button
                                type="button"
                                data-sort-value="best-selling"
                                data-sort-label="<?php echo esc_attr( ftn_mod( 'col_sort_opt_1' ) ); ?>"
                                class="ftn-sort-option w-full text-left px-4 py-2.5 font-infini text-[13px] transition-colors flex items-center justify-between bg-[#F5EFEA] text-[#121212] font-semibold"
                            >
                                <span data-ftn-setting="col_sort_opt_1"><?php echo esc_html( ftn_mod( 'col_sort_opt_1' ) ); ?></span>
                                <span class="ftn-sort-check text-[#D3322A]">✓</span>
                            </button>
                            <button
                                type="button"
                                data-sort-value="price-ascending"
                                data-sort-label="<?php echo esc_attr( ftn_mod( 'col_sort_opt_2' ) ); ?>"
                                class="ftn-sort-option w-full text-left px-4 py-2.5 font-infini text-[13px] transition-colors flex items-center justify-between text-[#282828]/85 hover:bg-[#F5EFEA]/60"
                            >
                                <span data-ftn-setting="col_sort_opt_2"><?php echo esc_html( ftn_mod( 'col_sort_opt_2' ) ); ?></span>
                                <span class="ftn-sort-check text-[#D3322A] hidden">✓</span>
                            </button>
                            <button
                                type="button"
                                data-sort-value="price-descending"
                                data-sort-label="<?php echo esc_attr( ftn_mod( 'col_sort_opt_3' ) ); ?>"
                                class="ftn-sort-option w-full text-left px-4 py-2.5 font-infini text-[13px] transition-colors flex items-center justify-between text-[#282828]/85 hover:bg-[#F5EFEA]/60"
                            >
                                <span data-ftn-setting="col_sort_opt_3"><?php echo esc_html( ftn_mod( 'col_sort_opt_3' ) ); ?></span>
                                <span class="ftn-sort-check text-[#D3322A] hidden">✓</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Exact Manam 3-Column Portrait Product List (1 col mobile, 2 col tablet, 3 col desktop, 4:5 aspect ratio) -->
        <div
            id="ftn-collection-grid"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-3 md:gap-x-5 gap-y-10 md:gap-y-12"
        >
            <?php foreach ( $collection_products as $product ) :
                $pkey = $product['key'];
            ?>
                <article
                    data-product-tab="all"
                    data-product-price="<?php echo esc_attr( $product['priceNumber'] ); ?>"
                    data-product-order="<?php echo esc_attr( $pkey ); ?>"
                    class="ftn-collection-card product-item group relative flex flex-col bg-[#FEF8F4]"
                >
                    <!-- 4:5 Portrait Image Wrapper (aspect-[4/5], 100% Unique Studio Image per Product) -->
                    <div
                        data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                        data-ftn-img-key="prod_<?php echo esc_attr( $pkey ); ?>_primary_image"
                        class="ftn-product-media-box ftn-editable-image-container product-item__image-wrapper relative block w-full aspect-[4/5] overflow-hidden bg-[#F5F2EE] mb-4 md:mb-6 cursor-pointer"
                    >
                        <img
                            src="<?php echo esc_url( $product['primaryImage'] ); ?>"
                            alt="<?php echo esc_attr( $product['title'] ); ?>"
                            data-ftn-src="prod_<?php echo esc_attr( $pkey ); ?>_primary_image"
                            loading="lazy"
                            class="product-item__primary-image w-full h-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.03]"
                        />

                        <!-- Desktop Hover Quick-Form (+ Add to cart button--outline inside 10px bottom padding) -->
                        <div class="product-item__quick-form hidden lg:block absolute bottom-0 left-0 right-0 p-[10px] z-20 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 ease-in-out">
                            <button
                                type="button"
                                data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                class="w-full h-[44px] bg-[#FEF8F4] text-[#282828] border border-[#DED9D5] hover:bg-[#121212] hover:text-white hover:border-[#121212] font-infini text-[12px] font-semibold uppercase tracking-[1.8px] transition-colors rounded-none"
                            >
                                <span data-ftn-setting="col_card_cta"><?php echo esc_html( ftn_mod( 'col_card_cta' ) ); ?></span>
                            </button>
                        </div>

                        <!-- Mobile & Tablet Touch Quick-Buy Shopping Bag Button (.product-item__quick-buy-button) -->
                        <button
                            type="button"
                            data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                            aria-label="+ Add to cart"
                            class="product-item__quick-buy-button lg:hidden absolute bottom-3 right-3 z-20 p-[6px] bg-[#FEF8F4] text-[#282828] border border-[#DED9D5] hover:bg-[#121212] hover:text-white transition-colors"
                        >
                            <svg focusable="false" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path d="M14 4H5L4 20H20C19.7517 16.0273 19.375 10 19.375 10" stroke="currentColor" stroke-width="1" />
                                <path d="M9 7V7C9 8.65685 10.3431 10 12 10V10C13.6569 10 15 8.65685 15 7V7" stroke="currentColor" stroke-width="1" />
                                <path d="M20 0V8M16 4H24" stroke="currentColor" stroke-width="1" />
                            </svg>
                        </button>
                    </div>

                    <!-- Left-Aligned Product Info Meta (.product-item__info) -->
                    <div class="product-item__info flex flex-col justify-start grow text-left">
                        <div class="product-item-meta">
                            <div class="product-item-meta__title_wrapper">
                                <a
                                    href="#<?php echo esc_attr( $product['id'] ); ?>"
                                    data-add-product="<?php echo esc_attr( $product['id'] ); ?>"
                                    class="product-item-meta__title block font-heroineMed text-[15px] sm:text-[16px] leading-[1.5] text-[#282828] hover:text-[#D3322A] transition-colors"
                                >
                                    <span data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_title"><?php echo esc_html( $product['title'] ); ?></span>
                                </a>
                            </div>

                            <span
                                data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_net_weight"
                                class="product-item-meta__weight block font-meridian text-[13px] text-[#282828]/85 mt-0.5"
                            ><?php echo esc_html( $product['netWeight'] ); ?></span>

                            <div class="product-item-meta__price-list-container mt-1">
                                <div class="price-list inline-flex flex-wrap items-baseline">
                                    <span
                                        data-ftn-setting="prod_<?php echo esc_attr( $pkey ); ?>_price_formatted"
                                        class="price font-meridian font-bold text-[14px] text-[#282828]"
                                    ><?php echo esc_html( $product['priceFormatted'] ); ?></span>
                                    <span
                                        data-ftn-setting="col_tax_label"
                                        class="font-meridian font-normal text-[13px] text-[#282828]/80 ml-1"
                                    ><?php echo esc_html( ftn_mod( 'col_tax_label' ) ); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php
get_footer();
