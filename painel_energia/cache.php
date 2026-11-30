<?php
/** Cache protegido na propria pasta Teste. GET nao processa Excel. */
declare(strict_types=1);
require_once __DIR__ . '/dados.php';

const CACHE_FILE = __DIR__ . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'resultado.php';
const CACHE_GUARD = '<?php http_response_code(403); exit; ?>' . "\n";
const CACHE_VERSION = 3;

function painel_json(array $payload, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    exit;
}
function painel_ler_cache(): ?array {
    if (!is_file(CACHE_FILE)) return null;
    $raw = file_get_contents(CACHE_FILE);
    if ($raw === false) return null;
    if (!str_starts_with($raw, CACHE_GUARD)) return null;
    $data = json_decode(substr($raw, strlen(CACHE_GUARD)), true);
    return is_array($data) ? $data : null;
}
try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        $data = painel_ler_cache();
        if ($data === null) painel_json(['error'=>'Ainda não há cache. Clique em Atualizar dados para criar a primeira versão.','stale'=>true], 404);
        if ((int)($data['cacheVersion'] ?? 0) < CACHE_VERSION) {
            painel_json(['error'=>'Cache antigo detectado. Atualize os dados para aplicar a nova normalização.','stale'=>true], 409);
        }
        painel_json($data);
    }
    if ($method !== 'POST' || ($_POST['acao'] ?? '') !== 'processar') painel_json(['error'=>'Operação inválida'], 405);
    session_start();
    if (!hash_equals((string)($_SESSION['painel_csrf'] ?? ''), (string)($_POST['token'] ?? ''))) painel_json(['error'=>'Sessão inválida; recarregue a página.'], 403);
    $folder = dirname(CACHE_FILE);
    if (!is_dir($folder) && !mkdir($folder, 0700, true) && !is_dir($folder)) throw new RuntimeException('Não foi possível criar pasta de cache.');
    $lock = fopen($folder . DIRECTORY_SEPARATOR . 'processar.lock', 'c');
    if ($lock === false) throw new RuntimeException('Não foi possível abrir bloqueio do processamento.');
    if (!flock($lock, LOCK_EX | LOCK_NB)) painel_json(['error'=>'Já existe um processamento em andamento.'], 409);
    try {
        $data = energia_processar();
        if (empty($data['units']) || empty($data['counts']['solarmanDays']) || empty($data['counts']['enelMonths']) || empty($data['counts']['autoReadings'])) {
            throw new RuntimeException('Uma ou mais fontes ficaram sem registros válidos; cache anterior preservado.');
        }
        $data['cacheVersion'] = CACHE_VERSION;
        $data['cacheSavedAt'] = date('c');
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        $temp = tempnam($folder, 'energia_');
        if ($temp === false) throw new RuntimeException('Não foi possível criar cache temporário.');
        try {
            if (file_put_contents($temp, CACHE_GUARD . $json, LOCK_EX) === false || !rename($temp, CACHE_FILE)) throw new RuntimeException('Falha ao salvar cache.');
        } finally { if (is_file($temp)) unlink($temp); }
        painel_json($data);
    } finally { flock($lock, LOCK_UN); fclose($lock); }
} catch (Throwable $e) {
    painel_json(['error'=>$e->getMessage()], 500);
}
