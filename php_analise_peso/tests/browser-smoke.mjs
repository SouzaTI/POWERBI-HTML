import { spawn } from 'node:child_process';
import { mkdtemp } from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';
import assert from 'node:assert/strict';

const chrome = process.argv[2];
const url = process.argv[3] || 'http://127.0.0.1:8080/bi/php_analise_peso/';
if (!chrome) throw new Error('Informe o caminho do Chrome.');

const port = 9300 + Math.floor(Math.random() * 500);
const profile = await mkdtemp(path.join(os.tmpdir(), 'analise-peso-smoke-'));
const browser = spawn(chrome, ['--headless', '--disable-gpu', '--no-first-run', '--no-default-browser-check', '--disable-extensions', `--user-data-dir=${profile}`, `--remote-debugging-port=${port}`, 'about:blank'], { stdio: 'ignore', windowsHide: true });
const sleep = ms => new Promise(resolve => setTimeout(resolve, ms));

async function target() {
    for (let attempt = 0; attempt < 80; attempt++) {
        try { const list = await fetch(`http://127.0.0.1:${port}/json/list`).then(response => response.json()); const page = list.find(item => item.type === 'page'); if (page) return page; } catch {}
        await sleep(100);
    }
    throw new Error('Chrome DevTools não iniciou.');
}

const page = await target();
const socket = new WebSocket(page.webSocketDebuggerUrl);
await new Promise((resolve, reject) => { socket.onopen = resolve; socket.onerror = reject; });
let nextId = 0;
const pending = new Map();
const errors = [];
socket.onmessage = event => {
    const message = JSON.parse(event.data);
    if (message.id && pending.has(message.id)) { const { resolve, reject } = pending.get(message.id); pending.delete(message.id); message.error ? reject(new Error(message.error.message)) : resolve(message.result); return; }
    if (message.method === 'Runtime.exceptionThrown') errors.push(message.params.exceptionDetails.text || 'Exceção JavaScript');
    if (message.method === 'Log.entryAdded' && message.params.entry.level === 'error') errors.push(message.params.entry.text);
    if (message.method === 'Runtime.consoleAPICalled' && message.params.type === 'error') errors.push('console.error');
};

function cdp(method, params = {}) {
    const id = ++nextId;
    return new Promise((resolve, reject) => { pending.set(id, { resolve, reject }); socket.send(JSON.stringify({ id, method, params })); });
}

