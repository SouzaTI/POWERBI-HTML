# Auditoria técnica da V15

## Estado anterior

- 9 arquivos: `index.php`, `LEIA-ME.txt`, exemplo de configuração e 6 endpoints PHP.
- `index.php` com 49.954 bytes e 194 linhas densas.
- HTML, quatro blocos de CSS e toda a lógica JavaScript no mesmo arquivo.
- Projeto sem dependências frontend, sem build e sem frameworks.
- Pasta `api/`, configuração externa, cache e banco independentes do frontend.

## Mapa funcional anterior

### Estado

`data`, `loaded`, `datasets`, `meta`, `busy`, `custom`, `dateUniverse`, `selectedDates`, `treeOpen`, `treeNodes`, `dateByBasis` e `expanded` controlavam carregamento, referência de data, seleção hierárquica e expansão do consolidado.

### Inicialização

Registro de eventos → atualização das opções de código → renderização vazia → `loadData(true)` → verificação a cada 60 segundos.

### Funções e dependências principais

- API: `api`, `groups`, `loadData`.
- Métricas: `stats`, `splitStates`, `summarize`, `getEligible`, `metricValue`, `compareContext`.
- Filtros: `activeCodes`, `range`, `loadDateUniverse`, `buildTree`, `effectiveGrain`, `setRange`.
- Visualização: `cards`, `insights`, `renderOrdersChart`, `renderLinesChart`, `comparison`.
- Tabelas: `renderConsolidated`, `renderAudit`, `renderTable`.
- Pedido: `findOrder`, `normalize`, `classify`.
- Coordenação: `draw`.

### IDs preservados

`status`, `openLookup`, `refreshData`, `basis`, `scope`, `cat`, `code`, `toggleDays`, `dateMenu`, `dateSummary`, `allDates`, `noDates`, `dateTree`, `grain`, `notice`, `dayFilter`, `ini`, `fim`, `applyDay`, `resetDay`, `codes`, `cards`, `insights`, `ordersChart`, `ordersLegend`, `linesChart`, `linesLegend`, `compareNote`, `compareRail`, `tableNote`, `view`, `monthTable`, `auditSummary`, `auditText`, `auditTable`, `reconcile`, `lookup`, `closeLookup`, `orderSearch`, `findOrder`, `clearOrder`, `orderType`, `examples`, `exampleList` e `orderResult`.

## Comportamentos preservados

- Carga consolidada, corte desde 2019 e atualização automática.
- Filtros hierárquicos, múltiplos, personalizados, comerciais e logísticos.
- Comparação automática com o ano anterior pelo mesmo recorte de calendário.
- Quatro cards principais, quatro evoluções, dois gráficos, cinco comparativos e consolidado em cascata.
- Consulta individual e exemplos por situação.
- Auditoria recolhida por padrão.
- Preservação da seleção durante renovação dos dados.

## Evidência congelada

Fixtures salvos junto ao backup, com versão `2026-11-30 07:18:19`:

| Referência | Grupos | Pedidos válidos | Valor | Peso |
|---|---:|---:|---:|---:|
| Digitação | 15.381 | 629.871 | R$ 741.090.143,55 | 90.086.725,08325 kg |
| Faturamento | 9.880 | 628.428 | R$ 739.114.830,95 | 89.850.154,56525 kg |

O teste `tests/fixture-equivalence.mjs` validou esses totais, as três situações por digitação e as duas médias ponderadas.

## Desempenho observado

- Captura inicial em cache frio: digitação 18.912,77 ms; faturamento 12.241,45 ms; atualização 205,14 ms.
- Validação final em cache quente, média de 5 execuções: digitação 117,07 ms; faturamento 72,14 ms; atualização 9,80 ms.
- O endpoint, a consulta e a estratégia de cache não foram alterados. A diferença entre as medições é o estado frio/quente do cache e deve ser considerada na homologação.

## Alterações fora do escopo

Nenhuma. A pasta `api/`, scripts Python, banco, tabelas, índices, credenciais, configuração externa, cache e segurança não foram modificados.
