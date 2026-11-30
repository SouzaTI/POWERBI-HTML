<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedidos em Aberto</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bg: #02030d;
            --panel: #080a4c;
            --panel2: #0f1267;
            --cyan: #00d9ff;
            --blue: #008cff;
            --yellow: #ffd83d;
            --green: #12c94a;
            --orange: #ff9e18;
            --pink: #f12e86;
            --text: #f5f7ff;
            --muted: #9eb0ca;
            --line: rgba(0, 217, 255, 0.46);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 55% -20%, #07204f 0, transparent 32%),
                var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .app {
            width: 100%;
            max-width: 2560px;
            margin: auto;
            padding: 16px;
        }

        /* =========================
           TOPO / FILTROS
        ========================= */
        .topbar {
            display: grid;
            grid-template-columns: 360px minmax(820px, 1fr) 360px;
            gap: 14px;
            align-items: stretch;
            margin-bottom: 14px;
        }

        .brand,
        .filterbox,
        .updated,
        .panel,
        .card {
            border: 1px solid var(--cyan);
            background: rgba(2, 4, 35, 0.92);
            border-radius: 8px;
            box-shadow: 0 0 17px rgba(0, 217, 255, 0.13);
        }

        .brand {
            display: flex;
            align-items: center;
            padding: 16px 22px;
            border-color: #e4a900;
        }

        .brand-mark {
            margin-right: 16px;
            font-size: 42px;
            filter: drop-shadow(0 0 8px #ffd83d);
        }

        h1 {
            margin: 0;
            font-size: 34px;
            line-height: 1.05;
        }

        .filters {
            display: grid;
            grid-template-columns: 1.15fr 1.15fr 0.9fr 0.9fr 125px 150px;
            gap: 10px;
        }

        .filterbox {
            padding: 10px 12px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        select,
        input {
            width: 100%;
            min-height: 44px;
            background: #050613;
            color: #fff;
            border: 1px solid #8a97aa;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 15px;
            font-weight: 700;
        }

        input[type="date"] {
            cursor: pointer;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
        }

        .btn {
            min-height: 64px;
            padding: 0 18px;
            border: 1px solid var(--cyan);
            border-radius: 6px;
            background: #073a68;
            color: #fff;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
        }

        .btn:hover {
            background: #07528f;
        }

        .btn-limpar {
            border-color: #8a97aa;
            background: #22283b;
        }

        .btn-limpar:hover {
            background: #343d58;
        }

        .updated {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            text-align: center;
            font-size: 19px;
            font-weight: 800;
        }

        .updated strong {
            display: block;
            margin-left: 10px;
            font-size: 27px;
        }

        /* =========================
           PAINÉIS / TABELAS
        ========================= */
        .layout {
            display: grid;
            grid-template-columns: minmax(980px, 2.55fr) minmax(420px, 1fr);
            gap: 14px;
        }

        .panel {
            overflow: hidden;
        }

        .panel-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(90deg, #151979, #0d105d);
            font-size: 21px;
            font-weight: 900;
        }

        .table-wrap {
            overflow: auto;
        }

        .table-wrap-diario {
            width: 100%;
            overflow: visible;
        }

        .table-wrap-detalhes {
            max-height: 440px;
            overflow: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Tabela principal: sem scroll interno e colunas distribuídas */
        .data-table-diario {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
        }

        .data-table-diario th,
        .data-table-diario td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .data-table-diario th:nth-child(1),
        .data-table-diario td:nth-child(1) { width: 11%; }

        .data-table-diario th:nth-child(2),
        .data-table-diario td:nth-child(2) { width: 6%; }

        .data-table-diario th:nth-child(3),
        .data-table-diario td:nth-child(3) { width: 7%; }

        .data-table-diario th:nth-child(4),
        .data-table-diario td:nth-child(4) { width: 7%; }

        .data-table-diario th:nth-child(5),
        .data-table-diario td:nth-child(5) { width: 10%; }

        .data-table-diario th:nth-child(6),
        .data-table-diario td:nth-child(6) { width: 15%; }

        .data-table-diario th:nth-child(7),
        .data-table-diario td:nth-child(7) { width: 9%; }

        .data-table-diario th:nth-child(8),
        .data-table-diario td:nth-child(8) { width: 9%; }

        .data-table-diario th:nth-child(9),
        .data-table-diario td:nth-child(9) { width: 10%; }

        .data-table-diario th:nth-child(10),
        .data-table-diario td:nth-child(10) { width: 10%; }

        .data-table-diario th:nth-child(11),
        .data-table-diario td:nth-child(11) { width: 6%; }

        /* Detalhes continuam podendo rolar verticalmente */
        .data-table-detalhes {
            min-width: 1180px;
        }

        .data-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 13px 9px;
            background: #f1df91;
            color: #07101f;
            text-align: right;
            font-size: 14px;
            font-weight: 900;
        }

        .data-table th:first-child,
        .data-table th:nth-child(2) {
            text-align: left;
        }

        .data-table td {
            padding: 12px 9px;
            border-right: 1px solid #087fbe;
            border-bottom: 1px solid #087fbe;
            text-align: right;
            font-size: 14px;
            font-weight: 750;
        }

        .data-table td:first-child,
        .data-table td:nth-child(2) {
            text-align: left;
        }

        .data-table tbody tr:hover {
            background: rgba(0, 217, 255, 0.09);
        }

        /* =========================
           GRÁFICOS / CARDS
        ========================= */
        .chart-box {
            height: 390px;
            padding: 16px;
        }

        .bottom {
            display: grid;
            grid-template-columns: minmax(900px, 2.1fr) minmax(500px, 1fr);
            gap: 14px;
            margin-top: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .card {
            min-height: 150px;
            padding: 18px;
            border-left: 4px solid var(--yellow);
        }

        .card .label {
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
        }

        .card .value {
            margin: 8px 0;
            font-size: 36px;
            line-height: 1.05;
            font-weight: 900;
        }

        .card .sub {
            color: #c8d4e6;
            font-size: 14px;
            font-weight: 650;
        }

        .card.green {
            border-left-color: var(--green);
        }

        .card.cyan {
            border-left-color: var(--cyan);
        }

        .card.pink {
            border-left-color: var(--pink);
        }

        .details {
            margin-top: 14px;
        }

        .status {
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        .empty {
            padding: 40px;
            color: var(--muted);
            text-align: center;
        }

        /* =========================
           LOADING
        ========================= */
        .loading {
            position: fixed;
            inset: 0;
            z-index: 99;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 12, 0.7);
            font-size: 28px;
            font-weight: 900;
        }

        .loading.on {
            display: flex;
        }

        /* =========================
           TELAS GRANDES / TV
        ========================= */
        @media (min-width: 1900px) {
            .app {
                padding: 20px;
            }

            .topbar,
            .layout,
            .bottom {
                gap: 16px;
            }

            h1 {
                font-size: 38px;
            }

            .panel-title {
                font-size: 23px;
            }

            .data-table th {
                font-size: 15px;
                padding: 14px 10px;
            }

            .data-table td {
                font-size: 15px;
                padding: 13px 10px;
            }

            .chart-box {
                height: 430px;
            }

            .card {
                min-height: 165px;
            }

            .card .label,
            .card .sub {
                font-size: 15px;
            }

            .card .value {
                font-size: 40px;
            }
        }

        /* =========================
           RESPONSIVIDADE
        ========================= */
        @media (max-width: 1150px) {
            .topbar {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: repeat(2, 1fr);
            }

            .layout,
            .bottom {
                grid-template-columns: 1fr;
            }

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .btn {
                min-height: 42px;
            }
        }

        @media (max-width: 650px) {
            .filters,
            .cards {
                grid-template-columns: 1fr;
            }

            .app {
                padding: 6px;
            }

            .brand {
                padding: 10px;
            }

            .chart-box {
                height: 280px;
            }
        }

        /* =========================
           AJUDA / DICIONARIO
        ========================= */
        .help-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            margin-left: 5px;
            border: 1px solid rgba(0, 217, 255, .85);
            border-radius: 50%;
            background: rgba(0, 217, 255, .12);
            color: #00d9ff;
            font-size: 11px;
            font-weight: 900;
            line-height: 1;
            cursor: help;
            vertical-align: middle;
            user-select: none;
        }

        .data-table th .help-icon {
            width: 16px;
            height: 16px;
            margin-left: 3px;
            border-color: rgba(7, 16, 31, .55);
            background: rgba(7, 16, 31, .12);
            color: #07101f;
            font-size: 10px;
        }

        .help-tooltip {
            position: fixed;
            z-index: 9999;
            display: none;
            width: min(410px, calc(100vw - 24px));
            padding: 13px 15px;
            border: 1px solid var(--cyan);
            border-radius: 8px;
            background: rgba(3, 7, 27, .98);
            box-shadow: 0 10px 35px rgba(0,0,0,.45), 0 0 20px rgba(0,217,255,.20);
            color: #eef7ff;
            font-size: 13px;
            line-height: 1.5;
            pointer-events: none;
        }

        .help-tooltip strong { color:#fff; }
        .help-tooltip .origem {
            display:block;
            margin-top:7px;
            color:#86eaff;
            font-size:12px;
            font-weight:800;
        }

        .dictionary-button {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 90;
            min-height: 46px;
            padding: 0 17px;
            border: 1px solid var(--cyan);
            border-radius: 24px;
            background: #073a68;
            color: #fff;
            box-shadow: 0 0 18px rgba(0,217,255,.28);
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
        }

        .dictionary-button:hover { background:#07528f; }

        .dictionary-overlay {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(0,0,12,.84);
            backdrop-filter: blur(4px);
        }

        .dictionary-overlay.on { display:flex; }

        .dictionary-modal {
            width: min(1180px, 96vw);
            max-height: 90vh;
            overflow: auto;
            border: 1px solid var(--cyan);
            border-radius: 12px;
            background: #050720;
            box-shadow: 0 0 35px rgba(0,217,255,.20);
        }

        .dictionary-header {
            position: sticky;
            top: 0;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(90deg,#151979,#0d105d);
        }

        .dictionary-header h2 { margin:0; font-size:24px; }

        .dictionary-close {
            width:40px;
            height:40px;
            border:1px solid #8a97aa;
            border-radius:8px;
            background:#22283b;
            color:#fff;
            font-size:20px;
            font-weight:900;
            cursor:pointer;
        }

        .dictionary-content { padding:20px; }
        .dictionary-intro {
            margin:0 0 18px;
            padding:14px 16px;
            border-left:4px solid var(--cyan);
            background:rgba(0,217,255,.07);
            color:#dce8ff;
            line-height:1.55;
        }

        .dictionary-section { margin-top:22px; }
        .dictionary-section h3 { margin:0 0 10px; font-size:20px; }

        .dictionary-table {
            width:100%;
            border-collapse:collapse;
            table-layout:fixed;
        }

        .dictionary-table th {
            padding:10px;
            border:1px solid rgba(0,217,255,.35);
            background:#11165c;
            color:#fff;
            text-align:left;
            font-size:13px;
        }

        .dictionary-table td {
            padding:10px;
            border:1px solid rgba(0,217,255,.20);
            color:#dce8ff;
            vertical-align:top;
            font-size:13px;
            line-height:1.45;
            word-break:break-word;
        }

        .dictionary-table td:first-child {
            color:#fff;
            font-weight:900;
        }

        .dictionary-table code {
            color:#86eaff;
            font-family:Consolas,monospace;
            font-size:12px;
        }

        .dictionary-warning {
            margin-top:12px;
            padding:12px 14px;
            border:1px solid rgba(255,216,61,.55);
            border-radius:8px;
            background:rgba(255,216,61,.08);
            color:#fff2a8;
            line-height:1.5;
        }

    </style>
</head>
<body>

    <div class="loading" id="loading">Atualizando dados...</div>

    <main class="app">
        <header class="topbar">
            <section class="brand">
                <span class="brand-mark">☀</span>
                <h1>
                    Pedidos em<br>
                    Aberto
                </h1>
            </section>

            <section class="filters">
                <div class="filterbox">
                    <label for="inicio">Data inicial</label>
                    <input type="date" id="inicio">
                </div>

                <div class="filterbox">
                    <label for="fim">Data final</label>
                    <input type="date" id="fim">
                </div>

                <div class="filterbox">
                    <label for="transacao">Transação</label>
                    <select id="transacao">
                        <option value="">Todas</option>
                    </select>
                </div>

                <div class="filterbox">
                    <label for="categoria">Categoria</label>
                    <select id="categoria">
                        <option value="">Todas</option>
                    </select>
                </div>

                <button class="btn" id="aplicar" type="button">
                    Aplicar
                </button>

                <button class="btn btn-limpar" id="limpar" type="button">
                    Limpar Filtro
                </button>
            </section>

            <section class="updated">
                Última atualização:
                <strong id="ultima">--/--/---- --:--:--</strong>
            </section>
        </header>

        <section class="layout">
            <article class="panel">
                <div class="panel-title">
                    <span>Pedidos em Aberto por Data</span>
                    <span class="status" id="periodo"></span>
                </div>

                <div class="table-wrap table-wrap-diario">
                    <table class="data-table data-table-diario">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Dia</th>
                                <th>Digit.</th>
                                <th>Proc.</th>
                                <th>Total Aberto</th>
                                <th>Valor Aberto</th>
                                <th>Total NFs</th>
                                <th>NFs Canc.</th>
                                <th>Ped C/Carga</th>
                                <th>Ped S/Carga</th>
                                <th>Cargas</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-diario"></tbody>
                    </table>
                </div>
            </article>

            <article class="panel">
                <div class="panel-title">
                    Perfil dos Pedidos por Data
                </div>

                <div class="chart-box">
                    <canvas id="perfilChart"></canvas>
                </div>
            </article>
        </section>

        <section class="bottom">
            <article class="panel">
                <div class="panel-title">
                    Processado x Digitado x Em Aberto
                </div>

                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </article>

            <section class="cards">
                <div class="card">
                    <div class="label">Total Aberto</div>
                    <div class="value" id="total-aberto">0</div>
                    <div class="sub" id="valor-aberto">R$ 0,00</div>
                </div>

                <div class="card green">
                    <div class="label">Total Processado</div>
                    <div class="value" id="total-processado">0</div>
                    <div class="sub" id="valor-processado">R$ 0,00</div>
                </div>

                <div class="card cyan">
                    <div class="label">Total Digitado</div>
                    <div class="value" id="total-digitado">0</div>
                    <div class="sub" id="valor-digitado">R$ 0,00</div>
                </div>

                <div class="card pink">
                    <div class="label">Notas Fiscais</div>
                    <div class="value" id="total-nfs">0</div>
                    <div class="sub" id="nfs-canceladas">0 canceladas</div>
                </div>

                <div class="card">
                    <div class="label">SKU por Pedido</div>
                    <div class="value" id="sku-pedido">0,00</div>
                    <div class="sub" id="volume-pedido">0,00 volumes/pedido</div>
                </div>

                <div class="card green">
                    <div class="label">Ticket Médio</div>
                    <div class="value" id="ticket-medio">R$ 0,00</div>
                    <div class="sub" id="cargas">0 cargas distintas</div>
                </div>
            </section>
        </section>

        <section class="panel details">
            <div class="panel-title">
                <span>Pedidos com maior tempo em aberto</span>
                <span class="status">Até 100 registros</span>
            </div>

            <div class="table-wrap table-wrap-detalhes">
                <table class="data-table data-table-detalhes">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Transação</th>
                            <th>Categoria</th>
                            <th>Cliente</th>
                            <th>Dias</th>
                            <th>SKUs</th>
                            <th>Volumes</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-detalhes"></tbody>
                </table>
            </div>
        </section>
    </main>


    <button class="dictionary-button" id="abrir-dicionario" type="button">
        ? Dicionário do Painel
    </button>

    <div class="dictionary-overlay" id="dicionario-overlay" aria-hidden="true">
        <section class="dictionary-modal" role="dialog" aria-modal="true" aria-labelledby="dicionario-titulo">
            <header class="dictionary-header">
                <h2 id="dicionario-titulo">Dicionário do Painel — Pedidos em Aberto</h2>
                <button class="dictionary-close" id="fechar-dicionario" type="button" aria-label="Fechar">×</button>
            </header>
            <div class="dictionary-content" id="dicionario-conteudo"></div>
        </section>
    </div>

    <div class="help-tooltip" id="help-tooltip"></div>


    <script>
        const $ = (id) => document.getElementById(id);

        const brl = new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });

        const num = new Intl.NumberFormat('pt-BR', {
            maximumFractionDigits: 2
        });

        let statusChart;
        let perfilChart;
        let primeira = true;


        // =====================================================
        // AJUDA / DICIONARIO DO PAINEL
        // =====================================================
        const ajudaTabelaDiaria = [
            {
                nome: 'Data',
                regra: 'Nos indicadores de pedidos, representa a data de digitação. Nos indicadores de notas, representa a data de faturamento.',
                origem: 'Pedidos: pub.ped-venda.dig-data | NFs: pub.notas-saida.data-fiscal'
            },
            {
                nome: 'Dia',
                regra: 'Dia da semana calculado a partir da data de referência.',
                origem: 'Calculado no processamento Python'
            },
            {
                nome: 'Digit.',
                regra: 'Quantidade de pedidos atualmente abertos cujo status é DIGITADO.',
                origem: "pub.ped-venda.sitped = 'DIGITADO'"
            },
            {
                nome: 'Proc.',
                regra: 'Quantidade de pedidos atualmente abertos cujo status é PROCESSADO.',
                origem: "pub.ped-venda.sitped = 'PROCESSADO'"
            },
            {
                nome: 'Total Aberto',
                regra: 'Quantidade de pedidos presentes na fotografia atual. O extrator considera somente pedidos com status DIGITADO ou PROCESSADO.',
                origem: "pub.ped-venda.sitped IN ('DIGITADO','PROCESSADO')"
            },
            {
                nome: 'Valor Aberto',
                regra: 'Soma do valor total dos itens pertencentes aos pedidos que continuam em aberto.',
                origem: 'SUM(pub.it-ped-venda.val-tot-item) por pedido'
            },
            {
                nome: 'Total NFs',
                regra: 'Quantidade de notas fiscais válidas. Notas que possuem data de cancelamento não entram neste total.',
                origem: 'pub.notas-saida.IdNotaS com data-cancelamento vazio'
            },
            {
                nome: 'NFs Canc.',
                regra: 'Quantidade de notas fiscais que possuem data de cancelamento preenchida.',
                origem: 'pub.notas-saida.data-cancelamento'
            },
            {
                nome: 'Ped C/Carga',
                regra: "Na regra atual, incrementa uma ocorrência para cada NF válida que possui carga principal ou carga auxiliar. Apesar do rótulo 'Ped', o cálculo atual é por NF válida.",
                origem: 'pub.notas-saida.carga ou carga-aux > 0'
            },
            {
                nome: 'Ped S/Carga',
                regra: "Na regra atual, incrementa uma ocorrência para cada NF válida sem carga principal e sem carga auxiliar. Apesar do rótulo 'Ped', o cálculo atual é por NF válida.",
                origem: 'pub.notas-saida.carga e carga-aux sem valor > 0'
            },
            {
                nome: 'Cargas',
                regra: 'Quantidade de números de carga distintos encontrados nas NFs válidas, considerando carga principal e carga auxiliar.',
                origem: 'DISTINCT de pub.notas-saida.carga + carga-aux'
            }
        ];

        const ajudaCards = [
            {
                nome: 'Total Aberto',
                regra: 'Quantidade total de pedidos abertos. O valor em reais abaixo é a soma do ValorPedido desses pedidos.',
                origem: 'sitped DIGITADO/PROCESSADO + SUM(it-ped-venda.val-tot-item)'
            },
            {
                nome: 'Total Processado',
                regra: 'Quantidade de pedidos abertos com status PROCESSADO. O valor abaixo soma somente os valores desses pedidos.',
                origem: "pub.ped-venda.sitped = 'PROCESSADO'"
            },
            {
                nome: 'Total Digitado',
                regra: 'Quantidade de pedidos abertos com status DIGITADO. O valor abaixo soma somente os valores desses pedidos.',
                origem: "pub.ped-venda.sitped = 'DIGITADO'"
            },
            {
                nome: 'Notas Fiscais',
                regra: 'Quantidade de NFs válidas no período. A linha inferior mostra quantas NFs possuem data de cancelamento.',
                origem: 'pub.notas-saida.IdNotaS / data-cancelamento'
            },
            {
                nome: 'SKU por Pedido',
                regra: 'Média de SKUs distintos por pedido aberto: Total de SKUs ÷ Total Aberto. A linha inferior mostra Volumes por Pedido.',
                origem: 'COUNT(DISTINCT it-ped-venda.cod-item) | SUM(it-ped-venda.qtde-pedida)'
            },
            {
                nome: 'Ticket Médio',
                regra: 'Valor médio dos pedidos em aberto: Valor Aberto ÷ Total Aberto. A linha inferior mostra Cargas Distintas.',
                origem: 'SUM(ValorPedido) ÷ quantidade de pedidos abertos'
            }
        ];

        const ajudaDetalhes = [
            { nome:'Pedido', regra:'Número identificador do pedido de venda.', origem:'pub.ped-venda.nr-pedvenda' },
            { nome:'Data', regra:'Data em que o pedido foi digitado.', origem:'pub.ped-venda.dig-data' },
            { nome:'Status', regra:'Situação atual do pedido na fotografia de pedidos em aberto.', origem:'pub.ped-venda.sitped' },
            { nome:'Transação', regra:'Código da transação do pedido.', origem:'pub.ped-venda.cod-transacao' },
            { nome:'Categoria', regra:'Venda: 1, 765, 782. Bonificação: 6, 766. Demais: Outras Transações.', origem:'Regra calculada no extrator/processamento' },
            { nome:'Cliente', regra:'Código da pessoa/cliente vinculada ao pedido.', origem:'pub.ped-venda.cod-pessoa' },
            { nome:'Dias', regra:'Quantidade de dias entre hoje e a data de digitação.', origem:'Hoje - pub.ped-venda.dig-data' },
            { nome:'SKUs', regra:'Quantidade de códigos de item distintos dentro do pedido.', origem:'COUNT(DISTINCT pub.it-ped-venda.cod-item)' },
            { nome:'Volumes', regra:'Soma das quantidades pedidas dos itens.', origem:'SUM(pub.it-ped-venda.qtde-pedida)' },
            { nome:'Valor', regra:'Soma do valor total dos itens do pedido.', origem:'SUM(pub.it-ped-venda.val-tot-item)' }
        ];

        const ajudaGraficos = [
            {
                nome: 'Perfil dos Pedidos por Data',
                regra: 'Barra: Valor Aberto dividido por 1.000. Linha verde: SKU por Pedido. Linha laranja: Volumes por Pedido.',
                origem: 'Resumo diário processado'
            },
            {
                nome: 'Processado x Digitado x Em Aberto',
                regra: 'Compara por data: pedidos Digitados, Processados, Total Aberto e Cargas Distintas.',
                origem: 'Resumo diário processado'
            }
        ];

        function htmlAjuda(item) {
            return `<strong>${item.nome}</strong><br>${item.regra}<span class="origem">Origem: ${item.origem}</span>`;
        }

        function adicionarIconesAjuda() {
            const thDiario = document.querySelectorAll('.data-table-diario thead th');
            ajudaTabelaDiaria.forEach((item, indice) => {
                if (!thDiario[indice]) return;
                const icon = document.createElement('span');
                icon.className = 'help-icon';
                icon.tabIndex = 0;
                icon.textContent = '?';
                icon.dataset.help = htmlAjuda(item);
                thDiario[indice].appendChild(icon);
            });

            const labelsCards = document.querySelectorAll('.cards .card .label');
            ajudaCards.forEach((item, indice) => {
                if (!labelsCards[indice]) return;
                const icon = document.createElement('span');
                icon.className = 'help-icon';
                icon.tabIndex = 0;
                icon.textContent = '?';
                icon.dataset.help = htmlAjuda(item);
                labelsCards[indice].appendChild(icon);
            });

            const thDetalhes = document.querySelectorAll('.data-table-detalhes thead th');
            ajudaDetalhes.forEach((item, indice) => {
                if (!thDetalhes[indice]) return;
                const icon = document.createElement('span');
                icon.className = 'help-icon';
                icon.tabIndex = 0;
                icon.textContent = '?';
                icon.dataset.help = htmlAjuda(item);
                thDetalhes[indice].appendChild(icon);
            });

            const titulos = Array.from(document.querySelectorAll('.panel-title'));
            ajudaGraficos.forEach((item) => {
                const titulo = titulos.find(el => el.textContent.trim().startsWith(item.nome));
                if (!titulo) return;
                const primeiroSpan = titulo.querySelector('span') || titulo;
                const icon = document.createElement('span');
                icon.className = 'help-icon';
                icon.tabIndex = 0;
                icon.textContent = '?';
                icon.dataset.help = htmlAjuda(item);
                primeiroSpan.appendChild(icon);
            });
        }

        function montarDicionario() {
            const secao = (titulo, itens) => `
                <section class="dictionary-section">
                    <h3>${titulo}</h3>
                    <table class="dictionary-table">
                        <thead>
                            <tr>
                                <th style="width:20%">Indicador</th>
                                <th style="width:43%">Regra / significado</th>
                                <th style="width:37%">Campo / origem</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${itens.map(item => `
                                <tr>
                                    <td>${item.nome}</td>
                                    <td>${item.regra}</td>
                                    <td><code>${item.origem}</code></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </section>
            `;

            $('dicionario-conteudo').innerHTML = `
                <p class="dictionary-intro">
                    A tela utiliza uma fotografia dos pedidos que continuam em
                    <strong>DIGITADO</strong> ou <strong>PROCESSADO</strong>.
                    Os indicadores abaixo mostram a regra aplicada e a origem técnica de cada valor.
                </p>

                ${secao('Tabela — Pedidos em Aberto por Data', ajudaTabelaDiaria)}

                <div class="dictionary-warning">
                    <strong>Atenção:</strong> “Ped C/Carga” e “Ped S/Carga” têm nome de pedido,
                    porém o código atual incrementa esses valores por <strong>NF válida</strong>.
                    Se a regra desejada for contar pedidos distintos, o processamento precisa ser ajustado.
                </div>

                ${secao('Cards / KPIs', ajudaCards)}
                ${secao('Gráficos', ajudaGraficos)}
                ${secao('Tabela — Pedidos com maior tempo em aberto', ajudaDetalhes)}

                <section class="dictionary-section">
                    <h3>Principais tabelas do Progress</h3>
                    <table class="dictionary-table">
                        <thead>
                            <tr>
                                <th style="width:25%">Tabela</th>
                                <th>Campos usados no painel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>pub.ped-venda</code></td>
                                <td>dig-data, dig-hora, pro-data, pro-hora, nr-pedvenda, sitped, cod-transacao, tip-docto, cod-pessoa, cod-repres</td>
                            </tr>
                            <tr>
                                <td><code>pub.it-ped-venda</code></td>
                                <td>nr-pedvenda, cod-item, qtde-pedida, val-tot-item</td>
                            </tr>
                            <tr>
                                <td><code>pub.notas-saida</code></td>
                                <td>IdNotaS, data-fiscal, documento, serie, nr-pedvenda, cod-pessoa, carga, carga-aux, data-cancelamento</td>
                            </tr>
                            <tr>
                                <td><code>pub.it-nf-saida</code></td>
                                <td>idnotas, cod-transacao</td>
                            </tr>
                            <tr>
                                <td><code>pub.transacoes</code></td>
                                <td>cod-transacao, desc-transacao</td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            `;
        }

        function inicializarAjuda() {
            adicionarIconesAjuda();
            montarDicionario();

            const tooltip = $('help-tooltip');

            function posicionarTooltip(elemento) {
                tooltip.style.display = 'block';

                const rect = elemento.getBoundingClientRect();
                const margem = 12;
                const largura = tooltip.offsetWidth;
                const altura = tooltip.offsetHeight;

                let left = rect.left + rect.width / 2 - largura / 2;
                let top = rect.bottom + 8;

                if (left < margem) left = margem;
                if (left + largura > window.innerWidth - margem) {
                    left = window.innerWidth - largura - margem;
                }
                if (top + altura > window.innerHeight - margem) {
                    top = rect.top - altura - 8;
                }

                tooltip.style.left = `${left}px`;
                tooltip.style.top = `${top}px`;
            }

            function abrirTooltip(elemento) {
                if (!elemento.dataset.help) return;
                tooltip.innerHTML = elemento.dataset.help;
                posicionarTooltip(elemento);
            }

            function fecharTooltip() {
                tooltip.style.display = 'none';
            }

            document.querySelectorAll('.help-icon').forEach(icon => {
                icon.addEventListener('mouseenter', () => abrirTooltip(icon));
                icon.addEventListener('mouseleave', fecharTooltip);
                icon.addEventListener('focus', () => abrirTooltip(icon));
                icon.addEventListener('blur', fecharTooltip);
                icon.addEventListener('click', event => {
                    event.stopPropagation();
                    abrirTooltip(icon);
                });
            });

            const overlay = $('dicionario-overlay');

            $('abrir-dicionario').addEventListener('click', () => {
                fecharTooltip();
                overlay.classList.add('on');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });

            function fecharDicionario() {
                overlay.classList.remove('on');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            $('fechar-dicionario').addEventListener('click', fecharDicionario);

            overlay.addEventListener('click', event => {
                if (event.target === overlay) fecharDicionario();
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    fecharTooltip();
                    fecharDicionario();
                }
            });

            window.addEventListener('scroll', fecharTooltip, true);
            window.addEventListener('resize', fecharTooltip);
        }

        function dataBR(valor) {
            if (!valor) {
                return '-';
            }

            const [ano, mes, dia] = valor.slice(0, 10).split('-');
            return `${dia}/${mes}/${ano}`;
        }

        function preencherSelect(elemento, itens, valor, rotulo) {
            const atual = elemento.value;

            elemento.innerHTML =
                `<option value="">${rotulo}</option>` +
                itens.map((item) => {
                    const descricao = item.descricao
                        ? ` - ${item.descricao}`
                        : '';

                    return `<option value="${item[valor]}">${item[valor]}${descricao}</option>`;
                }).join('');

            elemento.value = atual;
        }

        function chartAnterior(chart) {
            if (chart) {
                chart.destroy();
            }
        }

        async function carregar() {
            $('loading').classList.add('on');

            try {
                const query = new URLSearchParams();

                if ($('inicio').value) {
                    query.set('inicio', $('inicio').value);
                }

                if ($('fim').value) {
                    query.set('fim', $('fim').value);
                }

                if ($('transacao').value) {
                    query.set('transacao', $('transacao').value);
                }

                if ($('categoria').value) {
                    query.set('categoria', $('categoria').value);
                }

                const resposta = await fetch(`api_dados.php?${query}`);
                const dados = await resposta.json();

                if (!dados.sucesso) {
                    throw new Error(
                        dados.erro +
                        (dados.detalhe ? ` — ${dados.detalhe}` : '')
                    );
                }

                if (primeira) {
                    $('inicio').value = dados.periodo.inicio;
                    $('fim').value = dados.periodo.fim;

                    preencherSelect(
                        $('transacao'),
                        dados.filtros.transacoes,
                        'codigo_transacao',
                        'Todas'
                    );

                    const categorias = dados.filtros.categorias.map((item) => ({
                        categoria: item.categoria
                    }));

                    $('categoria').innerHTML =
                        '<option value="">Todas</option>' +
                        categorias.map((item) =>
                            `<option>${item.categoria}</option>`
                        ).join('');

                    primeira = false;
                }

                $('ultima').textContent = dados.ultima_atualizacao
                    ? `${dataBR(dados.ultima_atualizacao)} ${dados.ultima_atualizacao.slice(11, 19)}`
                    : '-';

                $('periodo').textContent =
                    `${dataBR(dados.periodo.inicio)} a ${dataBR(dados.periodo.fim)}` +
                    (dados.cache ? ' • cache' : '');

                renderizarTabelaDiaria(dados.diario);
                renderizarDetalhes(dados.detalhes);
                atualizarTotais(dados.totais);
                atualizarGraficos(dados.diario);

            } catch (erro) {
                alert(erro.message);
            } finally {
                $('loading').classList.remove('on');
            }
        }

        function renderizarTabelaDiaria(diario) {
            if (!diario.length) {
                $('tbody-diario').innerHTML = `
                    <tr>
                        <td colspan="11" class="empty">
                            Nenhum dado encontrado.
                        </td>
                    </tr>
                `;
                return;
            }

            $('tbody-diario').innerHTML = diario.map((item) => `
                <tr>
                    <td>${dataBR(item.data)}</td>
                    <td>${item.dia}</td>
                    <td>${num.format(item.total_digitado)}</td>
                    <td>${num.format(item.total_processado)}</td>
                    <td>${num.format(item.total_aberto)}</td>
                    <td>${brl.format(item.valor_aberto)}</td>
                    <td>${num.format(item.total_nfs)}</td>
                    <td>${num.format(item.nfs_canceladas)}</td>
                    <td>${num.format(item.pedidos_com_carga)}</td>
                    <td>${num.format(item.pedidos_sem_carga)}</td>
                    <td>${num.format(item.cargas_distintas)}</td>
                </tr>
            `).join('');
        }

        function renderizarDetalhes(detalhes) {
            if (!detalhes.length) {
                $('tbody-detalhes').innerHTML = `
                    <tr>
                        <td colspan="10" class="empty">
                            Nenhum pedido encontrado.
                        </td>
                    </tr>
                `;
                return;
            }

            $('tbody-detalhes').innerHTML = detalhes.map((item) => `
                <tr>
                    <td>${item.numero_pedido}</td>
                    <td>${dataBR(item.data_digitacao)}</td>
                    <td>${item.situacao_pedido}</td>
                    <td>${item.codigo_transacao}</td>
                    <td>${item.categoria_transacao}</td>
                    <td>${item.codigo_cliente ?? '-'}</td>
                    <td>${item.dias_em_aberto}</td>
                    <td>${num.format(item.quantidade_sku)}</td>
                    <td>${num.format(item.quantidade_volume)}</td>
                    <td>${brl.format(item.valor_pedido)}</td>
                </tr>
            `).join('');
        }

        function atualizarTotais(totais) {
            $('total-aberto').textContent = num.format(totais.total_aberto);
            $('valor-aberto').textContent = brl.format(totais.valor_aberto);

            $('total-processado').textContent = num.format(totais.total_processado);
            $('valor-processado').textContent = brl.format(totais.valor_processado);

            $('total-digitado').textContent = num.format(totais.total_digitado);
            $('valor-digitado').textContent = brl.format(totais.valor_digitado);

            $('total-nfs').textContent = num.format(totais.total_nfs);
            $('nfs-canceladas').textContent =
                `${num.format(totais.nfs_canceladas)} canceladas`;

            $('sku-pedido').textContent = num.format(totais.sku_por_pedido);
            $('volume-pedido').textContent =
                `${num.format(totais.volume_por_pedido)} volumes/pedido`;

            $('ticket-medio').textContent = brl.format(totais.ticket_medio);
            $('cargas').textContent =
                `${num.format(totais.cargas_distintas)} cargas distintas`;
        }

        function atualizarGraficos(diario) {
            const labels = diario.map((item) =>
                dataBR(item.data).slice(0, 5)
            );

            const opcoesComuns = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#dce8ff',
                            font: {
                                size: 14,
                                weight: '700'
                            },
                            boxWidth: 22,
                            boxHeight: 12,
                            padding: 16
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#dce8ff',
                            font: {
                                size: 13,
                                weight: '600'
                            }
                        },
                        grid: {
                            color: 'rgba(0,217,255,.12)'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#9eb0ca',
                            font: {
                                size: 13,
                                weight: '600'
                            }
                        },
                        grid: {
                            color: 'rgba(0,217,255,.12)'
                        }
                    }
                }
            };

            chartAnterior(statusChart);

            statusChart = new Chart($('statusChart'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Digitado',
                            data: diario.map((item) => item.total_digitado),
                            backgroundColor: '#12c94a'
                        },
                        {
                            label: 'Processado',
                            data: diario.map((item) => item.total_processado),
                            backgroundColor: '#ff9e18'
                        },
                        {
                            label: 'Total Aberto',
                            data: diario.map((item) => item.total_aberto),
                            backgroundColor: '#00a6c7'
                        },
                        {
                            label: 'Cargas',
                            data: diario.map((item) => item.cargas_distintas),
                            backgroundColor: '#f12e86'
                        }
                    ]
                },
                options: opcoesComuns
            });

            chartAnterior(perfilChart);

            perfilChart = new Chart($('perfilChart'), {
                data: {
                    labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Valor aberto (mil)',
                            data: diario.map((item) => item.valor_aberto / 1000),
                            backgroundColor: 'rgba(0,166,199,.5)'
                        },
                        {
                            type: 'line',
                            label: 'SKU por pedido',
                            data: diario.map((item) => item.sku_por_pedido),
                            borderColor: '#32e63f',
                            backgroundColor: '#32e63f',
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.35
                        },
                        {
                            type: 'line',
                            label: 'Volumes por pedido',
                            data: diario.map((item) => item.volume_por_pedido),
                            borderColor: '#ff6f3c',
                            backgroundColor: '#ff6f3c',
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.35
                        }
                    ]
                },
                options: opcoesComuns
            });
        }

        function limparFiltros() {
            $('inicio').value = '';
            $('fim').value = '';
            $('transacao').value = '';
            $('categoria').value = '';

            primeira = true;
            carregar();
        }

        // Abre o calendário ao clicar no campo de data
        ['inicio', 'fim'].forEach(id => {
            const campo = $(id);

            campo.addEventListener('click', () => {
                if (typeof campo.showPicker === 'function') {
                    campo.showPicker();
                }
            });
        });

        $('aplicar').addEventListener('click', carregar);
        $('limpar').addEventListener('click', limparFiltros);

        inicializarAjuda();
        carregar();

        setInterval(carregar, 60000);
    </script>
</body>
</html>
