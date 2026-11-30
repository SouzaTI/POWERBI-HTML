<?php
/** Leitor mínimo XLSX sem Composer. Requer extensões ZipArchive e SimpleXML do PHP. */
declare(strict_types=1);

function excel_coluna(string $referencia): string {
    preg_match('/^[A-Z]+/i', $referencia, $m);
    return strtoupper($m[0] ?? '');
}

function excel_arquivos(string $pasta): array {
    if (!is_dir($pasta)) {
        throw new RuntimeException('Pasta não encontrada ou sem permissão: ' . $pasta);
    }
    $arquivos = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pasta, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $arquivo) {
        if (!$arquivo->isFile() || strtolower($arquivo->getExtension()) !== 'xlsx') continue;
        if (str_starts_with($arquivo->getFilename(), '~$')) continue;
        $arquivos[] = $arquivo->getPathname();
    }
    usort($arquivos, static fn($a, $b) => (filemtime($a) <=> filemtime($b)) ?: strcmp($a, $b));
    return $arquivos;
}

function excel_ler(string $arquivo): array {
    if (!class_exists('ZipArchive') || !function_exists('simplexml_load_string')) {
        throw new RuntimeException('Habilite as extensões PHP zip e simplexml no php.ini do Apache.');
    }
    $zip = new ZipArchive();
    if ($zip->open($arquivo) !== true) throw new RuntimeException('Não foi possível abrir XLSX: ' . basename($arquivo));
    try {
        $workbookRaw = $zip->getFromName('xl/workbook.xml');
        $relsRaw = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($workbookRaw === false || $relsRaw === false) throw new RuntimeException('XLSX inválido: ' . basename($arquivo));
        $wb = simplexml_load_string($workbookRaw);
        $rels = simplexml_load_string($relsRaw);
        if ($wb === false || $rels === false) throw new RuntimeException('XML inválido no XLSX.');
        $wbNs = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $relNs = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $relById = [];
        foreach ($rels->children() as $rel) {
            $attr = $rel->attributes();
            $relById[(string)$attr['Id']] = (string)$attr['Target'];
        }
        $strings = [];
        $sharedRaw = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedRaw !== false) {
            $sx = simplexml_load_string($sharedRaw);
            if ($sx !== false) {
                $sx->registerXPathNamespace('m', $wbNs);
                foreach ($sx->xpath('//m:si') ?: [] as $si) {
                    $partes = [];
                    $si->registerXPathNamespace('m', $wbNs);
                    foreach ($si->xpath('.//m:t') ?: [] as $t) $partes[] = (string)$t;
                    $strings[] = implode('', $partes);
                }
            }
        }
        $saida = [];
        $wb->registerXPathNamespace('m', $wbNs);
        foreach ($wb->xpath('//m:sheets/m:sheet') ?: [] as $sheet) {
            $sheet->registerXPathNamespace('r', $relNs);
            $attrRel = $sheet->attributes($relNs);
            $id = (string)($attrRel['id'] ?? '');
            $target = $relById[$id] ?? '';
            if ($target === '') continue;
            $target = str_replace('\\', '/', $target);
            $target = preg_replace('#^/?xl/#', '', $target);
            $target = ltrim($target, '/');
            if (str_starts_with($target, '../')) continue;
            $raw = $zip->getFromName('xl/' . $target);
            if ($raw === false) continue;
            $xml = simplexml_load_string($raw);
            if ($xml === false) continue;
            $xml->registerXPathNamespace('m', $wbNs);
            $linhas = [];
            foreach ($xml->xpath('//m:sheetData/m:row') ?: [] as $row) {
                $cells = [];
                $row->registerXPathNamespace('m', $wbNs);
                foreach ($row->xpath('./m:c') ?: [] as $cell) {
                    $a = $cell->attributes();
                    $col = excel_coluna((string)($a['r'] ?? ''));
                    if ($col === '') continue;
                    $tipo = (string)($a['t'] ?? '');
                    $cell->registerXPathNamespace('m', $wbNs);
                    $v = $cell->xpath('./m:v');
                    $rawValue = $v ? (string)$v[0] : '';
                    if ($tipo === 's') {
                        $value = $strings[(int)$rawValue] ?? '';
                    } elseif ($tipo === 'inlineStr') {
                        $partes = [];
                        foreach ($cell->xpath('.//m:is//m:t') ?: [] as $t) $partes[] = (string)$t;
                        $value = implode('', $partes);
                    } elseif ($tipo === 'b') {
                        $value = $rawValue === '1';
                    } elseif ($tipo === 'str' || $tipo === 'e') {
                        $value = $rawValue;
                    } else {
                        $value = ($rawValue !== '' && is_numeric($rawValue)) ? (float)$rawValue : ($rawValue === '' ? null : $rawValue);
                    }
                    $cells[$col] = $value;
                }
                if ($cells) $linhas[] = $cells;
            }
            $saida[(string)$sheet['name']] = $linhas;
        }
        return $saida;
    } finally {
        $zip->close();
    }
}

function excel_colunas_dicionario(array $linhas): array {
    if (!$linhas) return [];
    $cabecalho = array_shift($linhas);
    $saida = [];
    foreach ($linhas as $linha) {
        $r = [];
        foreach ($cabecalho as $col => $nome) {
            if ($nome !== null && trim((string)$nome) !== '') $r[trim((string)$nome)] = $linha[$col] ?? null;
        }
        if (array_filter($r, static fn($x) => $x !== null && $x !== '')) $saida[] = $r;
    }
    return $saida;
}

function excel_data($valor): ?string {
    if ($valor === null || $valor === '') return null;
    if (is_numeric($valor)) {
        $dias = (int)floor((float)$valor);
        if ($dias > 20000 && $dias < 100000) return gmdate('Y-m-d', ($dias - 25569) * 86400);
        return null;
    }
    $s = trim((string)$valor);
    foreach (['Y-m-d', 'Y/m/d', 'd/m/Y', 'd-m-Y', 'Y-m', 'm/Y'] as $formato) {
        $dt = DateTimeImmutable::createFromFormat('!' . $formato, $s);
        if ($dt && $dt->format($formato) === $s) return $dt->format('Y-m-d');
    }
    return null;
}

function excel_num($valor): ?float {
    if ($valor === null || $valor === '') return null;
    if (is_int($valor) || is_float($valor)) return (float)$valor;
    if (!is_string($valor)) return null;
    $s = trim(str_replace([' ', '\xc2\xa0'], '', $valor));
    if (str_contains($s, ',')) $s = str_replace(',', '.', str_replace('.', '', $s));
    return is_numeric($s) ? (float)$s : null;
}
