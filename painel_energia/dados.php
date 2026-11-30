<?php
/** Endpoint de processamento sob demanda: NÃO cria JSON e NÃO agenda tarefas. */
declare(strict_types=1);
require_once __DIR__ . '/excel.php';

const RAIZ_DADOS = '\\\\SRV-DADOS01\\Dados$\\BI\\Facilities\\CONTROLE DE ENERGIA\\Análise Energia';

function energia_unidade($valor): string {
    $s = trim((string)($valor ?? ''));
    $k = function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
    if (str_contains($k, 'academia') || $k === 'tnt') return 'TNT / Academia';
    if (str_contains($k, 'stuk')) return 'STUK';
    if (str_contains($k, 'souza 3 lado1') || str_contains($k, 'souza 3 lado 1')) return 'SOUZA 747 LJ2';
    if (str_contains($k, 'souza adicional 1') || str_contains($k, 'souza atacadista')) return 'SOUZA 747';
    return $s !== '' ? $s : 'Sem unidade';
}
function energia_pasta(string $sub): string { return RAIZ_DADOS . DIRECTORY_SEPARATOR . $sub; }
function energia_relativo(string $arquivo): string {
    return ltrim(str_replace('\\', '/', substr($arquivo, strlen(RAIZ_DADOS))), '/');
}
function energia_aviso(array &$avisos, string $fonte, string $mensagem): void {
    $avisos[] = "$fonte: $mensagem";
}

function energia_solarman(array &$avisos): array {
    $porPlanta = []; $usados = []; $duplicados = 0; $descartados = 0;
    try { $arquivos = excel_arquivos(energia_pasta('01_SOLARMAN')); }
    catch (Throwable $e) { energia_aviso($avisos, 'SOLARMAN', $e->getMessage()); return ['daily'=>[], 'files'=>[]]; }

    foreach ($arquivos as $arquivo) {
        try { $abas = excel_ler($arquivo); }
        catch (Throwable $e) { energia_aviso($avisos, 'SOLARMAN', basename($arquivo) . ': ' . $e->getMessage()); continue; }
        $linhas = reset($abas);
        if (!is_array($linhas) || !$linhas) continue;
        $cab = $linhas[0]; $datas = []; $valido = false;
        foreach ($cab as $col => $valor) {
            if (in_array($col, ['A','B','C'], true)) continue;
            $data = excel_data($valor);
            if ($data !== null && preg_match('/^20(2[0-9]|3[0-5])-\d{2}-\d{2}$/', $data)) $datas[$col] = $data;
        }
        if (!$datas) { energia_aviso($avisos, 'SOLARMAN', basename($arquivo) . ': cabeçalho sem datas reconhecidas'); continue; }

        $plantaAtual = '';
        $unidadeAtual = 'Sem unidade';
        foreach (array_slice($linhas, 1) as $linha) {
            $planta = trim((string)($linha['A'] ?? ''));
            if ($planta !== '') { $plantaAtual = $planta; $unidadeAtual = energia_unidade($planta); }
            $unidade = $unidadeAtual;
            if (!in_array($unidade, ['TNT / Academia', 'STUK', 'SOUZA 747', 'SOUZA 747 LJ2'], true)) continue;

            $metrica = trim((string)($linha['B'] ?? ''));
            $producao = (bool)preg_match('/produ[cç][aã]o|producao/iu', $metrica);
            $clima = (bool)preg_match('/^clima\s*$/iu', $metrica);
            if (!$producao && !$clima) continue;

            $plantaKey = function_exists('mb_strtolower') ? mb_strtolower($plantaAtual, 'UTF-8') : strtolower($plantaAtual);
            if ($plantaKey === '') $plantaKey = $unidade;

            foreach ($datas as $col => $data) {
                $chave = $plantaKey . '|' . $data;
                if ($producao) {
                    $v = excel_num($linha[$col] ?? null);
                    if ($v === null) continue;
                    if ($v < 0 || $v > 5000) { $descartados++; continue; }
                    if (isset($porPlanta[$chave]['production'])) $duplicados++;
                    $porPlanta[$chave] = array_merge($porPlanta[$chave] ?? [], [
                        'unit'=>$unidade, 'plant'=>$plantaAtual, 'date'=>$data,
                        'production'=>$v, 'file'=>basename($arquivo)
                    ]);
                    $valido = true;
                } elseif ($clima) {
                    $condicao = trim((string)($linha[$col] ?? ''));
                    if ($condicao === '') continue;
                    $porPlanta[$chave] = array_merge($porPlanta[$chave] ?? [], [
                        'unit'=>$unidade, 'plant'=>$plantaAtual, 'date'=>$data,
                        'weather'=>$condicao, 'file'=>basename($arquivo)
                    ]);
                    $valido = true;
                }
            }
        }
        if ($valido) $usados[] = energia_relativo($arquivo);
    }

    $diario = [];
    foreach ($porPlanta as $r) {
        if (!array_key_exists('production', $r)) continue;
        $chave = $r['unit'].'|'.$r['date'];
        if (!isset($diario[$chave])) {
            $diario[$chave] = ['unit'=>$r['unit'],'date'=>$r['date'],'production'=>0.0,'weather'=>$r['weather'] ?? null,'file'=>$r['file'] ?? null,'plants'=>[]];
        }
        $diario[$chave]['production'] += (float)$r['production'];
        if (empty($diario[$chave]['weather']) && !empty($r['weather'])) $diario[$chave]['weather'] = $r['weather'];
        if (!empty($r['plant'])) $diario[$chave]['plants'][] = $r['plant'];
        $diario[$chave]['file'] = $r['file'] ?? $diario[$chave]['file'];
    }
    foreach ($diario as &$r) {
        $r['production'] = round($r['production'], 3);
        $r['plants'] = array_values(array_unique($r['plants']));
        if ($r['weather'] === null) unset($r['weather']);
    }
    unset($r);

    if ($duplicados) energia_aviso($avisos, 'SOLARMAN', "$duplicados registros de planta/data sobrepostos; prevaleceu o arquivo processado por último");
    if ($descartados) energia_aviso($avisos, 'SOLARMAN', "$descartados valor(es) incompatível(is) com produção diária foram ignorados (proteção contra coluna TOTAL)");
    $rows = array_values($diario);
    usort($rows, static fn($a,$b) => strcmp($a['unit'].$a['date'], $b['unit'].$b['date']));
    return ['daily'=>$rows,'files'=>array_values(array_unique($usados))];
}

