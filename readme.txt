=== Integração WooCommerce: Mercado Livre, Shopee e Magalu – VilaHub ===
Contributors: vilahub
Tags: mercado-livre, shopee, magalu, amazon, tiktok-shop
Requires at least: 6.5
Tested up to: 7.1.5
Requires PHP: 8.1
Stable tag: 1.0.9
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Conecte uma loja WooCommerce ao Mercado Livre, Shopee, Magalu, Amazon, TikTok Shop, SHEIN e outros marketplaces. Gerencie produtos, pedidos, estoque e documentos fiscais.

== Description ==

O VilaHub conecta o WooCommerce ao seu serviço externo de integração. Pelo WordPress, lojas autorizadas podem conectar contas de marketplace, configurar preços, enviar produtos, conferir resultados de publicação e gerenciar pedidos de marketplace compatíveis.

* Autorização explícita com OAuth e PKCE, sem compartilhar a senha do WordPress.
* Seleção de produtos, confirmação da conta de destino, revisão de preços e confirmação explícita de publicação.
* Transmissão em segundo plano de produtos, variações, preços, estoque, imagens e atributos compatíveis.
* Situação da publicação, validação do marketplace e correção de categoria ou atributo quando compatível.
* Área separada para pedidos de marketplace; vendas importadas desses canais não são pedidos nativos do WooCommerce.
* A autoridade sobre o estoque pode ser o WooCommerce ou um ERP conectado, com baixas locais idempotentes quando aplicável.
* Documentos fiscais e etiquetas de envio continuam dependendo de uma ação separada do usuário.
* As telas Fiscal, Financeiro e Suporte continuam vinculadas à empresa autorizada no VilaHub.

O VilaHub para WooCommerce requer WooCommerce 9.0 ou superior, WordPress 6.5 ou superior, PHP 8.1 ou superior, OpenSSL, HTTPS e uma conta VilaHub. A interface do plugin está disponível em português do Brasil. Há suporte ao HPOS e ao armazenamento legado do WooCommerce.

Documentação e instalação:

* https://vilahub.com.br/woocommerce
* https://vilahub.com.br/woocommerce-mercado-livre
* https://vilahub.com.br/woocommerce-shopee
* https://vilahub.com.br/woocommerce-amazon

== Serviço externo e transmissão de dados ==

O plugin depende do VilaHub para gerenciar catálogo, conexões de marketplace, fila de publicação, pedidos de marketplace e serviços fiscais ou de envio compatíveis. Essas operações não funcionam offline.

Endpoints do serviço: https://vilahub.com.br/api/v1 e https://vilahub.com.br/api/oauth. A autorização da conexão é hospedada em https://vilahub.com.br/conectar/woocommerce. As chamadas à API usam HTTPS. As páginas oficiais de autorização de marketplace só são abertas depois que o lojista escolhe conectar uma conta.

Os dados são trocados da seguinte forma:

* Solicitações de conexão enviam a URL de retorno, identificadores da instalação ou do cliente e parâmetros OAuth de PKCE/state. Os tokens são criptografados localmente com chaves derivadas dos salts de segurança do WordPress. A autorização pode ser revogada, e autorizações antigas não recebem novas permissões silenciosamente.
* Uma prévia de restrição de produto envia IDs, títulos, descrições e marcas em lotes limitados. Ela não publica produtos.
* Um envio explícito ou uma sincronização habilitada pode transmitir SKU, título, descrição em texto simples, marca, GTIN, preço, estoque, dimensões, peso, tags, URLs públicas de imagens, variações, atributos, NCM/unidade quando configurados e identificadores locais da instalação ou da operação.
* Solicitações de conexão de canal enviam identificadores de vendedor ou loja, identificadores fiscais da empresa quando informados e credenciais digitadas para provedores baseados em chave. Provedores OAuth usam o fluxo oficial. O plugin não baixa código executável do VilaHub.
* Após a permissão de pedidos e a ativação da conta, solicitações periódicas podem receber dados de comprador, contato e endereço, itens, totais, situação de pagamento, expedição e rastreamento, situação fiscal e referências de documentos. Os campos disponíveis dependem do marketplace e ficam armazenados em tabelas privadas do plugin.
* A habilitação da importação de pedidos, a escolha da autoridade de estoque, a confirmação de vínculos e ações explícitas de pedido, fiscal ou envio são enviadas ao VilaHub. Pedidos nativos do WooCommerce não são enviados por este recurso de pedidos de marketplace.
* A configuração fiscal envia dados do emitente, endereço, contato, contador e tributos. Um administrador pode enviar um certificado A1 PFX/P12 com sua senha ou um documento XML autorizado. A emissão de documentos, consulta, envio ao marketplace e solicitações de etiqueta usam o VilaHub e os provedores autorizados. Nenhum documento fiscal é emitido apenas por abrir ou importar um pedido.
* Telas financeiras solicitam resumos de assinatura, uso, faturas, créditos e comissões de dropshipping. Os pagamentos continuam no site autenticado do VilaHub; o plugin não coleta credenciais de cartão ou bancárias.
* O chat de suporte envia a pergunta, a página, a versão do plugin e a URL da loja. Uma transferência para atendimento humano envia o histórico da conversa e a identidade da conta. Nunca envie senhas, tokens, certificados ou credenciais bancárias pelo chat.

