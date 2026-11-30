<?php
/**
 * Theme Footer & Interactive Drawers/Modals Template
 * (Direct On-Page Visual Customizer Support)
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ftn_data     = ftn_get_homepage_data();
$brand_assets = $ftn_data['brandAssets'];
$footer_data  = $ftn_data['footerData'];
?>
    <!-- Section 8: 4-Column Obsidian Footer & Manufacturing Divisions -->
    <footer
        id="footer"
        class="bg-[#121212] text-white pt-16 md:pt-20 pb-12 px-5 md:px-10"
    >
        <div class="max-w-[1600px] mx-auto">
            <!-- 4-Column Asymmetric Footer Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-16 border-b border-[#363636]">
                <!-- Column 1 (3 cols): Official FIX THE NOISE Logo & Tagline -->
                <div class="lg:col-span-3 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-4">
                        <img
                            src="<?php echo esc_url( $brand_assets['footerLogo'] ); ?>"
                            alt="<?php echo esc_attr( ftn_mod( 'footer_brand_name' ) ); ?> Logo"
                            data-ftn-src="footer_logo"
                            data-ftn-img-key="footer_logo"
                            class="ftn-editable-image-container w-[78px] h-[78px] object-contain"
                        />
                        <div>
                            <p
                                data-ftn-setting="footer_brand_name"
                                class="font-infiniBold text-[16px] tracking-[2px] text-white uppercase"
                            ><?php echo esc_html( ftn_mod( 'footer_brand_name' ) ); ?></p>
                            <p
                                data-ftn-setting="footer_brand_subtitle"
                                class="font-infini text-[11px] tracking-[1.8px] text-[#D3322A] uppercase mt-0.5"
                            ><?php echo esc_html( ftn_mod( 'footer_brand_subtitle' ) ); ?></p>
                        </div>
                    </div>
                    <p
                        data-ftn-setting="footer_description"
                        class="font-infini text-[13px] leading-[1.65] text-white/70 max-w-[270px]"
                    ><?php echo esc_html( ftn_mod( 'footer_description' ) ); ?></p>
                </div>

                <!-- Column 2 (3 cols): CABLE SERIES -->
                <div class="lg:col-span-3">
                    <h4
                        data-ftn-setting="footer_col2_heading"
                        class="font-infiniBold text-[13px] md:text-[14px] uppercase tracking-[1.8px] text-white mb-5"
                    ><?php echo esc_html( ftn_mod( 'footer_col2_heading' ) ); ?></h4>
                    <ul class="space-y-3">
                        <?php foreach ( $footer_data['productLinks'] as $idx => $label ) : ?>
                            <li>
                                <a
                                    href="<?php echo esc_url( ftn_products_page_url() ); ?>"
                                    data-ftn-setting="footer_prod_link_<?php echo esc_attr( $idx ); ?>"
                                    class="font-infini text-[12px] uppercase tracking-[1.4px] text-white/75 hover:text-white transition-colors link-animated cursor-pointer"
                                ><?php echo esc_html( $label ); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Column 3 (2 cols): ENGINEERING & B2B SUPPORT Stacked -->
                <div class="lg:col-span-2 space-y-9">
                    <div>
                        <h4
                            data-ftn-setting="footer_col3_heading_1"
                            class="font-infiniBold text-[13px] md:text-[14px] uppercase tracking-[1.8px] text-white mb-4"
                        ><?php echo esc_html( ftn_mod( 'footer_col3_heading_1' ) ); ?></h4>
                        <ul class="space-y-2.5">
                            <?php foreach ( $footer_data['engineeringLinks'] as $idx => $label ) : ?>
                                <li>
                                    <span
                                        data-ftn-setting="footer_eng_link_<?php echo esc_attr( $idx ); ?>"
                                        class="font-infini text-[12px] uppercase tracking-[1.4px] text-white/75 hover:text-white transition-colors link-animated cursor-pointer"
                                    ><?php echo esc_html( $label ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div>
                        <h4
                            data-ftn-setting="footer_col3_heading_2"
                            class="font-infiniBold text-[13px] md:text-[14px] uppercase tracking-[1.8px] text-white mb-4"
                        ><?php echo esc_html( ftn_mod( 'footer_col3_heading_2' ) ); ?></h4>
                        <ul class="space-y-2.5">
                            <?php foreach ( $footer_data['supportLinks'] as $idx => $label ) : ?>
                                <li>
                                    <span
                                        data-ftn-setting="footer_sup_link_<?php echo esc_attr( $idx ); ?>"
                                        class="font-infini text-[12px] uppercase tracking-[1.4px] text-white/75 hover:text-white transition-colors link-animated cursor-pointer"
                                    ><?php echo esc_html( $label ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Column 4 (4 cols): MANUFACTURING DIVISIONS & B2B ENQUIRIES -->
                <div class="lg:col-span-4 font-infini text-[13px] leading-[1.65] text-white/85">
                    <h4 class="font-infiniBold text-[13px] md:text-[14px] uppercase tracking-[1.8px] text-white mb-4">
                        <span
                            data-ftn-setting="footer_col4_heading"
                            class="underline underline-offset-4 decoration-[#D3322A] cursor-pointer"
                        ><?php echo esc_html( ftn_mod( 'footer_col4_heading' ) ); ?></span>
                    </h4>

                    <div class="space-y-4">
                        <div class="space-y-4 pt-1">
                            <?php foreach ( $footer_data['divisions'] as $idx => $div ) : ?>
                                <div class="space-y-0.5 border-l-2 border-[#D3322A] pl-3.5">
                                    <p
                                        data-ftn-setting="footer_div_<?php echo esc_attr( $idx ); ?>_name"
                                        class="font-infiniBold font-bold text-white"
                                    ><?php echo esc_html( $div['name'] ); ?></p>
                                    <p
                                        data-ftn-setting="footer_div_<?php echo esc_attr( $idx ); ?>_detail"
                                        class="text-white/75"
                                    ><?php echo esc_html( $div['detail'] ); ?></p>
                                    <p
                                        data-ftn-setting="footer_div_<?php echo esc_attr( $idx ); ?>_spec"
                                        class="text-[12px] text-[#EDE2D5]/70"
                                    ><?php echo esc_html( $div['spec'] ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Legal Bar -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-infini text-[11px] uppercase tracking-[1.6px] text-white/70">
                <p data-ftn-setting="footer_copyright"><?php echo esc_html( ftn_mod( 'footer_copyright' ) ); ?></p>

                <div class="flex items-center gap-6">
                    <span data-ftn-setting="footer_legal_1" class="hover:text-white transition-colors cursor-pointer"><?php echo esc_html( ftn_mod( 'footer_legal_1' ) ); ?></span>
                    <span data-ftn-setting="footer_legal_2" class="hover:text-white transition-colors cursor-pointer"><?php echo esc_html( ftn_mod( 'footer_legal_2' ) ); ?></span>
                    <span data-ftn-setting="footer_legal_3" class="hover:text-white transition-colors cursor-pointer"><?php echo esc_html( ftn_mod( 'footer_legal_3' ) ); ?></span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===================================================================== -->
    <!-- INTERACTIVE B2B RFQ DRAWER, CABLE LENGTH CONFIGURATOR & CATALOG SEARCH -->
    <!-- ===================================================================== -->

    <!-- 1. Right-Hand Slide-Out Technical Catalog Search Drawer -->
    <div id="ftn-search-drawer" class="hidden fixed inset-0 z-[70] flex justify-end">
        <div
            data-action="close-search"
            class="fixed inset-0 bg-black/50 backdrop-blur-[1px]"
        ></div>
        <div class="relative z-10 w-full max-w-[480px] bg-[#FEF8F4] text-[#282828] h-full flex flex-col shadow-2xl">
            <div class="flex items-center gap-3 px-6 sm:px-8 py-6 border-b border-[#DED9D5]">
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" class="text-[#282828]/70 shrink-0">
                    <circle cx="9" cy="9" r="7" stroke="currentColor" stroke-width="1.6" />
                    <path d="M14.2 14.2L18 18" stroke="currentColor" stroke-width="1.6" />
                </svg>
                <input
                    type="text"
                    id="ftn-search-input"
                    data-ftn-placeholder="search_placeholder"
                    placeholder="<?php echo esc_attr( ftn_mod( 'search_placeholder' ) ); ?>"
                    class="w-full bg-transparent font-infini text-[15px] text-[#282828] placeholder-[#282828]/50 focus:outline-none"
                />
                <button
                    type="button"
                    data-action="close-search"
                    aria-label="Close search"
                    class="p-1.5 text-[#282828]/70 hover:text-[#282828]"
                >
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                        <path d="M1 1L14 14M14 1L1 14" stroke="currentColor" stroke-width="1.4" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 sm:p-8">
                <p id="ftn-search-heading" data-ftn-setting="search_heading_default" class="font-infini text-[11px] uppercase tracking-[2px] text-[#D3322A] font-semibold mb-5">
                    <?php echo esc_html( ftn_mod( 'search_heading_default' ) ); ?>
                </p>
                <div id="ftn-search-results" class="space-y-5"></div>
            </div>
        </div>
    </div>

    <!-- 2. Cable Length & Connector Configuration Modal (Before Adding to B2B Quote) -->
    <div id="ftn-spec-modal" class="hidden fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div
            data-action="close-spec-modal"
            class="fixed inset-0 bg-black/65 backdrop-blur-[1px]"
        ></div>
        <div
            class="relative z-10 w-full max-w-[460px] bg-[#EDE2D5] text-[#282828] p-7 sm:p-10 shadow-2xl border border-[#DED9D5]"
            data-ftn-bg="spec_modal_bg"
            style="background-image: url('<?php echo esc_url( $brand_assets['modalParchmentBg'] ); ?>'); background-size: cover; background-position: center;"
        >
            <button
                type="button"
                data-action="close-spec-modal"
                aria-label="Close configuration modal"
                class="absolute top-4 right-4 p-2 text-[#282828]/70 hover:text-[#282828]"
            >
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" />
                </svg>
            </button>

            <span data-ftn-setting="spec_modal_eyebrow" class="inline-block font-infiniBold text-[10px] uppercase tracking-[2px] text-[#D3322A] mb-1.5">
                <?php echo esc_html( ftn_mod( 'spec_modal_eyebrow' ) ); ?>
            </span>
            <h4 data-ftn-setting="spec_modal_heading" class="font-heroine text-[24px] sm:text-[26px] leading-[1.15] text-[#282828] mb-2.5">
                <?php echo esc_html( ftn_mod( 'spec_modal_heading' ) ); ?>
            </h4>
            <p class="font-infini text-[14px] leading-[1.6] text-[#282828]/85 mb-6">
                <span data-ftn-setting="spec_modal_desc_prefix"><?php echo esc_html( ftn_mod( 'spec_modal_desc_prefix' ) ); ?></span>
                <strong id="ftn-spec-modal-product-title"></strong>.
            </p>

            <form id="ftn-spec-modal-form" class="space-y-4">
                <div class="flex flex-col gap-2">
                    <label data-ftn-setting="spec_modal_label" class="font-infiniBold text-[11px] uppercase tracking-[1.5px] text-[#282828]">
                        <?php echo esc_html( ftn_mod( 'spec_modal_label' ) ); ?>
                    </label>
                    <select
                        id="ftn-spec-length-select"
                        class="w-full px-4 py-3 border border-[#282828] bg-[#FEF8F4] font-infini text-[14px] text-[#282828] focus:outline-none"
                    >
                        <option value="<?php echo esc_attr( ftn_mod( 'spec_opt_1' ) ); ?>"><?php echo esc_html( ftn_mod( 'spec_opt_1' ) ); ?></option>
                        <option value="<?php echo esc_attr( ftn_mod( 'spec_opt_2' ) ); ?>" selected><?php echo esc_html( ftn_mod( 'spec_opt_2' ) ); ?></option>
                        <option value="<?php echo esc_attr( ftn_mod( 'spec_opt_3' ) ); ?>"><?php echo esc_html( ftn_mod( 'spec_opt_3' ) ); ?></option>
                        <option value="<?php echo esc_attr( ftn_mod( 'spec_opt_4' ) ); ?>"><?php echo esc_html( ftn_mod( 'spec_opt_4' ) ); ?></option>
                        <option value="<?php echo esc_attr( ftn_mod( 'spec_opt_5' ) ); ?>"><?php echo esc_html( ftn_mod( 'spec_opt_5' ) ); ?></option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="w-full h-[48px] bg-[#121212] hover:bg-[#D3322A] text-white font-infini text-[12px] font-semibold uppercase tracking-[2px] transition-colors"
                >
                    <span data-ftn-setting="spec_modal_submit"><?php echo esc_html( ftn_mod( 'spec_modal_submit' ) ); ?></span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. Dual-Column Slide-Out B2B RFQ & Specification Drawer -->
    <div id="ftn-cart-drawer" class="hidden fixed inset-0 z-[75] flex justify-end">
        <div
            data-action="close-cart"
            class="fixed inset-0 bg-black/55 backdrop-blur-[1px]"
        ></div>

        <div class="relative z-10 w-full max-w-[760px] bg-[#FEF8F4] text-[#282828] h-full flex flex-col md:flex-row shadow-2xl">
            <!-- Left Sub-Column: COMPLEMENTARY CABLES -->
            <aside class="hidden md:flex md:w-[250px] bg-[#FAF4F0] border-r border-[#DED9D5] flex-col h-full">
                <div class="px-5 py-5 border-b border-[#DED9D5]">
                    <h5 data-ftn-setting="cart_comp_heading" class="font-infiniBold text-[12px] uppercase tracking-[1.8px] text-[#282828]">
                        <?php echo esc_html( ftn_mod( 'cart_comp_heading' ) ); ?>
                    </h5>
                </div>
                <div id="ftn-cart-recommendations" class="flex-1 overflow-y-auto p-5 space-y-6"></div>
            </aside>

            <!-- Right Primary B2B Enquiry Column -->
            <div class="flex-1 flex flex-col h-full bg-[#FEF8F4]">
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-[#DED9D5]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 bg-[#D3322A] inline-block"></span>
                        <span class="font-heroine text-[18px] text-[#282828]">
                            <span data-ftn-setting="cart_title_prefix"><?php echo esc_html( ftn_mod( 'cart_title_prefix' ) ); ?></span>
                            <span id="ftn-cart-header-count-suffix">(1 assembly)</span>
                        </span>
                    </div>

                    <button
                        type="button"
                        data-action="close-cart"
                        aria-label="Close quote drawer"
                        class="p-1.5 text-[#282828]/70 hover:text-[#282828]"
                    >
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M1 1L14 14M14 1L1 14" stroke="currentColor" stroke-width="1.4" />
                        </svg>
                    </button>
                </div>

                <!-- Empty State -->
                <div id="ftn-cart-empty" class="hidden flex-1 flex flex-col items-center justify-center p-8 text-center">
                    <p data-ftn-setting="cart_empty_heading" class="font-heroine text-[22px] text-[#282828] mb-2">
                        <?php echo esc_html( ftn_mod( 'cart_empty_heading' ) ); ?>
                    </p>
                    <p data-ftn-setting="cart_empty_desc" class="font-infini text-[14px] text-[#282828]/75 mb-6">
                        <?php echo esc_html( ftn_mod( 'cart_empty_desc' ) ); ?>
                    </p>
                    <button
                        type="button"
                        data-action="close-cart"
                        class="bg-[#121212] text-white font-infini text-[12px] font-semibold uppercase tracking-[2px] h-[48px] px-8 hover:bg-[#D3322A] transition-colors"
                    >
                        <span data-ftn-setting="cart_empty_btn"><?php echo esc_html( ftn_mod( 'cart_empty_btn' ) ); ?></span>
                    </button>
                </div>

                <!-- Populated State -->
                <div id="ftn-cart-filled" class="flex-1 flex flex-col overflow-hidden">
                    <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                        <!-- Line Items Container -->
                        <div id="ftn-cart-items-list" class="divide-y divide-[#DED9D5]"></div>

                        <!-- Custom OEM Jacket Branding Card -->
                        <div class="bg-[#FAF4F0] border border-[#DED9D5] p-4 flex items-center gap-4">
                            <div class="flex-1">
                                <h6 data-ftn-setting="cart_oem_heading" class="font-heroineMed text-[15px] text-[#282828] mb-1">
                                    <?php echo esc_html( ftn_mod( 'cart_oem_heading' ) ); ?>
                                </h6>
                                <p data-ftn-setting="cart_oem_desc" class="font-infini text-[12px] leading-[1.5] text-[#282828]/80 mb-3">
                                    <?php echo esc_html( ftn_mod( 'cart_oem_desc' ) ); ?>
                                </p>
                                <button
                                    type="button"
                                    id="ftn-toggle-oem-note"
                                    class="inline-flex items-center gap-2 bg-[#121212] text-white font-infini text-[11px] uppercase tracking-[1.8px] px-4 py-2 hover:bg-[#D3322A] transition-colors"
                                >
                                    <span id="ftn-toggle-oem-note-label" data-ftn-setting="cart_oem_btn"><?php echo esc_html( ftn_mod( 'cart_oem_btn' ) ); ?></span>
                                    <span>→</span>
                                </button>
                            </div>
                            <img
                                src="<?php echo esc_url( ftn_mod( 'cart_oem_image' ) ); ?>"
                                alt="FTN Cable Cutaway"
                                data-ftn-src="cart_oem_image"
                                data-ftn-img-key="cart_oem_image"
                                class="ftn-editable-image-container w-20 h-20 object-cover shrink-0"
                            />
                        </div>

                        <div id="ftn-oem-note-box" class="hidden bg-white border border-[#DED9D5] p-4 space-y-2">
                            <label data-ftn-setting="cart_oem_note_label" class="block font-infini text-[12px] uppercase tracking-[1.5px] text-[#282828]">
                                <?php echo esc_html( ftn_mod( 'cart_oem_note_label' ) ); ?>
                            </label>
                            <textarea
                                id="ftn-oem-note-input"
                                rows="2"
                                data-ftn-placeholder="cart_oem_note_placeholder"
                                placeholder="<?php echo esc_attr( ftn_mod( 'cart_oem_note_placeholder' ) ); ?>"
                                class="w-full border border-[#DED9D5] p-2.5 font-infini text-[13px] focus:outline-none focus:border-[#282828]"
                            ></textarea>
                        </div>

                        <!-- B2B Procurement Mode Selector -->
                        <div class="border-t border-[#DED9D5] pt-4">
                            <div class="flex items-center justify-between mb-3">
                                <span data-ftn-setting="cart_tier_heading" class="font-infiniBold text-[12px] uppercase tracking-[1.5px] text-[#282828]">
                                    <?php echo esc_html( ftn_mod( 'cart_tier_heading' ) ); ?>
                                </span>
                            </div>

                            <div class="space-y-2.5">
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input
                                        type="radio"
                                        name="orderType"
                                        value="custom-oem"
                                        checked
                                        class="mt-1 accent-[#D3322A]"
                                    />
                                    <div class="font-infini text-[13px]">
                                        <span data-ftn-setting="cart_tier1_title" class="font-semibold text-[#282828]">
                                            <?php echo esc_html( ftn_mod( 'cart_tier1_title' ) ); ?>
                                        </span>
                                        <p class="text-[12px] text-[#D3322A]">
                                            <span data-ftn-setting="cart_tier1_sub1"><?php echo esc_html( ftn_mod( 'cart_tier1_sub1' ) ); ?></span>
                                            <span data-ftn-setting="cart_tier1_sub2" class="text-[#2E9E7B] font-semibold">
                                                <?php echo esc_html( ftn_mod( 'cart_tier1_sub2' ) ); ?>
                                            </span>
                                        </p>
                                    </div>
                                </label>

                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input
                                        type="radio"
                                        name="orderType"
                                        value="distributor"
                                        class="mt-1 accent-[#D3322A]"
                                    />
                                    <div class="font-infini text-[13px] flex-1">
                                        <span data-ftn-setting="cart_tier2_title" class="font-semibold text-[#282828]">
                                            <?php echo esc_html( ftn_mod( 'cart_tier2_title' ) ); ?>
                                        </span>
                                        <p data-ftn-setting="cart_tier2_sub" class="text-[12px] text-[#282828]/70">
                                            <?php echo esc_html( ftn_mod( 'cart_tier2_sub' ) ); ?>
                                        </p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Footer -->
                    <div class="p-6 border-t border-[#DED9D5] bg-[#FEF8F4] space-y-3">
                        <div class="flex items-center justify-between">
                            <button
                                type="button"
                                id="ftn-toggle-project-brief"
                                class="font-infini text-[13px] text-[#282828]/80 underline"
                            >
                                <span id="ftn-toggle-project-brief-label" data-ftn-setting="cart_brief_add_text"><?php echo esc_html( ftn_mod( 'cart_brief_add_text' ) ); ?></span>
                            </button>
                            <span id="ftn-cart-footer-count" class="font-infiniBold text-[13px] uppercase tracking-[1.5px] text-[#282828]">
                                1 Line Items Selected
                            </span>
                        </div>

                        <textarea
                            id="ftn-project-brief-input"
                            rows="2"
                            data-ftn-placeholder="cart_brief_placeholder"
                            placeholder="<?php echo esc_attr( ftn_mod( 'cart_brief_placeholder' ) ); ?>"
                            class="hidden w-full border border-[#DED9D5] bg-white p-2.5 font-infini text-[13px] focus:outline-none"
                        ></textarea>

                        <p data-ftn-setting="cart_footer_note" class="font-infini text-[12px] text-[#282828]/70">
                            <?php echo esc_html( ftn_mod( 'cart_footer_note' ) ); ?>
                        </p>

                        <button
                            type="button"
                            id="ftn-submit-rfq-btn"
                            class="w-full h-[52px] bg-[#D3322A] text-white font-infini text-[13px] font-semibold uppercase tracking-[2px] flex items-center justify-center gap-3 hover:bg-[#121212] transition-colors"
                        >
                            <span data-ftn-setting="cart_submit_btn"><?php echo esc_html( ftn_mod( 'cart_submit_btn' ) ); ?></span>
                            <span>→</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. B2B Dealer & OEM Enquiry Submission Modal -->
    <div id="ftn-account-modal" class="hidden fixed inset-0 z-[85] flex items-center justify-center p-4">
        <div
            data-action="close-account"
            class="fixed inset-0 bg-black/65 backdrop-blur-[1px]"
        ></div>
        <div class="relative z-10 w-full max-w-[440px] bg-[#FEF8F4] text-[#282828] p-7 sm:p-9 shadow-2xl border border-[#DED9D5]">
            <button
                type="button"
                data-action="close-account"
                aria-label="Close B2B modal"
                class="absolute top-4 right-4 p-2 text-[#282828]/70 hover:text-[#282828]"
            >
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" />
                </svg>
            </button>

            <div class="flex items-center gap-2 mb-3">
                <span class="inline-block w-2 h-2 rounded-full bg-[#D3322A]"></span>
                <span data-ftn-setting="b2b_modal_eyebrow" class="font-infini text-[11px] uppercase tracking-[2px] text-[#282828]/70">
                    <?php echo esc_html( ftn_mod( 'b2b_modal_eyebrow' ) ); ?>
                </span>
            </div>

            <h4 data-ftn-setting="b2b_modal_heading" class="font-heroine text-[26px] leading-[1.15] text-[#282828] mb-2">
                <?php echo esc_html( ftn_mod( 'b2b_modal_heading' ) ); ?>
            </h4>
            <p data-ftn-setting="b2b_modal_desc" class="font-infini text-[14px] text-[#282828]/80 mb-6">
                <?php echo esc_html( ftn_mod( 'b2b_modal_desc' ) ); ?>
            </p>

            <form id="ftn-b2b-enquiry-form" class="space-y-4">
                <div>
                    <input
                        type="text"
                        id="ftn-b2b-company"
                        required
                        data-ftn-placeholder="b2b_company_placeholder"
                        placeholder="<?php echo esc_attr( ftn_mod( 'b2b_company_placeholder' ) ); ?>"
                        class="w-full px-3.5 py-3 border border-[#282828] bg-white font-infini text-[14px] text-[#282828] focus:outline-none"
                    />
                </div>

                <div>
                    <input
                        type="email"
                        id="ftn-b2b-email"
                        required
                        data-ftn-placeholder="b2b_email_placeholder"
                        placeholder="<?php echo esc_attr( ftn_mod( 'b2b_email_placeholder' ) ); ?>"
                        class="w-full px-3.5 py-3 border border-[#282828] bg-white font-infini text-[14px] text-[#282828] focus:outline-none"
                    />
                </div>

                <p id="ftn-b2b-success-msg" class="hidden font-infini text-[12px] text-[#2E9E7B] font-semibold"></p>

                <button
                    type="submit"
                    id="ftn-b2b-submit-btn"
                    class="w-full h-[50px] bg-[#121212] text-white font-infini text-[12px] font-semibold uppercase tracking-[2px] hover:bg-[#D3322A] transition-colors"
                >
                    <span data-ftn-setting="b2b_submit_btn"><?php echo esc_html( ftn_mod( 'b2b_submit_btn' ) ); ?></span>
                </button>
            </form>
        </div>
    </div>
</div><!-- /.min-h-screen -->

<?php wp_footer(); ?>
</body>
</html>
