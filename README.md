# Mercado Sync v2

Versão com sincronização em blocos, controle manual, feedback em tempo real e proteção contra reexecução.

**Comportamento**:
- Botão manual para iniciar (bloqueado por proteção visual até marcar checkbox).
- Processamento em batch (200 itens por padrão) via AJAX, evitando timeouts.
- Polling a cada 5s para atualizar status no painel.
- Possibilidade de parar a sincronização a qualquer momento.
- Logs em /wp-content/uploads/mercado-sync.log
