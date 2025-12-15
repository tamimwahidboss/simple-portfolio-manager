<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Simple helper: return option with defaults
 */
function spm_get_settings() {
    $defaults = array(
        'items_per_page' => 6,
        'enable_category_filter' => 0,
    );
    $opts = get_option( 'spm_settings', array() );
    return wp_parse_args( $opts, $defaults );
}