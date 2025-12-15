<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function spm_add_meta_boxes() {
    add_meta_box(
        'spm_portfolio_meta',
        __( 'Portfolio Details', 'simple-portfolio-manager' ),
        'spm_portfolio_meta_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'spm_add_meta_boxes' );

function spm_portfolio_meta_callback($post) {
    // nonce
    wp_nonce_field( 'spm_save_portfolio_meta', 'spm_portfolio_meta_nonce' );

    $project_client = get_post_meta( $post->ID, '_project_client', true );
    $project_name = get_post_meta( $post->ID, '_project_name', true );
    $project_service = get_post_meta( $post->ID, '_project_service', true );
    $project_url = get_post_meta( $post->ID, '_project_url', true );
    $project_date = get_post_meta( $post->ID, '_project_date', true );

    // Client field
    echo '<p>';
    echo '<label for="spm_project_client" >' . esc_html_e( 'Clients', 'simple-portfolio-manager' ) . '</label><br>';
    echo '<input type="text" name="spm_project_client" id="spm_project_client" value="'.esc_attr( $project_client ).'" style="width:50%;" />';
    echo '</p>';

    // Project field
    echo '<p>';
    echo '<label for="spm_project_name" >' . esc_html_e( 'Project', 'simple-portfolio-manager' ) . '</label><br>';
    echo '<input type="text" name="spm_project_name" id="spm_project_name" value="'.esc_attr( $project_name ).'" style="width:50%;" />';
    echo '</p>';

    // Service Type
    echo '<p>';
    echo '<label for="spm_project_service" >' . esc_html_e( 'Service', 'simple-portfolio-manager' ) . '</label><br>';
    echo '<input type="text" name="spm_project_service" id="spm_project_service" value="'.esc_attr( $project_service ).'" style="width:50%;" />';
    echo '</p>';

    // Live url
    echo '<p>';
    echo '<label for="spm_project_url" >' . esc_html_e( 'Project URL', 'simple-portfolio-manager' ) . '</label><br>';
    echo '<input type="url" name="spm_project_url" id="spm_project_url" value="'.esc_attr( $project_url ).'" style="width:50%;" />';
    echo '</p>';

    // Date
    echo '<p>';
    echo '<label for="spm_project_date" >' . esc_html_e( 'Date', 'simple-portfolio-manager' ) . '</label><br>';
    echo '<input type="date" name="spm_project_date" id="spm_project_date" value="'.esc_attr( $project_date ).'" style="width:50%;" />';
    echo '</p>';



}

function spm_save_portfolio_meta( $post_id ) {
    // Verify nonce
    if ( ! isset( $_POST['spm_portfolio_meta_nonce'] ) || ! wp_verify_nonce( $_POST['spm_portfolio_meta_nonce'], 'spm_save_portfolio_meta' ) ) {
        return $post_id;
    }

    // Autosave check
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }

    // Permission check
    if ( isset( $_POST['post_type'] ) && 'portfolio' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }
    }

    // Sanitize and save fields
    if ( isset( $_POST['spm_project_client'] ) ) {
        update_post_meta( $post_id, '_project_client', sanitize_text_field( wp_unslash( $_POST['spm_project_client'] ) ) );
    }

    if ( isset( $_POST['spm_project_name'] ) ) {
        update_post_meta( $post_id, '_project_name', sanitize_text_field( wp_unslash( $_POST['spm_project_name'] ) ) );
    }

    if ( isset( $_POST['spm_project_service'] ) ) {
        update_post_meta( $post_id, '_project_service', sanitize_text_field( wp_unslash( $_POST['spm_project_service'] ) ) );
    }

    if ( isset( $_POST['spm_project_url'] ) ) {
        update_post_meta( $post_id, '_project_url',  esc_url_raw( wp_unslash( $_POST['spm_project_url'] ) ) );
    }

    if ( isset( $_POST['spm_project_date'] ) ) {
        update_post_meta( $post_id, '_project_date', sanitize_text_field( wp_unslash( $_POST['spm_project_date'] ) ) );
    }
}
add_action( 'save_post', 'spm_save_portfolio_meta' );