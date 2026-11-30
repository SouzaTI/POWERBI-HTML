<?php
// API de leitura; configuração mantida fora do htdocs.
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function resposta(array $data, int $status=200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    exit;
}
function executar(callable $fn): void {
    try {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') resposta(['ok'=>false,'erro'=>'Método não permitido'],405);
        $path=dirname(__DIR__,4).DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'analise_peso.php';
        if (!is_file($path)) throw new RuntimeException('Configuração externa ausente');
        $c=require $path;
        // Teste local apenas até integrar autenticação do portal.
        if (empty($c['allow_remote']) && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)) resposta(['ok'=>false,'erro'=>'API em validação local'],403);
        $pdo=new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname=onepage;charset=utf8mb4',$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
        $fn($pdo);
    } catch(Throwable $e) { error_log('analise_peso: '.get_class($e).' / codigo '.$e->getCode()); resposta(['ok'=>false,'erro'=>'Falha na API. Confira configuração, permissões e log PHP.'],500); }
}
function controle(PDO $pdo): array {return $pdo->query('SELECT ultimo_inicio, ultimo_sucesso, quantidade FROM onepage.bi_peso_controle WHERE id=1')->fetch() ?: [];}
