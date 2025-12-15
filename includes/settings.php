<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function spm_register_settings() {
    register_setting( 'spm_settings_group', 'spm_settings', 'spm_sanitize_settings' );

    add_settings_section(
        'spm_main_section',
        __( 'Simple Portfolio Settings', 'simple-portfolio-manager' ),
        function() { echo '<p>' . esc_html__( 'Configure the portfolio display options.', 'simple-portfolio-manager' ) . '</p>'; },
        'spm_settings_page'
    );

    add_settings_field(
        'items_per_page',
        __( 'Items per page', 'simple-portfolio-manager' ),
        'spm_items_per_page_field_cb',
        'spm_settings_page',
        'spm_main_section'
    );

    add_settings_field(
        'enable_category_filter',
        __( 'Enable category filter (front-end)', 'simple-portfolio-manager' ),
        'spm_enable_category_filter_cb',
        'spm_settings_page',
        'spm_main_section'
    );
}
add_action( 'admin_init', 'spm_register_settings' );

function spm_items_per_page_field_cb() {
    $opts = get_option( 'spm_settings', array() );
    $value = isset( $opts['items_per_page'] ) ? absint( $opts['items_per_page'] ) : 6;
    echo '<input type="number" min="1" name="spm_settings[items_per_page]" value="' . esc_attr( $value ) . '" />';
}

function spm_enable_category_filter_cb() {
    $opts = get_option( 'spm_settings', array() );
    $checked = ! empty( $opts['enable_category_filter'] ) ? 'checked' : '';
    echo '<input type="checkbox" name="spm_settings[enable_category_filter]" value="1" ' . $checked . ' />';
}

function spm_sanitize_settings( $input ) {
    $out = array();
    $out['items_per_page'] = isset( $input['items_per_page'] ) ? absint( $input['items_per_page'] ) : 6;
    $out['enable_category_filter'] = ! empty( $input['enable_category_filter'] ) ? 1 : 0;
    return $out;
}

function spm_add_settings_menu() {
    add_submenu_page(
        'edit.php?post_type=portfolio',
        __( 'SPM Settings', 'simple-portfolio-manager' ),
        __( 'Settings', 'simple-portfolio-manager' ),
        'manage_options',
        'spm-settings',
        'spm_settings_page_html'
    );
}
add_action( 'admin_menu', 'spm_add_settings_menu' );

function spm_settings_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Simple Portfolio Settings', 'simple-portfolio-manager' ); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields( 'spm_settings_group' );
            do_settings_sections( 'spm_settings_page' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}


