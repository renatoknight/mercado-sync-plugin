<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mercado_Sync_API_WooCommerce {

    public static function update_stock_by_sku( $sku, $new_stock ) {
        if ( ! $sku ) return false;

        $product_id = wc_get_product_id_by_sku( $sku );
        if ( ! $product_id ) return false;

        $product = wc_get_product( $product_id );
        if ( ! $product ) return false;

        // só atualiza se for um número inteiro e diferente do atual
        $new_stock = intval( $new_stock );
        $current = $product->get_stock_quantity();
        if ( $current === $new_stock ) return true;

        $product->set_stock_quantity( $new_stock );
        // garante que o produto está gerenciando estoque
        if ( method_exists( $product, 'set_manage_stock' ) ) {
            $product->set_manage_stock( true );
        }
        $product->save();

        return true;
    }

    public static function find_product_by_sku( $sku ) {
        return wc_get_product_id_by_sku( $sku );
    }
}
