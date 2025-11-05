<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_API_MercadoLivre {

    const BASE_URL = 'https://api.mercadolibre.com';

    private static function get_headers() {
        $token = get_option('mercado_sync_access_token');
        $headers = [
            'Content-Type' => 'application/json',
        ];
        if ( $token ) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }
        return $headers;
    }

    public static function get_user_id() {
        $response = wp_remote_get( self::BASE_URL . '/users/me', [
            'headers' => self::get_headers(),
            'timeout' => 20
        ] );

        if ( is_wp_error( $response ) ) {
            mercado_sync_log('Erro ao obter usuário ML', $response->get_error_message());
            return null;
        }

        $data = json_decode( wp_remote_retrieve_body( $response ), true );
        if ( isset( $data['id'] ) ) return $data['id'];
        mercado_sync_log('Resposta inesperada /users/me', $data);
        return null;
    }

    public static function get_items_by_user( $limit = 50 ) {
        $user_id = self::get_user_id();
        if ( ! $user_id ) return [];

        $results = [];
        $offset = 0;
        // paginação simples para pegar vários resultados se necessário
        do {
            $url = self::BASE_URL . "/users/{$user_id}/items/search?limit={$limit}&offset={$offset}";
            $response = wp_remote_get( $url, [ 'headers' => self::get_headers(), 'timeout' => 20 ] );
            if ( is_wp_error( $response ) ) {
                mercado_sync_log('Erro ao buscar items do usuário', $response->get_error_message());
                break;
            }
            $data = json_decode( wp_remote_retrieve_body( $response ), true );
            if ( isset( $data['results'] ) && is_array( $data['results'] ) ) {
                $results = array_merge( $results, $data['results'] );
                $offset += $limit;
                // interrompe se menos do que o limite retornado (última página)
                if ( count( $data['results'] ) < $limit ) break;
            } else {
                break;
            }
        } while ( false );

        return $results;
    }

    public static function get_item_details( $item_id ) {
        if ( ! $item_id ) return null;
        $url = self::BASE_URL . "/items/{$item_id}";
        $response = wp_remote_get( $url, [ 'headers' => self::get_headers(), 'timeout' => 20 ] );
        if ( is_wp_error( $response ) ) {
            mercado_sync_log('Erro ao obter detalhes do item', $response->get_error_message());
            return null;
        }
        $data = json_decode( wp_remote_retrieve_body( $response ), true );
        return $data;
    }
}