function energia_ultima_planilha(string $pasta, string $aba, array &$avisos): array {
    try { $arquivos = array_reverse(excel_arquivos(energia_pasta($pasta))); }
    catch (Throwable $e) { energia_aviso($avisos, $pasta, $e->getMessage()); return [null, []]; }
    foreach ($arquivos as $arquivo) {
        try { $abas = excel_ler($arquivo); }
        catch (Throwable $e) { energia_aviso($avisos, $pasta, basename($arquivo) . ': ' . $e->getMessage()); continue; }
        if (isset($abas[$aba])) return [$arquivo, $abas];
    }
    energia_aviso($avisos, $pasta, "Nenhum XLSX com aba '$aba' disponível");
    return [null, []];
}

function energia_enel(array &$avisos): array {
    [$arquivo, $abas] = energia_ultima_planilha('02_ENEL', 'Resumo', $avisos);
    if (!$arquivo) return ['summary'=>[],'detail'=>[],'file'=>null];
    $resumo = []; $detalhe = [];
    foreach (excel_colunas_dicionario($abas['Resumo']) as $r) {
        $resumo[] = [
            'unit'=>energia_unidade($r['Unidade'] ?? ''), 'month'=>excel_data($r['Mês'] ?? null),
            'type'=>$r['Tipo'] ?? null, 'status'=>$r['Status Leitura'] ?? null,
            'consumed'=>excel_num($r['Consumida ENEL (kWh)'] ?? null),
            'injected'=>excel_num($r['Injetada ENEL (kWh)'] ?? null),
            'creditsUsed'=>excel_num($r['Créditos Utilizados (kWh)'] ?? null),
            'creditsDistributed'=>excel_num($r['Créditos Distribuídos (kWh)'] ?? null),
            'balance'=>excel_num($r['Saldo Créditos (kWh)'] ?? null),
            'value'=>excel_num($r['Valor Fatura (R$)'] ?? null),
        ];
    }
    foreach (excel_colunas_dicionario($abas['Detalhada'] ?? []) as $r) {
        $detalhe[] = [
            'unit'=>energia_unidade($r['Unidade'] ?? ''), 'installation'=>(string)($r['Instalação'] ?? ''),
            'meter'=>(string)($r['Medidor'] ?? ''), 'month'=>excel_data($r['Mês'] ?? null),
            'start'=>excel_data($r['Período Início'] ?? null), 'end'=>excel_data($r['Período Fim'] ?? null),
            'type'=>$r['Tipo'] ?? null, 'status'=>$r['Status Leitura'] ?? null,
            'r103Prev'=>excel_num($r['Leitura 103 Anterior'] ?? null),
            'r103Now'=>excel_num($r['Leitura 103 Atual'] ?? null),
            'r003Prev'=>excel_num($r['Leitura 003 Anterior'] ?? null),
            'r003Now'=>excel_num($r['Leitura 003 Atual'] ?? null),
            'constant'=>excel_num($r['Constante'] ?? null),
            'injected'=>excel_num($r['Injetada ENEL (kWh)'] ?? null),
            'consumed'=>excel_num($r['Consumida ENEL (kWh)'] ?? null),
            'file'=>$r['Arquivo Fonte'] ?? null, 'note'=>$r['Observação'] ?? null,
        ];
    }
    return ['summary'=>$resumo,'detail'=>$detalhe,'file'=>energia_relativo($arquivo)];
}

