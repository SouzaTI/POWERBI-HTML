<?php
/**
 * Ponte segura entre o painel PHP (.63) e a API Progress (.16).
 *
 * Rotas:
 *   ?acao=health
 *   ?acao=pedido&pedido=951036
 *   ?acao=pesquisar&q=HARIANE&tipo=nome
 *
 * O navegador nunca recebe o token da API Python.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

error_reporting(0);
ini_set('display_errors', '0');

$inicio = microtime(true);

function responder(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

function carregarEnv(string $caminho): array
{
    if (!is_file($caminho)) {
        responder(500, [
            'ok' => false,
            'erro' => 'Arquivo .env do painel não encontrado.',
        ]);
    }

    $env = parse_ini_file(
        $caminho,
        false,
        INI_SCANNER_RAW
    );

    if ($env === false) {
        responder(500, [
            'ok' => false,
            'erro' => 'Não foi possível ler o arquivo .env.',
        ]);
    }

    return $env;
}

function somenteDigitos(string $valor): string
{
    return preg_replace('/\D+/', '', $valor) ?? '';
}

function chamarApi(
    string $url,
    string $token,
    int $timeoutSegundos = 30
): array {
    $headers = [
        'Accept: application/json',
        'X-API-Token: ' . $token,
    ];

    // Preferência: cURL.
    if (function_exists('curl_init')) {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => $timeoutSegundos,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_HEADER => false,
        ]);

        $corpo = curl_exec($ch);

        if ($corpo === false) {
            $erro = curl_error($ch);
            curl_close($ch);

            return [
                'status' => 502,
                'erro_transporte' => $erro ?: 'Falha de comunicação com a API Progress.',
                'corpo' => null,
            ];
        }

        $status = (int) curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        curl_close($ch);

        return [
            'status' => $status ?: 502,
            'erro_transporte' => null,
            'corpo' => $corpo,
        ];
    }

    // Fallback caso a extensão cURL não esteja habilitada.
    $contexto = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => $timeoutSegundos,
            'ignore_errors' => true,
            'header' => implode("\r\n", $headers) . "\r\n",
        ],
    ]);

    $corpo = @file_get_contents(
        $url,
        false,
        $contexto
    );

    if ($corpo === false) {
        return [
            'status' => 502,
            'erro_transporte' => 'Falha de comunicação com a API Progress.',
            'corpo' => null,
        ];
    }

    $status = 200;

    if (
        isset($http_response_header)
        && is_array($http_response_header)
        && isset($http_response_header[0])
        && preg_match(
            '#HTTP/\S+\s+(\d{3})#',
            $http_response_header[0],
            $m
        )
    ) {
        $status = (int) $m[1];
    }

    return [
        'status' => $status,
        'erro_transporte' => null,
        'corpo' => $corpo,
    ];
}

$env = carregarEnv(__DIR__ . DIRECTORY_SEPARATOR . '.env');

$apiBase = trim(
    (string)($env['PROGRESS_API_URL'] ?? '')
);
$apiToken = trim(
    (string)($env['PROGRESS_API_TOKEN'] ?? '')
);

if ($apiBase === '') {
    responder(500, [
        'ok' => false,
        'erro' => 'PROGRESS_API_URL não configurado no .env.',
    ]);
}

if ($apiToken === '') {
    responder(500, [
        'ok' => false,
        'erro' => 'PROGRESS_API_TOKEN não configurado no .env.',
    ]);
}

$apiBase = rtrim($apiBase, '/');

$acao = strtolower(
    trim((string)($_GET['acao'] ?? ''))
);

$tiposPesquisa = [
    'auto',
    'pedido',
    'nf',
    'carga',
    'cliente',
    'documento',
    'nome',
];

switch ($acao) {
    case 'health':
        $destino = $apiBase . '/health';
        break;

    case 'pedido':
        $pedido = somenteDigitos(
            (string)($_GET['pedido'] ?? '')
        );

        if ($pedido === '') {
            responder(400, [
                'ok' => false,
                'erro' => 'Informe um número de pedido válido.',
            ]);
        }

        $destino = (
            $apiBase
            . '/pedido/'
            . rawurlencode($pedido)
        );
        break;

    case 'pesquisar':
        $q = trim(
            (string)($_GET['q'] ?? '')
        );
        $tipo = strtolower(
            trim((string)($_GET['tipo'] ?? 'auto'))
        );

        if ($q === '') {
            responder(400, [
                'ok' => false,
                'erro' => 'Informe um termo de pesquisa.',
            ]);
        }

        if (!in_array($tipo, $tiposPesquisa, true)) {
            responder(400, [
                'ok' => false,
                'erro' => 'Tipo de pesquisa inválido.',
            ]);
        }

        if (
            $tipo === 'nome'
            && mb_strlen($q, 'UTF-8') < 3
        ) {
            responder(400, [
                'ok' => false,
                'erro' => 'Pesquisa por nome exige ao menos 3 caracteres.',
            ]);
        }

        $destino = (
            $apiBase
            . '/pesquisar?q='
            . rawurlencode($q)
            . '&tipo='
            . rawurlencode($tipo)
        );
        break;

    default:
        responder(400, [
            'ok' => false,
            'erro' => 'Ação inválida.',
        ]);
}

$resultado = chamarApi(
    $destino,
    $apiToken
);

if ($resultado['erro_transporte'] !== null) {
    responder(502, [
        'ok' => false,
        'erro' => 'API Progress indisponível.',
        'detalhe' => $resultado['erro_transporte'],
        'proxy_ms' => (int) round(
            (microtime(true) - $inicio) * 1000
        ),
    ]);
}

$dados = json_decode(
    (string)$resultado['corpo'],
    true
);

if (!is_array($dados)) {
    responder(502, [
        'ok' => false,
        'erro' => 'A API Progress retornou uma resposta inválida.',
        'proxy_ms' => (int) round(
            (microtime(true) - $inicio) * 1000
        ),
    ]);
}

$dados['proxy_ms'] = (int) round(
    (microtime(true) - $inicio) * 1000
);

responder(
    (int)$resultado['status'],
    $dados
);
