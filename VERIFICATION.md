# Verificação da versão 1.0.9

Data: 24/12/2026

## Escopo

A versão 1.0.9 traduz para o português do Brasil todo o conteúdo exibido pelo plugin no diretório do WordPress.org:

- descrição curta e descrição completa;
- instalação, perguntas frequentes e descrições das capturas;
- títulos internos de serviço externo, código-fonte, planos e operações compatíveis;
- histórico de todas as versões e avisos de atualização.

Os cabeçalhos técnicos exigidos pelo parser do WordPress.org permanecem em inglês para preservar as abas do diretório; eles não são exibidos como mensagens ao usuário. O código funcional permanece igual ao da versão 1.0.8.

## Validação técnica

- O bootstrap passou em `php -l` com PHP 8.3.38.
- `tests/oauth-test.php` passou, preservando a validação do fluxo OAuth da versão 1.0.8.
- `tests/support-chat-test.php` passou.
- O `readme.txt` está em UTF-8 sem BOM e contém todos os cabeçalhos esperados.
- O cabeçalho declara `Version: 1.0.9`, `VILAHUB_WC_VERSION` está em `1.0.9` e o `readme.txt` declara `Stable tag: 1.0.9`.

## Conteúdo oficial conferido

- A API do WordPress.org respondeu com a versão `1.0.9`.
- As seções oficiais de descrição, instalação, FAQ, changelog e capturas foram retornadas em português.
- Os títulos internos retornados pela API estão em português.
- A verificação automática não encontrou palavras comuns em inglês no texto renderizado pelas seções oficiais.

## Publicação

- Trunk: revisão SVN `3888912`.
- Tag `tags/1.0.9`: revisão SVN `3888913`.
- Pacote oficial: `https://downloads.wordpress.org/plugin/vilahub-for-woocommerce.1.0.9.zip`.
- Tamanho: 467.044 bytes.
- Conteúdo: 38 arquivos.
- SHA-256: `64f70618cc7d3001210aa6f6075547fc2d22903016cba8a102f0a5d5eae3da0`.

O ZIP oficial foi baixado e conferido: o bootstrap declara `Version: 1.0.9`, o readme declara `Stable tag: 1.0.9`, as mensagens visíveis estão em português e as frases em inglês da versão anterior não estão presentes.

## Conclusão

A correção de idioma foi publicada no diretório oficial do WordPress.org e está disponível para atualização pelas lojas.
