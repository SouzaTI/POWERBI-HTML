<?php
$pagina_atual = 1;
$tem_mais_paginas = true; // Nossa chave do loop
$todos_os_dados = []; // O "carrinho" onde vamos guardar todas as batidas do mês

do {
    // 1. Monta a URL dinâmica injetando a página atual
    $url_historico = $base_url . "?start_date=2026-07-01&end_date=2026-07-31&max_results=50&page=" . $pagina_atual;

    // -> Aqui entra aquele mesmo código do cURL (com o .env) que fizemos no api_hoje.php <-

    // 2. Transforma a resposta JSON para um Array associativo do PHP
    $dados_api = json_decode($resposta_curl, true);

    // 3. Guarda os itens dessa página no nosso array principal
    if (isset($dados_api['_items'])) {
        $todos_os_dados = array_merge($todos_os_dados, $dados_api['_items']);
    }

    // 4. Pausa de meio segundo pra API não achar que somos um ataque DDoS e dar rate limit
    usleep(500000); 

    // 5. AQUI ENTRA A CONDIÇÃO DE PARADA!
    // Como o PHP vai saber a hora de mudar o $tem_mais_paginas pra false?

    $pagina_atual++; // Prepara a variável pra buscar a próxima página no próximo ciclo

} while ($tem_mais_paginas);

// Depois do loop, salva tudo no nosso cache_historico.json