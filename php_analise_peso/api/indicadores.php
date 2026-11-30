<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
executar(function(PDO $pdo): void {
    $ref=$_GET['referencia'] ?? 'digitacao';
    if (!in_array($ref,['digitacao','faturamento'],true)) resposta(['ok'=>false,'erro'=>'Referência inválida'],400);
    $campo=$ref==='faturamento'?'DATAFATURAMENTO':'DATADIGITACAO';
    // Mesma precedência da V15; não confundir digitado com processado.
    $sit="CASE WHEN DATACANCELAMENTO IS NOT NULL THEN CASE WHEN DATAFATURAMENTO IS NOT NULL THEN 'DEVOLVIDO' ELSE 'CANCELADO' END WHEN UPPER(TRIM(SITUACAOORIGINAL))='CANCELADO' THEN 'CANCELADO' WHEN UPPER(TRIM(SITUACAOORIGINAL))='FATURADO' AND DATAFATURAMENTO IS NOT NULL THEN 'FATURADO' WHEN UPPER(TRIM(SITUACAOORIGINAL)) IN ('DIGITADO','PROCESSADO') AND DATAFATURAMENTO IS NULL THEN UPPER(TRIM(SITUACAOORIGINAL)) ELSE 'INCONSISTENTE' END";
    $sql="SELECT $campo AS data, CODIGOTRANSACAO AS codigo, $sit AS situacao, COUNT(*) AS pedidos, COALESCE(SUM(VALORPEDIDO),0) AS valor, COALESCE(SUM(PESOTOTAL),0) AS peso, SUM(CASE WHEN PESOTOTAL IS NULL OR PESOTOTAL<=0 THEN 1 ELSE 0 END) AS sem_peso, SUM(CASE WHEN VALORPEDIDO IS NULL THEN 1 ELSE 0 END) AS sem_valor FROM onepage.bi_peso_pedidos WHERE $campo >= '2019-01-01' AND CODIGOTRANSACAO IN (1,765,782,6,766) GROUP BY $campo,CODIGOTRANSACAO,$sit ORDER BY $campo,CODIGOTRANSACAO,situacao";
    // Cache privado, fora do htdocs, por versão de sincronização.
    $dir=dirname(__DIR__,4).DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'analise_peso_cache';
    if (!is_dir($dir)) @mkdir($dir,0700,true);
    $path=$dir.DIRECTORY_SEPARATOR.$ref.'_desde2019_v1.json';
    $lock=@fopen($path.'.lock','c');
    if ($lock && !flock($lock,LOCK_EX)) {fclose($lock);$lock=false;}
    $current=controle($pdo);
    if ($lock && is_file($path) && !empty($current['ultimo_sucesso'])) {
        $cached=json_decode((string)file_get_contents($path),true);
        if (is_array($cached) && ($cached['controle']['ultimo_sucesso']??null)===$current['ultimo_sucesso'] && (string)($cached['controle']['quantidade']??'')===(string)$current['quantidade']) {
            flock($lock,LOCK_UN);fclose($lock);$cached['cache']='hit';resposta($cached);
        }
    }
    // Leitura consistente dos dados e do controle de sincronização.
    $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $pdo->beginTransaction();
    $meta=controle($pdo);
    $rows=$pdo->query($sql)->fetchAll();
    $pdo->commit();
    $result=['ok'=>true,'referencia'=>$ref,'controle'=>$meta,'grupos'=>count($rows),'dados'=>$rows,'cache'=>'miss'];
    if ($lock) {
        @file_put_contents($path,json_encode($result,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
        flock($lock,LOCK_UN);fclose($lock);
    }
    resposta($result);
});
