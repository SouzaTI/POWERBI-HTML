import { state } from './state.js';
import { $, divide, fmt, money } from './utils.js';

export function activeCodes() {
    const scope = $('scope').value === 'com' ? [1, 765] : [1, 765, 782, 6, 766];
    return scope.filter(code => !$('cat').value || ($('cat').value === 'VENDA' ? [1, 765, 782] : [6, 766]).includes(code));
}

export const baseKey = () => $('basis').value === 'fat' ? 'fat' : 'd';
export const fatMode = () => $('basis').value === 'fat';

export function inRange(date) {
    return Boolean(date) && state.selectedDates.has(date) && (!state.custom || ((!$('ini').value || date >= $('ini').value) && (!$('fim').value || date <= $('fim').value)));
}

export function validForMode(record) {
    return fatMode() ? record.s === 'FATURADO' && record.fat : ['PROCESSADO', 'FATURADO'].includes(record.s) && record.d;
}

export function stats(records) {
    return {
        n: records.reduce((sum, record) => sum + record.n, 0),
        v: records.reduce((sum, record) => sum + (record.v ?? 0), 0),
        p: records.reduce((sum, record) => sum + (record.p ?? 0), 0)
    };
}

export function getEligible() {
    const codes = new Set(activeCodes());
    const code = Number($('code').value);
    const key = baseKey();
    const low = state.custom ? $('ini').value : '';
    const high = state.custom ? $('fim').value : '';
    return state.data.filter(record => codes.has(record.code) && (!code || record.code === code) && (key === 'fat' ? record.s === 'FATURADO' : ['PROCESSADO', 'FATURADO'].includes(record.s)) && state.selectedDates.has(record[key]) && (!low || record[key] >= low) && (!high || record[key] <= high));
}

export function splitStates(records) {
    const total = { n: 0, v: 0, p: 0 }, dig = { n: 0, v: 0, p: 0 }, proc = { n: 0, v: 0, p: 0 }, fat = { n: 0, v: 0, p: 0 };
    for (const record of records) {
        const target = record.s === 'FATURADO' ? fat : record.orig === 'DIGITADO' ? dig : proc;
        for (const aggregate of [total, target]) { aggregate.n += record.n; aggregate.v += record.v ?? 0; aggregate.p += record.p ?? 0; }
    }
    return { total, dig, proc, fat };
}

export function plus(a, b) { return { n: a.n + b.n, v: a.v + b.v, p: a.p + b.p }; }
export function summarize(records) { const result = splitStates(records); result.pend = plus(result.dig, result.proc); return result; }

export function groupBy(records, keyFn) {
    const map = new Map();
    for (const record of records) { const key = keyFn(record); if (!key) continue; if (!map.has(key)) map.set(key, []); map.get(key).push(record); }
    return [...map.entries()].sort((a, b) => b[0].localeCompare(a[0]));
}

export function effectiveGrain() {
    if ($('grain').value !== 'auto') return $('grain').value;
    const dates = state.dateUniverse.filter(inRange);
    if (!dates.length) return 'year';
    const selected = new Set(dates);
    const years = [...new Set(dates.map(date => date.slice(0, 4)))];
    if (years.every(year => state.dateUniverse.filter(date => date.startsWith(year)).every(date => selected.has(date)))) return years.length > 1 ? 'year' : 'month';
    const months = [...new Set(dates.map(date => date.slice(0, 7)))];
    return months.every(month => state.dateUniverse.filter(date => date.startsWith(month)).every(date => selected.has(date))) ? 'month' : 'day';
}

export const metricValue = (summary, key) => key === 'rs' ? divide(summary.v, summary.p) : key === 'kg' ? divide(summary.p, summary.n) : summary[key];
export const metricFormat = (value, key) => value == null ? '—' : key === 'rs' || key === 'v' ? money(value) : fmt(value, key === 'n' ? 0 : 2);

export function compareContext(records) {
    const datesSelected = state.dateUniverse.filter(inRange);
    const selectedYears = [...new Set(datesSelected.map(date => date.slice(0, 4)))].sort();
    let grain = effectiveGrain();
    const key = baseKey();
    if ($('grain').value === 'auto' && selectedYears.length === 1 && state.dateUniverse.filter(date => date.startsWith(selectedYears[0])).every(inRange)) grain = 'year';
    const automatic = selectedYears.length === 1;
    const previous = automatic ? String(Number(selectedYears[0]) - 1) : null;
    const dates = new Set(datesSelected), prior = new Set();
    if (automatic) {
        const chosen = new Set(datesSelected);
        const months = [...new Set(datesSelected.map(date => date.slice(0, 7)))];
        const fullMonths = new Set(months.filter(month => state.dateUniverse.filter(date => date.startsWith(month)).every(date => chosen.has(date))));
        const last = datesSelected.at(-1);
        for (const priorDate of state.dateUniverse) {
            if (!priorDate.startsWith(previous)) continue;
            const target = selectedYears[0] + priorDate.slice(4);
            if (chosen.has(target) || (fullMonths.has(target.slice(0, 7)) && target <= last)) prior.add(priorDate);
        }
        for (const date of prior) dates.add(date);
    }
    const years = automatic ? [previous, ...selectedYears] : selectedYears;
    const codes = new Set(activeCodes()), code = Number($('code').value);
    const extra = automatic && prior.size ? state.data.filter(record => prior.has(record[key]) && codes.has(record.code) && (!code || record.code === code) && validForMode(record)) : [];
    const category = date => grain === 'year' ? 'Ano' : grain === 'month' ? date.slice(5, 7) : date.slice(5);
    const categories = [...new Set(datesSelected.map(category))].sort();
    const available = new Set([...dates].map(date => `${category(date)}|${date.slice(0, 4)}`));
    const map = new Map();
    for (const record of records.concat(extra)) { const mapKey = `${category(record[key])}|${record[key].slice(0, 4)}`; if (!map.has(mapKey)) map.set(mapKey, []); map.get(mapKey).push(record); }
    const view = fatMode() ? 'fat' : $('view').value;
    const sums = new Map(); for (const [mapKey, grouped] of map) sums.set(mapKey, summarize(grouped)[view]);
    const totals = new Map();
    for (const year of years) { const rows = (automatic && year === previous ? extra : records).filter(record => record[key].startsWith(year)); totals.set(year, summarize(rows)[view]); }
    return { g: grain, years, categories, available, sums, automatic, previous, ys: selectedYears, prior, ds: datesSelected, totals, view };
}