O plugin não envia senhas do WordPress, credenciais de cartão ou bancárias nem listas de pedidos nativos do WooCommerce. Ele processa dados de compradores e fiscais conforme descrito acima; inclua esse fluxo na política de privacidade da loja. Imagens públicas de produtos podem ser obtidas das URLs HTTPS informadas, limitadas a dez URLs e dez MB por imagem.

O suporte opcional por WhatsApp só abre após um clique e não recebe automaticamente dados de compradores ou pedidos.

* Serviço: https://vilahub.com.br
* Termos: https://vilahub.com.br/termos
* Privacidade: https://vilahub.com.br/privacidade
* Planos: https://vilahub.com.br/planos
* Documentação da API: https://vilahub.com.br/api/v1/docs

== Código-fonte e arquivos ==

O código-fonte completo e legível está incluído no pacote distribuído. PHP, JavaScript, CSS e arquivos vetoriais são distribuídos como código-fonte. Nenhum código compilado, gerado, ofuscado ou minificado é necessário em tempo de execução. O pacote não exige instalação de dependências nem etapa de build: os arquivos do pacote são os próprios arquivos mantidos no projeto.

== Planos e integrações ==

O serviço externo inclui um plano Grátis permanente com até dez produtos e uma integração ativa por empresa, um teste Full de 30 dias quando elegível e uso pago conforme os termos vigentes. Os limites valem para a empresa no VilaHub, não apenas para esta loja.

O ecossistema VilaHub inclui Mercado Livre, Magalu, Shopee, VilaBrasil/Medusa, Amazon, TikTok Shop, MadeiraMadeira, Leroy Merlin, Netshoes/Zattini, Americanas/B2W, SHEIN, Carrefour, AliExpress, Dafiti, Bling, ERP TINY/Olist, Omie, WooCommerce, Loja Integrada, Nuvemshop, Shopify, Yampi e Tray. Recursos, aprovação e disponibilidade variam conforme o provedor e a conta. Esta lista não promete operações idênticas nem conector direto do plugin para todos os serviços.

== Operações compatíveis ==

Telas de conexão estão disponíveis para Mercado Livre, Shopee, Magalu, Amazon, TikTok Shop, VilaBrasil, SHEIN, Netshoes, MadeiraMadeira, Americanas/SkyHub e Leroy Merlin. O recebimento de pedidos de marketplace é oferecido atualmente para Mercado Livre, Magalu, Shopee, TikTok Shop, VilaBrasil e MadeiraMadeira após a ativação de cada conta.

