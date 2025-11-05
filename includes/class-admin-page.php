<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_Admin_Page {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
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
        register_setting( 'mercado_sync_options', 'mercado_sync_batch_size' );
    }

    public function enqueue_assets( $hook ) {
        if ( $hook !== 'toplevel_page_mercado-sync-settings' ) return;
        wp_enqueue_script( 'mercado-sync-admin', MERCADO_SYNC_URL . 'assets/js/admin.js', array('jquery'), '1.0', true );
        wp_localize_script( 'mercado-sync-admin', 'mercadoSync', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mercado_sync_nonce'),
            'batch_size' => get_option('mercado_sync_batch_size', 200)
        ) );
        wp_enqueue_style( 'mercado-sync-admin-css', MERCADO_SYNC_URL . 'assets/css/admin.css' );
    }

    public function render_page() {
        include MERCADO_SYNC_PATH . 'templates/admin-settings.php';
    }
}
