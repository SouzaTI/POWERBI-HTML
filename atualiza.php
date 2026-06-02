<?php
// Execute este script uma única vez para atualizar todas as senhas

require_once __DIR__ . '/db.php';
$hash = password_hash('Souza@123', PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password='$hash', must_change_password=1");
echo "Todas as senhas foram atualizadas para 123456 e marcado para trocar no primeiro acesso.";
?>