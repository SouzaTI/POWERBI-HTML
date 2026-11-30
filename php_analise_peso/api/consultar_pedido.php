<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
executar(function(PDO $pdo): void {
    $id=str_replace('.','',(string)($_GET['pedido'] ?? ''));
    if (!preg_match('/^[0-9]{1,18}$/D',$id)) resposta(['ok'=>false,'erro'=>'Número de pedido inválido'],400);
    $st=$pdo->prepare("SELECT * FROM onepage.bi_peso_pedidos WHERE NUMEROPEDIDO = ? AND (DATADIGITACAO >= '2019-01-01' OR DATAFATURAMENTO >= '2019-01-01') AND CODIGOTRANSACAO IN (1,765,782,6,766)");
    $st->execute([$id]); $r=$st->fetch();
    if (!$r) resposta(['ok'=>false,'erro'=>'Pedido não encontrado'],404);
    resposta(['ok'=>true,'pedido'=>$r]);
});
