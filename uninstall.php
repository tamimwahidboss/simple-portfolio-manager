<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// delete options
delete_option( 'spm_settings' );

// optionally: remove postmeta and posts (comment out if you prefer to keep content)
$posts = get_posts( array( 'post_type' => 'portfolio', 'numberposts' => -1, 'post_status' => 'any' ) );
if ( $posts ) {
    foreach ( $posts as $p ) {
        wp_delete_post( $p->ID, true );
    }
}
