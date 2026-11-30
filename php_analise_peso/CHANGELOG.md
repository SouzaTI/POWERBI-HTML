# Changelog

## 2026-11-30 — Refatoração frontend e acabamento visual

### Estrutura

- `index.php` reduzido a composição dos componentes.
- Apresentação separada em 8 componentes PHP.
- CSS separado em tema, dashboard, componentes e responsividade.
- JavaScript separado em 9 módulos ES nativos, sem build.
- Estado centralizado e eventos registrados na inicialização.

### Interface

- Cabeçalho, filtros compactos, status de atualização em formato brasileiro e feedback de falha.
- Cards com cores por situação, números tabulares e melhor hierarquia.
- Crescimentos e quedas com tratamento visual direcional.
- Dois gráficos lado a lado no desktop; eixo direito ampliado e rótulos com detecção de colisão.
- Cinco comparativos simultâneos em grade, valores completos e percentuais contidos.
- Consolidado com cabeçalho/primeira coluna fixos, alinhamento numérico, hover e destaque de R$/kg.
- Layout responsivo sem rolagem horizontal da página.

### Funcionalidades preservadas

- Endpoints, contrato JSON, cache, corte desde 2019 e regras de negócio.
- Filtros, comparação automática, consulta individual, atualização automática, auditoria e cascata do consolidado.
- Últimos dados válidos mantidos em falha temporária.

### Testes executados

- Sintaxe: 16 arquivos PHP e 9 módulos JavaScript aprovados.
- Equivalência com fixtures congelados: digitação e faturamento aprovados.
- Navegador: carga inicial, 4 KPIs, 5 comparativos, consulta individual, anual, mensal, diário, seleção múltipla, período personalizado, escopo, transação, código, visão por faturamento, expansão diária, auditoria recolhida, atualização com filtros preservados e falha de rede simulada mantendo os últimos dados.
- Responsividade: 1920×1080, 1600×900, 1366×768, 1280×720 e 390×844; sem overflow horizontal.
- Console: nenhuma exceção JavaScript no smoke test.
- Desempenho com cache quente (5 execuções): indicadores por digitação 117,07 ms em média; faturamento 72,14 ms; atualização 9,80 ms.

### Pendências de homologação operacional

- Observar uma troca real de versão durante a próxima sincronização automática de 10 minutos.
- Validar visualmente com o gestor em monitor físico e zoom corporativo usado no dia a dia.
- A autenticação corporativa permanece em etapa posterior, conforme escopo original.
