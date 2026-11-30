<?php
declare(strict_types=1);

function carregarEnvLocal(array $arquivos): void
{
    foreach ($arquivos as $arquivo) {
        if (!is_file($arquivo) || !is_readable($arquivo)) continue;
        foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linha) {
            $linha = trim($linha);
            if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) continue;
            [$chave, $valor] = array_map('trim', explode('=', $linha, 2));
            $valor = trim($valor, "\"'");
            if ($chave !== '' && getenv($chave) === false) putenv($chave . '=' . $valor);
        }
    }
}

carregarEnvLocal([
    dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env',
    __DIR__ . DIRECTORY_SEPARATOR . '.env',
]);

return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port' => (int) (getenv('DB_PORT') ?: 3307),
    'db_name' => getenv('DB_NAME') ?: 'onepage',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'timezone' => 'America/Sao_Paulo',
];
