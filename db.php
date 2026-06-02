<?php
/**
 * db.php - Central de Conexões do módulo BI (Livre de Hardcode)
 */

$envPath = __DIR__ . '/.env';

if (file_exists($envPath)) {
    $envVariables = parse_ini_file($envPath);
    
    $host = $envVariables['DB_HOST'] ?? null;
    $port = $envVariables['DB_PORT'] ?? null;
    $db   = $envVariables['DB_NAME'] ?? null;
    $user = $envVariables['DB_USER'] ?? null;
    $pass = $envVariables['DB_PASS'] ?? '';
    
    if (!$host || !$db || !$user) {
        die("Erro crítico: Variáveis obrigatórias não foram definidas no arquivo .env.");
    }
} else {
    die("Erro crítico: Arquivo .env não encontrado no módulo BI.");
}

try {
    // 1. GERA O DRIVER PDO (Para arquivos modernos)
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. GERA O DRIVER MYSQLI (Para arquivos estruturados antigos)
    $conn = new mysqli($host, $user, $pass, $db, $port);
    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
    }
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    die("Erro ao conectar ao banco do BI: " . $e->getMessage());
}
?>