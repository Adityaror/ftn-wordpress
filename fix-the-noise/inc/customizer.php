<?php
/**
 * FIX THE NOISE (FTN) WordPress Customizer Registration
 * Mirrors the clean hcm-theme Customizer architecture:
 * - Registers all on-page text keys with transport => 'postMessage' (no cluttered sidebar text panels)
 * - Registers Website Images & Media section (Hero Video + all theme images)
 * - Registers WhatsApp & Contact Settings section
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Default navigation hierarchy for Header & Customizer setting registration.
 */
function ftn_get_default_nav_structure() {
    return array(
        1 => array(
            'label'    => 'Products',
            'children' => array(
                1 => array(
                    'label'    => 'Instrument & Guitar Cables',
                    'children' => array(
                        1 => '1/4" TS Straight-to-Straight',
                        2 => '1/4" TS Right-Angle Stage Series',
                        3 => 'Braided Tweed Studio Series',
                        4 => 'Silent-Plug Live Edition',
                        5 => 'Pedalboard Pancake Patch Kits',
                        6 => 'View All Instrument Cables',
                    ),
                ),
                2 => array(
                    'label'    => 'Microphone & Studio XLR',
                    'children' => array(
                        1 => 'Star-Quad Balanced XLR',
                        2 => 'Dual-Shielded Studio Reference XLR',
                        3 => 'XLR-to-TRS Balanced Interconnects',
                        4 => 'Low-Profile Broadcast Boom XLR',
                        5 => 'View All Microphone Cables',
                    ),
                ),
                3 => array(
                    'label'    => 'Multi-Core & Stage Snakes',
                    'children' => array(
                        1 => '8-Channel Analog Studio Looms',
                        2 => '16 / 24 / 32-Channel Touring Snakes',
                        3 => 'Modular DB25 D-Sub Breakout Cables',
                        4 => 'Custom Stage Box Assemblies',
                    ),
                ),
                4 => array(
                    'label'    => 'Digital, Broadcast & Patch',
                    'children' => array(
                        1 => '110-Ohm AES/EBU Digital XLR',
                        2 => 'DMX512 Lighting & Control Shielded',
                        3 => 'Balanced 1/4" TRS Studio Patch',
                        4 => '5-Pin DIN MIDI & Sync Cables',
                    ),
                ),
                5 => array(
                    'label'    => 'Bulk Cable Spools (OEM)',
                    'children' => array(
                        1 => '100m / 300m Master Microphone Spools',
                        2 => 'High-Flex Installation Multi-Pair',
                        3 => 'Heavy-Gauge Speaker Bulk Drums',
                    ),
                ),
            ),
        ),
        2 => array(
            'label'    => 'Solutions',
            'children' => array(
                1 => array( 'label' => 'Recording & Mastering Studios', 'badge' => 'Pro' ),
                2 => array( 'label' => 'Live Touring & Concert Sound' ),
                3 => array( 'label' => 'Broadcast & OB Vans' ),
                4 => array( 'label' => 'Commercial AV & Auditorium Install' ),
                5 => array( 'label' => 'Custom OEM / Private Label Manufacturing' ),
            ),
        ),
        3 => array(
            'label'    => 'Engineering',
            'children' => array(
                1 => array(
                    'label'    => 'Noise-Rejection Architecture',
                    'children' => array(
                        1 => '99.99% Oxygen-Free Copper (OFC)',
                        2 => '98% Braided Spiral EMI Shielding',
                        3 => 'Low-Capacitance PE Dielectric',
                    ),
                ),
                2 => array( 'label' => 'Connector Metallurgy & Strain Relief' ),
                3 => array( 'label' => 'Acoustic & Capacitance Testing' ),
            ),
        ),
        4 => array( 'label' => 'OEM & Custom' ),
        5 => array( 'label' => 'Quality Lab' ),
        6 => array(
            'label'    => 'About FTN',
            'children' => array(
                1 => array( 'label' => 'Our Manufacturing Story' ),
                2 => array( 'label' => 'RoHS & ISO Compliance' ),
            ),
        ),
        7 => array(
            'label'    => 'B2B Support',
            'children' => array(
                1 => array( 'label' => 'Request Technical Datasheets' ),
                2 => array( 'label' => 'Distributor & Dealer Enquiry' ),
                3 => array( 'label' => 'Custom Loom Configurator' ),
            ),
        ),
        8 => array( 'label' => 'Bulk Quote' ),
    );
}

/**
 * Default product definitions mapped to flat Customizer key prefixes.
 */
