<section class="filter-panel panel" aria-labelledby="filtersTitle">
    <div class="filter-heading"><div><span class="section-kicker">Visão da análise</span><h2 id="filtersTitle">Filtros</h2></div><span id="notice" class="notice" role="status" aria-live="polite">Carregando dados do MariaDB…</span></div>
    <div class="filter-grid">
        <label class="control"><span>Referência de data</span><select id="basis"><option value="d">Data de digitação</option><option value="fat">Data de faturamento</option></select></label>
        <label class="control"><span>Escopo</span><select id="scope"><option value="log">Logístico</option><option value="com">Comercial</option></select></label>
        <label class="control"><span>Transação</span><select id="cat"><option value="">Todas permitidas</option><option value="VENDA">Vendas</option><option value="BONIFICACAO">Bonificações</option></select></label>
        <label class="control control-code"><span>Código</span><select id="code"><option value="">Todos</option></select></label>
        <details id="dateMenu" class="date-menu control"><summary id="dateSummary">Data · Tudo</summary><div class="date-pop"><div class="date-actions"><button id="allDates" type="button">Selecionar tudo</button><button id="noDates" type="button">Limpar seleção</button></div><div id="dateTree"></div></div></details>
        <label class="control"><span>Comparar por</span><select id="grain"><option value="auto">Automático</option><option value="year">Ano</option><option value="month">Mês</option><option value="day">Dia</option></select></label>
        <button id="toggleDays" type="button" class="button button-quiet custom-period">Período personalizado</button>
    </div>
    <div id="dayFilter" class="custom-date-row" hidden>
        <label class="control"><span>De</span><input type="date" min="2019-01-01" id="ini"></label>
        <label class="control"><span>Até</span><input type="date" min="2019-01-01" id="fim"></label>
        <button id="applyDay" type="button" class="button button-primary">Aplicar período</button>
        <button id="resetDay" type="button" class="button button-quiet">Limpar intervalo</button>
    </div>
    <div id="codes" class="transaction-chips" aria-label="Transações consideradas"></div>
</section>