async function evaluate(expression) {
    const result = await cdp('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
    if (result.exceptionDetails) throw new Error(result.exceptionDetails.text);
    return result.result.value;
}

async function waitFor(expression, timeout = 30000) {
    const started = Date.now();
    while (Date.now() - started < timeout) { if (await evaluate(expression)) return; await sleep(200); }
    const diagnostic = await evaluate(`({url:location.href,title:document.title,ready:document.readyState,body:document.body?.innerText.slice(0,500),scripts:[...document.scripts].map(s=>s.src),total:document.querySelector('.kpi-order-count strong')?.textContent})`);
    throw new Error(`Timeout: ${expression}\n${JSON.stringify({ diagnostic, errors })}`);
}

try {
    await cdp('Runtime.enable'); await cdp('Log.enable'); await cdp('Page.enable'); await cdp('Network.enable');
    await cdp('Emulation.setDeviceMetricsOverride', { width: 1920, height: 1080, deviceScaleFactor: 1, mobile: false });
    await cdp('Page.navigate', { url });
    await waitFor(`document.querySelector('.kpi-order-count strong')?.textContent.trim() === '629.871'`);
    const initial = await evaluate(`({total:document.querySelector('.kpi-order-count strong').textContent.trim(),cards:document.querySelectorAll('.kpi-card').length,comparisons:document.querySelectorAll('.compare-card').length,auditOpen:document.querySelector('.audit-panel').open,status:document.querySelector('#status').textContent})`);
    assert.deepEqual({ total: initial.total, cards: initial.cards, comparisons: initial.comparisons, auditOpen: initial.auditOpen }, { total: '629.871', cards: 4, comparisons: 5, auditOpen: false });
    assert.match(initial.status, /^Atualizado em \d{2}\/\d{2}\/\d{4} às \d{2}:\d{2}:\d{2}$/);

    await evaluate(`document.querySelector('#examples').click()`);
    await waitFor(`document.querySelectorAll('#exampleList button').length > 0`);
    await evaluate(`document.querySelector('#exampleList button').click()`);
    await waitFor(`document.querySelectorAll('#orderResult .lookup-grid > div').length === 15`);
    assert.equal(await evaluate(`document.querySelectorAll('#orderResult .lookup-grid > div').length`), 15, 'Consulta individual incompleta');

    await evaluate(`document.querySelector('#noDates').click();document.querySelector('[data-date="2019"]').click()`);
    await sleep(150);
    assert.match(await evaluate(`document.querySelector('#dateSummary').textContent`), /2019/);
    await evaluate(`document.querySelector('[data-date="2020"]').click()`);
    await sleep(150);
    assert.match(await evaluate(`document.querySelector('#dateSummary').textContent`), /2019, 2020/);

    await evaluate(`document.querySelector('#noDates').click();document.querySelector('[data-toggle="2019"]').click();document.querySelector('[data-date="2019-01"]').click()`);
    await sleep(150);
    assert.match(await evaluate(`document.querySelector('#dateSummary').textContent`), /2019/);
    await evaluate(`document.querySelector('[data-toggle="2019-01"]').click();document.querySelector('#noDates').click();document.querySelector('[data-date^="2019-01-"]').click()`);
    await sleep(150);
    assert.match(await evaluate(`document.querySelector('#dateSummary').textContent`), /1 dias/);
    await evaluate(`const day=document.querySelector('[data-date^="2019-01-"]').dataset.date;document.querySelector('#ini').value=day;document.querySelector('#fim').value=day;document.querySelector('#applyDay').click();document.querySelector('#grain').value='day';document.querySelector('#grain').dispatchEvent(new Event('change'))`);
    assert.equal(await evaluate(`document.querySelector('#ini').value === document.querySelector('#fim').value`), true, 'Período personalizado diário divergente');
    await evaluate(`document.querySelector('#allDates').click()`);

    await evaluate(`document.querySelector('#cat').value='BONIFICACAO';document.querySelector('#cat').dispatchEvent(new Event('change'))`);
    assert.equal(await evaluate(`document.querySelectorAll('#code option').length`), 3, 'Filtro de bonificação deveria conter todos + dois códigos');
    await evaluate(`document.querySelector('#code').value='6';document.querySelector('#code').dispatchEvent(new Event('change'))`);
    assert.equal(await evaluate(`document.querySelector('#code').value`), '6', 'Código individual não permaneceu selecionado');
    await evaluate(`document.querySelector('#cat').value='';document.querySelector('#cat').dispatchEvent(new Event('change'));document.querySelector('#grain').value='auto';document.querySelector('#grain').dispatchEvent(new Event('change'))`);

    const widths = [];
    for (const [width, height] of [[1920,1080], [1600,900], [1366,768], [1280,720], [390,844]]) {
        await cdp('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: width < 600 });
        await sleep(250);
        const dimensions = await evaluate(`({client:document.documentElement.clientWidth,scroll:document.documentElement.scrollWidth})`);
        widths.push({ width, ...dimensions });
        assert.ok(dimensions.scroll <= dimensions.client, `Rolagem horizontal em ${width}px: ${dimensions.scroll} > ${dimensions.client}`);
    }

    await cdp('Emulation.setDeviceMetricsOverride', { width: 1366, height: 768, deviceScaleFactor: 1, mobile: false });
    await evaluate(`document.querySelector('[data-expand]')?.click()`);
    assert.ok(await evaluate(`document.querySelectorAll('.day-row').length > 0`), 'Detalhamento diário não expandiu');

    await evaluate(`document.querySelector('#scope').value='com';document.querySelector('#scope').dispatchEvent(new Event('change'))`);
    await sleep(150);
    assert.equal(await evaluate(`document.querySelectorAll('#code option').length`), 3, 'Códigos do escopo comercial divergentes');

    await evaluate(`document.querySelector('#code').value='1';document.querySelector('#code').dispatchEvent(new Event('change'))`);
    const preserved = await evaluate(`({summary:document.querySelector('#dateSummary').textContent,scope:document.querySelector('#scope').value,code:document.querySelector('#code').value})`);
    assert.equal(await evaluate(`document.querySelector('#refreshData').click();document.querySelector('#refreshData').disabled`), true, 'Atualização manual não iniciou');
    await waitFor(`document.querySelector('#refreshData').disabled === false`);
    assert.deepEqual(await evaluate(`({summary:document.querySelector('#dateSummary').textContent,scope:document.querySelector('#scope').value,code:document.querySelector('#code').value})`), preserved, 'Filtros não foram preservados na atualização');

    await cdp('Network.setBlockedURLs', { urls: ['*api/atualizacao.php*'] });
    const lastValidTotal = await evaluate(`document.querySelector('.kpi-order-count strong').textContent`);
    await evaluate(`document.querySelector('#refreshData').click()`);
    await waitFor(`document.querySelector('#notice').classList.contains('error')`);
    assert.equal(await evaluate(`document.querySelector('.kpi-order-count strong').textContent`), lastValidTotal, 'Falha descartou os últimos dados válidos');
    assert.equal(await evaluate(`document.querySelector('.update-status').classList.contains('is-stale')`), true, 'Falha não sinalizou desatualização');
    await cdp('Network.setBlockedURLs', { urls: [] });

    await evaluate(`document.querySelector('#scope').value='log';document.querySelector('#scope').dispatchEvent(new Event('change'));document.querySelector('#code').value='';document.querySelector('#code').dispatchEvent(new Event('change'));document.querySelector('#basis').value='fat';document.querySelector('#basis').dispatchEvent(new Event('change'))`);
    await waitFor(`document.querySelector('.kpi-order-count strong')?.textContent.trim() === '628.428'`);
    assert.equal(await evaluate(`document.querySelectorAll('.kpi-card').length`), 1, 'Visão por faturamento deveria exibir um card');
    assert.equal(errors.length, 0, `Erros JavaScript: ${errors.join(' | ')}`);
    console.log(JSON.stringify({ initial, widths, faturamento: '628.428', javascriptErrors: errors }, null, 2));
} finally {
    socket.close();
    browser.kill();
}
