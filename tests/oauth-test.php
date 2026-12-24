<?php

define('ABSPATH', __DIR__ . '/');
define('VILAHUB_WC_VERSION', '1.0.9');

$GLOBALS['oauth_responses'] = array();
$GLOBALS['oauth_request'] = null;

class WP_Error {
    public function __construct(public string $code = '', public string $message = '') {}
}

class VilaHub_Api_Exception extends RuntimeException {
    public int $status;
    public string $api_code;
    public string $request_id;
    public int $retry_after;

    public function __construct(string $message, int $status = 0, string $code = 'NETWORK_ERROR', string $request_id = '', int $retry_after = 0) {
        parent::__construct($message);
        $this->status = $status;
        $this->api_code = $code;
        $this->request_id = $request_id;
        $this->retry_after = $retry_after;
    }
}

class VilaHub_Product {
    public static function truncate(string $value, int $length): string {
        return mb_substr($value, 0, $length);
    }
}

class VilaHub_Store {
    public static function json(array $value): string {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

function sanitize_text_field($value): string {
    return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value)));
}

function wp_strip_all_tags($value): string {
    return strip_tags((string) $value);
}

function is_wp_error($value): bool {
    return $value instanceof WP_Error;
}

function wp_remote_retrieve_response_code($response): int {
    return (int) ($response['code'] ?? 0);
}

function wp_remote_retrieve_body($response): string {
    return (string) ($response['body'] ?? '');
}

function wp_remote_retrieve_header($response, string $name) {
    return $response['headers'][strtolower($name)] ?? '';
}

function wp_safe_remote_post(string $url, array $args): array|WP_Error {
    $GLOBALS['oauth_request'] = array('url' => $url, 'args' => $args);
    if (!$GLOBALS['oauth_responses']) {
        throw new RuntimeException('No queued OAuth response.');
    }
    return array_shift($GLOBALS['oauth_responses']);
}

function oauth_queue(array|WP_Error $response): void {
    $GLOBALS['oauth_responses'][] = $response;
}

