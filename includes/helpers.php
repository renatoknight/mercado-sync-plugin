<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function mercado_sync_log( $message, $data = null ) {
    if ( is_array($data) || is_object($data) ) {
        $data_str = json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
    } else {
        $data_str = $data;
    }

    // fallback to WP_DEBUG logging if uploads not writable
    $upload_dir = wp_upload_dir();
    $log_file = trailingslashit( $upload_dir['basedir'] ) . 'mercado-sync.log';

    $entry = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    if ( $data_str ) {
        $entry .= ' | ' . $data_str;
    }
    $entry .= PHP_EOL;

    // try write, otherwise use error_log
    if ( is_writable( dirname( $log_file ) ) || ( file_exists( $log_file ) && is_writable( $log_file ) ) ) {
        @file_put_contents( $log_file, $entry, FILE_APPEND );
    } else {
        error_log( '[Mercado Sync] ' . $entry );
    }
}
