import { state, labels, colors, monthNames, compareMetrics, yearPalette } from './state.js';
import { $, divide, displayDate, fmt, money } from './utils.js';
import { baseKey, compareContext, effectiveGrain, fatMode, groupBy, metricFormat, metricValue, summarize } from './metrics.js';

const monthLabel = month => `${monthNames[Number(month.slice(5)) - 1]}/${month.slice(0, 4)}`;
const periodLabel = period => period.length === 4 ? period : period.length === 7 ? monthLabel(period) : displayDate(period);

export function renderCards(records) {
    const summary = summarize(records);
    const keys = fatMode() ? ['fat'] : ['total', 'dig', 'proc', 'fat'];
    $('cards').className = `kpi-grid${fatMode() ? ' fat' : ''}`;
    const show = (value, formatter) => state.loaded ? formatter(value) : '—';
    const share = (value, key, metric) => state.loaded && !fatMode() && key !== 'total' && summary.total[metric] > 0 ? `<span class="metric-share">${fmt(100 * value[metric] / summary.total[metric])}%</span>` : '';
    $('cards').innerHTML = keys.map(key => {
        const value = summary[key];
        return `<article class="kpi-card ${key}">
            <div class="kpi-title">${fatMode() ? 'Faturado no período' : labels[key]}</div>
            <div class="kpi-order-count"><strong>${show(value, item => fmt(item.n, 0))}</strong><span>pedidos ${share(value, key, 'n')}</span></div>
            <div class="kpi-main-values">
                <div class="kpi-value"><small>Valor total</small><strong>${show(value, item => money(item.v))}${share(value, key, 'v')}</strong></div>
                <div class="kpi-value"><small>Peso total</small><strong>${show(value, item => `${fmt(item.p)} kg`)}${share(value, key, 'p')}</strong></div>
            </div>
            <div class="kpi-ratios">
                <div><small>Valor médio por kg</small><strong>${show(value, item => money(divide(item.v, item.p)))}</strong></div>
                <div><small>Peso médio por pedido</small><strong>${show(value, item => `${fmt(divide(item.p, item.n))} kg`)}</strong></div>
            </div>
        </article>`;
    }).join('');
}

export function renderInsights(context) {
    const current = context.ys.at(-1);
    const previous = context.automatic ? context.previous : context.ys.at(-2);
    const metrics = [['Valor médio/kg', 'rs'], ['Peso médio/pedido', 'kg'], ['Peso total', 'p'], ['Valor total', 'v']];
    $('insights').innerHTML = metrics.map(([label, metric]) => {
        const currentValue = current ? metricValue(context.totals.get(current), metric) : null;
        const previousValue = previous && (!context.automatic || context.prior.size) ? metricValue(context.totals.get(previous), metric) : null;
        const delta = previousValue != null && previousValue !== 0 && currentValue != null ? (currentValue / previousValue - 1) * 100 : null;
        const trend = delta == null ? '' : `<span class="trend ${delta >= 0 ? 'up' : 'down'}">${delta >= 0 ? '↑ +' : '↓ '}${fmt(delta)}%</span>`;
        return `<article class="insight-card"><small>${label} · ${current || '—'}</small><div class="insight-value"><strong>${metricFormat(currentValue, metric)}</strong>${trend}</div><div class="insight-base">${previous ? `vs. ${previous} · ${metricFormat(previousValue, metric)}` : 'Sem período anterior'}</div></article>`;
    }).join('');
}