* Magalu: perfil fiscal e configuração A1, prévia, emissão direta para CRT 1, consulta, XML externo autorizado, envio, XML/DANFE e etiquetas disponíveis. Outros regimes tributários usam XML externo autorizado quando compatível.
* Mercado Livre: PDF oficial de etiqueta de envio, sujeito às verificações de cumprimento e disponibilidade de impressão. O envio de documento fiscal não faz parte deste fluxo.
* TikTok Shop: consulta de pacotes, XML autorizado validado e documentos de envio quando liberados pelo canal. Agrupamentos ou despachos não compatíveis continuam no Seller Center.
* Shopee, VilaBrasil e MadeiraMadeira: informações do pedido e documentos fornecidos pelo serviço; esta versão não adiciona uma ação genérica de documento fiscal ou etiqueta de envio.

Mercado Livre e Shopee oferecem preparação de categoria e atributos quando compatível. Conectar Amazon, SHEIN ou Leroy Merlin não cria um publicador genérico em lote. Credenciais do provedor, aprovação da conta e regras do canal sempre se aplicam.

== Installation ==

1. Instale o WooCommerce e ative o VilaHub.
2. Abra VilaHub > Início, escolha Começar, entre ou crie sua conta no serviço, confirme a empresa e autorize a loja.
3. Use VilaHub > Conectar Canal de Venda para autorizar uma conta; gerencie as contas conectadas em Minhas Integrações.
4. Em Produtos > Todos os produtos, selecione os itens, escolha Enviar ao Marketplace, selecione o destino, aplique, revise os preços e confirme.
5. Confira os resultados em VilaHub > Produtos publicados.
6. Em VilaHub > Pedidos, configure o recebimento, ative a conta e escolha o WooCommerce ou um ERP como autoridade de estoque. Reautorize se uma conexão antiga não incluir as permissões necessárias.
7. Gerencie pedidos de marketplace, vínculos de itens, exceções de estoque e documentos disponíveis na tela separada de pedidos de marketplace.

Você não precisa informar uma chave REST do WooCommerce nem a senha do WordPress. Chaves manuais antigas do VilaHub continuam compatíveis. Nunca ative uma segunda cópia do plugin em outra pasta na mesma loja.

== Frequently Asked Questions ==

= O VilaHub substitui o WooCommerce? =

Não. O WooCommerce continua sendo a loja e pode continuar sendo a origem do catálogo. O VilaHub adiciona um fluxo conectado de marketplaces para contas autorizadas.

= Posso conectar o WooCommerce ao Mercado Livre? =

Sim. Conecte a loja pelo plugin oficial e autorize a conta do Mercado Livre pelo fluxo do marketplace. A seleção de produtos, a revisão de preços e a confirmação de publicação continuam explícitas.

= Posso conectar o WooCommerce à Shopee? =

Sim. Produtos do WooCommerce podem ser preparados para categorias, atributos e variações da Shopee. Comece com uma amostra controlada de produtos e confirme preços, estoque e resultados de publicação.

= Quais marketplaces são compatíveis? =

O diretório apresenta Mercado Livre, Shopee, Magalu e Amazon como tags principais de busca. O VilaHub também oferece telas de conexão para TikTok Shop, VilaBrasil, SHEIN, Netshoes, MadeiraMadeira, Americanas/SkyHub e Leroy Merlin. A disponibilidade depende da conta, do provedor e do plano.

= Preciso de uma conta VilaHub? =

Sim, para operações de marketplace. O plugin do WordPress é gratuito e licenciado em GPL, mas é um cliente do serviço externo VilaHub e requer uma conta de empresa autorizada.

= O plugin funciona offline? =

Não. Autorização de marketplace, publicação, recebimento de pedidos e operações fiscais ou de envio compatíveis exigem o VilaHub e o provedor correspondente.

= Os documentos fiscais são emitidos automaticamente? =

Não. Ações fiscais e de envio dependem da capacidade do canal, da configuração e de uma confirmação separada do usuário.

= Onde encontro ajuda para instalação? =

Visite https://vilahub.com.br/ajuda/plugin-woocommerce-instalacao para o guia de instalação e primeiro teste.

== Screenshots ==

1. A tela inicial do VilaHub explica a conexão entre a loja WooCommerce, as contas de marketplace e a confirmação explícita de publicação.
2. Lista de produtos do WooCommerce com o seletor de destino do VilaHub e o status de restrição do produto.
3. Tela de conexão de marketplace hospedada pelo serviço VilaHub autorizado.
4. Tela separada de pedidos de marketplace com integração, status, dados fiscais, estoque e total.

