# Dashboard de análise comercial e logística

Dashboard corporativo da Comercial Souza para análise de pedidos, peso e valor. A aplicação usa PHP, JavaScript nativo, CSS e SVG, com dados consolidados pelo backend e corte obrigatório a partir de 01/01/2019.

## Arquitetura

O `index.php` é o ponto de entrada e apenas compõe a interface. Não existe etapa de build nem dependência externa no navegador.

```text
php_analise_peso/
├── index.php
├── api/                         # endpoints existentes, preservados
├── assets/
│   ├── css/
│   │   ├── theme.css            # tokens do tema escuro
│   │   ├── dashboard.css        # estrutura e grids
│   │   ├── components.css       # controles, cards, gráficos, tabela e modal
│   │   └── responsive.css       # breakpoints e telas menores
│   └── js/
│       ├── app.js               # inicialização e ciclo de renderização
│       ├── api.js               # comunicação e normalização da API
│       ├── state.js             # estado único e constantes visuais
│       ├── filters.js           # datas, hierarquia e filtros
│       ├── metrics.js           # cálculos e comparativos
│       ├── charts.js            # KPIs e SVGs
│       ├── table.js             # consolidado e auditoria
│       ├── orders.js            # consulta individual
│       └── utils.js             # formatação, escape e debounce
├── components/                  # fragmentos PHP de apresentação
├── tests/                       # equivalência de fixtures e smoke test do navegador
├── AUDITORIA.md
└── CHANGELOG.md
```

## Fluxo de carregamento

1. `app.js` registra eventos e desenha o estado vazio.
2. `api/atualizacao.php` informa a versão da sincronização.
3. Quando a versão mudou ou o usuário força a atualização, `api/indicadores.php` retorna grupos consolidados por data, código e situação.
4. `api.js` normaliza os grupos, preservando a quantidade de pedidos de cada grupo.
5. Filtros, indicadores, gráficos, comparativo, consolidado e auditoria são calculados em memória.
6. A cada 60 segundos a versão é verificada. Se não mudou, o conjunto principal não é baixado novamente.
7. Em falha temporária, os últimos dados válidos permanecem visíveis e o cabeçalho sinaliza a desatualização.

## Endpoints consumidos

- `api/atualizacao.php`: controle da última sincronização.
- `api/indicadores.php?referencia=digitacao|faturamento`: grupos consolidados desde 2019.
- `api/consultar_pedido.php?pedido=...`: consulta individual independente dos filtros.
- `api/exemplos.php?situacao=...`: até 30 exemplos por situação.

Os endpoints, o contrato JSON e a pasta `api/` não foram alterados na refatoração.

## Cache existente

O endpoint de indicadores mantém cache privado fora do `htdocs`, em `C:\xampp\config\analise_peso_cache`, versionado por `ultimo_sucesso` e `quantidade` de `onepage.bi_peso_controle`. O frontend não substitui nem duplica essa estratégia.

## Regras de negócio preservadas

- Comercial: transações 1 e 765.
- Logístico: 1, 765, 782, 6 e 766.
- Venda: 1, 765 e 782; bonificação: 6 e 766.
- Cancelamento tem prioridade; faturado depois cancelado é devolvido.
- Total válido = digitado + processado + faturado.
- R$/kg = soma dos valores ÷ soma dos pesos.
- kg/pedido = soma dos pesos ÷ quantidade de pedidos.
- As médias nunca são calculadas como média simples de médias agregadas.
- Cada grupo da API contribui com `pedidos`, e não como uma única unidade.
- Digitação e faturamento permanecem perspectivas de data distintas.
- Faturamento não é apresentado como comprovação de entrega física.

## Manutenção

- Alterações de cor, superfície, espaçamento ou raio devem começar em `assets/css/theme.css`.
- Novos eventos principais devem ser registrados uma única vez durante a inicialização.
- Cálculos devem permanecer em `metrics.js` e ser validados com um fixture congelado.
- Não consulte o banco em cliques de filtros; use `state.data`.
- Antes de publicar, execute:

```powershell
php -l index.php
Get-ChildItem . -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
Get-ChildItem .\assets\js -Filter *.js | ForEach-Object { node --check $_.FullName }
node .\tests\fixture-equivalence.mjs <digitacao.json> <faturamento.json>
node .\tests\browser-smoke.mjs "C:\Program Files\Google\Chrome\Application\chrome.exe" "http://127.0.0.1:8080/bi/php_analise_peso/"
```

## Rollback

Backup desta entrega: `C:\xampp\backups\php_analise_peso\20261130_072404`.

1. Interrompa alterações manuais no diretório atual.
2. Renomeie `C:\xampp\htdocs\bi\php_analise_peso` para um nome de contingência.
3. Copie o conteúdo do backup para `C:\xampp\htdocs\bi\php_analise_peso`.
4. Valide `php -l index.php` e abra a URL local.
5. Confira os hashes originais em `MANIFEST-SHA256.csv`.

O rollback restaura apenas esta aplicação. Banco, Python, agendamento, configuração externa e cache não precisam ser revertidos.
