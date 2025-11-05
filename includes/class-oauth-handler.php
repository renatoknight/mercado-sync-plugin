<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_OAuth_Handler {

    const AUTH_URL   = 'https://auth.mercadolibre.com.ar/authorization';
    const TOKEN_URL  = 'https://api.mercadolibre.com/oauth/token';

    public function __construct() {
        add_action( 'admin_init', [ $this, 'maybe_handle_oauth_callback' ] );
    }

    public static function get_auth_url() {
        $client_id     = get_option( 'mercado_sync_client_id' );
        $redirect_uri  = urlencode( admin_url( 'admin.php?page=mercado-sync-settings' ) );
        return self::AUTH_URL . "?response_type=code&client_id={$client_id}&redirect_uri={$redirect_uri}";
    }

    public function maybe_handle_oauth_callback() {
        if ( ! isset( $_GET['code'] ) || ! isset( $_GET['page'] ) || $_GET['page'] !== 'mercado-sync-settings' ) {
            return;
        }

        if ( ! current_user_can('manage_options') ) return;

        $client_id     = get_option( 'mercado_sync_client_id' );
        $client_secret = get_option( 'mercado_sync_client_secret' );
        $redirect_uri  = admin_url( 'admin.php?page=mercado-sync-settings' );

        $response = wp_remote_post( self::TOKEN_URL, [
            'body' => [
                'grant_type'    => 'authorization_code',
                'client_id'     => $client_id,
                'client_secret' => $client_secret,
                'code'          => sanitize_text_field($_GET['code']),
                'redirect_uri'  => $redirect_uri,
            ]
        ]);

        $data = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $data['access_token'] ) ) {
            update_option( 'mercado_sync_access_token', $data['access_token'] );
            update_option( 'mercado_sync_refresh_token', $data['refresh_token'] );
            update_option( 'mercado_sync_token_expires', time() + intval($data['expires_in']) );
            add_action( 'admin_notices', function() {
                echo '<div class="notice notice-success"><p><strong>Conta Mercado Livre conectada com sucesso!</strong></p></div>';
            });
        } else {
            mercado_sync_log( 'OAuth callback falhou', $data );
            add_action( 'admin_notices', function() {
                echo '<div class="notice notice-error"><p><strong>Falha na autenticação com o Mercado Livre. Verifique Client ID/Secret e Redirect URI.</strong></p></div>';
            });
        }
    }

    public static function refresh_token_if_needed() {
        $expires = get_option( 'mercado_sync_token_expires' );
        if ( ! $expires || time() < $expires - 300 ) return; // se ainda estiver válido, não atualiza

        $refresh_token = get_option( 'mercado_sync_refresh_token' );
        $client_id     = get_option( 'mercado_sync_client_id' );
        $client_secret = get_option( 'mercado_sync_client_secret' );

        if ( ! $refresh_token || ! $client_id || ! $client_secret ) return;

        $response = wp_remote_post( self::TOKEN_URL, [
            'body' => [
                'grant_type'    => 'refresh_token',
                'client_id'     => $client_id,
                'client_secret' => $client_secret,
                'refresh_token' => $refresh_token,
            ]
        ]);

        $data = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $data['access_token'] ) ) {
            update_option( 'mercado_sync_access_token', $data['access_token'] );
            if ( isset( $data['refresh_token'] ) ) {
                update_option( 'mercado_sync_refresh_token', $data['refresh_token'] );
            }
            if ( isset( $data['expires_in'] ) ) {
                update_option( 'mercado_sync_token_expires', time() + intval($data['expires_in']) );
            }
        } else {
            mercado_sync_log( 'Falha ao renovar token', $data );
        }
    }
}
