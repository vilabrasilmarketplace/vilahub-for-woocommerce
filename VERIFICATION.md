# Verificação da versão 1.0.8

Data: 24/12/2026

## Escopo

A versão 1.0.8 corrige o tratamento das respostas OAuth do VilaHub:

- preserva a descrição segura devolvida pelo serviço quando a conexão é recusada por validação;
- diferencia limite de tentativas, indisponibilidade temporária e resposta HTTP inválida;
- compara códigos OAuth sem diferenciar maiúsculas de minúsculas;
- aceita respostas 204 sem corpo e objeto vazio na revogação;
- aceita o tipo de token Bearer sem diferenciar maiúsculas de minúsculas.

## Validação técnica

- Todos os arquivos PHP passaram em `php -l` com PHP 8.3.38.
- `php tests/oauth-test.php` passou, cobrindo sucesso 201, invalid_grant, invalid_client, campo inválido, 429 com Retry-After, 503 com HTML, rejeição sem descrição, falha de rede do WordPress, JSON inválido, revogação 204/objeto vazio e token Bearer.
- `php tests/support-chat-test.php` passou.
- O cabeçalho do plugin declara `Version: 1.0.8`.
- `VILAHUB_WC_VERSION` está em `1.0.8`.
- O `readme.txt` declara `Stable tag: 1.0.8`.

## Contrato público conferido

Em 24/12/2026, o endpoint `POST /api/oauth/requests` aceitou o mesmo formato PKCE gerado pelo plugin para a loja afetada e respondeu `201 Created` com URL de autorização válida. O endpoint `POST /api/oauth/token` respondeu com JSON e códigos OAuth estruturados para entradas inválidas. O endpoint `POST /api/oauth/revoke` respondeu `200` com objeto JSON vazio.

O método `VilaHub_OAuth::http` corrigido também foi executado contra esses três endpoints públicos com um código fictício: a criação retornou URL válida, o token inválido foi classificado como `invalid_grant` e a revogação retornou o objeto vazio esperado. Nenhum token real foi obtido ou armazenado.

## Limite da validação

Não havia sessão administrativa autenticada da loja disponível neste ambiente. Por isso, a troca de um código de autorização real e a gravação dos tokens no WordPress não puderam ser executadas de ponta a ponta. Depois da atualização, uma nova tentativa de conexão exibirá a causa específica caso o VilaHub ainda recuse a autorização.

## Publicação

A versão 1.0.8 foi publicada no diretório oficial do WordPress.org:

- Trunk: revisão SVN `3888907`.
- Tag `tags/1.0.8`: revisão SVN `3888908`.
- A API do WordPress.org respondeu com a versão `1.0.8` em 24/12/2026.
- Pacote oficial: `https://downloads.wordpress.org/plugin/vilahub-for-woocommerce.1.0.8.zip`.
- Tamanho: 466.551 bytes.
- Conteúdo: 38 arquivos e 4 diretórios, idêntico à estrutura da versão anterior.
- SHA-256: `fd3e9440819b3ac6c421e49d8606806df83c38bd9ba27e980e42ae9549fe0521`.

O pacote oficial foi baixado e conferido: o bootstrap declara `Version: 1.0.8`, `VILAHUB_WC_VERSION` está em `1.0.8`, o `readme.txt` declara `Stable tag: 1.0.8` e a classe OAuth contém a correção publicada.
