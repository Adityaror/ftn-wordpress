<?php
/**
 * Main Index Fallback Template
 * Loads the FIX THE NOISE Front Page layout by default so the exact UI appears
 * regardless of WordPress Reading Settings (Latest Posts vs Static Front Page).
 *
 * @package FixTheNoise
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require get_template_directory() . '/front-page.php';
