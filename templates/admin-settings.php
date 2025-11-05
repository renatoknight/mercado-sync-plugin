<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap">
    <h1>Mercado Sync — Configurações</h1>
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
            <tr valign="top">
                <th scope="row">Tamanho do lote (itens por rodada)</th>
                <td><input type="number" name="mercado_sync_batch_size" value="<?php echo esc_attr( get_option('mercado_sync_batch_size', 200) ); ?>" min="50" max="500" /></td>
            </tr>
        </table>
        <?php submit_button('Salvar Configurações'); ?>
    </form>

    <hr>

    <div id="ms-panel">
        <h2>Sincronização Mercado Livre → WooCommerce</h2>
        <p>
            <span class="ms-protect" id="ms-protect">
                <button id="ms-start-btn" class="button button-primary">Rodar sincronização Mercado Livre → WooCommerce</button>
                <div class="cover">Protegido — marque a caixa para liberar</div>
            </span>
            &nbsp;
            <button id="ms-stop-btn" class="button" disabled>Parar sincronização</button>
        </p>

        <p>
            <label><input type="checkbox" id="ms-force-restart" /> Marcar para permitir reiniciar operação em andamento</label>
        </p>

        <div class="ms-status">
            <strong>Status:</strong> Running: <span id="ms-status-running">-</span><br/>
            <strong>Offset:</strong> <span id="ms-offset">-</span><br/>
            <strong>Total processados:</strong> <span id="ms-processed">-</span><br/>
            <strong>Última mensagem:</strong> <span id="ms-last">-</span><br/>
        </div>

        <h3>Logs</h3>
        <p>Arquivo de logs: <code>/wp-content/uploads/mercado-sync.log</code></p>
    </div>
</div>
<script>
(function(){
    document.addEventListener('DOMContentLoaded', function(){
        var protect = document.getElementById('ms-protect');
        var checkbox = document.getElementById('ms-force-restart');
        function toggleCover(){ if (checkbox.checked){ protect.classList.remove('locked'); } else { protect.classList.add('locked'); } }
        protect.classList.add('locked');
        checkbox.addEventListener('change', toggleCover);
    });
})();
</script>
