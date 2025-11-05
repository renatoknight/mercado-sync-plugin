<?php
/**
 * Plugin Name: Mercado Sync for WooCommerce
 * Description: Integra produtos e pedidos entre WooCommerce e Mercado Livre. (sincronização ML → Woo incluída)
 * Version: 1.1.0
 * Author: Renato de Jesus
 * Text Domain: mercado-sync-plugin
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MERCADO_SYNC_PATH', plugin_dir_path( __FILE__ ) );
define( 'MERCADO_SYNC_URL', plugin_dir_url( __FILE__ ) );

require_once MERCADO_SYNC_PATH . 'includes/helpers.php';
require_once MERCADO_SYNC_PATH . 'includes/class-api-mercadolivre.php';
require_once MERCADO_SYNC_PATH . 'includes/class-api-woocommerce.php';
require_once MERCADO_SYNC_PATH . 'includes/class-sync-manager.php';
require_once MERCADO_SYNC_PATH . 'includes/class-admin-page.php';
require_once MERCADO_SYNC_PATH . 'includes/class-oauth-handler.php';

add_action( 'plugins_loaded', function() {
    // Inicializa handlers principais
    if ( class_exists('Mercado_Sync_OAuth_Handler') ) {
        new Mercado_Sync_OAuth_Handler();
    }
    if ( class_exists('Mercado_Sync_Admin_Page') ) {
        new Mercado_Sync_Admin_Page();
    }
    if ( class_exists('Mercado_Sync_Manager') ) {
        new Mercado_Sync_Manager();
    }
});
