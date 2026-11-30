<?php
declare(strict_types=1);

const APP_ROOT = __DIR__;
const CACHE_DIR = APP_ROOT . DIRECTORY_SEPARATOR . 'cache';

function carregar_env(string $arquivo): void
{
    if (!is_file($arquivo)) {
        throw new RuntimeException('Arquivo .env não encontrado em ' . $arquivo);
    }

    foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linha) {
        $linha = trim($linha);
        if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = explode('=', $linha, 2);
        $chave = trim($chave);
        $valor = trim(trim($valor), "\"'");
        if (getenv($chave) === false) {
            putenv($chave . '=' . $valor);
            $_ENV[$chave] = $valor;
        }
    }
}

carregar_env(APP_ROOT . DIRECTORY_SEPARATOR . '.env');
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Sao_Paulo');

function env_obrigatoria(string $chave): string
{
    $valor = getenv($chave);
    if ($valor === false || trim($valor) === '') {
        throw new RuntimeException("Variável obrigatória ausente no .env: {$chave}");
    }
    return trim($valor);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env_obrigatoria('DB_HOST');
    $porta = getenv('DB_PORT') ?: '3306';
    $banco = env_obrigatoria('DB_NAME');
    $usuario = env_obrigatoria('DB_USER');
    $senha = getenv('DB_PASS');
    $senha = $senha === false ? '' : $senha;

    $dsn = "mysql:host={$host};port={$porta};dbname={$banco};charset=utf8mb4";
    $pdo = new PDO($dsn, $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function cache_segundos(): int
{
    return max(0, (int) (getenv('CACHE_SECONDS') ?: 30));
}

function cache_ler(string $chave): ?array
{
    $arquivo = CACHE_DIR . DIRECTORY_SEPARATOR . hash('sha256', $chave) . '.json';
    if (!is_file($arquivo) || (time() - filemtime($arquivo)) > cache_segundos()) {
        return null;
    }
    $conteudo = file_get_contents($arquivo);
    $dados = $conteudo === false ? null : json_decode($conteudo, true);
    return is_array($dados) ? $dados : null;
}

function cache_gravar(string $chave, array $dados): void
{
    if (!is_dir(CACHE_DIR)) {
        mkdir(CACHE_DIR, 0775, true);
    }
    $arquivo = CACHE_DIR . DIRECTORY_SEPARATOR . hash('sha256', $chave) . '.json';
    $temporario = $arquivo . '.' . getmypid() . '.tmp';
    file_put_contents($temporario, json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    rename($temporario, $arquivo);
}
