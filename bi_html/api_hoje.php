<?php
// Define que vamos devolver um JSON limpinho pro HTML
header('Content-Type: application/json');

// 1. Abrindo o cofre: Lendo o .env nativamente
// O __DIR__ garante que ele vai procurar o .env na mesma pasta do script
$env = parse_ini_file(__DIR__ . '/.env');
$token_tique_taque = $env['TIQUE_TAQUE_TOKEN'] ?? '';

// Se o token sumir ou der erro na leitura, a gente já barra pra não quebrar a API
if(empty($token_tique_taque)) {
    echo json_encode(["erro" => "Token do Tique Taque não encontrado no .env!"]);
    exit;
}

// 2. Definindo a variável de "Hoje" dinamicamente
$hoje = date('Y-m-d'); 
$arquivo_cache = 'cache_hoje.json';
$tempo_vida = 60; // 60 segundos de vida (o nosso micro-cache)

// 3. O Garçom checa o bloquinho: O cache ainda vale?
if (file_exists($arquivo_cache) && (time() - filemtime($arquivo_cache)) < $tempo_vida) {
    // Tá fresquinho! Devolve direto do SSD e economiza requisição
    echo file_get_contents($arquivo_cache);
    exit;
}

// 4. Se o cache expirou, bora bater na porta da cozinha (API)
$base_url = "https://api.tiquetaque.com/v2.1/times";
// Jogando max_results lá em cima pra pegar todo mundo que bateu ponto hoje de uma vez
$url_hoje = $base_url . "?start_date=" . $hoje . "&end_date=" . $hoje . "&max_results=500";

// Iniciando o cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url_hoje);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// A MÁGICA AQUI: Autenticação HTTP Basic injetando o token do .env
curl_setopt($ch, CURLOPT_USERPWD, "public:" . $token_tique_taque);
curl_setopt($ch, CURLOPT_TIMEOUT, 15); // Se a API demorar mais de 15s, a gente desiste pra não travar o Apache

// Executando o pedido
$resposta = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 5. Tratando a resposta da cozinha
if ($http_code == 200 && $resposta) {
    // Sucesso! Atualiza o nosso bloquinho de cache e devolve pro front
    file_put_contents($arquivo_cache, $resposta);
    echo $resposta;
} else {
    // Deu ruim na API (caiu, rate limit, etc). 
    // Estratégia de fallback: tenta entregar o cache velho se ele existir pra tela não ficar em branco!
    if(file_exists($arquivo_cache)) {
        echo file_get_contents($arquivo_cache);
    } else {
        echo json_encode(["erro" => "Falha na API e sem cache disponível. Código HTTP: " . $http_code]);
    }
}
?>