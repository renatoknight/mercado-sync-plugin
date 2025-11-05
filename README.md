# Mercado Sync for WooCommerce (ML -> Woo Sync)

Versão atual: 1.1.0

Este pacote adiciona sincronização de estoque **Mercado Livre → WooCommerce** usando SKU.

## Funcionalidade principal
- Coleta anúncios do vendedor no Mercado Livre (camada de paginação básica).
- Para cada anúncio, busca `available_quantity` e `seller_custom_field` (SKU).
- Atualiza o estoque correspondente no WooCommerce (por SKU).
- Registra todas as operações em `/wp-content/uploads/mercado-sync.log`.

## Como usar
1. Instale e ative o plugin (Upload do ZIP em Plugins → Adicionar Novo).
2. Crie um app em developers.mercadolibre.com.ar e configure o Redirect URI:
   `https://SEUDOMINIO/wp-admin/admin.php?page=mercado-sync-settings`
3. Cole o Client ID e Client Secret nas configurações do plugin e salve.
4. Clique em "Conectar com Mercado Livre" e autorize.
5. Na página do plugin, clique em "Rodar sincronização Mercado Livre → WooCommerce".

## Observações importantes
- O plugin usa `seller_custom_field` como localização padrão para o SKU. Se seus anúncios usam outro campo, é necessário ajustar o código.
- A sincronização é manual por enquanto (acionada pelo admin). Pode ser transformada em cron ou webhook posteriormente.
- Verifique permissões da pasta `uploads` para gravar logs.

## Depuração
- Logs: `/wp-content/uploads/mercado-sync.log`
- Habilite WP_DEBUG em `wp-config.php` para mais informações:
  ```php
  define('WP_DEBUG', true);
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', false);
  ```

## Próximos passos sugeridos
- Suportar mapeamento de SKU via outro campo (ex.: `attributes` ou título).
- Rodar atualização incremental (apenas itens alterados).
- Adicionar webhook handling para mudanças em tempo real.

## Licença
MIT
