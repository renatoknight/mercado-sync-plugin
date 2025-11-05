<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_API_MercadoLivre {

    const BASE_URL = 'https://api.mercadolibre.com';

    private static function get_headers() {
        $token = get_option('mercado_sync_access_token');
        $headers = [ 'Content-Type' => 'application/json' ];
        if ( $token ) $headers['Authorization'] = 'Bearer ' . $token;
        return $headers;
    }

    public static function get_user_id() {
        $response = wp_remote_get( self::BASE_URL . '/users/me', [ 'headers' => self::get_headers(), 'timeout' => 20 ] );
        if ( is_wp_error($response) ) {
            mercado_sync_log('Erro users/me', $response->get_error_message());
            return null;
        }
        $data = json_decode( wp_remote_retrieve_body( $response ), true );
        return $data['id'] ?? null;
    }

    public static function get_items_page( $user_id, $offset = 0, $limit = 200 ) {
        $url = self::BASE_URL . "/users/{$user_id}/items/search?offset={$offset}&limit={$limit}";
        $response = wp_remote_get( $url, [ 'headers' => self::get_headers(), 'timeout' => 30 ] );
        if ( is_wp_error($response) ) {
            mercado_sync_log('Erro get_items_page', $response->get_error_message());
            return [];
        }
        $data = json_decode( wp_remote_retrieve_body( $response ), true );
        return $data['results'] ?? [];
    }

    public static function get_item_details( $item_id ) {
        $url = self::BASE_URL . "/items/{$item_id}";
        $response = wp_remote_get( $url, [ 'headers' => self::get_headers(), 'timeout' => 30 ] );
        if ( is_wp_error($response) ) {
            mercado_sync_log('Erro get_item_details', $response->get_error_message());
            return null;
        }
        return json_decode( wp_remote_retrieve_body( $response ), true );
    }
}