export function renderOrdersChart(records) {
    const grain = effectiveGrain(), key = baseKey();
    const periods = groupBy(records, record => record[key].slice(0, grain === 'year' ? 4 : grain === 'month' ? 7 : 10)).map(([period, rows]) => ({ period, ...summarize(rows) })).reverse();
    if (!periods.length) { $('ordersChart').innerHTML = `<div class="empty">${state.loaded ? 'Sem registros' : 'Aguardando dados'}</div>`; return; }
    const container = $('ordersChart');
    const width = Math.max(container.clientWidth || 760, periods.length * 82 + 102), height = 300, left = 62, right = 22, top = 30, bottom = 45;
    const plotHeight = height - top - bottom, step = (width - left - right) / periods.length, barWidth = Math.min(62, step * .58), x = index => left + (index + .5) * step;
    const max = Math.max(1, ...periods.map(period => period.total.n)) * 1.18, y = value => top + plotHeight * (1 - value / max);
    let svg = `<svg width="${width}" height="${height}" viewBox="0 0 ${width} ${height}" role="img" aria-label="Evolução de pedidos por situação">`;
    for (let index = 0; index <= 4; index++) { const value = max * index / 4, yy = y(value); svg += `<line x1="${left}" x2="${width-right}" y1="${yy}" y2="${yy}" stroke="#263b52"/><text x="${left-8}" y="${yy+4}" text-anchor="end" fill="#8ea1b7" font-size="11">${fmt(value, 0)}</text>`; }
    periods.forEach((period, index) => {
        let bottom = 0; const barX = x(index) - barWidth / 2;
        for (const status of ['fat', 'proc', 'dig']) { const count = period[status].n; if (count) { const segmentHeight = plotHeight * count / max, segmentY = y(bottom + count); svg += `<rect x="${barX}" y="${segmentY}" width="${barWidth}" height="${segmentHeight}" rx="4" fill="${colors[status]}"><title>${periodLabel(period.period)} · ${labels[status]}: ${fmt(count, 0)} pedidos</title></rect>`; } bottom += count; }
        svg += `<text x="${x(index)}" y="${Math.max(14, y(bottom)-8)}" text-anchor="middle" fill="#f1f5fa" font-size="12" font-weight="700">${fmt(bottom, 0)}</text><text x="${x(index)}" y="${height-13}" text-anchor="middle" fill="#a9bacd" font-size="11">${periodLabel(period.period)}</text>`;
    });
    container.innerHTML = `${svg}</svg>`;
}

export function renderLinesChart(records) {
    const grain = effectiveGrain(), key = baseKey();
    const periods = groupBy(records, record => record[key].slice(0, grain === 'year' ? 4 : grain === 'month' ? 7 : 10)).map(([period, rows]) => ({ period, ...summarize(rows) })).reverse();
    if (!periods.length) { $('linesChart').innerHTML = `<div class="empty">${state.loaded ? 'Sem registros' : 'Aguardando dados'}</div>`; return; }
    const container = $('linesChart');
    const width = Math.max(container.clientWidth || 760, periods.length * 96 + 178), height = 300, left = 76, right = 92, top = 38, bottom = 48;
    const plotHeight = height - top - bottom, step = (width - left - right) / periods.length, x = index => left + (index + .5) * step;
    const maxRs = Math.max(1, ...periods.map(period => divide(period.total.v, period.total.p) || 0)) * 1.18;
    const maxKg = Math.max(1, ...periods.map(period => divide(period.total.p, period.total.n) || 0)) * 1.18;
    const yRs = value => top + plotHeight * (1 - value / maxRs), yKg = value => top + plotHeight * (1 - value / maxKg);
    let svg = `<svg width="${width}" height="${height}" viewBox="0 0 ${width} ${height}" role="img" aria-label="Evolução de valor médio por kg e peso médio por pedido">`;
    svg += `<text x="${left}" y="14" fill="#f58d55" font-size="10" font-weight="700">R$/kg</text><text x="${width-right}" y="14" text-anchor="end" fill="#66a5ff" font-size="10" font-weight="700">kg/pedido</text>`;
    for (let index = 0; index <= 4; index++) { const yy = top + plotHeight * (1 - index / 4); svg += `<line x1="${left}" x2="${width-right}" y1="${yy}" y2="${yy}" stroke="#263b52"/><text x="${left-8}" y="${yy+4}" text-anchor="end" fill="#f5a06f" font-size="10">${money(maxRs*index/4)}</text><text x="${width-right+8}" y="${yy+4}" text-anchor="start" fill="#8bb9ff" font-size="10">${fmt(maxKg*index/4, 1)}</text>`; }
    const series = [{ key: 'rs', color: '#f58d55', y: yRs, format: money, points: [] }, { key: 'kg', color: '#66a5ff', y: yKg, format: value => `${fmt(value, 2)} kg`, points: [] }];
    for (const item of series) {
        let last = null;
        periods.forEach((period, index) => { const value = item.key === 'rs' ? divide(period.total.v, period.total.p) : divide(period.total.p, period.total.n); if (value == null) { item.points.push(null); last = null; return; } const point = { x: x(index), y: item.y(value), value, period: period.period }; item.points.push(point); if (last) svg += `<path d="M${last.x} ${last.y}L${point.x} ${point.y}" stroke="${item.color}" stroke-width="3.5" fill="none" stroke-linecap="round"/>`; last = point; });
    }
    series.forEach(item => item.points.forEach(point => { if (point) svg += `<circle cx="${point.x}" cy="${point.y}" r="5" fill="${item.color}" stroke="#07111f" stroke-width="2"><title>${periodLabel(point.period)} · ${item.format(point.value)}</title></circle>`; }));
    for (let index = 0; index < periods.length; index++) {
        const first = series[0].points[index], second = series[1].points[index];
        if (first) { const text = money(first.value), labelWidth = text.length * 6.5 + 12; let labelY = first.y - 17; if (second && Math.abs(first.y - second.y) < 42) labelY -= 10; const labelX = Math.max(left, Math.min(width - right - labelWidth, first.x - labelWidth / 2)); svg += `<rect x="${labelX}" y="${labelY-12}" width="${labelWidth}" height="19" rx="5" fill="#0b1828" stroke="#f58d55"/><text x="${labelX+labelWidth/2}" y="${labelY+1}" text-anchor="middle" fill="#ffb17e" font-size="11" font-weight="700">${text}</text>`; }
        if (second) { const text = fmt(second.value, 2), labelWidth = text.length * 6.4 + 12; let labelY = second.y + 25; if (first && Math.abs(first.y - second.y) < 42) labelY += 10; const labelX = Math.max(left, Math.min(width - right - labelWidth, second.x - labelWidth / 2)); svg += `<rect x="${labelX}" y="${labelY-14}" width="${labelWidth}" height="19" rx="5" fill="#0b1828" stroke="#66a5ff"/><text x="${labelX+labelWidth/2}" y="${labelY}" text-anchor="middle" fill="#a4c9ff" font-size="11" font-weight="700">${text}</text>`; }
        svg += `<text x="${x(index)}" y="${height-13}" text-anchor="middle" fill="#a9bacd" font-size="11">${periodLabel(periods[index].period)}</text>`;
    }
    container.innerHTML = `${svg}</svg>`;
}

