<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function mercado_sync_log( $message, $data = null ) {
    $upload_dir = wp_upload_dir();
    $log_file = trailingslashit( $upload_dir['basedir'] ) . 'mercado-sync.log';
    $entry = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    if ( $data !== null ) {
        if ( is_array($data) || is_object($data) ) {
            $entry .= ' | ' . json_encode($data, JSON_UNESCAPED_UNICODE);
        } else {
            $entry .= ' | ' . $data;
        }
    }
    $entry .= PHP_EOL;
    @file_put_contents( $log_file, $entry, FILE_APPEND );
}
