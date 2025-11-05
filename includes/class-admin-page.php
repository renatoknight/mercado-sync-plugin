<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_Admin_Page {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    public function register_menu() {
        add_menu_page(
            'Mercado Sync',
            'Mercado Sync',
            'manage_options',
            'mercado-sync-settings',
            [ $this, 'render_page' ],
            'dashicons-update-alt'
        );
    }

    public function register_settings() {
        register_setting( 'mercado_sync_options', 'mercado_sync_client_id' );
        register_setting( 'mercado_sync_options', 'mercado_sync_client_secret' );
        register_setting( 'mercado_sync_options', 'mercado_sync_access_token' );
        register_setting( 'mercado_sync_options', 'mercado_sync_refresh_token' );
        register_setting( 'mercado_sync_options', 'mercado_sync_token_expires' );
    }

    public function render_page() {
        include MERCADO_SYNC_PATH . 'templates/admin-settings.php';
    }
}
