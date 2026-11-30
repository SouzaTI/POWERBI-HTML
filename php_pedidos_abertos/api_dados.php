<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once __DIR__ . '/config.php';

function responder(array $dados, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    exit;
}

function data_parametro(string $nome): ?string
{
    $valor = trim((string) ($_GET[$nome] ?? ''));
    if ($valor === '') return null;
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    if (!$data || $data->format('Y-m-d') !== $valor) {
        throw new InvalidArgumentException("Data inválida em {$nome}.");
    }
    return $valor;
}

function inteiro_parametro(string $nome): ?int
{
    $valor = trim((string) ($_GET[$nome] ?? ''));
    if ($valor === '') return null;
    if (!preg_match('/^-?\d+$/', $valor)) {
        throw new InvalidArgumentException("Valor inválido em {$nome}.");
    }
    return (int) $valor;
}

function inteiros_parametro(string $nome): array
{
    $valor = trim((string) ($_GET[$nome] ?? ''));
    if ($valor === '') {
        return [];
    }

    $resultado = [];
    foreach (explode(',', $valor) as $parte) {
        $parte = trim($parte);
        if ($parte === '') {
            continue;
        }
        if (!preg_match('/^-?\d+$/', $parte)) {
            throw new InvalidArgumentException("Valor inválido em {$nome}.");
        }
        $resultado[] = (int) $parte;
    }

    return array_values(array_unique($resultado));
}

function placeholders_in(
    array $valores,
    string $prefixo,
    array &$params
): string {
    $marcadores = [];
    foreach (array_values($valores) as $indice => $valor) {
        $nome = ':' . $prefixo . $indice;
        $marcadores[] = $nome;
        $params[$nome] = $valor;
    }
    return implode(', ', $marcadores);
}

function executar(PDO $pdo, string $sql, array $params = []): array
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

