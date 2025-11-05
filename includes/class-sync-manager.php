<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_Manager {

    private $limit_per_batch;

    public function __construct() {
        $this->limit_per_batch = intval( get_option('mercado_sync_batch_size', 200) );
        add_action( 'wp_ajax_mercado_sync_start', [ $this, 'ajax_start' ] );
        add_action( 'wp_ajax_mercado_sync_process_batch', [ $this, 'ajax_process_batch' ] );
        add_action( 'wp_ajax_mercado_sync_stop', [ $this, 'ajax_stop' ] );
        add_action( 'wp_ajax_mercado_sync_status', [ $this, 'ajax_status' ] );
    }

    private function ensure_user_id() {
        $user_id = get_option('mercado_sync_user_id');
        if ( $user_id ) return $user_id;
        $user_id = Mercado_Sync_API_MercadoLivre::get_user_id();
        if ( $user_id ) update_option('mercado_sync_user_id', $user_id);
        return $user_id;
    }

    public function ajax_start() {
        if ( ! current_user_can('manage_options') ) wp_send_json_error('Sem permissão', 403);
        check_ajax_referer('mercado_sync_nonce', 'nonce');

        $force = isset($_POST['force']) && $_POST['force'] === '1';
        if ( get_option('mercado_sync_running') && ! $force ) {
            wp_send_json_error('Já em execução', 409);
        }

        update_option('mercado_sync_running', 1);
        update_option('mercado_sync_offset', 0);
        update_option('mercado_sync_total_processed', 0);
        update_option('mercado_sync_last_message', 'Sincronização iniciada');
        mercado_sync_log('Iniciando sincronização ML → Woo');
        wp_send_json_success('Iniciado');
    }

    public function ajax_stop() {
        if ( ! current_user_can('manage_options') ) wp_send_json_error('Sem permissão', 403);
        check_ajax_referer('mercado_sync_nonce', 'nonce');
        update_option('mercado_sync_running', 0);
        update_option('mercado_sync_last_message', 'Sincronização parada pelo usuário');
        mercado_sync_log('Sincronização parada pelo usuário');
        wp_send_json_success('Parado');
    }

    public function ajax_status() {
        if ( ! current_user_can('manage_options') ) wp_send_json_error('Sem permissão', 403);
        check_ajax_referer('mercado_sync_nonce', 'nonce');
        $running = get_option('mercado_sync_running', 0);
        $offset = get_option('mercado_sync_offset', 0);
        $processed = get_option('mercado_sync_total_processed', 0);
        $last = get_option('mercado_sync_last_message', '');
        $total_items = get_option('mercado_sync_total_items', null);
        wp_send_json_success([
            'running' => (bool)$running,
            'offset' => intval($offset),
            'processed' => intval($processed),
            'last_message' => $last,
            'total_items' => $total_items
        ]);
    }

    public function ajax_process_batch() {
        if ( ! current_user_can('manage_options') ) wp_send_json_error('Sem permissão', 403);
        check_ajax_referer('mercado_sync_nonce', 'nonce');

        if ( ! get_option('mercado_sync_running') ) {
            wp_send_json_error('Não está em execução', 409);
        }

        $user_id = $this->ensure_user_id();
        if ( ! $user_id ) {
            update_option('mercado_sync_last_message', 'Não foi possível obter user_id do Mercado Livre');
            wp_send_json_error('Erro user_id', 500);
        }

        $offset = intval( get_option('mercado_sync_offset', 0) );
        $limit = $this->limit_per_batch;
        $items = Mercado_Sync_API_MercadoLivre::get_items_page($user_id, $offset, $limit);
        update_option('mercado_sync_last_message', 'Processando lote offset=' . $offset . ' limit=' . $limit);
        mercado_sync_log('Processando lote', ['offset' => $offset, 'count' => count($items)]);

        if ( empty($items) ) {
            update_option('mercado_sync_running', 0);
            update_option('mercado_sync_last_message', 'Sincronização concluída');
            mercado_sync_log('Sincronização concluída');
            wp_send_json_success(['finished' => true]);
        }

        $processed_in_batch = 0;
        foreach ( $items as $item_id ) {
            if ( ! get_option('mercado_sync_running') ) break;
            $details = Mercado_Sync_API_MercadoLivre::get_item_details( $item_id );
            if ( ! $details ) {
                mercado_sync_log('Detalhes vazios', ['item_id' => $item_id]);
                continue;
            }
            $sku = isset($details['seller_custom_field']) ? $details['seller_custom_field'] : '';
            if ( ! $sku ) {
                mercado_sync_log('Item sem seller_custom_field (SKU) pulado', ['item_id' => $item_id]);
                continue;
            }
            $available = isset($details['available_quantity']) ? intval($details['available_quantity']) : null;
            if ( $available === null ) {
                mercado_sync_log('Item sem available_quantity', ['item_id' => $item_id, 'sku' => $sku]);
                continue;
            }
            $ok = Mercado_Sync_API_WooCommerce::update_stock_by_sku( $sku, $available );
            mercado_sync_log('Atualização estoque', ['sku' => $sku, 'item_id' => $item_id, 'available' => $available, 'success' => $ok]);
            $processed_in_batch++;
            $total_processed = intval(get_option('mercado_sync_total_processed',0)) + 1;
            update_option('mercado_sync_total_processed', $total_processed);
            update_option('mercado_sync_last_message', 'Último SKU processado: ' . $sku);
        }

        $new_offset = $offset + max( count($items), $limit );
        update_option('mercado_sync_offset', $new_offset);

        wp_send_json_success([ 'finished' => false, 'processed' => $processed_in_batch, 'next_offset' => $new_offset ]);
    }
}
