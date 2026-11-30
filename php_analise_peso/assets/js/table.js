import { state } from './state.js';
import { $, divide, displayDate, escapeHtml, fmt, money } from './utils.js';
import { activeCodes, baseKey, fatMode, groupBy, splitStates, stats, summarize, validForMode } from './metrics.js';

const monthLabel = month => `${month.slice(5)}/${month.slice(0, 4)}`;

export function renderConsolidated(records, redraw) {
    const view = fatMode() ? 'fat' : $('view').value;
    const groups = groupBy(records, record => record[baseKey()].slice(0, 7));
    const headers = fatMode() ? ['Período', 'Faturados', 'Valor', 'Peso (kg)', 'kg/pedido', 'R$/kg'] : ['Período', 'Total', 'Digitados', 'Processados', 'Faturados', 'Pedidos (visão)', 'Valor', 'Peso (kg)', 'kg/pedido', 'R$/kg'];
    const row = (label, summary, className) => {
        const selected = summary[view];
        const values = fatMode()
            ? [fmt(selected.n, 0), money(selected.v), fmt(selected.p), fmt(divide(selected.p, selected.n)), money(divide(selected.v, selected.p))]
            : [fmt(summary.total.n, 0), fmt(summary.dig.n, 0), fmt(summary.proc.n, 0), fmt(summary.fat.n, 0), fmt(selected.n, 0), money(selected.v), fmt(selected.p), fmt(divide(selected.p, selected.n)), money(divide(selected.v, selected.p))];
        return `<tr class="${className}"><td>${label}</td>${values.map(value => `<td>${escapeHtml(value)}</td>`).join('')}</tr>`;
    };
    const body = groups.length ? groups.map(([month, monthRows]) => {
        const monthButton = `<button type="button" class="summary-action" data-expand="${month}">${state.expanded.has(month) ? '▾' : '▸'} ${monthLabel(month)}</button>`;
        const days = state.expanded.has(month) ? groupBy(monthRows, record => record[baseKey()]).map(([day, dayRows]) => row(`<button type="button" class="summary-action" data-day="${day}">${displayDate(day)}</button>`, summarize(dayRows), 'day-row')).join('') : '';
        return row(monthButton, summarize(monthRows), 'month-row') + days;
    }).join('') : `<tr><td colspan="${headers.length}" class="empty">${state.loaded ? 'Sem registros no filtro' : 'Aguardando dados'}</td></tr>`;
    $('monthTable').innerHTML = `<thead><tr>${headers.map(header => `<th>${header}</th>`).join('')}</tr></thead><tbody>${body}</tbody>`;
    $('monthTable').querySelectorAll('[data-expand]').forEach(button => { button.onclick = () => { const month = button.dataset.expand; state.expanded.has(month) ? state.expanded.delete(month) : state.expanded.add(month); renderConsolidated(records, redraw); }; });
    $('monthTable').querySelectorAll('[data-day]').forEach(button => { button.onclick = () => { state.selectedDates = new Set([button.dataset.day]); state.custom = false; redraw(); }; });
}

function renderAuditTable(headers, rows) {
    $('auditTable').innerHTML = `<thead><tr>${headers.map(header => `<th>${header}</th>`).join('')}</tr></thead><tbody>${rows.length ? rows.map(row => `<tr>${row.map(cell => `<td>${escapeHtml(cell)}</td>`).join('')}</tr>`).join('') : `<tr><td colspan="${headers.length}" class="empty">${state.loaded ? 'Sem registros no filtro' : 'Aguardando dados'}</td></tr>`}</tbody>`;
}

export function renderAudit(records) {
    const codes = new Set(activeCodes()), code = Number($('code').value), key = baseKey();
    const low = state.custom ? $('ini').value : '', high = state.custom ? $('fim').value : '';
    const selectedRaw = state.data.filter(record => codes.has(record.code) && (!code || record.code === code) && state.selectedDates.has(record[key]) && (!low || record[key] >= low) && (!high || record[key] <= high));
    const digitated = records.filter(record => !fatMode() && record.s === 'PROCESSADO' && record.orig === 'DIGITADO');
    const processed = records.filter(record => !fatMode() && record.s === 'PROCESSADO' && record.orig === 'PROCESSADO');
    const billed = records.filter(record => record.s === 'FATURADO');
    $('auditSummary').textContent = state.loaded ? `· ${fmt(stats(selectedRaw.filter(record => !validForMode(record))).n, 0)} fora dos indicadores` : '';
    $('auditText').textContent = state.loaded ? `${fmt(stats(selectedRaw.filter(record => record.s === 'CANCELADO')).n, 0)} cancelados · ${fmt(stats(selectedRaw.filter(record => record.s === 'DEVOLVIDO')).n, 0)} devolvidos · ${fmt(stats(selectedRaw.filter(record => record.s === 'INCONSISTENTE')).n, 0)} inconsistentes · ${fmt(records.reduce((sum, record) => sum + record.sem_peso, 0), 0)} válidos sem peso positivo · ${fmt(records.reduce((sum, record) => sum + record.sem_valor, 0), 0)} válidos sem valor informado. API restrita aos cinco códigos previstos.` : 'Nenhum registro carregado.';
    const lines = [['Digitados válidos', digitated], ['Processados válidos', processed], ['Faturados válidos', billed], ['Cancelados', selectedRaw.filter(record => record.s === 'CANCELADO')], ['Devolvidos', selectedRaw.filter(record => record.s === 'DEVOLVIDO')], ['Inconsistentes', selectedRaw.filter(record => record.s === 'INCONSISTENTE')]];
    renderAuditTable(['Classificação', 'Pedidos', 'Valor', 'Peso kg'], state.loaded ? lines.map(([name, rows]) => { const result = stats(rows); return [name, fmt(result.n, 0), money(result.v), fmt(result.p)]; }) : []);
    const summary = splitStates(records);
    const reconciled = Math.abs(summary.total.n - (summary.dig.n + summary.proc.n + summary.fat.n)) < 1e-9 && Math.abs(summary.total.v - (summary.dig.v + summary.proc.v + summary.fat.v)) < .0001 && Math.abs(summary.total.p - (summary.dig.p + summary.proc.p + summary.fat.p)) < .0001;
    $('reconcile').textContent = state.loaded ? (fatMode() ? 'Visão por faturamento: considera somente pedidos faturados válidos no período.' : reconciled ? 'Conciliação interna OK: total = digitado + processado + faturado.' : 'Atenção: divergência na conciliação interna.') : 'Aguardando base.';
}
