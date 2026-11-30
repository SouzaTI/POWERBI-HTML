<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
executar(function(PDO $pdo): void {resposta(['ok'=>true,'controle'=>controle($pdo)]);});
