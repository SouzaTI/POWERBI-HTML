import { state, fullMonthNames } from './state.js';
import { $, escapeHtml, fmt } from './utils.js';
import { activeCodes, baseKey, fatMode } from './metrics.js';

let redraw = () => {};
let reload = async () => {};

export function buildDateTree() {
    state.treeNodes = new Map();
    for (const date of state.dateUniverse) {
        for (const key of [date.slice(0, 4), date.slice(0, 7), date]) {
            if (!state.treeNodes.has(key)) state.treeNodes.set(key, []);
            state.treeNodes.get(key).push(date);
        }
    }
    const years = [...state.treeNodes.keys()].filter(key => key.length === 4).sort();
    const node = key => {
        const dates = state.treeNodes.get(key);
        const selected = dates.filter(date => state.selectedDates.has(date)).length;
        const level = key.length;
        const children = level === 4 ? [...state.treeNodes.keys()].filter(item => item.length === 7 && item.startsWith(key)) : level === 7 ? dates : [];
        const label = level === 4 ? key : level === 7 ? fullMonthNames[Number(key.slice(5)) - 1] : String(Number(key.slice(8)));
        const toggle = children.length ? `<button type="button" data-toggle="${key}" aria-label="Expandir ${escapeHtml(label)}">${state.treeOpen.has(key) ? '▾' : '▸'}</button>` : '<span style="width:23px"></span>';
        const childMarkup = children.length && state.treeOpen.has(key) ? `<div class="tree-node">${children.map(node).join('')}</div>` : '';
        return `<div class="tree-line">${toggle}<label><input type="checkbox" data-date="${key}" ${selected === dates.length ? 'checked' : ''} ${selected > 0 && selected < dates.length ? 'data-partial="1"' : ''}>${escapeHtml(label)}</label></div>${childMarkup}`;
    };
    $('dateTree').innerHTML = years.length ? years.map(node).join('') : '<div class="empty">Aguardando dados</div>';
    $('dateTree').querySelectorAll('[data-partial]').forEach(input => { input.indeterminate = true; });
    $('dateTree').querySelectorAll('[data-toggle]').forEach(button => { button.onclick = () => { const key = button.dataset.toggle; state.treeOpen.has(key) ? state.treeOpen.delete(key) : state.treeOpen.add(key); buildDateTree(); }; });
    $('dateTree').querySelectorAll('[data-date]').forEach(input => { input.onchange = () => { for (const date of state.treeNodes.get(input.dataset.date)) input.checked ? state.selectedDates.add(date) : state.selectedDates.delete(date); redraw(); }; });
}

export function updateDateControls() {
    const count = state.selectedDates.size;
    const all = count === state.dateUniverse.length;
    const years = [...new Set([...state.selectedDates].map(date => date.slice(0, 4)))].sort();
    $('dateSummary').textContent = `Data · ${!state.loaded ? 'Tudo' : !count ? 'Nenhuma data' : all ? 'Tudo' : `${years.join(', ')} · ${fmt(count, 0)} dias`}`;
    buildDateTree();
}

export function loadDateUniverse(restore = true) {
    state.dateUniverse = [...new Set(state.data.map(record => record[baseKey()]).filter(Boolean))].sort();
    const saved = state.dateByBasis[baseKey()];
    const universe = new Set(state.dateUniverse);
    state.selectedDates = new Set(restore && saved ? saved.filter(date => universe.has(date)) : state.dateUniverse);
    $('ini').value = state.dateUniverse[0] || '';
    $('fim').value = state.dateUniverse.at(-1) || '';
    buildDateTree();
}

export function initializeDateSelection() {
    state.custom = false;
    state.expanded.clear();
    state.treeOpen.clear();
    state.dateByBasis = {};
    loadDateUniverse(false);
    redraw();
}

export function refreshCodes() {
    const previous = $('code').value;
    const codes = activeCodes();
    $('code').innerHTML = '<option value="">Todos</option>' + codes.map(code => `<option value="${code}">${code}</option>`).join('');
    if (codes.includes(Number(previous))) $('code').value = previous;
}

export function setRange(prefix) {
    state.selectedDates = new Set(state.dateUniverse.filter(date => prefix === 'all' || date.startsWith(prefix)));
    state.custom = false;
    redraw();
}

export function initFilters({ draw, loadData }) {
    redraw = draw;
    reload = loadData;
    $('toggleDays').onclick = () => { $('dayFilter').hidden = !$('dayFilter').hidden; };
    $('applyDay').onclick = () => {
        if (!$('ini').value || !$('fim').value || $('ini').value > $('fim').value || $('ini').value < '2019-01-01') { $('notice').textContent = 'Informe um período válido a partir de 01/01/2019.'; return; }
        state.custom = true; redraw();
    };
    $('resetDay').onclick = () => { state.custom = false; redraw(); };
    $('basis').onchange = async () => {
        state.dateByBasis[fatMode() ? 'd' : 'fat'] = [...state.selectedDates];
        state.custom = false;
        const key = baseKey();
        $('view').value = fatMode() ? 'fat' : 'total';
        state.data = state.datasets[key]?.rows || [];
        loadDateUniverse();
        redraw();
        await reload(false);
    };
    $('scope').onchange = () => { $('cat').value = ''; $('cat').options[2].disabled = $('scope').value === 'com'; refreshCodes(); redraw(); };
    $('cat').onchange = () => { refreshCodes(); redraw(); };
    $('code').onchange = redraw;
    $('view').onchange = redraw;
    $('grain').onchange = redraw;
    $('allDates').onclick = () => setRange('all');
    $('noDates').onclick = () => { state.selectedDates.clear(); state.custom = false; redraw(); };
    document.addEventListener('click', event => { if (!$('dateMenu').contains(event.target)) $('dateMenu').open = false; });
    refreshCodes();
}
