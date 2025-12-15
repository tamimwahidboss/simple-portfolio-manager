<?php
/*
Plugin Name: Simple Portfolio Manager
Plugin URI:  https://example.com/simple-portfolio-manager
Description: Lightweight portfolio manager: CPT, categories, meta fields, shortcode, grid and pagination.
Version:     1.0.0
Author:      Your Name
Text Domain: simple-portfolio-manager
Domain Path: /languages
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SPM_VERSION', '1.0.0' );
define( 'SPM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SPM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/* Include required files */
require_once SPM_PLUGIN_DIR . 'includes/helpers.php';
require_once SPM_PLUGIN_DIR . 'includes/cpt.php';
require_once SPM_PLUGIN_DIR . 'includes/meta-boxes.php';
require_once SPM_PLUGIN_DIR . 'includes/shortcode.php';
require_once SPM_PLUGIN_DIR . 'includes/settings.php';

/* Enqueue frontend styles */
function spm_enqueue_frontend_assets() {
    wp_enqueue_style( 'spm-frontend', SPM_PLUGIN_URL . 'assets/css/spm-frontend.css', array(), SPM_VERSION );
}
add_action( 'wp_enqueue_scripts', 'spm_enqueue_frontend_assets' );

/* Activation: flush rewrite rules */
function spm_activate() {
    spm_register_post_type(); // ensure CPT is registered
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'spm_activate' );

/* Deactivation: flush rules */
function spm_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'spm_deactivate' );