function ftn_get_default_products_schema() {
    $assets_uri = FTN_THEME_URI . '/assets';

    return array(
        'ts_01'        => array(
            'tab'             => 'studio-stage',
            'id'              => 'ftn-ts-01',
            'label_prefix'    => 'Product 1.1 (Pro-Shield 1/4" TS)',
            'title'           => 'FTN Pro-Shield 1/4" TS Braided Instrument Cable',
            'primary_image'   => $assets_uri . '/images/prod-ts-instrument.jpg',
            'hover_image'     => $assets_uri . '/images/cat-instrument.jpg',
            'spec_badge'      => '20 AWG OFC',
            'shielding_tag'   => '98% BRAID SHIELD',
            'net_weight'      => 'Conductor: 99.99% OFC • Capacitance: 68 pF/m',
            'price_number'    => 2450,
            'price_formatted' => 'Lengths: 3m / 6m / 10m',
            'sub_spec'        => 'Machined Silver/Black Barrel • Crimson Strain Relief',
        ),
        'xlr_02'       => array(
            'tab'             => 'studio-stage',
            'id'              => 'ftn-xlr-02',
            'label_prefix'    => 'Product 1.2 (Star-Quad XLR)',
            'title'           => 'FTN Reference Star-Quad Balanced XLR Microphone Cable',
            'primary_image'   => $assets_uri . '/images/prod-xlr-mic.jpg',
            'hover_image'     => $assets_uri . '/images/cat-microphone.jpg',
            'spec_badge'      => 'STAR-QUAD XLR',
            'shielding_tag'   => '24K GOLD PINS',
            'net_weight'      => '4-Conductor Star-Quad • Noise Rejection: >98 dB',
            'price_number'    => 2890,
            'price_formatted' => 'Lengths: 3m / 5m / 10m / 15m',
            'sub_spec'        => 'Black Anodized XLR3M–XLR3F • Crimson Boot Ring',
        ),
        'pedal_03'     => array(
            'tab'             => 'studio-stage',
            'id'              => 'ftn-pedal-03',
            'label_prefix'    => 'Product 1.3 (Pedalboard Patch)',
            'title'           => 'FTN Low-Profile Right-Angle Pedalboard Patch Set (3-Pack)',
            'primary_image'   => $assets_uri . '/images/prod-pedal-patch.jpg',
            'hover_image'     => $assets_uri . '/images/cat-patch.jpg',
            'spec_badge'      => 'RIGHT-ANGLE TS',
            'shielding_tag'   => '24K GOLD TIP',
            'net_weight'      => 'Dual-Shielded Flexible Crimson PVC Jacket',
            'price_number'    => 1850,
            'price_formatted' => 'Lengths: 15cm / 30cm / 60cm',
            'sub_spec'        => 'Slim Right-Angle Black Metal Housing',
        ),
        'aes_04'       => array(
            'tab'             => 'studio-stage',
            'id'              => 'ftn-aes-04',
            'label_prefix'    => 'Product 1.4 (110-Ohm AES/EBU)',
            'title'           => 'FTN 110-Ohm AES/EBU Digital & DMX Broadcast Interconnect',
            'primary_image'   => $assets_uri . '/images/prod-aes-digital.jpg',
            'hover_image'     => $assets_uri . '/images/cat-patch.jpg',
            'spec_badge'      => '110Ω DIGITAL',
            'shielding_tag'   => 'FOIL + BRAID',
            'net_weight'      => 'True 110-Ohm Impedance • Foamed PE Dielectric',
            'price_number'    => 3200,
            'price_formatted' => 'Lengths: 2m / 5m / 10m / 25m',
            'sub_spec'        => 'Precision Jitter-Free Digital Audio & DMX512',
        ),
        'snake_01'     => array(
            'tab'             => 'bulk-oem',
            'id'              => 'ftn-snake-01',
            'label_prefix'    => 'Product 2.1 (8-Channel Snake)',
            'title'           => 'FTN 8-Channel Analog Studio & Stage Snake Breakout Drum',
            'primary_image'   => $assets_uri . '/images/prod-multicore-drum.jpg',
            'hover_image'     => $assets_uri . '/images/hero-cable-2.jpg',
            'spec_badge'      => '8-CH LOOM',
            'shielding_tag'   => 'INDIVIDUAL SHIELD',
            'net_weight'      => '8 Individually Shielded Balanced Pairs • Numbered Collars',
            'price_number'    => 14500,
            'price_formatted' => 'Lengths: 10m / 15m / 30m Custom',
            'sub_spec'        => 'Heavy-Duty Reel Assembly • Laser-Etched Channels 1–8',
        ),
        'patch_02'     => array(
            'tab'             => 'bulk-oem',
            'id'              => 'ftn-patch-02',
            'label_prefix'    => 'Product 2.2 (TRS & MIDI Rack Loom)',
            'title'           => 'FTN Studio Reference Balanced TRS & MIDI Rack Loom',
            'primary_image'   => $assets_uri . '/images/cat-patch.jpg',
            'hover_image'     => $assets_uri . '/images/hero-cable-2.jpg',
            'spec_badge'      => 'TRS + MIDI',
            'shielding_tag'   => 'STUDIO GRADE',
            'net_weight'      => 'Balanced 1/4" TRS + 5-Pin DIN + XLR Broadcast',
            'price_number'    => 4200,
            'price_formatted' => 'Custom Patchbay Lengths (1m – 10m)',
            'sub_spec'        => 'Color-Coded Crimson & Obsidian Studio Identification',
        ),
        'xlr_bulk_03'  => array(
            'tab'             => 'bulk-oem',
            'id'              => 'ftn-xlr-bulk-03',
            'label_prefix'    => 'Product 2.3 (OEM Mic Spool)',
            'title'           => 'FTN Master OEM Balanced Microphone Cable (Bulk Run)',
            'primary_image'   => $assets_uri . '/images/prod-xlr-mic.jpg',
            'hover_image'     => $assets_uri . '/images/craft-shielding.jpg',
            'spec_badge'      => '100M / 300M',
            'shielding_tag'   => 'OEM BULK',
            'net_weight'      => '22 AWG Twin-Core OFC + 98% Copper Braid',
            'price_number'    => 18900,
            'price_formatted' => '100m / 300m Master Spools',
            'sub_spec'        => 'Custom Jacket Printing Available for OEM Partners',
        ),
        'inst_bulk_04' => array(
            'tab'             => 'bulk-oem',
            'id'              => 'ftn-inst-bulk-04',
            'label_prefix'    => 'Product 2.4 (Tweed Master Roll)',
            'title'           => 'FTN Braided Tweed Instrument Cable Master Roll (OEM)',
            'primary_image'   => $assets_uri . '/images/prod-ts-instrument.jpg',
            'hover_image'     => $assets_uri . '/images/craft-conductor.jpg',
            'spec_badge'      => '100M SPOOL',
            'shielding_tag'   => 'TWEED BRAID',
            'net_weight'      => '6.8mm OD Woven Crimson-Obsidian Nylon Braid',
            'price_number'    => 21500,
            'price_formatted' => '100m Master Drum • Custom Termination',
            'sub_spec'        => 'Kink-Resistant Outer Weave + Conductive Sub-Shield',
        ),
        'eng_01'       => array(
            'tab'             => 'engineer-choice',
            'id'              => 'ftn-eng-01',
            'label_prefix'    => 'Product 3.1 (Eng Star-Quad XLR)',
            'title'           => 'FTN Reference Star-Quad Balanced XLR Microphone Cable',
            'primary_image'   => $assets_uri . '/images/prod-xlr-mic.jpg',
            'hover_image'     => $assets_uri . '/images/cat-microphone.jpg',
            'spec_badge'      => 'STAR-QUAD XLR',
            'shielding_tag'   => 'FOH FAVORITE',
            'net_weight'      => '4-Conductor Star-Quad • Noise Rejection: >98 dB',
            'price_number'    => 2890,
            'price_formatted' => 'Lengths: 3m / 5m / 10m / 15m',
            'sub_spec'        => 'Zero-Hum Stage & Vocal Condenser Interconnect',
        ),
        'eng_02'       => array(
            'tab'             => 'engineer-choice',
            'id'              => 'ftn-eng-02',
            'label_prefix'    => 'Product 3.2 (Eng 8-Ch Snake)',
            'title'           => 'FTN 8-Channel Analog Studio & Stage Snake Breakout Drum',
            'primary_image'   => $assets_uri . '/images/prod-multicore-drum.jpg',
            'hover_image'     => $assets_uri . '/images/hero-cable-2.jpg',
            'spec_badge'      => '8-CH LOOM',
            'shielding_tag'   => 'TOUR GRADE',
            'net_weight'      => '8 Individually Shielded Balanced Pairs • Numbered Collars',
            'price_number'    => 14500,
            'price_formatted' => 'Lengths: 10m / 15m / 30m Custom',
            'sub_spec'        => 'Built for Live FOH, OB Vans & Studio Tracking Rooms',
        ),
        'eng_03'       => array(
            'tab'             => 'engineer-choice',
            'id'              => 'ftn-eng-03',
            'label_prefix'    => 'Product 3.3 (Eng Pro-Shield TS)',
            'title'           => 'FTN Pro-Shield 1/4" TS Braided Instrument Cable',
            'primary_image'   => $assets_uri . '/images/prod-ts-instrument.jpg',
            'hover_image'     => $assets_uri . '/images/cat-instrument.jpg',
            'spec_badge'      => '20 AWG OFC',
            'shielding_tag'   => 'LOW 68 pF/m',
            'net_weight'      => 'Conductor: 99.99% OFC • Capacitance: 68 pF/m',
            'price_number'    => 2450,
            'price_formatted' => 'Lengths: 3m / 6m / 10m',
            'sub_spec'        => 'Preserves High-Frequency Guitar Pickup Transients',
        ),
        'eng_04'       => array(
            'tab'             => 'engineer-choice',
            'id'              => 'ftn-eng-04',
            'label_prefix'    => 'Product 3.4 (Eng AES/EBU Digital)',
            'title'           => 'FTN 110-Ohm AES/EBU Digital & DMX Broadcast Interconnect',
            'primary_image'   => $assets_uri . '/images/prod-aes-digital.jpg',
            'hover_image'     => $assets_uri . '/images/cat-patch.jpg',
            'spec_badge'      => '110Ω DIGITAL',
            'shielding_tag'   => 'BROADCAST QC',
            'net_weight'      => 'True 110-Ohm Impedance • Foamed PE Dielectric',
            'price_number'    => 3200,
            'price_formatted' => 'Lengths: 2m / 5m / 10m / 25m',
            'sub_spec'        => '100% Sweep-Tested for Digital Clock & Audio Integrity',
        ),
    );
}