try {
    $pdo = db();
    $inicio = data_parametro('inicio');
    $fim = data_parametro('fim');
    // Compatibilidade: aceita o novo parâmetro CSV `transacoes=1,765,782`
    // e também o parâmetro antigo `transacao=1`.
    $transacoesSelecionadas = inteiros_parametro('transacoes');
    $transacaoLegada = inteiro_parametro('transacao');
    if (!$transacoesSelecionadas && $transacaoLegada !== null) {
        $transacoesSelecionadas = [$transacaoLegada];
    }

    // Estas transações foram retiradas da operação do painel.
    $transacoesExcluidas = [32, 53, 701, 772, 780];
    $transacoesSelecionadas = array_values(array_filter(
        $transacoesSelecionadas,
        static fn (int $codigo): bool => !in_array($codigo, $transacoesExcluidas, true)
    ));

    $categoria = trim((string) ($_GET['categoria'] ?? ''));

    $limites = executar($pdo, "
        SELECT MIN(data_ref) data_minima, MAX(data_ref) data_maxima
        FROM (
            SELECT MIN(data_digitacao) data_ref FROM pedidos_abertos_atual
            UNION ALL
            SELECT MIN(data_faturamento) data_ref FROM pedidos_notas_atual
            UNION ALL
            SELECT MAX(data_digitacao) data_ref FROM pedidos_abertos_atual
            UNION ALL
            SELECT MAX(data_faturamento) data_ref FROM pedidos_notas_atual
        ) datas
    ")[0] ?? [];

    $inicio = $inicio ?: ($limites['data_minima'] ?? date('Y-m-01'));
    $fim = $fim ?: ($limites['data_maxima'] ?? date('Y-m-d'));
    if ($inicio > $fim) {
        throw new InvalidArgumentException('A data inicial não pode ser maior que a final.');
    }

    // Altere a versao sempre que novas fontes/metricas forem incorporadas.
    // Isso impede que uma resposta produzida antes da carga da nova tabela
    // continue exibindo totais zerados.
    $cacheChave = json_encode([
        'pedidos-e-cargas-sairam-v12-multi-transacoes-10dias',
        $inicio,
        $fim,
        $transacoesSelecionadas,
        $categoria,
    ]);
    if (($cache = cache_ler($cacheChave)) !== null) {
        $cache['cache'] = true;
        responder($cache);
    }

    $filtroPedidos = ['p.data_digitacao BETWEEN :inicio_p AND :fim_p'];
    $paramsPedidos = [':inicio_p' => $inicio, ':fim_p' => $fim];
    $filtroNotas = ['n.data_faturamento BETWEEN :inicio_n AND :fim_n'];
    $paramsNotas = [':inicio_n' => $inicio, ':fim_n' => $fim];

    // Situação de carga consolidada: uma linha por pedido.
    $filtroCargas = ['c.data_faturamento BETWEEN :inicio_c AND :fim_c'];
    $paramsCargas = [':inicio_c' => $inicio, ':fim_c' => $fim];

    // "Cargas Sairam" segue a mesma regra do relatorio CSH2008i:
    // data de finalizacao da conferencia (CSHEntregas.ConfDataFim).
    // Esta metrica e independente dos filtros de transacao/categoria,
    // pois o relatorio operacional de conferencia tambem nao usa esses filtros.
    $filtroCargasConferidas = [
        'cc.data_conf_fim BETWEEN :inicio_cc AND :fim_cc'
    ];
    $paramsCargasConferidas = [
        ':inicio_cc' => $inicio,
        ':fim_cc' => $fim,
    ];

    // Lista operacional "Pedidos sem carga":
    // janela móvel fixa de 10 dias, independente do período principal da tela.
    // A data continua visível no quadro principal enquanto houver pedido aberto
    // ou pedido SEM CARGA, respeitando esta janela de 10 dias para datas que
    // existirem apenas por pendência logística.
    $filtroSemCarga = [
        'c.data_faturamento BETWEEN DATE_SUB(CURDATE(), INTERVAL 9 DAY) AND CURDATE()'
    ];
    $paramsSemCarga = [];

    $filtroEmitidos = ['e.data_implantacao BETWEEN :inicio_e AND :fim_e'];
    $paramsEmitidos = [':inicio_e' => $inicio, ':fim_e' => $fim];

    // Valor faturado continua vindo da base de pedidos emitidos/faturados,
    // mas agora aceita todas as transações restantes, exceto as excluídas.
    $filtroFaturados = [
        'e.data_faturamento BETWEEN :inicio_f AND :fim_f',
        "e.situacao_pedido = 'FATURADO'",
        'e.codigo_transacao NOT IN (32, 53, 701, 772, 780)',
    ];
    $paramsFaturados = [':inicio_f' => $inicio, ':fim_f' => $fim];

    // A CONTAGEM de Total Faturado passa a usar a mesma fonte da coluna Total NFs:
    // notas fiscais válidas. Mantemos Total NFs temporariamente para comparação.
    $filtroFaturadosNotas = [
        'n.data_faturamento BETWEEN :inicio_fn AND :fim_fn',
        "n.status_nota <> 'CANCELADA'",
        'n.codigo_transacao NOT IN (32, 53, 701, 772, 780)',
    ];
    $paramsFaturadosNotas = [':inicio_fn' => $inicio, ':fim_fn' => $fim];

    if ($transacoesSelecionadas) {
        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_p_',
            $paramsPedidos
        );
        $filtroPedidos[] = "p.codigo_transacao IN ({$ph})";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_n_',
            $paramsNotas
        );
        $filtroNotas[] = "n.codigo_transacao IN ({$ph})";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_c_',
            $paramsCargas
        );
        $filtroCargas[] = "EXISTS (
            SELECT 1
            FROM pedidos_notas_atual nx
            WHERE nx.numero_pedido = c.numero_pedido
              AND nx.status_nota <> 'CANCELADA'
              AND nx.codigo_transacao IN ({$ph})
        )";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_sc_',
            $paramsSemCarga
        );
        $filtroSemCarga[] = "EXISTS (
            SELECT 1
            FROM pedidos_notas_atual nx
            WHERE nx.numero_pedido = c.numero_pedido
              AND nx.status_nota <> 'CANCELADA'
              AND nx.codigo_transacao IN ({$ph})
        )";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_e_',
            $paramsEmitidos
        );
        $filtroEmitidos[] = "e.codigo_transacao IN ({$ph})";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_f_',
            $paramsFaturados
        );
        $filtroFaturados[] = "e.codigo_transacao IN ({$ph})";

        $ph = placeholders_in(
            $transacoesSelecionadas,
            'transacao_fn_',
            $paramsFaturadosNotas
        );
        $filtroFaturadosNotas[] = "n.codigo_transacao IN ({$ph})";
    }

    if ($categoria !== '') {
        $filtroPedidos[] = 'p.categoria_transacao = :categoria_p';
        $paramsPedidos[':categoria_p'] = $categoria;
        $filtroNotas[] = 'n.categoria_transacao = :categoria_n';
        $paramsNotas[':categoria_n'] = $categoria;

        $filtroCargas[] = "EXISTS (
            SELECT 1
            FROM pedidos_notas_atual nx
            WHERE nx.numero_pedido = c.numero_pedido
              AND nx.status_nota <> 'CANCELADA'
              AND nx.categoria_transacao = :categoria_c
        )";
        $paramsCargas[':categoria_c'] = $categoria;

        $filtroSemCarga[] = "EXISTS (
            SELECT 1
            FROM pedidos_notas_atual nx
            WHERE nx.numero_pedido = c.numero_pedido
              AND nx.status_nota <> 'CANCELADA'
              AND nx.categoria_transacao = :categoria_sc
        )";
        $paramsSemCarga[':categoria_sc'] = $categoria;

        $filtroEmitidos[] = 'e.categoria_transacao = :categoria_e';
        $paramsEmitidos[':categoria_e'] = $categoria;
        $filtroFaturados[] = 'e.categoria_transacao = :categoria_f';
        $paramsFaturados[':categoria_f'] = $categoria;
        $filtroFaturadosNotas[] = 'n.categoria_transacao = :categoria_fn';
        $paramsFaturadosNotas[':categoria_fn'] = $categoria;
    }

    $wherePedidos = implode(' AND ', $filtroPedidos);
    $whereNotas = implode(' AND ', $filtroNotas);
    $whereCargas = implode(' AND ', $filtroCargas);
    $whereCargasConferidas = implode(' AND ', $filtroCargasConferidas);
    $whereSemCarga = implode(' AND ', $filtroSemCarga);
    $whereEmitidos = implode(' AND ', $filtroEmitidos);
    $whereFaturados = implode(' AND ', $filtroFaturados);
    $whereFaturadosNotas = implode(' AND ', $filtroFaturadosNotas);

    $pedidos = executar($pdo, "
        SELECT
            p.data_digitacao data,
            SUM(p.quantidade_digitada) total_digitado,
            SUM(p.quantidade_processada) total_processado,
            SUM(p.quantidade_aberta) total_aberto,
            ROUND(SUM(p.valor_digitado), 2) valor_digitado,
            ROUND(SUM(p.valor_processado), 2) valor_processado,
            ROUND(SUM(p.valor_pedido), 2) valor_aberto,
            SUM(p.quantidade_sku) total_sku,
            SUM(p.quantidade_volume) total_volume,
            ROUND(AVG(p.valor_pedido), 2) ticket_medio
        FROM pedidos_abertos_atual p
        WHERE {$wherePedidos}
        GROUP BY p.data_digitacao
        ORDER BY p.data_digitacao
    ", $paramsPedidos);

    $notas = executar($pdo, "
        SELECT
            n.data_faturamento data,
            SUM(CASE WHEN n.status_nota <> 'CANCELADA' THEN 1 ELSE 0 END) total_nfs,
            SUM(CASE WHEN n.status_nota = 'CANCELADA' THEN 1 ELSE 0 END) nfs_canceladas
        FROM pedidos_notas_atual n
        WHERE {$whereNotas}
        GROUP BY n.data_faturamento
        ORDER BY n.data_faturamento
    ", $paramsNotas);

    // Ped C/Carga, Ped S/Carga e Cargas vêm da tabela consolidada.
    // SAIU_EMPRESA não entra em nenhum dos dois indicadores.
    $cargas = executar($pdo, "
        SELECT
            c.data_faturamento data,
            COUNT(DISTINCT CASE
                WHEN c.status_carga = 'COM CARGA' THEN c.numero_pedido
            END) pedidos_com_carga,
            COUNT(DISTINCT CASE
                WHEN c.status_carga = 'SEM CARGA' THEN c.numero_pedido
            END) pedidos_sem_carga,
            COUNT(DISTINCT CASE
                WHEN c.status_carga = 'SAIU_EMPRESA' THEN c.numero_pedido
            END) pedidos_sairam,
            COUNT(DISTINCT CASE
                WHEN c.status_carga = 'COM CARGA' THEN c.numero_carga_atual
            END) cargas_distintas
        FROM pedidos_cargas_atual c
        WHERE {$whereCargas}
        GROUP BY c.data_faturamento
        ORDER BY c.data_faturamento
    ", $paramsCargas);

    $cargasConferidas = executar($pdo, "
        SELECT
            cc.data_conf_fim data,
            COUNT(DISTINCT cc.numero_carga) cargas_sairam
        FROM cargas_conferidas_atual cc
        WHERE {$whereCargasConferidas}
        GROUP BY cc.data_conf_fim
        ORDER BY cc.data_conf_fim
    ", $paramsCargasConferidas);

    $emitidos = executar($pdo, "
        SELECT
            e.data_implantacao data,
            COUNT(DISTINCT CASE WHEN e.situacao_pedido <> 'CANCELADO' THEN e.numero_pedido END) total_emitido,
            ROUND(SUM(e.valor_emitido), 2) valor_emitido
        FROM pedidos_emitidos_atual e
        WHERE {$whereEmitidos}
        GROUP BY e.data_implantacao
        ORDER BY e.data_implantacao
    ", $paramsEmitidos);

    // Contagem faturada: mesma granularidade de Total NFs (uma linha por NF válida),
    // excluindo apenas as transações 32, 53, 701, 772 e 780.
    $faturados = executar($pdo, "
        SELECT
            n.data_faturamento data,
            COUNT(*) total_faturado
        FROM pedidos_notas_atual n
        WHERE {$whereFaturadosNotas}
        GROUP BY n.data_faturamento
        ORDER BY n.data_faturamento
    ", $paramsFaturadosNotas);

    // Valor faturado: mantido na base de pedidos emitidos, com a mesma exclusão
    // de transações usada para a contagem.
    $valoresFaturados = executar($pdo, "
        SELECT
            e.data_faturamento data,
            ROUND(SUM(e.valor_emitido), 2) valor_faturado
        FROM pedidos_emitidos_atual e
        WHERE {$whereFaturados}
        GROUP BY e.data_faturamento
        ORDER BY e.data_faturamento
    ", $paramsFaturados);

    // ============================================================
    // DATAS EXIBIDAS NO PAINEL
    //
    // Regra:
    // 1) Se ainda existe Total Aberto na data, a linha permanece.
    // 2) Se Total Aberto zerou, a linha pode continuar enquanto houver
    //    Ped S/Carga, mas somente dentro dos últimos 10 dias.
    // 3) Se Total Aberto = 0 e Ped S/Carga = 0, a linha desaparece.
    //
    // Importante: datas antigas NÃO são criadas apenas por histórico
    // logístico. Isso evita o efeito de carregar julho/agosto inteiro.
    // ============================================================

    $porData = [];

    $linhaVazia = static function (string $data): array {
        return [
            'data' => $data,
            'total_digitado' => 0,
            'total_processado' => 0,
            'total_aberto' => 0,
            'valor_digitado' => 0,
            'valor_processado' => 0,
            'valor_aberto' => 0,
            'total_sku' => 0,
            'total_volume' => 0,
            'ticket_medio' => 0,
            'total_nfs' => 0,
            'nfs_canceladas' => 0,
            'pedidos_com_carga' => 0,
            'pedidos_sem_carga' => 0,
            'pedidos_sairam' => 0,
            'cargas_sairam' => 0,
            'cargas_distintas' => 0,
            'total_emitido' => 0,
            'valor_emitido' => 0,
            'total_faturado' => 0,
            'valor_faturado' => 0,
        ];
    };

    // Primeiro: datas que possuem pedidos atualmente em aberto.
    foreach ($pedidos as $linha) {
        $data = $linha['data'];

        if (!isset($porData[$data])) {
            $porData[$data] = $linhaVazia($data);
        }

        $porData[$data] = array_merge($porData[$data], $linha);
    }

    // Depois: permite criar uma data SEM pedidos abertos somente quando:
    // - existem pedidos SEM CARGA; e
    // - a data está dentro dos últimos 10 dias.
    $limiteSemCargaPrincipal = date('Y-m-d', strtotime('-9 days'));

    foreach ($cargas as $linha) {
        $data = $linha['data'];
        $semCargaData = (int) ($linha['pedidos_sem_carga'] ?? 0);

        if (!isset($porData[$data])) {
            if ($semCargaData <= 0 || $data < $limiteSemCargaPrincipal) {
                continue;
            }

            $porData[$data] = $linhaVazia($data);
        }

        $porData[$data] = array_merge($porData[$data], $linha);
    }

    // Notas fiscais complementam somente datas que já devem aparecer.
    foreach ($notas as $linha) {
        $data = $linha['data'];

        if (!isset($porData[$data])) {
            continue;
        }

        $porData[$data] = array_merge($porData[$data], $linha);
    }

    // Cargas conferidas / saídas.
    foreach ($cargasConferidas as $linha) {
        $data = $linha['data'];

        if (!isset($porData[$data])) {
            continue;
        }

        $porData[$data] = array_merge($porData[$data], $linha);
    }

    // Pedidos emitidos.
    foreach ($emitidos as $linha) {
        $data = $linha['data'];

        if (isset($porData[$data])) {
            $porData[$data] = array_merge($porData[$data], $linha);
        }
    }

    // Total faturado.
    foreach ($faturados as $linha) {
        $data = $linha['data'];

        if (isset($porData[$data])) {
            $porData[$data] = array_merge($porData[$data], $linha);
        }
    }

    // Valor faturado.
    foreach ($valoresFaturados as $linha) {
        $data = $linha['data'];

        if (isset($porData[$data])) {
            $porData[$data] = array_merge($porData[$data], $linha);
        }
    }

    ksort($porData);

    $dias = ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sáb'];
    $linhas = [];
    foreach ($porData as $linha) {
        $aberto = (int) ($linha['total_aberto'] ?? 0);
        $semCarga = (int) ($linha['pedidos_sem_carga'] ?? 0);

        // A linha só some quando não há mais pedido aberto
        // e também não há mais pedido SEM CARGA.
        if ($aberto <= 0 && $semCarga <= 0) {
            continue;
        }

        $linha['dia'] = $dias[(int) date('w', strtotime($linha['data']))];
        $linha['sku_por_pedido'] = $aberto > 0 ? round((float) $linha['total_sku'] / $aberto, 2) : 0;
        $linha['volume_por_pedido'] = $aberto > 0 ? round((float) $linha['total_volume'] / $aberto, 2) : 0;
        $linhas[] = $linha;
    }

    $totais = [
        'total_digitado' => 0, 'total_processado' => 0, 'total_aberto' => 0,
        'valor_digitado' => 0.0, 'valor_processado' => 0.0, 'valor_aberto' => 0.0,
        'total_sku' => 0.0, 'total_volume' => 0.0, 'total_nfs' => 0,
        'nfs_canceladas' => 0, 'pedidos_com_carga' => 0,
        'pedidos_sem_carga' => 0, 'pedidos_sairam' => 0,
        'cargas_sairam' => 0, 'cargas_distintas' => 0,
        'total_emitido' => 0, 'valor_emitido' => 0.0,
        'total_faturado' => 0, 'valor_faturado' => 0.0,
    ];
    foreach ($linhas as $linha) {
        foreach (array_keys($totais) as $campo) {
            $totais[$campo] += (float) ($linha[$campo] ?? 0);
        }
    }
    $totais['ticket_medio'] = $totais['total_aberto'] > 0 ? round($totais['valor_aberto'] / $totais['total_aberto'], 2) : 0;
    $totais['sku_por_pedido'] = $totais['total_aberto'] > 0 ? round($totais['total_sku'] / $totais['total_aberto'], 2) : 0;
    $totais['volume_por_pedido'] = $totais['total_aberto'] > 0 ? round($totais['total_volume'] / $totais['total_aberto'], 2) : 0;

    $transacoes = executar($pdo, "
        SELECT codigo_transacao, MAX(descricao) descricao, MAX(categoria) categoria
        FROM (
            SELECT codigo_transacao,
                   CAST(NULL AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci descricao,
                   CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_abertos_atual
            UNION ALL
            SELECT codigo_transacao,
                   CONVERT(descricao_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci descricao,
                   CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_notas_atual
            UNION ALL
            SELECT codigo_transacao,
                   CAST(NULL AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci descricao,
                   CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_emitidos_atual
        ) t
        WHERE codigo_transacao NOT IN (32, 53, 701, 772, 780)
        GROUP BY codigo_transacao
        ORDER BY codigo_transacao
    ");
    $categorias = executar($pdo, "
        SELECT categoria FROM (
            SELECT DISTINCT CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_abertos_atual
            UNION
            SELECT DISTINCT CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_notas_atual
            UNION
            SELECT DISTINCT CONVERT(categoria_transacao USING utf8mb4) COLLATE utf8mb4_unicode_ci categoria
            FROM pedidos_emitidos_atual
        ) c WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria
    ");

    $detalhes = executar($pdo, "
        SELECT p.numero_pedido, p.data_digitacao, p.situacao_pedido,
               p.codigo_transacao, p.categoria_transacao, p.codigo_cliente,
               p.dias_em_aberto, p.quantidade_sku, p.quantidade_volume, p.valor_pedido
        FROM pedidos_abertos_atual p
        WHERE {$wherePedidos}
        ORDER BY p.dias_em_aberto DESC, p.valor_pedido DESC
    ", $paramsPedidos);

    // Lista operacional de pedidos sem carga.
    // Usa a mesma classificação consolidada que alimenta os indicadores.
    $detalhesSemCarga = executar($pdo, "
        SELECT
            c.numero_pedido,
            c.data_faturamento,
            c.status_carga,
            c.numero_carga_atual,
            c.placa,
            c.motorista,
            c.origem_status_carga,
            n.situacao_pedido,
            n.codigo_transacao,
            n.categoria_transacao,
            n.codigo_cliente
        FROM pedidos_cargas_atual c
        LEFT JOIN pedidos_notas_atual n
          ON n.id_nota = (
              SELECT MIN(n2.id_nota)
              FROM pedidos_notas_atual n2
              WHERE n2.numero_pedido = c.numero_pedido
                AND n2.status_nota <> 'CANCELADA'
          )
        WHERE {$whereSemCarga}
          AND c.status_carga = 'SEM CARGA'
        ORDER BY c.data_faturamento DESC, c.numero_pedido DESC
    ", $paramsSemCarga);

    $atualizacao = executar($pdo, "
        SELECT MAX(atualizado_em) atualizado_em FROM (
            SELECT MAX(atualizado_em) atualizado_em FROM pedidos_abertos_atual
            UNION ALL SELECT MAX(atualizado_em) FROM pedidos_notas_atual
            UNION ALL SELECT MAX(atualizado_em) FROM pedidos_emitidos_atual
            UNION ALL SELECT MAX(atualizado_em) FROM pedidos_cargas_atual
            UNION ALL SELECT MAX(atualizado_em) FROM cargas_conferidas_atual
        ) a
    ")[0]['atualizado_em'] ?? null;

    $resposta = [
        'sucesso' => true, 'cache' => false, 'gerado_em' => date('Y-m-d H:i:s'),
        'ultima_atualizacao' => $atualizacao,
        'periodo' => ['inicio' => $inicio, 'fim' => $fim],
        'periodo_sem_carga' => [
            'inicio' => date('Y-m-d', strtotime('-9 days')),
            'fim' => date('Y-m-d'),
            'dias' => 10,
        ],
        'limites' => $limites, 'filtros' => ['transacoes' => $transacoes, 'categorias' => $categorias],
        'totais' => $totais,
        'diario' => $linhas,
        'detalhes' => $detalhes,
        'detalhes_sem_carga' => $detalhesSemCarga,
    ];
    cache_gravar($cacheChave, $resposta);
    responder($resposta);
} catch (InvalidArgumentException $e) {
    responder(['sucesso' => false, 'erro' => $e->getMessage()], 422);
} catch (Throwable $e) {
    error_log('[Pedidos em Aberto] ' . $e->getMessage());
    responder(['sucesso' => false, 'erro' => 'Não foi possível consultar os dados.', 'detalhe' => $e->getMessage()], 500);
}