function oauth_assert(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function oauth_expect(callable $operation): Throwable {
    try {
        $operation();
    } catch (Throwable $error) {
        return $error;
    }
    throw new RuntimeException('Expected the OAuth operation to fail.');
}

require_once __DIR__ . '/../includes/class-vilahub-oauth.php';

$http = new ReflectionMethod(VilaHub_OAuth::class, 'http');
$http->setAccessible(true);
$validate = new ReflectionMethod(VilaHub_OAuth::class, 'validate_tokens');
$validate->setAccessible(true);

// A criação da autorização continua aceitando a resposta 201 do VilaHub.
oauth_queue(array(
    'code' => 201,
    'headers' => array('content-type' => 'application/json'),
    'body' => json_encode(array(
        'request_id' => 'request-ok',
        'authorization_url' => 'https://vilahub.com.br/conectar/woocommerce?request=' . str_repeat('A', 43),
        'expires_in' => 600,
    )),
));
$started = $http->invoke(null, 'requests', array('client_id' => 'vilahub-woocommerce'));
oauth_assert(($started['request_id'] ?? '') === 'request-ok', 'The authorization request response was not preserved.');
oauth_assert(($GLOBALS['oauth_request']['url'] ?? '') === 'https://vilahub.com.br/api/oauth/requests', 'Unexpected authorization endpoint.');
oauth_assert(($GLOBALS['oauth_request']['args']['headers']['User-Agent'] ?? '') === 'VilaHub-WooCommerce/1.0.9', 'The OAuth request must identify the plugin.');

// Códigos OAuth são comparados sem diferenciar maiúsculas de minúsculas.
oauth_queue(array(
    'code' => 400,
    'headers' => array('content-type' => 'application/json', 'x-request-id' => 'request-grant'),
    'body' => json_encode(array('error' => 'INVALID_GRANT', 'error_description' => 'Autorização inválida ou expirada.')),
));
$expired = oauth_expect(fn () => $http->invoke(null, 'token', array('grant_type' => 'authorization_code')));
oauth_assert($expired instanceof VilaHub_Api_Exception, 'An invalid grant must raise the OAuth exception.');
oauth_assert($expired->status === 401 && $expired->api_code === 'INVALID_API_KEY', 'An invalid grant must be classified as an invalid credential.');
oauth_assert(str_contains($expired->getMessage(), 'Conectar ao VilaHub'), 'An invalid grant must keep the actionable reconnect message.');
oauth_assert($expired->request_id === 'request-grant', 'The upstream request id was not preserved.');

// Erros estruturados fora de invalid_grant/invalid_client não podem virar mensagem genérica.
oauth_queue(array(
    'code' => 400,
    'headers' => array('content-type' => 'application/json'),
    'body' => json_encode(array('error' => 'INVALID_FIELD', 'error_description' => '<strong>code_verifier</strong> deve ter de 43 a 128 caracteres.')),
));
$invalidField = oauth_expect(fn () => $http->invoke(null, 'token', array('grant_type' => 'authorization_code')));
oauth_assert($invalidField instanceof VilaHub_Api_Exception, 'A field validation error must raise the OAuth exception.');
oauth_assert($invalidField->getMessage() === 'code_verifier deve ter de 43 a 128 caracteres.', 'The sanitized VilaHub error description must be shown.');
oauth_assert($invalidField->status === 400 && $invalidField->api_code === 'OAUTH_REJECTED', 'A field validation error was misclassified.');

oauth_queue(array(
    'code' => 400,
    'headers' => array('content-type' => 'application/json'),
    'body' => json_encode(array('error' => 'invalid_client', 'error_description' => 'Cliente inválido.')),
));
$invalidClient = oauth_expect(fn () => $http->invoke(null, 'token', array('grant_type' => 'authorization_code')));
oauth_assert($invalidClient instanceof VilaHub_Api_Exception && str_contains($invalidClient->getMessage(), 'identificação deste plugin'), 'An invalid client must explain that the plugin identification was rejected.');

// Limite de tentativas e indisponibilidade precisam orientar uma nova tentativa.
oauth_queue(array(
    'code' => 429,
    'headers' => array('content-type' => 'application/json', 'retry-after' => '17'),
    'body' => json_encode(array('error' => 'rate_limited')),
));
$limited = oauth_expect(fn () => $http->invoke(null, 'requests', array('client_id' => 'vilahub-woocommerce')));
oauth_assert($limited instanceof VilaHub_Api_Exception, 'A rate limit must raise the OAuth exception.');
oauth_assert($limited->status === 429 && $limited->retry_after === 17 && $limited->api_code === 'OAUTH_UNAVAILABLE', 'The rate limit metadata was not preserved.');
oauth_assert(str_contains($limited->getMessage(), 'limitou temporariamente'), 'The rate limit must be explained clearly.');

oauth_queue(array(
    'code' => 503,
    'headers' => array('content-type' => 'text/html', 'retry-after' => '5', 'x-request-id' => 'gateway-503'),
    'body' => '<html><body>Service unavailable</body></html>',
));
$unavailable = oauth_expect(fn () => $http->invoke(null, 'requests', array('client_id' => 'vilahub-woocommerce')));
oauth_assert($unavailable instanceof VilaHub_Api_Exception, 'A gateway failure must raise the OAuth exception.');
oauth_assert($unavailable->getMessage() === 'O VilaHub está temporariamente indisponível. Aguarde alguns instantes e tente novamente.', 'An HTML 503 must not be treated as a generic OAuth rejection.');
oauth_assert($unavailable->status === 503 && $unavailable->request_id === 'gateway-503' && $unavailable->retry_after === 5, 'The unavailable response metadata was not preserved.');

oauth_queue(array(
    'code' => 403,
    'headers' => array('content-type' => 'application/json', 'x-request-id' => 'request-403'),
    'body' => json_encode(array('error' => 'forbidden')),
));
$forbidden = oauth_expect(fn () => $http->invoke(null, 'requests', array('client_id' => 'vilahub-woocommerce')));
oauth_assert($forbidden instanceof VilaHub_Api_Exception, 'An unexplained rejection must raise the OAuth exception.');
oauth_assert(str_contains($forbidden->getMessage(), 'HTTP 403') && str_contains($forbidden->getMessage(), 'request-403'), 'An unexplained rejection must keep the HTTP status and support reference.');
oauth_assert($forbidden->status === 403 && $forbidden->retry_after === 0, 'A non-transient rejection must not advertise a retry delay.');

oauth_queue(new WP_Error('http_request_failed', 'cURL error 28'));
$network = oauth_expect(fn () => $http->invoke(null, 'requests', array('client_id' => 'vilahub-woocommerce')));
oauth_assert($network instanceof VilaHub_Api_Exception && str_contains($network->getMessage(), 'Não foi possível confirmar a conexão'), 'A WordPress HTTP error must keep its network-specific message.');

// Um 2xx com corpo inválido é erro de resposta, não de autorização.
oauth_queue(array('code' => 200, 'headers' => array(), 'body' => '<html>not json</html>'));
$invalidResponse = oauth_expect(fn () => $http->invoke(null, 'token', array('grant_type' => 'authorization_code')));
oauth_assert($invalidResponse instanceof VilaHub_Api_Exception, 'Invalid JSON must raise the OAuth exception.');
oauth_assert($invalidResponse->status === 502 && $invalidResponse->api_code === 'INVALID_RESPONSE', 'Invalid JSON was misclassified.');
oauth_assert(str_contains($invalidResponse->getMessage(), 'resposta inválida'), 'Invalid JSON must have a response-specific message.');

// Revogação idempotente pode responder 204 sem corpo ou 200 com objeto vazio.
oauth_queue(array('code' => 204, 'headers' => array(), 'body' => ''));
oauth_assert($http->invoke(null, 'revoke', array('token' => 'refresh')) === array(), 'A 204 revoke response must succeed.');
oauth_queue(array('code' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{}'));
oauth_assert($http->invoke(null, 'revoke', array('token' => 'refresh')) === array(), 'An empty JSON revoke response must succeed.');

$tokens = array(
    'access_token' => 'vh_live_' . str_repeat('a', 43),
    'refresh_token' => 'vh_refresh_' . str_repeat('b', 43),
    'token_type' => 'bearer',
    'expires_in' => 900,
    'credential_id' => 'credential-1',
    'tenant_id' => 'tenant-1',
);
$validate->invoke(null, $tokens);
$tokens['access_token'] = 'invalid';
$invalidToken = oauth_expect(fn () => $validate->invoke(null, $tokens));
oauth_assert($invalidToken instanceof RuntimeException && str_contains($invalidToken->getMessage(), 'autorização válida'), 'A malformed token must still be rejected.');

echo "oauth: PASS\n";