export function renderComparison(context) {
    const { g: grain, years, categories, available, sums, automatic, previous, prior, ds: datesSelected, view } = context;
    const rail = $('compareRail'), zero = { n: 0, v: 0, p: 0 };
    rail.innerHTML = compareMetrics.map(([, title]) => `<article class="compare-card"><h3>${title}</h3><div class="plot-scroll"></div></article>`).join('');
    const fit = (text, width, maximum = 12) => Math.max(8, Math.min(maximum, width / Math.max(1, text.length * .59)));
    [...rail.children].forEach((card, metricIndex) => {
        const [metric, title] = compareMetrics[metricIndex], element = card.querySelector('.plot-scroll');
        if (!datesSelected.length) { element.innerHTML = `<div class="empty">${state.loaded ? 'Nenhuma data selecionada' : 'Aguardando dados'}</div>`; return; }
        const value = (category, year) => available.has(`${category}|${year}`) ? metricValue(sums.get(`${category}|${year}`) || zero, metric) : null;
        const values = categories.flatMap(category => years.map(year => value(category, year))).filter(item => item != null);
        const minimum = Math.min(0, ...values), maximum = Math.max(0, ...values), low = minimum < 0 ? minimum * 1.13 : 0, high = maximum > 0 ? maximum * 1.24 : low === 0 ? 1 : 0;
        const left = 6, right = 6, top = 30, height = 252, bottom = 50, plotHeight = height - top - bottom, count = Math.max(1, years.length * categories.length);
        const width = Math.max(element.clientWidth || card.clientWidth - 20, left + right + count * 56), step = (width-left-right) / categories.length, slot = step / years.length, barWidth = Math.max(1, slot - 10), y = number => top + (high-number) / (high-low) * plotHeight;
        const format = number => metricFormat(number, metric), baseline = y(0);
        let svg = `<svg width="${width}" height="${height}" viewBox="0 0 ${width} ${height}" role="img" aria-label="${title}">`;
        for (let index = 0; index <= 4; index++) { const yy = top + plotHeight * index / 4; svg += `<line x1="${left}" x2="${width-right}" y1="${yy}" y2="${yy}" stroke="#263b52" opacity=".75"/>`; }
        svg += `<line x1="${left}" x2="${width-right}" y1="${baseline}" y2="${baseline}" stroke="#5d738d"/>`;
        categories.forEach((category, categoryIndex) => {
            years.forEach((year, yearIndex) => {
                const current = value(category, year), centerX = left + categoryIndex * step + (yearIndex + .5) * slot, color = yearPalette[yearIndex % yearPalette.length];
                const priorYear = String(Number(year)-1), priorValue = years.includes(priorYear) ? value(category, priorYear) : null;
                const delta = current != null && priorValue != null && priorValue > 0 ? (current/priorValue-1)*100 : null;
                const tag = delta == null ? (yearIndex === 0 ? 'Base' : '—') : `${delta > 0 ? '+' : ''}${fmt(delta)}%`;
                const tagColor = delta == null ? '#a9bacd' : delta < 0 ? '#ff9199' : '#79e9b6';
                if (current != null) {
                    const barTop = Math.min(y(current),baseline), barHeight = Math.abs(y(current)-baseline), label = format(current), fontSize = fit(label,slot-4,11), tagFontSize = fit(tag,barWidth-4,10);
                    svg += `<rect x="${centerX-barWidth/2}" y="${barTop}" width="${barWidth}" height="${barHeight}" rx="3" fill="${color}"><title>${year} · ${label} · ${tag}${delta != null ? ` vs. ${priorYear}` : ''}</title></rect>`;
                    svg += `<text x="${centerX}" y="${Math.max(12,barTop-7)}" text-anchor="middle" fill="#f1f5fa" font-size="${fontSize}" font-weight="700">${label}</text>`;
                    if (delta != null && barHeight >= 26 && barWidth >= 24) { const tagWidth = Math.min(barWidth-4,Math.max(20,tag.length*tagFontSize*.59+6)), tagY = barTop+5; svg += `<rect x="${centerX-tagWidth/2}" y="${tagY}" width="${tagWidth}" height="15" rx="3" fill="#0b1828"/><text x="${centerX}" y="${tagY+11}" text-anchor="middle" fill="${tagColor}" font-size="${tagFontSize}" font-weight="700">${tag}</text>`; }
                    else svg += `<text x="${centerX}" y="${height-15}" text-anchor="middle" fill="${tagColor}" font-size="${fit(tag,slot-4,10)}" font-weight="650">${tag}</text>`;
                } else svg += `<text x="${centerX}" y="${baseline-7}" text-anchor="middle" font-size="10" fill="#8ea1b7">—</text>`;
                svg += `<text x="${centerX}" y="${height-33}" text-anchor="middle" font-size="11" font-weight="700" fill="${color}">${year}</text>`;
            });
            if (grain !== 'year') svg += `<text x="${left+(categoryIndex+.5)*step}" y="${height-2}" text-anchor="middle" font-size="10" fill="#a9bacd">${grain === 'month' ? monthNames[Number(category)-1] : category.split('-').reverse().join('/')}</text>`;
        });
        element.innerHTML = `${svg}</svg>`;
    });
    $('compareNote').textContent = `Nível: ${{year:'ano',month:'mês',day:'dia'}[grain]} · ${labels[view]}${automatic ? ` · ${context.ys[0]} × ${previous} (mesmo recorte de calendário)${!prior.size ? ' · sem dados do ano anterior' : ''}` : ' · anos selecionados; cobertura pode ser diferente.'} · Variação vs. ano imediatamente anterior exibido.`;
}

export function renderCharts(records) {
    const context = compareContext(records);
    renderInsights(context);
    renderOrdersChart(records);
    renderLinesChart(records);
    $('ordersLegend').innerHTML = (fatMode() ? ['fat'] : ['dig','proc','fat']).map(key => `<span><i style="background:${colors[key]}"></i>${labels[key]}</span>`).join('');
    $('linesLegend').innerHTML = '<span><i style="background:#f58d55"></i>Valor médio por kg</span><span><i style="background:#66a5ff"></i>Peso médio por pedido</span>';
    renderComparison(context);
}
