<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone']);

function responder(array $conteudo, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($conteudo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

try {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_port'], $config['db_name']);
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $datas = $pdo->query(
        "SELECT DATE(concluido_em) data_posicao,
                MAX(concluido_em) ultima_carga,
                COUNT(*) quantidade_cargas
           FROM giro_cargas
          WHERE status='CONCLUIDO' AND concluido_em IS NOT NULL
          GROUP BY DATE(concluido_em)
          ORDER BY data_posicao DESC"
    )->fetchAll();

    $dataSolicitada = trim((string) ($_GET['data'] ?? ''));
    $historico = $dataSolicitada !== '';
    $idExtracao = null;
    $carga = [];

    if ($historico) {
        $dataValida = DateTime::createFromFormat('Y-m-d', $dataSolicitada);
        if (!$dataValida || $dataValida->format('Y-m-d') !== $dataSolicitada) {
            responder(['success' => false, 'error' => 'A data informada é inválida.'], 422);
        }
        $stmt = $pdo->prepare(
            "SELECT id_extracao, concluido_em, quantidade_registros
               FROM giro_cargas
              WHERE status='CONCLUIDO' AND DATE(concluido_em)=?
              ORDER BY concluido_em DESC LIMIT 1"
        );
        $stmt->execute([$dataSolicitada]);
        $carga = $stmt->fetch() ?: [];
        if (!$carga) responder(['success' => false, 'error' => 'Não existe uma posição concluída para a data selecionada.'], 404);
        $idExtracao = $carga['id_extracao'];
        $tabela = 'giro_produtos_historico';
        $where = ' WHERE id_extracao = ?';
        $params = [$idExtracao];
    } else {
        $tabela = 'giro_produtos_atual';
        $where = '';
        $params = [];
        $carga = $pdo->query(
            "SELECT id_extracao, concluido_em, quantidade_registros
               FROM giro_cargas
              WHERE status='CONCLUIDO'
              ORDER BY concluido_em DESC LIMIT 1"
        )->fetch() ?: [];
        $idExtracao = $carga['id_extracao'] ?? null;
    }

    $sqlMetricas = "SELECT COUNT(*) quantidade_produtos,
                           COALESCE(SUM(estoque_atual),0) estoque_total,
                           COALESCE(SUM(valor_estoque_custo),0) valor_estoque_custo,
                           COALESCE(SUM(valor_estoque_venda),0) valor_estoque_venda,
                           COALESCE(SUM(status_custo='SEM CUSTO'),0) sem_custo,
                           COALESCE(SUM(status_preco='SEM PREÇO'),0) sem_preco,
                           COALESCE(SUM(status_venda LIKE 'SEM%'),0) sem_venda_periodo
                      FROM {$tabela}{$where}";
    $stmt = $pdo->prepare($sqlMetricas); $stmt->execute($params); $metricas = $stmt->fetch() ?: [];
    foreach ($metricas as $chave => $valor) {
        $metricas[$chave] = str_contains($chave, 'quantidade') || str_starts_with($chave, 'sem_') ? (int) $valor : (float) $valor;
    }

    $sqlDados = "SELECT codigo_item codigo, referencia, codigo_produto,
                        descricao_item produto, descricao_referencia,
                        codigo_linha_comercial, descricao_linha_comercial linha,
                        DATE_FORMAT(data_ultima_venda,'%Y-%m-%d') ultima_venda,
                        estoque_atual estoque, reserva_atual reserva,
                        estoque_disponivel disponivel, giro_estoque giro,
                        custo_medio custo, preco_atual, preco_anterior,
                        variacao_preco, preco_medio_praticado preco_praticado,
                        margem_unitaria, margem_percentual,
                        quantidade_vendida_historico quantidade_vendida,
                        valor_vendido_historico valor_vendido,
                        cobertura_estimada_dias cobertura_dias,
                        valor_estoque_custo, valor_estoque_venda,
                        status_custo, status_preco, status_venda, id_extracao
                   FROM {$tabela}{$where}
                  ORDER BY descricao_item, codigo_item, referencia";
    $stmt = $pdo->prepare($sqlDados); $stmt->execute($params); $dados = $stmt->fetchAll();
    $camposNumericos = ['estoque','reserva','disponivel','giro','custo','preco_atual','preco_anterior','variacao_preco','preco_praticado','margem_unitaria','margem_percentual','quantidade_vendida','valor_vendido','cobertura_dias','valor_estoque_custo','valor_estoque_venda'];
    foreach ($dados as &$registro) foreach ($camposNumericos as $campo) $registro[$campo] = (float) $registro[$campo];
    unset($registro);

    $sqlLinhas = "SELECT DISTINCT descricao_linha_comercial FROM {$tabela}{$where} AND descricao_linha_comercial IS NOT NULL AND descricao_linha_comercial <> '' ORDER BY descricao_linha_comercial";
    if ($where === '') $sqlLinhas = "SELECT DISTINCT descricao_linha_comercial FROM {$tabela} WHERE descricao_linha_comercial IS NOT NULL AND descricao_linha_comercial <> '' ORDER BY descricao_linha_comercial";
    $stmt = $pdo->prepare($sqlLinhas); $stmt->execute($params); $linhas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    responder([
        'success' => true,
        'meta' => [
            'id_extracao' => $idExtracao,
            'csv_modificado_em' => isset($carga['concluido_em']) ? date('d/m/Y H:i:s', strtotime($carga['concluido_em'])) : null,
            'data_posicao' => $historico ? $dataSolicitada : date('Y-m-d', strtotime($carga['concluido_em'] ?? 'now')),
            'modo' => $historico ? 'historico' : 'atual',
            'origem' => 'Progress/GCOM via MariaDB onepage',
        ],
        'datas_disponiveis' => $datas,
        'metricas' => $metricas,
        'filtros' => ['linhas' => $linhas],
        'dados' => $dados,
    ]);
} catch (Throwable $erro) {
    responder(['success' => false, 'error' => 'Não foi possível consultar os dados da Análise de Giro.', 'detalhe' => $erro->getMessage()], 503);
}