== Changelog ==

= 1.0.9 =
* Traduz para o português do Brasil todo o conteúdo exibido no diretório do WordPress.org, incluindo descrição, instalação, perguntas frequentes, capturas, histórico e avisos de atualização.
* Mantém inalterados o código e os fluxos funcionais da versão 1.0.8.

= 1.0.8 =
* Preserva os detalhes estruturados dos erros OAuth do VilaHub, em vez de exibir apenas uma falha genérica de conexão.
* Diferencia limite de tentativas, indisponibilidade temporária do serviço e respostas inválidas durante a autorização da loja.
* Aceita respostas vazias de sucesso na revogação e tipos de token Bearer sem diferenciar maiúsculas de minúsculas.

= 1.0.7 =
* Reposiciona o nome do plugin em torno do WooCommerce e dos canais de venda compatíveis.
* Substitui a tag genérica WooCommerce por termos específicos de marketplace.
* Adiciona TikTok Shop como tag do diretório e mantém Amazon.
* Mantém o comportamento do plugin inalterado em relação à versão 1.0.6.

= 1.0.6 =
* Habilita o assistente de suporte antes de a loja estar conectada ao VilaHub.
* Usa a conversa pública de suporte com limite de requisições e mantém disponível toda a base de conhecimento do plugin.
* Usa o nome e o e-mail do usuário atual do WordPress somente quando ele transfere explicitamente a conversa para o atendimento humano.
* Mantém inalterados os comportamentos de marketplace, produtos, pedidos, fiscal e financeiro.

= 1.0.5 =
* Evita erros repetidos de "iniciar uma nova conversa" quando o token do chat de suporte está ausente.
* Exibe uma única mensagem de conexão obrigatória e desabilita o envio do chat quando a loja não está conectada ao VilaHub.
* Inicia automaticamente uma nova conversa de suporte quando um token existente não está disponível.
* Mantém inalterados os comportamentos de marketplace, produtos, pedidos, fiscal e financeiro.

= 1.0.4 =
* Atualiza a página oficial do plugin no diretório para a landing de integração WooCommerce.
* Adiciona um LEIAME do diretório em inglês e preserva o português pelo sistema de tradução do WordPress.org.
* Adiciona perguntas frequentes e links contextuais para os guias de marketplace do WooCommerce.
* Substitui a tag genérica de integração por WooCommerce para descoberta no diretório.
* Mantém o comportamento funcional da versão 1.0.3.

= 1.0.3 =
* Publica a apresentação em português do plugin no diretório do WordPress.org.
* Mantém o comportamento funcional da versão 1.0.2.

= 1.0.2 =
* Adiciona banner oficial, banner de alta resolução e capturas reais da administração.
* Documenta as capturas disponíveis na galeria do WordPress.org.

= 1.0.1 =
* Valida e sanitiza campos fiscais administrativos, vínculos de itens, quantidades devolvidas, identificadores e entrada de certificado.
* Limita avisos de ativação às telas de Plugins e administração do VilaHub.
* Distribui a interface de suporte como código legível e documenta que o plugin não possui etapa de compilação ou minificação.

= 1.0.0 =
* Primeira versão pública.

== Upgrade Notice ==

= 1.0.9 =
Traduz para o português o conteúdo exibido pelo plugin no diretório do WordPress.org. Nenhuma migração ou alteração de configuração é necessária.

= 1.0.8 =
Corrige os diagnósticos e o tratamento das respostas OAuth da conexão da loja. Nenhuma migração ou alteração de configuração é necessária.

= 1.0.7 =
Atualização do nome e da descoberta no diretório. Nenhuma migração ou alteração de configuração é necessária.

= 1.0.6 =
Permite usar o assistente de suporte do plugin antes de a loja ser conectada.

= 1.0.5 =
Corrige o estado do assistente de suporte quando a conexão da loja está ausente ou um token da conversa expirou.

= 1.0.4 =
Atualização de metadados e descoberta no diretório. Nenhuma migração ou alteração funcional é necessária.
