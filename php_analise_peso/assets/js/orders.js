import { apiRequest, normalizeOrder } from './api.js';
import { $, displayDate, escapeHtml, fmt, money, normalizeDate, parseNumber, divide } from './utils.js';

async function findOrder() {
    const id = $('orderSearch').value.trim().replace(/\./g, '');
    if (!id) { $('orderResult').textContent = 'Informe o número do pedido.'; return; }
    $('orderResult').textContent = 'Consultando pedido…';
    try {
        const json = await apiRequest(`consultar_pedido.php?pedido=${encodeURIComponent(id)}`);
        const raw = Object.fromEntries(Object.entries(json.pedido).map(([key, value]) => [key, value == null ? '' : String(value)]));
        const record = normalizeOrder(raw);
        const fields = [
            ['Pedido', record.id], ['Situação gerencial', record.s === 'PROCESSADO' ? record.orig : record.s, true], ['Situação ERP', record.orig],
            ['Valor total', money(record.v), true], ['Peso total (kg)', fmt(record.p, 3), true], ['Valor médio/kg', money(divide(record.v, record.p)), true],
            ['Cliente (código)', record.raw.CODIGOCLIENTE || '—'], ['Transação', `${record.code} · ${record.cat}`], ['Total de itens', record.raw.TOTALITENS || '—'],
            ['Peso líquido (kg)', fmt(parseNumber(record.raw.PESOLIQUIDO), 3)], ['Peso bruto (kg)', fmt(parseNumber(record.raw.PESOBRUTO), 3)],
            ['Digitação', displayDate(record.d) || '—'], ['Processamento', displayDate(normalizeDate(record.raw.DATAPROCESSAMENTO)) || '—'], ['Faturamento', displayDate(record.fat) || '—'], ['Cancelamento', displayDate(record.can) || '—']
        ];
        $('orderResult').innerHTML = `<div class="lookup-grid">${fields.map(([label, value, highlight]) => `<div class="${highlight ? 'hl' : ''}"><small>${escapeHtml(label)}</small><strong>${escapeHtml(value ?? '—')}</strong></div>`).join('')}</div><div class="result-note">Consulta independente dos filtros gerais. Dados sincronizados do Progress para o MariaDB.</div>`;
    } catch (error) { $('orderResult').textContent = error.message; }
}

export function initOrders() {
    $('openLookup').onclick = () => { $('lookup').showModal(); $('orderSearch').focus(); };
    $('closeLookup').onclick = () => $('lookup').close();
    $('lookup').addEventListener('click', event => { if (event.target === $('lookup')) $('lookup').close(); });
    $('findOrder').onclick = findOrder;
    $('orderSearch').onkeydown = event => { if (event.key === 'Enter') findOrder(); };
    $('clearOrder').onclick = () => { $('orderSearch').value = ''; $('orderResult').textContent = 'Informe o número do pedido.'; $('exampleList').innerHTML = ''; };
    $('examples').onclick = async () => {
        $('exampleList').textContent = 'Carregando exemplos…';
        try {
            const json = await apiRequest(`exemplos.php?situacao=${encodeURIComponent($('orderType').value)}`);
            $('exampleList').innerHTML = json.pedidos.map(id => `<button type="button" data-id="${escapeHtml(id)}">${escapeHtml(id)}</button>`).join('') || 'Nenhum pedido nesta situação.';
            $('exampleList').querySelectorAll('button').forEach(button => { button.onclick = () => { $('orderSearch').value = button.dataset.id; findOrder(); }; });
        } catch (error) { $('exampleList').textContent = error.message; }
    };
    $('orderType').onchange = () => { $('exampleList').innerHTML = ''; };
}
