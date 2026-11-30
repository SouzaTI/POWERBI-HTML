import fs from 'node:fs';
import assert from 'node:assert/strict';

const [digitacaoPath, faturamentoPath] = process.argv.slice(2);
if (!digitacaoPath || !faturamentoPath) {
    console.error('Uso: node tests/fixture-equivalence.mjs <digitacao.json> <faturamento.json>');
    process.exit(2);
}

const fixtures = {
    digitacao: JSON.parse(fs.readFileSync(digitacaoPath, 'utf8')),
    faturamento: JSON.parse(fs.readFileSync(faturamentoPath, 'utf8'))
};

const expected = {
    digitacao: {
        total: { n: 629871, v: 741090143.55, p: 90086725.08325 },
        dig: { n: 118, v: 158546.87, p: 17471.839 },
        proc: { n: 1363, v: 1833664.19, p: 222837.437 },
        fat: { n: 628390, v: 739097932.49, p: 89846415.80725 }
    },
    faturamento: { total: { n: 628428, v: 739114830.95, p: 89850154.56525 } }
};

const blank = () => ({ n: 0, v: 0, p: 0 });
const add = (target, row) => { target.n += Number(row.pedidos); target.v += Number(row.valor); target.p += Number(row.peso); };
const near = (actual, wanted, tolerance, label) => assert.ok(Math.abs(actual - wanted) <= tolerance, `${label}: ${actual} != ${wanted}`);

function summarize(fixture, reference) {
    assert.equal(fixture.ok, true);
    const result = { total: blank(), dig: blank(), proc: blank(), fat: blank() };
    for (const row of fixture.dados) {
        assert.ok(row.data >= '2019-01-01', `${reference}: data anterior a 2019`);
        const status = row.situacao === 'DIGITADO' ? 'dig' : row.situacao === 'PROCESSADO' ? 'proc' : row.situacao === 'FATURADO' ? 'fat' : null;
        if (!status || (reference === 'faturamento' && status !== 'fat')) continue;
        add(result[status], row);
        add(result.total, row);
    }
    return result;
}

for (const reference of ['digitacao', 'faturamento']) {
    const result = summarize(fixtures[reference], reference);
    const checks = reference === 'digitacao' ? ['total', 'dig', 'proc', 'fat'] : ['total'];
    for (const key of checks) {
        assert.equal(result[key].n, expected[reference][key].n, `${reference}.${key}.pedidos`);
        near(result[key].v, expected[reference][key].v, .01, `${reference}.${key}.valor`);
        near(result[key].p, expected[reference][key].p, .001, `${reference}.${key}.peso`);
    }
    near(result.total.v / result.total.p, expected[reference].total.v / expected[reference].total.p, 1e-10, `${reference}.R$/kg`);
    near(result.total.p / result.total.n, expected[reference].total.p / expected[reference].total.n, 1e-10, `${reference}.kg/pedido`);
    console.log(`${reference}: OK — ${result.total.n.toLocaleString('pt-BR')} pedidos`);
}

console.log('Equivalência dos fixtures: OK');