/**
 * Dedicated Products Collection Page Schema (Manam /collections/diwali-2026 UI)
 */
function ftn_get_collection_page_products_schema() {
    $assets_uri = FTN_THEME_URI . '/assets';

    return array(
        'col_01' => array(
            'id'            => 'ftn-col-01',
            'label_prefix'  => 'Collection Product 01 (Braided Tweed TS)',
            'title'         => 'FTN Pro-Shield 1/4" TS Braided Tweed Instrument Cable - 3m',
            'primary_image' => $assets_uri . '/images/cable-ts-braided-tweed.jpg',
            'hover_image'   => $assets_uri . '/images/cable-ts-braided-tweed.jpg',
            'net_weight'    => 'Net Weight: 420 g',
            'price_number'  => 2450,
            'mrp_formatted' => 'MRP ₹2,450',
        ),
        'col_02' => array(
            'id'            => 'ftn-col-02',
            'label_prefix'  => 'Collection Product 02 (Star-Quad XLR Box)',
            'title'         => 'FTN Reference Star-Quad Balanced XLR Microphone Cable - 5m',
            'primary_image' => $assets_uri . '/images/cable-xlr-starquad-box.jpg',
            'hover_image'   => $assets_uri . '/images/cable-xlr-starquad-box.jpg',
            'net_weight'    => 'Net Weight: 480 g',
            'price_number'  => 2890,
            'mrp_formatted' => 'MRP ₹2,890',
        ),
        'col_03' => array(
            'id'            => 'ftn-col-03',
            'label_prefix'  => 'Collection Product 03 (Pedalboard Patch 3-Pc)',
            'title'         => 'FTN Low-Profile Right-Angle Pancake Pedalboard Patch Set - 3 Pcs',
            'primary_image' => $assets_uri . '/images/cable-pedalboard-patch-kit.jpg',
            'hover_image'   => $assets_uri . '/images/cable-pedalboard-patch-kit.jpg',
            'net_weight'    => 'Net Weight: 210 g',
            'price_number'  => 1850,
            'mrp_formatted' => 'MRP ₹1,850',
        ),
        'col_04' => array(
            'id'            => 'ftn-col-04',
            'label_prefix'  => 'Collection Product 04 (110-Ohm AES/EBU DMX)',
            'title'         => 'FTN 110-Ohm AES/EBU Digital & DMX512 Broadcast Interconnect - 5m',
            'primary_image' => $assets_uri . '/images/cable-aes-digital-dmx.jpg',
            'hover_image'   => $assets_uri . '/images/cable-aes-digital-dmx.jpg',
            'net_weight'    => 'Net Weight: 510 g',
            'price_number'  => 3200,
            'mrp_formatted' => 'MRP ₹3,200',
        ),
        'col_05' => array(
            'id'            => 'ftn-col-05',
            'label_prefix'  => 'Collection Product 05 (8-Ch Stage Snake)',
            'title'         => 'FTN 8-Channel Analog Studio & Stage Snake Breakout Drum - 15m',
            'primary_image' => $assets_uri . '/images/cable-multicore-stage-snake.jpg',
            'hover_image'   => $assets_uri . '/images/cable-multicore-stage-snake.jpg',
            'net_weight'    => 'Net Weight: 4,200 g',
            'price_number'  => 14500,
            'mrp_formatted' => 'MRP ₹14,500',
        ),
        'col_06' => array(
            'id'            => 'ftn-col-06',
            'label_prefix'  => 'Collection Product 06 (Right-Angle Stage TS)',
            'title'         => 'FTN Pro-Shield 1/4" TS Right-Angle Stage Series Guitar Lead - 6m',
            'primary_image' => $assets_uri . '/images/cable-right-angle-ts-stage.jpg',
            'hover_image'   => $assets_uri . '/images/cable-right-angle-ts-stage.jpg',
            'net_weight'    => 'Net Weight: 580 g',
            'price_number'  => 2950,
            'mrp_formatted' => 'MRP ₹2,950',
        ),
        'col_07' => array(
            'id'            => 'ftn-col-07',
            'label_prefix'  => 'Collection Product 07 (Studio TRS Patch Pair)',
            'title'         => 'FTN Studio Reference Balanced 1/4" TRS Patchbay Interconnect Pair - 2m',
            'primary_image' => $assets_uri . '/images/cable-studio-trs-patch-pair.jpg',
            'hover_image'   => $assets_uri . '/images/cable-studio-trs-patch-pair.jpg',
            'net_weight'    => 'Net Weight: 460 g',
            'price_number'  => 3650,
            'mrp_formatted' => 'MRP ₹3,650',
        ),
        'col_08' => array(
            'id'            => 'ftn-col-08',
            'label_prefix'  => 'Collection Product 08 (5-Pin DIN MIDI Synth)',
            'title'         => 'FTN 5-Pin DIN MIDI & Synth Clock Shielded Studio Cable - 3m',
            'primary_image' => $assets_uri . '/images/cable-midi-din-synth-loom.jpg',
            'hover_image'   => $assets_uri . '/images/cable-midi-din-synth-loom.jpg',
            'net_weight'    => 'Net Weight: 340 g',
            'price_number'  => 2250,
            'mrp_formatted' => 'MRP ₹2,250',
        ),
        'col_09' => array(
            'id'            => 'ftn-col-09',
            'label_prefix'  => 'Collection Product 09 (4-Pole Speakon Speaker)',
            'title'         => 'FTN Tour-Grade 4-Pole Twist-Lock Loudspeaker Power Cable - 10m',
            'primary_image' => $assets_uri . '/images/cable-speakon-4pole-speaker.jpg',
            'hover_image'   => $assets_uri . '/images/cable-speakon-4pole-speaker.jpg',
            'net_weight'    => 'Net Weight: 1,850 g',
            'price_number'  => 6400,
            'mrp_formatted' => 'MRP ₹6,400',
        ),
        'col_10' => array(
            'id'            => 'ftn-col-10',
            'label_prefix'  => 'Collection Product 10 (Stereo TRS OEM Kit)',
            'title'         => 'FTN Studio Balanced Right-Angle TRS Stereo Interconnect Kit (OEM 10-Pack)',
            'primary_image' => $assets_uri . '/images/cable-oem-master-wooden-spool.jpg',
            'hover_image'   => $assets_uri . '/images/cable-oem-master-wooden-spool.jpg',
            'net_weight'    => 'Net Weight: 1,450 g',
            'price_number'  => 18900,
            'mrp_formatted' => 'MRP ₹18,900',
        ),
    );
}

