<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap">
    <h1>Configurações do Mercado Sync</h1>

    <form method="post" action="options.php">
        <?php settings_fields( 'mercado_sync_options' ); ?>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Client ID</th>
                <td><input type="text" name="mercado_sync_client_id" value="<?php echo esc_attr( get_option('mercado_sync_client_id') ); ?>" size="50" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Client Secret</th>
                <td><input type="text" name="mercado_sync_client_secret" value="<?php echo esc_attr( get_option('mercado_sync_client_secret') ); ?>" size="50" /></td>
            </tr>
        </table>
        <?php submit_button('Salvar Configurações'); ?>
    </form>

    <hr>

    <?php if ( get_option('mercado_sync_access_token') ) : ?>
        <p><strong>Conta Mercado Livre conectada.</strong></p>
        <p>
            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" style="display:inline;">
                <input type="hidden" name="action" value="mercado_sync_run_ml_to_woo">
                <?php submit_button('Rodar sincronização Mercado Livre → WooCommerce', 'primary', 'submit', false); ?>
            </form>
        </p>
    <?php else : ?>
        <a href="<?php echo esc_url( Mercado_Sync_OAuth_Handler::get_auth_url() ); ?>" class="button button-primary">
            Conectar com Mercado Livre
        </a>
    <?php endif; ?>

    <?php if ( isset($_GET['sync']) && $_GET['sync'] === 'ml-to-woo-done' ) : ?>
        <div class="updated"><p>Sincronização ML → Woo finalizada.</p></div>
    <?php endif; ?>

    <h2>Logs</h2>
    <p>Os logs ficam em <code>/wp-content/uploads/mercado-sync.log</code>. Para depurar, habilite WP_DEBUG em <code>wp-config.php</code>.</p>
</div>