function energia_manual(array $enelDetail, array &$avisos): array {
    [$arquivo, $abas] = energia_ultima_planilha('03_LEITURA_MANUAL', 'Leituras_Manuais', $avisos);
    if (!$arquivo) return ['rows'=>[],'file'=>null];
    $constantes = [];
    foreach ($enelDetail as $d) if ($d['meter'] !== '' && $d['constant'] !== null) $constantes[$d['meter']] = $d['constant'];
    $raw = excel_colunas_dicionario($abas['Leituras_Manuais']);
    usort($raw, static fn($a,$b) => strcmp(excel_data($a['Data da Leitura'] ?? null) ?? '', excel_data($b['Data da Leitura'] ?? null) ?? ''));
    $linhas = []; $anterior = [];
    foreach ($raw as $r) {
        $medidor = trim((string)($r['Nº do Medidor'] ?? ''));
        $data = excel_data($r['Data da Leitura'] ?? null);
        if ($medidor === '' || $data === null) continue;
        $u = energia_unidade($r['Unidade'] ?? null);
        $atual103 = excel_num($r['Leitura 103 Atual'] ?? null);
        $ant103 = excel_num($r['Leitura 103 Anterior'] ?? null) ?? ($anterior[$medidor] ?? null);
        $k = excel_num($r['Constante'] ?? null) ?? ($constantes[$medidor] ?? null);
        $dif = excel_num($r['Diferença 103'] ?? null);
        if ($dif === null && $atual103 !== null && $ant103 !== null) $dif = $atual103 - $ant103;
        $inj = excel_num($r['Injeção Calculada (kWh)'] ?? null);
        if ($inj === null && $dif !== null && $k !== null) $inj = $dif * $k;
        $linhas[] = ['unit'=>$u, 'meter'=>$medidor, 'date'=>$data, 'r103'=>$atual103,
            'r103Prev'=>$ant103, 'constant'=>$k, 'diff103'=>$dif, 'injectedCalc'=>$inj,
            'evidence'=>$r['Evidência'] ?? null, 'note'=>$r['Observação'] ?? null];
        if ($atual103 !== null) $anterior[$medidor] = $atual103;
    }
    return ['rows'=>$linhas, 'file'=>energia_relativo($arquivo)];
}

