<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register portfolio CPT and category taxonomy
 */
function spm_register_post_type() {
    $labels = array(
        'name'               => __( 'Portfolios', 'simple-portfolio-manager' ),
        'singular_name'      => __( 'Portfolio', 'simple-portfolio-manager' ),
        'menu_name'          => __( 'Portfolio', 'simple-portfolio-manager' ),
        'name_admin_bar'     => __( 'Portfolio', 'simple-portfolio-manager' ),
        'add_new_item'       => __( 'Add New', 'simple-portfolio-manager' ),
        'edit_item'          => __( 'Edit Portfolio', 'simple-portfolio-manager' ),
    );

    $supports = array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'portfolio' ),
        'supports'           => $supports,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-portfolio',
        'capability_type'    => 'post',
    );

    register_post_type( 'portfolio', $args );

    // taxonomy: portfolio_category
    $tax_labels = array(
        'name'              => __( 'Categories', 'simple-portfolio-manager' ),
        'singular_name'     => __( 'Category', 'simple-portfolio-manager' ),
        'search_items'      => __( 'Search Categories', 'simple-portfolio-manager' ),
        'all_items'         => __( 'All Categories', 'simple-portfolio-manager' ),
        'edit_item'         => __( 'Edit Category', 'simple-portfolio-manager' ),
        'add_new_item'      => __( 'Add New Category', 'simple-portfolio-manager' ),
    );

    $tax_args = array(
        'hierarchical'      => true,
        'labels'            => $tax_labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'portfolio-category' ),
    );

    register_taxonomy( 'portfolio_category', array( 'portfolio' ), $tax_args );
}
add_action( 'init', 'spm_register_post_type' );
