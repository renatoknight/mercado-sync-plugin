<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_Manager {

    public function __construct() {
        add_action( 'admin_post_mercado_sync_run_ml_to_woo', [ $this, 'run_sync_ml_to_woo' ] );
    }

    public function run_sync_ml_to_woo() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die('Sem permissão');
        }

        // garante token válido
        if ( class_exists('Mercado_Sync_OAuth_Handler') ) {
            Mercado_Sync_OAuth_Handler::refresh_token_if_needed();
        }

        mercado_sync_log('Iniciando sincronização ML → Woo');

        $items = Mercado_Sync_API_MercadoLivre::get_items_by_user(50);
        mercado_sync_log('Itens encontrados no ML', ['count' => count($items)]);

        foreach ( $items as $item_id ) {
            $details = Mercado_Sync_API_MercadoLivre::get_item_details( $item_id );
            if ( ! $details ) {
                mercado_sync_log('Detalhes do item vazios', ['item_id' => $item_id]);
                continue;
            }

            // usa seller_custom_field como SKU (mapeamento comum). Ajuste se necessário.
            $sku = isset( $details['seller_custom_field'] ) ? $details['seller_custom_field'] : '';
            $available = isset( $details['available_quantity'] ) ? intval( $details['available_quantity'] ) : null;

            if ( ! $sku ) {
                mercado_sync_log('Item sem seller_custom_field (SKU) pulado', ['item_id' => $item_id]);
                continue;
            }

            if ( $available === null ) {
                mercado_sync_log('Item sem available_quantity', ['item_id' => $item_id, 'sku' => $sku]);
                continue;
            }

            $product_id = Mercado_Sync_API_WooCommerce::find_product_by_sku( $sku );
            if ( ! $product_id ) {
                mercado_sync_log('Produto Woo não encontrado para SKU', ['sku' => $sku, 'item_id' => $item_id]);
                continue;
            }

            $ok = Mercado_Sync_API_WooCommerce::update_stock_by_sku( $sku, $available );
            mercado_sync_log('Atualização estoque', ['sku' => $sku, 'item_id' => $item_id, 'available' => $available, 'success' => $ok]);
        }

        wp_redirect( admin_url( 'admin.php?page=mercado-sync-settings&sync=ml-to-woo-done' ) );
        exit;
    }
}