function energia_processar(): array {
    $avisos = [];
    $enel = energia_enel($avisos);
    $manual = energia_manual($enel['detail'], $avisos);
    $solar = energia_solarman($avisos);
    $solarMensal = []; $solarData = [];
    foreach ($solar['daily'] as $r) {
        $key = $r['unit'].'|'.substr($r['date'],0,7);
        if (!isset($solarMensal[$key])) $solarMensal[$key] = ['unit'=>$r['unit'], 'month'=>substr($r['date'],0,7), 'production'=>0.0];
        $solarMensal[$key]['production'] += $r['production'];
        $solarData[$r['unit']][$r['date']] = $r['production'];
    }
    $mensais = array_values($solarMensal);
    foreach ($mensais as &$r) $r['production'] = round($r['production'], 3);
    unset($r);
    usort($mensais, static fn($a,$b) => strcmp($a['unit'].$a['month'], $b['unit'].$b['month']));
    $unidades = [];
    foreach ([$enel['summary'], $manual['rows'], $solar['daily']] as $grupo) {
        foreach ($grupo as $r) $unidades[$r['unit']] = true;
    }
    $unidades = array_keys($unidades); sort($unidades);
    $intervalos = []; $porMedidor = [];
    foreach ($manual['rows'] as $r) $porMedidor[$r['meter']][] = $r;
    foreach ($porMedidor as $medidor => $linhas) {
        usort($linhas, static fn($a,$b) => strcmp($a['date'],$b['date']));
        for ($i=1; $i<count($linhas); $i++) {
            $a=$linhas[$i-1]; $b=$linhas[$i]; $soma=0.0; $cobertos=0;
            $inicio = new DateTimeImmutable($a['date']); $fim = new DateTimeImmutable($b['date']);
            foreach (new DatePeriod($inicio->modify('+1 day'), new DateInterval('P1D'), $fim->modify('+1 day')) as $dia) {
                $v=$solarData[$b['unit']][$dia->format('Y-m-d')] ?? null;
                if ($v !== null) { $soma += $v; $cobertos++; }
            }
            $intervalos[] = ['unit'=>$b['unit'],'meter'=>$medidor,'start'=>$a['date'],'end'=>$b['date'],
                'r103Start'=>$a['r103'],'r103End'=>$b['r103'],'constant'=>$b['constant'],
                'manualInjected'=>$b['injectedCalc'], 'solarSameInterval'=>$cobertos ? round($soma,3) : null,
                'solarCoveredDays'=>$cobertos];
        }
    }
    $auditorias=[];
    foreach ($unidades as $unidade) {
        $reais = array_values(array_filter($enel['detail'], static function($r) use ($unidade) {
            // Uma leitura real precisa ter status explicitamente afirmativo e registrador.
            $status = function_exists('mb_strtolower') ? mb_strtolower(trim((string)$r['status']), 'UTF-8') : strtolower(trim((string)$r['status']));
            return $r['unit'] === $unidade && $r['r103Now'] !== null &&
                (str_contains($status, 'real') || str_contains($status,'efetiv')) && !str_contains($status, 'não');
        }));
        usort($reais, static fn($a,$b) => strcmp($a['end'] ?? '', $b['end'] ?? ''));
        $manuais = array_values(array_filter($manual['rows'], static fn($r) => $r['unit'] === $unidade && $r['r103'] !== null));
        usort($manuais, static fn($a,$b) => strcmp($a['date'],$b['date']));
        if (!$reais || !$manuais) continue;
        $base = end($reais); $final = end($manuais);
        if (!$base['end'] || $final['date'] <= $base['end']) continue;
        if ($base['meter'] !== '' && $final['meter'] !== $base['meter']) {
            energia_aviso($avisos, 'CONCILIAÇÃO', $unidade.': medidores ENEL e manual diferentes');
            continue;
        }
        $k = $final['constant'] ?? $base['constant'];
        $fisica = $k !== null ? ($final['r103'] - $base['r103Now']) * $k : null;
        $ciclos = array_values(array_filter($enel['detail'], static fn($r) => $r['unit']===$unidade &&
            $r['end'] && $r['end'] > $base['end'] && $r['end'] <= $final['date']));
        usort($ciclos, static fn($a,$b) => strcmp($a['end'],$b['end']));
        $somaEnel = 0.0;
        foreach ($ciclos as $r) $somaEnel += $r['injected'] ?? 0;
        $ultimoCiclo = $ciclos ? end($ciclos)['end'] : $base['end'];
        $diasExtras = (int)(new DateTimeImmutable($ultimoCiclo))->diff(new DateTimeImmutable($final['date']))->format('%a');
        $somaSolar = 0.0; $cobertos = 0;
        foreach (new DatePeriod((new DateTimeImmutable($base['end']))->modify('+1 day'),new DateInterval('P1D'),(new DateTimeImmutable($final['date']))->modify('+1 day')) as $dia) {
            $v = $solarData[$unidade][$dia->format('Y-m-d')] ?? null;
            if ($v !== null) { $somaSolar += $v; $cobertos++; }
        }
        $auditorias[] = [
            'unit'=>$unidade,'meter'=>$base['meter'],'constant'=>$k,
            'enelBaseDate'=>$base['end'],'enelBaseReading'=>$base['r103Now'],
            'manualDate'=>$final['date'],'manualReading'=>$final['r103'],
            'physicalInjected'=>$fisica,'enelInjectedAfter'=>$somaEnel,
            'difference'=>$fisica === null ? null : $fisica-$somaEnel,
            'solarSameInterval'=>$cobertos ? round($somaSolar,3) : null, 'solarCoveredDays'=>$cobertos,
            'cycles'=>array_map(static fn($r) => ['month'=>$r['month'],'end'=>$r['end'],'injected'=>$r['injected'],'status'=>$r['status'],'type'=>$r['type']], $ciclos),
            'lastCycleEnd'=>$ultimoCiclo,'extraDaysBeyondEnel'=>$diasExtras
        ];
    }
    return [
        'generatedAt'=>date('c'),'units'=>$unidades,
        'sources'=>['solarman'=>['files'=>$solar['files']], 'enel'=>['file'=>$enel['file']], 'autoLeitura'=>['file'=>$manual['file']]],
        'solarDaily'=>$solar['daily'],'solarMonthly'=>$mensais,'enelSummary'=>$enel['summary'],'enelDetail'=>$enel['detail'],
        'autoReadings'=>$manual['rows'],'autoIntervals'=>$intervalos,'audits'=>$auditorias,'warnings'=>$avisos,
        'counts'=>['solarmanDays'=>count($solar['daily']),'enelMonths'=>count($enel['summary']),'autoReadings'=>count($manual['rows'])]
    ];
}