/**
 * Flat map of all Customizer defaults (text, images, video, contact).
 */
function ftn_get_customizer_defaults() {
    static $defaults = null;
    if ( null !== $defaults ) {
        return $defaults;
    }

    $assets_uri = FTN_THEME_URI . '/assets';
    $defaults   = array(
        // Header & Brand
        'header_logo'                => $assets_uri . '/ftn-logo.png',
        'brand_name'                 => 'FIX THE NOISE',
        'brand_tagline'              => 'PRO AUDIO CABLES',
        'mobile_dealer_login_text'   => 'B2B Dealer Login',
        'mobile_request_quote_text'  => 'Request Quote',

        // Hero Media & Slides
        'hero_video_url'             => $assets_uri . '/gemini_generated_video_11bc067f_gwr_video_mvp.mp4',
        'hero_poster_image'          => $assets_uri . '/images/hero-cable-1.jpg',
        'hero_s1_image'              => $assets_uri . '/images/hero-cable-1.jpg',
        'hero_s1_eyebrow'            => 'PRECISION AUDIO CABLE MANUFACTURING',
        'hero_s1_title'              => 'ENGINEERED TO FIX THE NOISE.',
        'hero_s1_subtitle'           => 'Ultra-low capacitance 99.99% Oxygen-Free Copper (OFC) conductors, 98% high-density braided EMI shielding, and tour-grade connectors built for zero signal coloration.',
        'hero_s1_badge_1'            => '99.99% OFC CORE',
        'hero_s1_badge_2'            => '98% BRAIDED SHIELD',
        'hero_s1_badge_3'            => 'ZERO MICROPHONICS',
        'hero_s1_cta_primary'        => 'EXPLORE CABLE SERIES',
        'hero_s1_cta_secondary'      => 'REQUEST B2B CATALOG',
        'hero_s2_image'              => $assets_uri . '/images/hero-cable-2.jpg',
        'hero_s2_eyebrow'            => 'STUDIO • LIVE TOURING • CUSTOM OEM LOOMS',
        'hero_s2_title'              => 'PURE SIGNAL. FROM STAGE TO MASTERING CONSOLE.',
        'hero_s2_subtitle'           => 'From single-instrument braided leads to 32-channel studio snakes and bulk OEM master spools — manufactured for uncompromising acoustic transparency.',
        'hero_s2_badge_1'            => 'STAR-QUAD BALANCED',
        'hero_s2_badge_2'            => '110Ω AES/EBU DIGITAL',
        'hero_s2_badge_3'            => 'CUSTOM OEM RUNS',
        'hero_s2_cta_primary'        => 'VIEW MULTI-CORE & OEM',
        'hero_s2_cta_secondary'      => 'BOOK FACTORY CONSULTATION',

        // Bento Grid
        'bento_eyebrow'              => 'EXPLORE OUR',
        'bento_heading'              => 'CABLE ARCHITECTURES',
        'bento_instrument_title'     => 'Instrument & Guitar Series',
        'bento_instrument_subtitle'  => 'Ultra-Low Capacitance 1/4" TS & Braided Leads',
        'bento_instrument_cta'       => 'EXPLORE SERIES',
        'bento_instrument_image'     => $assets_uri . '/images/cat-instrument.jpg',
        'bento_multicore_title'      => 'Multi-Core & Stage Snakes',
        'bento_multicore_subtitle'   => 'Numbered Multi-Channel Breakout Looms & Reels',
        'bento_multicore_cta'        => 'EXPLORE SERIES',
        'bento_multicore_image'      => $assets_uri . '/images/prod-multicore-drum.jpg',
        'bento_microphone_title'     => 'Balanced XLR & Microphone',
        'bento_microphone_subtitle'  => 'Star-Quad & Dual-Shielded Studio Interconnects',
        'bento_microphone_cta'       => 'EXPLORE SERIES',
        'bento_microphone_image'     => $assets_uri . '/images/cat-microphone.jpg',
        'bento_patch_title'          => 'Studio Patch, TRS & Digital',
        'bento_patch_subtitle'       => 'Balanced TRS, MIDI & 110Ω AES/EBU Broadcast',
        'bento_patch_cta'            => 'EXPLORE SERIES',
        'bento_patch_image'          => $assets_uri . '/images/cat-patch.jpg',
        'bento_pedalboard_title'     => 'Pedalboard & Custom OEM Spools',
        'bento_pedalboard_subtitle'  => 'Right-Angle Patch Kits & Bulk Master Drums',
        'bento_pedalboard_cta'       => 'EXPLORE SERIES',
        'bento_pedalboard_image'     => $assets_uri . '/images/prod-pedal-patch.jpg',

        // Manifesto
        'manifesto_bg_image'         => $assets_uri . '/images/manifesto-engineering.jpg',
        'manifesto_heading'          => 'PURE SIGNAL. ZERO INTERFERENCE. CRAFTED BY FTN.',
        'manifesto_p1'               => 'Every hum, buzz, and high-frequency roll-off begins with inferior conductor metallurgy and loose shielding. At FIX THE NOISE (FTN), we engineer professional audio cables from the conductor out.',
        'manifesto_p2'               => 'Combining 99.99% Oxygen-Free Copper (OFC), conductive carbon-PVC sub-shields, and 98% coverage braided copper spirals, our cables reject RF and electromagnetic interference across the most demanding stage, studio, and broadcast environments.',
        'manifesto_cta'              => 'INSIDE OUR ENGINEERING',

        // Discover (Homepage Original)
        'discover_eyebrow'           => 'PRECISION ENGINEERED LINEUP',
        'discover_heading'           => 'DISCOVER',
        'discover_tab_1_label'       => 'STUDIO & STAGE ASSEMBLIES',
        'discover_tab_2_label'       => 'MULTI-CORE & BULK OEM',
        'discover_tab_3_label'       => 'ENGINEER RECOMMENDED',
        'discover_card_cta'          => '+ Add to B2B Quote',
        'discover_oem_suffix'        => '• Custom OEM Available',

        // Separate Products Collection Page (Manam /collections/diwali-2026 UI)
        'col_banner_image'           => $assets_uri . '/images/collection-banner-audio.jpg',
        'col_breadcrumb_home'        => 'Home',
        'col_breadcrumb_current'     => 'Flagship Audio Cable Edit 2026',
        'col_count_suffix'           => 'products',
        'col_price_apply_btn'        => 'APPLY',
        'col_price_reset_btn'        => 'Reset',
        'col_price_label'            => 'PRICE',
        'col_range_label'            => 'RANGE',
        'col_range_value_text'       => 'MRP ₹1,850 – ₹18,900',
        'col_sort_label'             => 'Sort by',
        'col_sort_opt_1'             => 'Best selling',
        'col_sort_opt_2'             => 'Price, low to high',
        'col_sort_opt_3'             => 'Price, high to low',
        'col_card_cta'               => '+ Add to cart',
        'col_tax_label'              => '(Incl. of Taxes)',

        // Craft Timeline
        'craft_eyebrow'              => 'OUR MANUFACTURING CRAFT',
        'craft_heading'              => 'Inside the Shield. Beyond the Signal.',
        'craft_parchment_bg'         => 'https://manamchocolate.com/cdn/shop/files/Rectangle_1.png?v=1694430320&width=450',
        'craft_s1_tab_label'         => '01. OFC CONDUCTOR DRAWING',
        'craft_s1_heading'           => '99.99% OXYGEN-FREE COPPER STRANDING',
        'craft_s1_description'       => 'Every FTN cable starts with high-conductivity, multi-strand 99.99% Oxygen-Free Copper (OFC) fine wire drawing—minimizing signal resistance, skin-effect distortion, and mechanical fatigue over thousands of coiling cycles.',
        'craft_s1_image'             => $assets_uri . '/images/craft-conductor.jpg',
        'craft_s2_tab_label'         => '02. DUAL EMI/RFI SHIELDING',
        'craft_s2_heading'           => '98% HIGH-DENSITY COPPER BRAID & SUB-SHIELD',
        'craft_s2_description'       => 'High-speed rotary braiding machines weave a dense 98% coverage copper shield over a conductive carbon-PVC sub-layer—eliminating stage lighting dimmer buzz, 50/60Hz mains hum, and RF interference.',
        'craft_s2_image'             => $assets_uri . '/images/craft-shielding.jpg',
        'craft_s3_tab_label'         => '03. PRECISION TERMINATION',
        'craft_s3_heading'           => 'SILVER-ALLOY SOLDERING & CRIMSON STRAIN RELIEF',
        'craft_s3_description'       => 'Connectors are terminated using 4% silver-bearing solder in nitrogen-controlled stations and sealed with our signature crimson internal chuck-style strain relief and rugged anodized metal barrels.',
        'craft_s3_image'             => $assets_uri . '/images/manifesto-engineering.jpg',
        'craft_s4_tab_label'         => '04. ACOUSTIC & QC BENCHMARK',
        'craft_s4_heading'           => '100% CAPACITANCE, IMPEDANCE & MICROPHONICS TESTED',
        'craft_s4_description'       => 'Before leaving our line, every assembly undergoes automated continuity, pF/m capacitance, high-pot dielectric insulation, and flex-noise microphonics verification.',
        'craft_s4_image'             => $assets_uri . '/images/hero-cable-1.jpg',

        // Benchmarks
        'benchmarks_heading'         => 'ACOUSTIC BENCHMARKS & APPLICATION STANDARDS',
        'bench_1_badge'              => '< 68 pF/m',
        'bench_1_caption'            => 'Ultra-Low Capacitance',
        'bench_1_quote'              => 'Switching our tracking room tie-lines and microphone looms to FIX THE NOISE dropped our noise floor noticeably—even across 25-meter balanced runs next to power conduits.',
        'bench_1_attribution'        => 'CHIEF ACOUSTIC & STUDIO INTEGRATION SPECIFICATIONS',
        'bench_2_badge'              => '> 98% SHIELD',
        'bench_2_caption'            => 'EMI / Dimmer Rejection',
        'bench_2_quote'              => 'On festival stages surrounded by LED walls and high-current dimmers, FTN Star-Quad XLR and multi-core snakes deliver dead-quiet preamps and survive nightly load-outs.',
        'bench_2_attribution'        => 'LIVE TOURING & STAGE PRODUCTION BENCHMARK',
        'bench_3_badge'              => '110Ω ± 2%',
        'bench_3_caption'            => 'Precision AES/EBU Clocking',
        'bench_3_quote'              => 'True 110-Ohm impedance consistency across long digital audio and DMX runs ensures zero word-clock jitter and rock-solid reliability in mobile broadcast racks.',
        'bench_3_attribution'        => 'BROADCAST & DIGITAL INTERCONNECT STANDARD',
        'bench_4_badge'              => '99.99% OFC',
        'bench_4_caption'            => 'Pure Transient Response',
        'bench_4_quote'              => 'Passive guitar pickups keep all their top-end chime and dynamic snap without handling noise or tangle memory on stage.',
        'bench_4_attribution'        => 'PROFESSIONAL INSTRUMENT & RIG ENGINEERING',

        // Karkhana
        'karkhana_slide_1_image'     => $assets_uri . '/images/hero-cable-2.jpg',
        'karkhana_slide_1_alt'       => 'FIX THE NOISE Studio Patchbay & Multi-Core Assembly Division',
        'karkhana_slide_2_image'     => $assets_uri . '/images/craft-shielding.jpg',
        'karkhana_slide_2_alt'       => 'FIX THE NOISE High-Speed Copper Braiding & Extrusion Line',
        'karkhana_eyebrow'           => 'CUSTOM OEM & B2B PRODUCTION',
        'karkhana_heading_1'         => 'FTN CABLE FOUNDRY &',
        'karkhana_heading_2'         => 'ACOUSTIC QC LAB',
        'karkhana_description'       => 'From custom-printed bulk OEM cable spools to laser-numbered studio patchbay looms and touring stage snakes, our engineering line builds to your exact capacitance, gauge, and connector tolerances.',
        'karkhana_tagline'           => 'PRECISION AUDIO MANUFACTURING.',
        'karkhana_cta'               => 'REQUEST OEM QUOTE →',

        // Footer
        'footer_logo'                => $assets_uri . '/ftn-logo.png',
        'footer_brand_name'          => 'FIX THE NOISE',
        'footer_brand_subtitle'      => 'PRO AUDIO CABLES',
        'footer_description'         => 'Precision-manufactured instrument, microphone, multi-core snake, and digital broadcast audio cables built to eliminate signal noise.',
        'footer_col2_heading'        => 'CABLE SERIES',
        'footer_prod_link_1'         => 'INSTRUMENT & GUITAR CABLES (1/4" TS)',
        'footer_prod_link_2'         => 'STAR-QUAD BALANCED XLR MICROPHONE',
        'footer_prod_link_3'         => 'MULTI-CORE STAGE SNAKES & LOOMS',
        'footer_prod_link_4'         => '110-OHM AES/EBU DIGITAL & DMX',
        'footer_prod_link_5'         => 'PEDALBOARD RIGHT-ANGLE PATCH KITS',
        'footer_prod_link_6'         => '100M / 300M BULK OEM MASTER SPOOLS',
        'footer_col3_heading_1'      => 'ENGINEERING',
        'footer_eng_link_1'          => '99.99% OXYGEN-FREE COPPER (OFC)',
        'footer_eng_link_2'          => 'DUAL-SHIELD NOISE REJECTION',
        'footer_eng_link_3'          => 'CUSTOM OEM & PRIVATE LABELING',
        'footer_col3_heading_2'      => 'B2B SUPPORT',
        'footer_sup_link_1'          => 'REQUEST B2B / DEALER PRICING',
        'footer_sup_link_2'          => 'DOWNLOAD TECHNICAL DATASHEETS',
        'footer_sup_link_3'          => 'CUSTOM LOOM CONFIGURATOR',
        'footer_sup_link_4'          => 'WARRANTY & ROHS COMPLIANCE',
        'footer_col4_heading'        => 'MANUFACTURING & OEM DESK',
        'footer_div_1_name'          => 'FTN Manufacturing & Extrusion Division',
        'footer_div_1_detail'        => 'High-Purity OFC Drawing, Rotary Braiding & Jacket Extrusion Line',
        'footer_div_1_spec'          => 'ISO & RoHS Compliant Production',
        'footer_div_2_name'          => 'FTN Custom Shop & Studio Loom Assembly',
        'footer_div_2_detail'        => 'Bespoke Multi-Core Snakes, Patchbays & Laser-Etched OEM Runs',
        'footer_div_2_spec'          => '100% Oscilloscope & Capacitance QC Tested',
        'footer_div_3_name'          => 'B2B Distribution & OEM Enquiries',
        'footer_div_3_detail'        => 'Bulk Master Spools, Dealer Accounts & System Integrator Supply',
        'footer_div_3_spec'          => 'Direct Factory Technical Support',
        'footer_copyright'           => 'COPYRIGHT © ' . gmdate( 'Y' ) . ' FIX THE NOISE (FTN) • PRO AUDIO MANUFACTURING',
        'footer_legal_1'             => 'ROHS & ISO STANDARDS',
        'footer_legal_2'             => 'OEM TERMS',
        'footer_legal_3'             => 'PRIVACY POLICY',

        // Drawers & Modals
        'search_placeholder'         => 'Search XLR, 1/4" TS, Star-Quad, Snake, AES/EBU...',
        'search_heading_default'     => 'FLAGSHIP CABLE SERIES',
        'search_heading_matching'    => 'MATCHING CABLE ASSEMBLIES',
        'spec_modal_bg'              => 'https://manamchocolate.com/cdn/shop/files/BG_Image.png?v=1747730226',
        'spec_modal_eyebrow'         => 'CUSTOM CABLE SPECIFICATION',
        'spec_modal_heading'         => 'Select Cable Length & Run Type',
        'spec_modal_desc_prefix'     => 'Configure your required length or OEM spool run for',
        'spec_modal_label'           => 'Required Length / Packaging',
        'spec_opt_1'                 => '3 Meters (Studio Lead)',
        'spec_opt_2'                 => '5 Meters (Stage Standard)',
        'spec_opt_3'                 => '10 Meters (Extended Run)',
        'spec_opt_4'                 => '100m Master OEM Spool',
        'spec_opt_5'                 => 'Custom Multi-Core Loom Length',
        'spec_modal_submit'          => 'ADD TO B2B ENQUIRY LIST',
        'cart_comp_heading'          => 'COMPLEMENTARY CABLES',
        'cart_title_prefix'          => 'B2B Quote List',
        'cart_empty_heading'         => 'Your B2B Quote List is empty',
        'cart_empty_desc'            => 'Select instrument cables, balanced XLR interconnects, stage snakes, or bulk OEM spools to request a custom factory quotation.',
        'cart_empty_btn'             => 'BROWSE CABLE SERIES',
        'cart_oem_heading'           => 'Need Custom OEM Jacket Printing or Laser-Etched Boots?',
        'cart_oem_desc'              => 'We offer private-label cable jacket marking, custom heat-shrink channel numbering, and custom connector pinouts.',
        'cart_oem_btn'               => 'CONFIGURE OEM',
        'cart_oem_image'             => $assets_uri . '/images/manifesto-engineering.jpg',
        'cart_oem_note_label'        => 'Custom OEM Printing / Connector Pinout Notes',
        'cart_oem_note_placeholder'  => 'E.g. Custom studio logo on heat-shrink, Neutrik black-gold connectors...',
        'cart_tier_heading'          => 'SUPPLY & PRODUCTION TIER',
        'cart_tier1_title'           => 'Studio / Integrator Direct Batch',
        'cart_tier1_sub1'            => '100% QC Sweep-Tested •',
        'cart_tier1_sub2'            => 'Includes Technical Datasheet',
        'cart_tier2_title'           => 'Bulk Distributor / Master Spool Run (100m – 5000m)',
        'cart_tier2_sub'             => 'Volume B2B tier pricing & custom OEM packaging',
        'cart_brief_add_text'        => 'Add project / studio brief',
        'cart_brief_placeholder'     => 'Describe your studio patchbay, stage snake length, or dealer volume requirements...',
        'cart_footer_note'           => 'Factory engineers respond with B2B pricing & capacitance test sheets within 24 hours.',
        'cart_submit_btn'            => 'SUBMIT B2B RFQ ENQUIRY',
        'b2b_modal_eyebrow'          => 'FIX THE NOISE • B2B & OEM DESK',
        'b2b_modal_heading'          => 'Request Factory Quotation',
        'b2b_modal_desc'             => 'Connect directly with our audio cable engineering team for bulk spools, custom multi-core snakes, or dealer pricing.',
        'b2b_company_placeholder'    => 'Studio / Company / Integrator Name',
        'b2b_email_placeholder'      => 'Business Email or Phone Number',
        'b2b_submit_btn'             => 'SEND B2B ENQUIRY',

        // Contact Settings
        'ftn_whatsapp_num'           => '',
        'ftn_contact_email'          => '',
    );

    // Add Navigation keys
    foreach ( ftn_get_default_nav_structure() as $i => $item ) {
        $defaults[ "nav_{$i}_label" ] = $item['label'];
        if ( ! empty( $item['children'] ) ) {
            foreach ( $item['children'] as $j => $sub ) {
                $defaults[ "nav_{$i}_sub_{$j}_label" ] = $sub['label'];
                if ( isset( $sub['badge'] ) ) {
                    $defaults[ "nav_{$i}_sub_{$j}_badge" ] = $sub['badge'];
                }
                if ( ! empty( $sub['children'] ) ) {
                    foreach ( $sub['children'] as $k => $leaf ) {
                        $defaults[ "nav_{$i}_sub_{$j}_leaf_{$k}_label" ] = $leaf;
                    }
                }
            }
        }
    }

    // Add Product keys
    foreach ( ftn_get_default_products_schema() as $pkey => $pdata ) {
        $defaults[ "prod_{$pkey}_title" ]           = $pdata['title'];
        $defaults[ "prod_{$pkey}_primary_image" ]   = $pdata['primary_image'];
        $defaults[ "prod_{$pkey}_hover_image" ]     = $pdata['hover_image'];
        $defaults[ "prod_{$pkey}_spec_badge" ]      = $pdata['spec_badge'];
        $defaults[ "prod_{$pkey}_shielding_tag" ]   = $pdata['shielding_tag'];
        $defaults[ "prod_{$pkey}_net_weight" ]      = $pdata['net_weight'];
        $defaults[ "prod_{$pkey}_price_formatted" ] = $pdata['price_formatted'];
        $defaults[ "prod_{$pkey}_sub_spec" ]        = $pdata['sub_spec'];
    }

    // Add Separate Collection Page Product keys
    foreach ( ftn_get_collection_page_products_schema() as $ckey => $cdata ) {
        $defaults[ "prod_{$ckey}_title" ]           = $cdata['title'];
        $defaults[ "prod_{$ckey}_primary_image" ]   = $cdata['primary_image'];
        $defaults[ "prod_{$ckey}_hover_image" ]     = $cdata['hover_image'];
        $defaults[ "prod_{$ckey}_net_weight" ]      = $cdata['net_weight'];
        $defaults[ "prod_{$ckey}_price_formatted" ] = $cdata['mrp_formatted'];
    }

    return $defaults;
}

