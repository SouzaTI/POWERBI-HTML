<?php

header('Content-Type: text/plain; charset=utf-8');

$root = '\\\\SRV-DADOS01\\Dados$\\BI\\Facilities\\CONTROLE DE ENERGIA\\Análise Energia';

$arquivos = [
    'SOLARMAN' => $root . '\\01_SOLARMAN\\Auditoria Energia Solar 2026_07_01-2026_09_30.xlsx',
    'ENEL' => $root . '\\02_ENEL\\02_ENEL.xlsx',
    'MANUAL' => $root . '\\03_LEITURA_MANUAL\\03_LEITURA_MANUAL.xlsx'
];

foreach ($arquivos as $nome => $caminho) {

    echo "=== {$nome} ===\n";

    $handle = @fopen($caminho, 'rb');

    if ($handle === false) {
        echo "ERRO: Nao foi possivel abrir o Excel.\n\n";
        continue;
    }

    $assinatura = fread($handle, 4);

    fclose($handle);

    echo "ABERTURA: OK\n";
    echo "ASSINATURA XLSX: " . bin2hex($assinatura) . "\n\n";
}