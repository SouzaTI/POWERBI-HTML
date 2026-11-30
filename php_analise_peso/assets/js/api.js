import { normalizeDate, parseNumber } from './utils.js';

export async function apiRequest(path) {
    const response = await fetch(`api/${path}`, { cache: 'no-store', credentials: 'same-origin' });
    let json;
    try { json = await response.json(); } catch { throw new Error('Resposta inválida da API'); }
    if (!response.ok || !json.ok) throw new Error(json.erro || 'Falha na consulta');
    return json;
}

export function consolidatedGroups(json, key) {
    return json.dados.filter(row => row.data >= '2019-01-01').map(row => ({
        [key]: row.data,
        code: Number(row.codigo),
        cat: [1, 765, 782].includes(Number(row.codigo)) ? 'VENDA' : 'BONIFICACAO',
        orig: row.situacao,
        s: row.situacao === 'DIGITADO' ? 'PROCESSADO' : row.situacao,
        n: Number(row.pedidos),
        v: Number(row.valor),
        p: Number(row.peso),
        sem_peso: Number(row.sem_peso),
        sem_valor: Number(row.sem_valor)
    }));
}

function classify(original, billed, cancelled) {
    const situation = (original || '').trim().toUpperCase();
    if (cancelled) return billed ? 'DEVOLVIDO' : 'CANCELADO';
    if (situation === 'CANCELADO') return 'CANCELADO';
    if (situation === 'FATURADO' && billed) return 'FATURADO';
    if (['DIGITADO', 'PROCESSADO'].includes(situation) && !billed) return 'PROCESSADO';
    return 'INCONSISTENTE';
}

export function normalizeOrder(raw) {
    if (!raw.NUMEROPEDIDO) throw new Error('Pedido vazio');
    const d = normalizeDate(raw.DATADIGITACAO);
    const fat = normalizeDate(raw.DATAFATURAMENTO);
    const can = normalizeDate(raw.DATACANCELAMENTO);
    const code = Number(raw.CODIGOTRANSACAO);
    const orig = (raw.SITUACAOORIGINAL || '').toUpperCase();
    const cat = [1, 765, 782].includes(code) ? 'VENDA' : [6, 766].includes(code) ? 'BONIFICACAO' : 'OUTRAS';
    return { id: raw.NUMEROPEDIDO, d, fat, can, code, cat, orig, s: classify(orig, fat, can), v: parseNumber(raw.VALORPEDIDO), p: parseNumber(raw.PESOTOTAL), raw };
}