/**
 * Retrieve a Customizer setting value with default fallback.
 */
function ftn_mod( $key ) {
    $defaults = ftn_get_customizer_defaults();
    $default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
    $val      = get_theme_mod( $key, $default );

    if ( '' === $val || false === $val || null === $val ) {
        $val = $default;
    }

    if ( is_numeric( $val ) && ( false !== strpos( $key, '_image' ) || false !== strpos( $key, '_logo' ) || false !== strpos( $key, '_video' ) || false !== strpos( $key, '_bg' ) ) ) {
        $resolved = wp_get_attachment_url( (int) $val );
        if ( $resolved ) {
            return $resolved;
        }
        return $default;
    }

    // Rewrite any saved theme asset URL from another domain/localhost to current live domain FTN_THEME_URI
    if ( is_string( $val ) && false !== strpos( $val, '/wp-content/themes/fix-the-noise/assets/' ) ) {
        $parts = explode( '/wp-content/themes/fix-the-noise/assets/', $val, 2 );
        if ( isset( $parts[1] ) ) {
            $val = FTN_THEME_URI . '/assets/' . $parts[1];
        }
    }

    return $val;
}

/**
 * Register clean Customizer Sidebar matching hcm-theme:
 * 1) All on-page text keys registered as settings (transport => 'postMessage')
 * 2) Section: 🖼️ Website Images & Media (Hero Video + all theme images)
 * 3) Section: 📞 WhatsApp & Contact Settings
 */
