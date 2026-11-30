import { apiRequest, consolidatedGroups } from './api.js';
import { state } from './state.js';
import { $, debounce, fmt, formatUpdateDate } from './utils.js';
import { activeCodes, baseKey, fatMode, getEligible, inRange } from './metrics.js';
import { initFilters, initializeDateSelection, loadDateUniverse, updateDateControls } from './filters.js';
import { renderCards, renderCharts } from './charts.js';
import { renderAudit, renderConsolidated } from './table.js';
import { initOrders } from './orders.js';

function setLoading(loading) {
    $('refreshData').disabled = loading;
    $('refreshData').classList.toggle('is-loading', loading);
    $('basis').disabled = loading;
}

function updateHeaderStatus(stale = false) {
    const wrapper = $('status').closest('.update-status');
    wrapper.classList.toggle('is-ready', state.loaded && !stale);
    wrapper.classList.toggle('is-stale', stale);
    $('status').textContent = state.meta?.ultimo_sucesso ? `Atualizado em ${formatUpdateDate(state.meta.ultimo_sucesso)}` : 'Aguardando atualização';
}

export function draw() {
    const records = getEligible();
    updateDateControls();
    renderCards(records);
    renderCharts(records);
    const codes = activeCodes().filter(code => !$('code').value || code === Number($('code').value));
    $('codes').innerHTML = '<span class="section-kicker">Transações</span>' + codes.map(code => `<span class="chip ${records.some(record => record.code === code) ? 'on' : ''}">${code} · ${[1, 765, 782].includes(code) ? 'Venda' : 'Bonificação'}</span>`).join('');
    $('view').disabled = fatMode();
    renderConsolidated(records, draw);
    renderAudit(records);
    $('tableNote').textContent = `${fatMode() ? 'Data real de faturamento.' : 'Data de digitação · situação atual na extração.'} Expanda o mês para ver os dias; clique no dia para filtrar.`;
    if (!$('notice').classList.contains('error')) $('notice').textContent = state.loaded ? `${fmt(state.dateUniverse.filter(inRange).length, 0)} datas no filtro · períodos podem ter cobertura parcial` : 'Carregando dados do MariaDB…';
}

export async function loadData(force = false) {
    if (state.busy) return;
    state.busy = true;
    setLoading(true);
    $('notice').classList.remove('error');
    try {
        const control = (await apiRequest('atualizacao.php')).controle;
        const key = baseKey(), reference = key === 'd' ? 'digitacao' : 'faturamento';
        if (!force && state.datasets[key] && state.datasets[key].version === control.ultimo_sucesso) { state.meta = control; updateHeaderStatus(false); return; }
        const json = await apiRequest(`indicadores.php?referencia=${reference}`);
        const rows = consolidatedGroups(json, key);
        state.datasets[key] = { version: json.controle.ultimo_sucesso, rows };
        if (key !== baseKey()) return;
        const wasLoaded = state.loaded;
        const oldUniverse = state.dateUniverse.slice(), oldSelection = new Set(state.selectedDates), allSelected = oldUniverse.every(date => oldSelection.has(date));
        const low = $('ini').value, high = $('fim').value;
        state.data = rows;
        state.meta = json.controle;
        state.loaded = true;
        updateHeaderStatus(false);
        if (!wasLoaded) initializeDateSelection();
        else {
            loadDateUniverse(false);
            state.selectedDates = new Set(allSelected ? state.dateUniverse : state.dateUniverse.filter(date => oldSelection.has(date)));
            if (state.custom) { $('ini').value = low; $('fim').value = high; }
            draw();
        }
    } catch (error) {
        $('notice').classList.add('error');
        $('notice').textContent = `${state.loaded ? 'Dados mantidos · ' : ''}falha na atualização: ${error.message}`;
        updateHeaderStatus(state.loaded);
    } finally {
        state.busy = false;
        setLoading(false);
    }
}

initFilters({ draw, loadData });
initOrders();
$('refreshData').onclick = () => loadData(true);
window.addEventListener('resize', debounce(() => { if (state.loaded) { const records = getEligible(); renderCharts(records); } }, 180));
draw();
loadData(true);
setInterval(() => loadData(false), 60000);
