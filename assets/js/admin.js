jQuery(function($){
    var pollingInterval = 5000; // 5s
    var pollingTimer = null;

    function updateStatus() {
        $.post(mercadoSync.ajax_url, { action: 'mercado_sync_status', nonce: mercadoSync.nonce }, function(resp){
            if (!resp.success) return;
            var data = resp.data;
            $('#ms-status-running').text(data.running ? 'Sim' : 'Não');
            $('#ms-offset').text(data.offset);
            $('#ms-processed').text(data.processed);
            $('#ms-last').text(data.last_message);
            if (data.running) {
                $('#ms-start-btn').prop('disabled', true).addClass('disabled');
                $('#ms-stop-btn').prop('disabled', false);
            } else {
                $('#ms-start-btn').prop('disabled', false).removeClass('disabled');
                $('#ms-stop-btn').prop('disabled', true);
            }
        }, 'json');
    }

    function processBatchLoop() {
        $.post(mercadoSync.ajax_url, { action: 'mercado_sync_process_batch', nonce: mercadoSync.nonce }, function(resp){
            if (!resp.success) {
                updateStatus();
                return;
            }
            if (resp.data.finished) {
                updateStatus();
                return;
            }
            setTimeout(function(){
                if (! $('#ms-force-restart').is(':checked') ) {
                    processBatchLoop();
                } else {
                    // if user checked force, we'll let start handle restart
                    updateStatus();
                }
            }, 1000);
        }, 'json');
    }

    $('#ms-start-btn').on('click', function(e){
        e.preventDefault();
        var force = $('#ms-force-restart').is(':checked') ? 1 : 0;
        $('#ms-start-btn').prop('disabled', true);
        $.post(mercadoSync.ajax_url, { action: 'mercado_sync_start', nonce: mercadoSync.nonce, force: force }, function(resp){
            if (!resp.success) {
                alert(resp.data || 'Erro ao iniciar');
                updateStatus();
                return;
            }
            updateStatus();
            setTimeout(processBatchLoop, 800);
        }, 'json');
    });

    $('#ms-stop-btn').on('click', function(e){
        e.preventDefault();
        if (!confirm('Deseja realmente parar a sincronização em andamento?')) return;
        $.post(mercadoSync.ajax_url, { action: 'mercado_sync_stop', nonce: mercadoSync.nonce }, function(resp){
            updateStatus();
        }, 'json');
    });

    pollingTimer = setInterval(updateStatus, pollingInterval);
    updateStatus();
});
