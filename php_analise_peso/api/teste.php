<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
executar(function(PDO $pdo): void {
 $r=$pdo->query("SELECT COUNT(*) AS registros, SUM(CASE WHEN SITUACAOANALISE IN ('PROCESSADO','FATURADO') THEN 1 ELSE 0 END) AS validos, SUM(CASE WHEN SITUACAOANALISE IN ('PROCESSADO','FATURADO') THEN VALORPEDIDO ELSE 0 END) AS valor_valido, SUM(CASE WHEN SITUACAOANALISE IN ('PROCESSADO','FATURADO') THEN PESOTOTAL ELSE 0 END) AS peso_valido FROM onepage.bi_peso_pedidos")->fetch();
 resposta(['ok'=>true,'banco'=>'onepage','totais'=>$r,'controle'=>controle($pdo)]);
});