function ftn_customize_register( $wp_customize ) {
    $defaults = ftn_get_customizer_defaults();

    // Media controls displayed inside "Website Images & Media"
    $media_controls = array(
        'hero_video_url'         => array(
            'label' => __( 'Hero Background Video (MP4)', 'fix-the-noise' ),
            'type'  => 'video',
        ),
        'hero_poster_image'      => array(
            'label' => __( 'Hero Video Poster / Fallback Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'header_logo'            => array(
            'label' => __( 'Header Logo Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'footer_logo'            => array(
            'label' => __( 'Footer Logo Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'hero_s1_image'          => array(
            'label' => __( 'Hero Slide 1 Fallback Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'hero_s2_image'          => array(
            'label' => __( 'Hero Slide 2 Fallback Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'bento_instrument_image' => array(
            'label' => __( 'Bento Card 1: Instrument & Guitar Series', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'bento_multicore_image'  => array(
            'label' => __( 'Bento Card 2: Multi-Core & Stage Snakes', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'bento_microphone_image' => array(
            'label' => __( 'Bento Card 3: Balanced XLR & Microphone', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'bento_patch_image'      => array(
            'label' => __( 'Bento Card 4: Studio Patch, TRS & Digital', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'bento_pedalboard_image' => array(
            'label' => __( 'Bento Card 5: Pedalboard & Custom OEM Spools', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'manifesto_bg_image'     => array(
            'label' => __( 'Brand Manifesto Background Artwork', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'col_banner_image'       => array(
            'label' => __( 'Products Page Collection Banner (1800x446)', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'craft_s1_image'         => array(
            'label' => __( 'Manufacturing Craft Step 01 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'craft_s2_image'         => array(
            'label' => __( 'Manufacturing Craft Step 02 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'craft_s3_image'         => array(
            'label' => __( 'Manufacturing Craft Step 03 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'craft_s4_image'         => array(
            'label' => __( 'Manufacturing Craft Step 04 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'craft_parchment_bg'     => array(
            'label' => __( 'Craft Story Box Texture Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'karkhana_slide_1_image' => array(
            'label' => __( 'Cable Foundry Facility Slide 1 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'karkhana_slide_2_image' => array(
            'label' => __( 'Cable Foundry Facility Slide 2 Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'spec_modal_bg'          => array(
            'label' => __( 'Length Spec Modal Background Image', 'fix-the-noise' ),
            'type'  => 'image',
        ),
        'cart_oem_image'         => array(
            'label' => __( 'Quote Drawer OEM Card Thumbnail', 'fix-the-noise' ),
            'type'  => 'image',
        ),
    );

    foreach ( ftn_get_default_products_schema() as $pkey => $pdata ) {
        $media_controls[ "prod_{$pkey}_primary_image" ] = array(
            'label' => $pdata['label_prefix'] . ' — Primary Image',
            'type'  => 'image',
        );
        $media_controls[ "prod_{$pkey}_hover_image" ]   = array(
            'label' => $pdata['label_prefix'] . ' — Hover Image',
            'type'  => 'image',
        );
    }

    foreach ( ftn_get_collection_page_products_schema() as $ckey => $cdata ) {
        $media_controls[ "prod_{$ckey}_primary_image" ] = array(
            'label' => '📦 Products Page: ' . $cdata['label_prefix'] . ' — Image',
            'type'  => 'image',
        );
    }

    // 1. Register ALL text settings for postMessage sync to top Publish button (no sidebar text clutter)
    $contact_keys = array( 'ftn_whatsapp_num', 'ftn_contact_email' );
    foreach ( $defaults as $key => $default_val ) {
        if ( isset( $media_controls[ $key ] ) || in_array( $key, $contact_keys, true ) ) {
            continue;
        }
        $wp_customize->add_setting(
            $key,
            array(
                'default'           => $default_val,
                'type'              => 'theme_mod',
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_textarea_field',
            )
        );
    }

    // 2. Images & Media Section for Left Sidebar
    $wp_customize->add_section(
        'ftn_images_section',
        array(
            'title'       => __( '🖼️ Website Images & Media', 'fix-the-noise' ),
            'priority'    => 25,
            'description' => __( 'Click any image or hero video on the page to change it directly from your computer or WordPress Media Library.', 'fix-the-noise' ),
        )
    );

    foreach ( $media_controls as $media_key => $cfg ) {
        $wp_customize->add_setting(
            $media_key,
            array(
                'default'           => isset( $defaults[ $media_key ] ) ? $defaults[ $media_key ] : '',
                'type'              => 'theme_mod',
                'transport'         => 'postMessage',
                'sanitize_callback' => 'esc_url_raw',
            )
        );

        if ( 'video' === $cfg['type'] ) {
            $wp_customize->add_control(
                new WP_Customize_Upload_Control(
                    $wp_customize,
                    $media_key,
                    array(
                        'label'    => $cfg['label'],
                        'section'  => 'ftn_images_section',
                        'settings' => $media_key,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                new WP_Customize_Image_Control(
                    $wp_customize,
                    $media_key,
                    array(
                        'label'    => $cfg['label'],
                        'section'  => 'ftn_images_section',
                        'settings' => $media_key,
                    )
                )
            );
        }
    }

    // 3. Clean left sidebar: WhatsApp & Contact Settings
    $wp_customize->add_section(
        'ftn_contact_settings',
        array(
            'title'    => __( '📞 WhatsApp & Contact Settings', 'fix-the-noise' ),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting(
        'ftn_whatsapp_num',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'transport'         => 'postMessage',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    $wp_customize->add_control(
        'ftn_whatsapp_num',
        array(
            'label'   => __( 'WhatsApp Number (e.g. 919999999999)', 'fix-the-noise' ),
            'section' => 'ftn_contact_settings',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'ftn_contact_email',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'transport'         => 'postMessage',
            'sanitize_callback' => 'sanitize_email',
        )
    );
    $wp_customize->add_control(
        'ftn_contact_email',
        array(
            'label'   => __( 'Contact Email', 'fix-the-noise' ),
            'section' => 'ftn_contact_settings',
            'type'    => 'email',
        )
    );
}
add_action( 'customize_register', 'ftn_customize_register' );

/**
 * Enqueue Customizer Direct On-Page Visual Editor in Preview Iframe
 */
function ftn_customize_preview_js() {
    wp_enqueue_script(
        'ftn-inline-editor',
        FTN_THEME_URI . '/assets/js/customize-preview.js',
        array( 'customize-preview', 'ftn-theme-script' ),
        FTN_THEME_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'ftn_customize_preview_js' );

/**
 * Inject 1-Click Page Switcher (Homepage vs Products Page) into Customizer Left Sidebar
 */
function ftn_customize_controls_page_switcher() {
    $home_url     = esc_url( home_url( '/' ) );
    $products_url = esc_url( ftn_products_page_url() );
    ?>
    <script>
    (function() {
        if (typeof wp === 'undefined' || !wp.customize) return;
        wp.customize.bind('ready', function() {
            var infoSection = document.getElementById('customize-info');
            if (!infoSection || document.getElementById('ftn-sidebar-page-switcher')) return;

            var box = document.createElement('div');
            box.id = 'ftn-sidebar-page-switcher';
            box.style.cssText = 'padding:12px 15px;background:#121212;color:#fff;border-bottom:2px solid #00b9e4;';
            box.innerHTML =
                '<div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#00b9e4;margin-bottom:8px;">📄 Select Page to Edit Live:</div>' +
                '<div style="display:flex;gap:8px;">' +
                    '<button type="button" id="ftn-cust-go-home" class="button" style="flex:1;background:#282828;color:#fff;border-color:#444;font-weight:600;">🏠 Homepage</button>' +
                    '<button type="button" id="ftn-cust-go-products" class="button" style="flex:1;background:#D3322A;color:#fff;border-color:#D3322A;font-weight:600;">🔌 Products Page</button>' +
                '</div>';

            infoSection.parentNode.insertBefore(box, infoSection.nextSibling);

            var btnHome = document.getElementById('ftn-cust-go-home');
            var btnProds = document.getElementById('ftn-cust-go-products');
            var homeUrl = <?php echo wp_json_encode( $home_url ); ?>;
            var prodsUrl = <?php echo wp_json_encode( $products_url ); ?>;

            function updateActiveButtons(url) {
                var isProd = url && (url.indexOf('view=products') !== -1 || url.indexOf('/products') !== -1);
                if (btnHome && btnProds) {
                    btnHome.style.background = isProd ? '#282828' : '#D3322A';
                    btnHome.style.borderColor = isProd ? '#444' : '#D3322A';
                    btnProds.style.background = isProd ? '#D3322A' : '#282828';
                    btnProds.style.borderColor = isProd ? '#D3322A' : '#444';
                }
            }

            if (wp.customize.previewer && wp.customize.previewer.previewUrl) {
                updateActiveButtons(wp.customize.previewer.previewUrl.get());
                wp.customize.previewer.previewUrl.bind(updateActiveButtons);
            }

            if (btnHome) {
                btnHome.addEventListener('click', function() {
                    if (wp.customize.previewer && wp.customize.previewer.previewUrl) {
                        wp.customize.previewer.previewUrl.set(homeUrl);
                    }
                });
            }
            if (btnProds) {
                btnProds.addEventListener('click', function() {
                    if (wp.customize.previewer && wp.customize.previewer.previewUrl) {
                        wp.customize.previewer.previewUrl.set(prodsUrl);
                    }
                });
            }
        });
    })();
    </script>
    <?php
}
add_action( 'customize_controls_print_footer_scripts', 'ftn_customize_controls_page_switcher' );

