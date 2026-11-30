<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedidos em Aberto</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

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

        .multi-select {
            position: relative;
            width: 100%;
        }

        .multi-select-toggle {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #050613;
            color: #fff;
            border: 1px solid #8a97aa;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }

        .multi-select-toggle:hover,
        .multi-select.open .multi-select-toggle {
            border-color: var(--cyan);
        }

        .multi-select-arrow {
            flex: 0 0 auto;
            color: var(--muted);
            transition: transform .16s ease;
        }

        .multi-select.open .multi-select-arrow {
            transform: rotate(180deg);
        }

        .multi-select-menu {
            position: absolute;
            z-index: 5000;
            top: calc(100% + 5px);
            left: 0;
            width: max(100%, 370px);
            max-height: 390px;
            overflow: auto;
            padding: 6px;
            background: #050613;
            border: 1px solid #8a97aa;
            border-radius: 5px;
            box-shadow: 0 14px 34px rgba(0, 0, 0, .48);
        }

        .multi-select-option {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            padding: 9px 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border-radius: 4px;
            white-space: normal;
            line-height: 1.25;
        }

        .multi-select-option:hover {
            background: #15365d;
        }

        .multi-select-option input {
            width: 17px;
            height: 17px;
            min-height: 0;
            margin: 0;
            padding: 0;
            flex: 0 0 17px;
            accent-color: #009ee3;
            cursor: pointer;
        }

        .multi-select-all {
            border-bottom: 1px solid rgba(138, 151, 170, .35);
            margin-bottom: 4px;
        }

        .multi-select-options {
            display: grid;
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
            /* Prioriza a tabela diária e mantém o gráfico lateral compacto. */
            grid-template-columns: minmax(960px, 3.35fr) minmax(340px, 1fr);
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
            padding-left: 5px;
            padding-right: 5px;
            font-size: 12px;
        }

        .data-table-diario th {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            line-height: 1.1;
        }

        .data-table-diario td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .data-table-diario th:nth-child(1),
        .data-table-diario td:nth-child(1) { width: 7.2%; }

        .data-table-diario th:nth-child(2),
        .data-table-diario td:nth-child(2) { width: 3.5%; }

        .data-table-diario th:nth-child(3),
        .data-table-diario td:nth-child(3) { width: 6.5%; }

        .data-table-diario th:nth-child(4),
        .data-table-diario td:nth-child(4) { width: 8.7%; }

        .data-table-diario th:nth-child(5),
        .data-table-diario td:nth-child(5) { width: 8.7%; }

        .data-table-diario th:nth-child(6),
        .data-table-diario td:nth-child(6) { width: 3.8%; }

        .data-table-diario th:nth-child(7),
        .data-table-diario td:nth-child(7) { width: 3.8%; }

        .data-table-diario th:nth-child(8),
        .data-table-diario td:nth-child(8) { width: 7.2%; }

        .data-table-diario th:nth-child(9),
        .data-table-diario td:nth-child(9) { width: 9.2%; }

        .data-table-diario th:nth-child(10),
        .data-table-diario td:nth-child(10) { width: 6.3%; }

        .data-table-diario th:nth-child(11),
        .data-table-diario td:nth-child(11) { width: 5.5%; }

        .data-table-diario th:nth-child(12),
        .data-table-diario td:nth-child(12) { width: 5.3%; }

        .data-table-diario th:nth-child(13),
        .data-table-diario td:nth-child(13) { width: 6.4%; }

        .data-table-diario th:nth-child(14),
        .data-table-diario td:nth-child(14) { width: 6.4%; }

        .data-table-diario th:nth-child(15),
        .data-table-diario td:nth-child(15) { width: 6.5%; }

        .data-table-diario th:nth-child(16),
        .data-table-diario td:nth-child(16) { width: 5%; }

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
            grid-template-columns: repeat(2, 1fr);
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

        .card.orange {
            border-left-color: var(--orange);
        }

        .details {
            margin-top: 14px;
        }

        .details-title {
            gap: 14px;
            flex-wrap: wrap;
        }

        .details-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .details-mode,
        .details-export {
            min-height: 36px;
            padding: 0 12px;
            border: 1px solid #64748b;
            border-radius: 6px;
            background: #151b31;
            color: #dce8ff;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
        }

        .details-mode:hover,
        .details-export:hover {
            border-color: var(--cyan);
            background: #073a68;
        }

        .details-mode.active {
            border-color: var(--cyan);
            background: #07528f;
            color: #fff;
            box-shadow: 0 0 10px rgba(0, 217, 255, 0.18);
        }

        .details-export {
            border-color: #27c267;
            background: #0b5130;
        }

        .details-export:hover {
            background: #0d6d3d;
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
           DICIONARIO DO PAINEL
        ========================= */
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
            box-shadow: 0 0 18px rgba(0, 217, 255, 0.28);
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
        }

        .dictionary-button:hover {
            background: #07528f;
        }

        .dictionary-overlay {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(0, 0, 12, 0.84);
            backdrop-filter: blur(4px);
        }

        .dictionary-overlay.on {
            display: flex;
        }

        .dictionary-modal {
            width: min(1180px, 96vw);
            max-height: 90vh;
            overflow: auto;
            border: 1px solid var(--cyan);
            border-radius: 12px;
            background: #050720;
            box-shadow: 0 0 35px rgba(0, 217, 255, 0.20);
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
            background: linear-gradient(90deg, #151979, #0d105d);
        }

        .dictionary-header h2 {
            margin: 0;
            font-size: 24px;
        }

        .dictionary-close {
            width: 40px;
            height: 40px;
            border: 1px solid #8a97aa;
            border-radius: 8px;
            background: #22283b;
            color: #fff;
            font-size: 24px;
            font-weight: 900;
            cursor: pointer;
        }

        .dictionary-close:hover {
            background: #343d58;
        }

        .dictionary-content {
            padding: 20px;
        }

        .dictionary-intro {
            margin: 0 0 18px;
            padding: 14px 16px;
            border-left: 4px solid var(--cyan);
            background: rgba(0, 217, 255, 0.07);
            color: #dce8ff;
            line-height: 1.55;
        }

        .dictionary-section {
            margin-top: 22px;
        }

        .dictionary-section h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .dictionary-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .dictionary-table th {
            padding: 10px;
            border: 1px solid rgba(0, 217, 255, 0.35);
            background: #11165c;
            color: #fff;
            text-align: left;
            font-size: 13px;
        }

        .dictionary-table td {
            padding: 10px;
            border: 1px solid rgba(0, 217, 255, 0.20);
            color: #dce8ff;
            vertical-align: top;
            font-size: 13px;
            line-height: 1.45;
            word-break: break-word;
        }

        .dictionary-table td:first-child {
            color: #fff;
            font-weight: 900;
        }

        .dictionary-table code {
            color: #86eaff;
            font-family: Consolas, monospace;
            font-size: 12px;
        }

        .dictionary-warning {
            margin-top: 12px;
            padding: 12px 14px;
            border: 1px solid rgba(255, 216, 61, 0.55);
            border-radius: 8px;
            background: rgba(255, 216, 61, 0.08);
            color: #fff2a8;
            line-height: 1.5;
        }


        @media (min-width: 1600px) {
            .consulta-overlay {
                padding: 12px;
            }

            .consulta-modal {
                width: min(1740px, 98vw);
            }

            .consulta-body {
                padding: 24px;
            }

            .consulta-resultados table {
                min-width: 1180px;
            }

            .consulta-resultados th,
            .consulta-resultados td {
                font-size: 15px;
                padding: 13px 12px;
            }

            .pedido-secao h3 {
                font-size: 20px;
            }

            .pedido-campo .k {
                font-size: 14px;
            }

            .pedido-campo .v {
                font-size: 17px;
            }

            .timeline-label {
                font-size: 17px;
            }

            .timeline-date {
                font-size: 15px;
            }
        }

        @media (max-width: 900px) {
            .dictionary-button {
                right: 12px;
                bottom: 12px;
            }

            .dictionary-overlay {
                padding: 10px;
            }

            .dictionary-table {
                table-layout: auto;
            }
        }


        /* =========================
           PAGINAÇÃO DOS DETALHES
        ========================= */
        .details-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border-top: 1px solid var(--line);
            background: rgba(2, 4, 35, 0.92);
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
        }

        .details-pagination-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .details-page-btn {
            min-width: 38px;
            min-height: 34px;
            padding: 0 10px;
            border: 1px solid #64748b;
            border-radius: 6px;
            background: #151b31;
            color: #fff;
            font-weight: 900;
            cursor: pointer;
        }

        .details-page-btn:hover:not(:disabled) {
            border-color: var(--cyan);
            background: #073a68;
        }

        .details-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* =========================
           CONSULTA PEDIDO / CLIENTE
        ========================= */
        .consulta-button {
            position: fixed;
            right: 22px;
            bottom: 82px;
            z-index: 90;
            min-height: 46px;
            padding: 0 17px;
            border: 1px solid var(--green);
            border-radius: 24px;
            background: #0b5130;
            color: #fff;
            box-shadow: 0 0 18px rgba(18, 201, 74, 0.24);
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
        }

        .consulta-button:hover {
            background: #0d6d3d;
        }

        .consulta-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 12, 0.88);
            backdrop-filter: blur(5px);
        }

        .consulta-overlay.on {
            display: flex;
        }

        .consulta-modal {
            width: min(1680px, 98vw);
            max-height: 96vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--cyan);
            border-radius: 12px;
            background: #050720;
            box-shadow: 0 0 38px rgba(0, 217, 255, 0.22);
        }

        .consulta-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(90deg, #151979, #0d105d);
        }

        .consulta-header h2 {
            margin: 0;
            font-size: clamp(26px, 1.65vw, 34px);
        }

        .consulta-header small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: clamp(13px, .85vw, 16px);
            font-weight: 700;
        }

        .consulta-close {
            width: 48px;
            height: 48px;
            border: 1px solid #8a97aa;
            border-radius: 8px;
            background: #22283b;
            color: #fff;
            font-size: 20px;
            font-weight: 900;
            cursor: pointer;
        }

        .consulta-close:hover {
            background: #343d58;
        }

        .consulta-body {
            overflow: auto;
            padding: 22px;
        }

        .consulta-search {
            display: grid;
            grid-template-columns: 220px minmax(360px, 1fr) 170px;
            gap: 14px;
            align-items: end;
            padding: 18px;
            border: 1px solid rgba(0, 217, 255, 0.25);
            border-radius: 9px;
            background: rgba(0, 217, 255, 0.05);
        }

        .consulta-search label {
            font-size: 14px;
        }

        .consulta-search select,
        .consulta-search input {
            min-height: 50px;
            font-size: 17px;
            padding: 11px 13px;
        }

        .consulta-search .btn {
            min-height: 50px;
            font-size: 16px;
        }

        .consulta-hint {
            grid-column: 1 / -1;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .consulta-feedback {
            min-height: 26px;
            margin: 14px 2px 9px;
            color: #dce8ff;
            font-size: 15px;
            font-weight: 800;
        }

        .consulta-resultados {
            margin-top: 10px;
            border: 1px solid rgba(0, 217, 255, 0.22);
            border-radius: 8px;
            overflow: auto;
        }

        .consulta-resultados table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        .consulta-resultados th,
        .consulta-resultados td {
            padding: 12px 11px;
            border-bottom: 1px solid rgba(0, 217, 255, 0.18);
            text-align: left;
            font-size: 14px;
        }

        .consulta-resultados th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #11165c;
            color: #fff;
        }

        .consulta-resultados tbody tr {
            cursor: pointer;
        }

        .consulta-resultados tbody tr:hover {
            background: rgba(0, 217, 255, 0.11);
        }

        .consulta-empty {
            padding: 26px;
            color: var(--muted);
            text-align: center;
            font-weight: 800;
        }

        .pedido-detalhe {
            margin-top: 16px;
        }

        .pedido-resumo {
            display: grid;
            grid-template-columns: 1.25fr 1fr 1fr 1fr;
            gap: 12px;
        }

        .pedido-card {
            padding: 17px 18px;
            border: 1px solid rgba(0, 217, 255, 0.28);
            border-radius: 8px;
            background: rgba(5, 7, 32, 0.96);
        }

        .pedido-card .k {
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .pedido-card .v {
            margin-top: 7px;
            color: #fff;
            font-size: clamp(18px, 1.15vw, 22px);
            font-weight: 900;
            word-break: break-word;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            min-height: 34px;
            padding: 0 13px;
            border: 1px solid var(--cyan);
            border-radius: 999px;
            background: rgba(0, 217, 255, 0.10);
            color: #fff;
            font-size: 14px;
            font-weight: 900;
        }

        .status-badge.sem-carga {
            border-color: var(--orange);
            background: rgba(255, 158, 24, 0.12);
        }

        .status-badge.com-carga {
            border-color: var(--yellow);
            background: rgba(255, 216, 61, 0.10);
        }

        .status-badge.saiu {
            border-color: var(--green);
            background: rgba(18, 201, 74, 0.12);
        }

        .pedido-secoes {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 14px;
            align-items: start;
        }

        .pedido-secao {
            padding: 18px;
            border: 1px solid rgba(0, 217, 255, 0.22);
            border-radius: 8px;
            background: rgba(2, 4, 35, 0.80);
        }

        .pedido-secao h3 {
            margin: 0 0 13px;
            color: #fff;
            font-size: 19px;
        }

        .pedido-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px 20px;
        }

        .pedido-campo {
            min-width: 0;
        }

        .pedido-campo .k {
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
        }

        .pedido-campo .v {
            margin-top: 4px;
            color: #fff;
            font-size: 16px;
            font-weight: 800;
            word-break: break-word;
        }

        .timeline-list {
            display: grid;
            gap: 8px;
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 30px 1fr auto;
            align-items: center;
            gap: 10px;
            min-height: 42px;
            padding: 8px 10px;
            border-bottom: 1px solid rgba(0, 217, 255, 0.12);
        }

        .timeline-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #64748b;
            background: #111827;
        }

        .timeline-item.ok .timeline-dot {
            border-color: var(--green);
            background: var(--green);
            box-shadow: 0 0 8px rgba(18, 201, 74, 0.38);
        }

        .timeline-label {
            font-size: 16px;
            font-weight: 900;
        }

        .timeline-date {
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
        }

        .nota-bloco,
        .carga-bloco {
            margin-top: 10px;
            padding: 14px;
            border: 1px solid rgba(0, 217, 255, 0.16);
            border-radius: 7px;
            background: rgba(0, 0, 0, 0.15);
        }

        .nota-bloco:first-child,
        .carga-bloco:first-child {
            margin-top: 0;
        }

        .consulta-loading {
            display: none;
            margin-top: 14px;
            padding: 14px;
            border-left: 4px solid var(--cyan);
            background: rgba(0, 217, 255, 0.07);
            color: #dce8ff;
            font-weight: 900;
        }

        .consulta-loading.on {
            display: block;
        }

        @media (max-width: 900px) {
            .consulta-button {
                right: 12px;
                bottom: 72px;
            }

            .consulta-overlay {
                padding: 8px;
            }

            .consulta-search,
            .pedido-resumo,
            .pedido-secoes,
            .pedido-grid {
                grid-template-columns: 1fr;
            }

            .consulta-hint {
                grid-column: auto;
            }

            .details-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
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
                    <label for="transacao-toggle">Transação</label>
                    <div class="multi-select" id="transacao-multi">
                        <button
                            class="multi-select-toggle"
                            id="transacao-toggle"
                            type="button"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                        >
                            <span id="transacao-label">Todas</span>
                            <span class="multi-select-arrow">▾</span>
                        </button>

                        <div
                            class="multi-select-menu"
                            id="transacao-menu"
                            role="listbox"
                            aria-multiselectable="true"
                            hidden
                        >
                            <label class="multi-select-option multi-select-all">
                                <input
                                    type="checkbox"
                                    id="transacao-todas"
                                    checked
                                >
                                <span>Todas</span>
                            </label>

                            <div
                                class="multi-select-options"
                                id="transacao-opcoes"
                            ></div>
                        </div>
                    </div>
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
                                <th>Total Emit.</th>
                                <th>Valor Emit.</th>
                                <th>Valor Fat.</th>
                                <th>Digit.</th>
                                <th>Proc.</th>
                                <th>Total Aberto</th>
                                <th>Valor Aberto</th>
                                <th>Total Fat.</th>
                                <th>NFs Canc.</th>
                                <th>Ped C/Carga</th>
                                <th>Ped S/Carga</th>
                                <th>Ped Saíram</th>
                                <th>Cargas Saíram</th>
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
                    Faturado x Emitido x Em Aberto
                </div>

                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </article>

            <section class="cards">
                <div class="card green">
                    <div class="label">Total Emitido</div>
                    <div class="value" id="total-emitido">0</div>
                    <div class="sub" id="valor-emitido">R$ 0,00</div>
                </div>

                <div class="card cyan">
                    <div class="label">Total Faturado</div>
                    <div class="value" id="total-faturado">0</div>
                    <div class="sub" id="valor-faturado">R$ 0,00</div>
                </div>

                <div class="card orange">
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
            <div class="panel-title details-title">
                <div>
                    <span id="titulo-detalhes">Pedidos com maior tempo em aberto</span>
                    <span class="status" id="status-detalhes"> • Carregando...</span>
                </div>

                <div class="details-actions">
                    <button class="details-mode active" id="modo-abertos" type="button">
                        Maior tempo em aberto
                    </button>
                    <button class="details-mode" id="modo-sem-carga" type="button">
                        Pedidos sem carga (10 dias)
                    </button>
                    <button class="details-export" id="exportar-detalhes" type="button">
                        Exportar Excel
                    </button>
                </div>
            </div>

            <div class="table-wrap table-wrap-detalhes">
                <table class="data-table data-table-detalhes">
                    <thead id="thead-detalhes"></thead>
                    <tbody id="tbody-detalhes"></tbody>
                </table>
            </div>

            <div class="details-pagination" id="paginacao-detalhes">
                <span id="paginacao-info">Exibindo 0 de 0</span>
                <div class="details-pagination-controls">
                    <button class="details-page-btn" id="pagina-anterior" type="button">‹</button>
                    <span id="pagina-atual">Página 1 de 1</span>
                    <button class="details-page-btn" id="pagina-proxima" type="button">›</button>
                </div>
            </div>
        </section>
    </main>



    <button class="consulta-button" id="abrir-consulta" type="button">
        🔎 Consultar Pedido / Cliente
    </button>

    <div class="consulta-overlay" id="consulta-overlay" aria-hidden="true">
        <section class="consulta-modal"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="consulta-titulo">

            <header class="consulta-header">
                <div>
                    <h2 id="consulta-titulo">Consulta de Pedido / Cliente</h2>
                    <small>Consulta em tempo real no Progress</small>
                </div>

                <button class="consulta-close"
                        id="fechar-consulta"
                        type="button"
                        aria-label="Fechar">
                    ×
                </button>
            </header>

            <div class="consulta-body">
                <div class="consulta-search">
                    <div>
                        <label for="consulta-tipo">Pesquisar por</label>
                        <select id="consulta-tipo">
                            <option value="auto">Automático</option>
                            <option value="pedido">Pedido</option>
                            <option value="nf">Nota fiscal</option>
                            <option value="carga">Carga</option>
                            <option value="cliente">Código do cliente</option>
                            <option value="documento">CPF / CNPJ</option>
                            <option value="nome">Nome do cliente</option>
                        </select>
                    </div>

                    <div>
                        <label for="consulta-termo">Pedido, NF, carga, cliente, CPF/CNPJ ou nome</label>
                        <input id="consulta-termo"
                               type="text"
                               autocomplete="off"
                               placeholder="Ex.: 951036, 41425, 113001 ou HARIANE">
                    </div>

                    <button class="btn" id="executar-consulta" type="button">
                        Consultar
                    </button>

                    <div class="consulta-hint">
                        Pesquisa por nome retorna os 10 pedidos mais recentes para manter a consulta rápida.
                        Clique em um resultado para abrir a ficha completa.
                    </div>
                </div>

                <div class="consulta-loading" id="consulta-loading">
                    Consultando o Progress...
                </div>

                <div class="consulta-feedback" id="consulta-feedback"></div>

                <div class="consulta-resultados" id="consulta-resultados" hidden>
                    <table>
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>CPF/CNPJ</th>
                                <th>Situação</th>
                                <th>Data</th>
                                <th>Faturamento</th>
                                <th>Valor</th>
                                <th>Carga</th>
                                <th>Origem</th>
                            </tr>
                        </thead>
                        <tbody id="consulta-resultados-body"></tbody>
                    </table>
                </div>

                <div class="pedido-detalhe" id="pedido-detalhe"></div>
            </div>
        </section>
    </div>


    <button class="dictionary-button" id="abrir-dicionario" type="button">
        ? Dicionário do Painel
    </button>

    <div class="dictionary-overlay" id="dicionario-overlay" aria-hidden="true">
        <section class="dictionary-modal"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="dicionario-titulo">

            <header class="dictionary-header">
                <h2 id="dicionario-titulo">
                    Dicionário do Painel — Pedidos em Aberto
                </h2>

                <button class="dictionary-close"
                        id="fechar-dicionario"
                        type="button"
                        aria-label="Fechar">
                    ×
                </button>
            </header>

            <div class="dictionary-content" id="dicionario-conteudo"></div>
        </section>
    </div>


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
        let modoDetalhes = 'abertos';
        let dadosDetalhesAtuais = {
            abertos: [],
            sem_carga: []
        };
        let periodoSemCarga = null;

        const ITENS_POR_PAGINA = 50;
        let paginaDetalhes = 1;


        // =====================================================
        // DICIONARIO DO PAINEL
        // =====================================================

        const dicionarioTabelaDiaria = [
            {
                nome: 'Data',
                regra: 'Pedidos abertos usam a data de digitação; emitidos usam implantação; faturados e notas usam faturamento.',
                origem: 'ped-venda.dig-data / data-implantacao / fat-data | notas-saida.data-fiscal'
            },
            {
                nome: 'Dia',
                regra: 'Dia da semana calculado a partir da data de referência.',
                origem: 'Calculado no processamento Python'
            },
            {
                nome: 'Total Emit.',
                regra: 'Contagem distinta dos pedidos implantados no dia, desconsiderando os que estão CANCELADOS.',
                origem: 'DISTINCT nr-pedvenda por ped-venda.data-implantacao'
            },
            {
                nome: 'Valor Emit.',
                regra: 'Soma do valor dos pedidos implantados no dia. Segue o Power BI e inclui valores de pedidos posteriormente cancelados.',
                origem: 'SUM(it-ped-venda.val-tot-item) por data-implantacao'
            },
            {
                nome: 'Total/Valor Fat.',
                regra: 'Pedidos FATURADOS no dia, somente nas transações 1 e 765, e a soma dos valores desses pedidos.',
                origem: "sitped = 'FATURADO' + cod-transacao IN (1,765) + fat-data"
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
                nome: 'NFs Canc.',
                regra: 'Quantidade de notas fiscais que possuem data de cancelamento preenchida.',
                origem: 'pub.notas-saida.data-cancelamento'
            },
            {
                nome: 'Ped C/Carga',
                regra: 'Pedidos distintos que possuem carga atual, mas ainda aguardam saída física. A carga precisa existir e faltar placa ou motorista.',
                origem: "pedidos_cargas_atual.status_carga = 'COM CARGA'"
            },
            {
                nome: 'Ped S/Carga',
                regra: 'Pedidos distintos sem vínculo atual de carga e sem saída física previamente confirmada.',
                origem: "pedidos_cargas_atual.status_carga = 'SEM CARGA'"
            },
            {
                nome: 'Ped Saíram',
                regra: 'Pedidos da data de faturamento que atualmente já estão classificados como saída física da empresa.',
                origem: "pedidos_cargas_atual.status_carga = 'SAIU_EMPRESA'"
            },
            {
                nome: 'Cargas Saíram',
                regra: 'Quantidade de cargas com conferência finalizada na data, seguindo a mesma regra do relatório CSH2008i. Reconferências posteriores podem alterar o histórico consultado no Progress.',
                origem: 'COUNT(DISTINCT carga) por PUB.CSHEntregas.ConfDataFim'
            }
        ];

        const dicionarioCards = [
            {
                nome: 'Total Emitido',
                regra: 'Pedidos distintos implantados no período, exceto cancelados. A linha inferior mostra o Valor Emitido.',
                origem: 'ped-venda.data-implantacao + it-ped-venda.val-tot-item'
            },
            {
                nome: 'Total Faturado',
                regra: 'Pedidos FATURADOS nas transações 1 e 765. A linha inferior mostra o Valor Faturado.',
                origem: 'ped-venda.fat-data + sitped FATURADO + transações 1/765'
            },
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

        const dicionarioGraficos = [
            {
                nome: 'Perfil dos Pedidos por Data',
                regra: 'Barra: Valor Aberto dividido por 1.000. Linha verde: SKU por Pedido. Linha laranja: Volumes por Pedido.',
                origem: 'Resumo diário processado'
            },
            {
                nome: 'Faturado x Emitido x Em Aberto',
                regra: 'Compara por data: Total Emitido, Total Aberto e Total Faturado.',
                origem: 'Resumo diário processado'
            }
        ];

        const dicionarioDetalhes = [
            {
                nome: 'Pedido',
                regra: 'Número identificador do pedido de venda.',
                origem: 'pub.ped-venda.nr-pedvenda'
            },
            {
                nome: 'Data',
                regra: 'Data em que o pedido foi digitado.',
                origem: 'pub.ped-venda.dig-data'
            },
            {
                nome: 'Status',
                regra: 'Situação atual do pedido na fotografia de pedidos em aberto.',
                origem: 'pub.ped-venda.sitped'
            },
            {
                nome: 'Transação',
                regra: 'Código da transação do pedido.',
                origem: 'pub.ped-venda.cod-transacao'
            },
            {
                nome: 'Categoria',
                regra: 'Venda: 1, 765, 782. Bonificação: 6, 766. Demais: Outras Transações.',
                origem: 'Regra calculada no extrator/processamento'
            },
            {
                nome: 'Cliente',
                regra: 'Código da pessoa/cliente vinculada ao pedido.',
                origem: 'pub.ped-venda.cod-pessoa'
            },
            {
                nome: 'Dias',
                regra: 'Quantidade de dias entre hoje e a data de digitação.',
                origem: 'Hoje - pub.ped-venda.dig-data'
            },
            {
                nome: 'SKUs',
                regra: 'Quantidade de códigos de item distintos dentro do pedido.',
                origem: 'COUNT(DISTINCT pub.it-ped-venda.cod-item)'
            },
            {
                nome: 'Volumes',
                regra: 'Soma das quantidades pedidas dos itens.',
                origem: 'SUM(pub.it-ped-venda.qtde-pedida)'
            },
            {
                nome: 'Valor',
                regra: 'Soma do valor total dos itens do pedido.',
                origem: 'SUM(pub.it-ped-venda.val-tot-item)'
            }
        ];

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
                    Abaixo estão as regras e as principais origens técnicas dos indicadores.
                </p>

                ${secao(
                    'Tabela — Pedidos em Aberto por Data',
                    dicionarioTabelaDiaria
                )}

                <div class="dictionary-warning">
                    <strong>Regra de carga atual:</strong>
                    a classificação é feita por pedido distinto.
                    <strong>COM CARGA</strong> significa carga atual aguardando saída;
                    <strong>SEM CARGA</strong> significa sem vínculo atual;
                    pedidos em <strong>SAIU_EMPRESA</strong> não entram em nenhum dos dois indicadores.
                </div>

                ${secao('Cards / KPIs', dicionarioCards)}

                ${secao('Gráficos', dicionarioGraficos)}

                ${secao(
                    'Tabela — Pedidos com maior tempo em aberto',
                    dicionarioDetalhes
                )}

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
                                <td>
                                    dig-data, dig-hora, pro-data, pro-hora,
                                    nr-pedvenda, sitped, cod-transacao,
                                    tip-docto, cod-pessoa, cod-repres
                                </td>
                            </tr>

                            <tr>
                                <td><code>pub.it-ped-venda</code></td>
                                <td>
                                    nr-pedvenda, cod-item, qtde-pedida,
                                    val-tot-item
                                </td>
                            </tr>

                            <tr>
                                <td><code>pub.notas-saida</code></td>
                                <td>
                                    IdNotaS, data-fiscal, documento, serie,
                                    nr-pedvenda, cod-pessoa, carga, carga-aux,
                                    data-cancelamento
                                </td>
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

        function inicializarDicionario() {
            montarDicionario();

            const overlay = $('dicionario-overlay');

            $('abrir-dicionario').addEventListener('click', () => {
                overlay.classList.add('on');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });

            function fecharDicionario() {
                overlay.classList.remove('on');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            $('fechar-dicionario').addEventListener(
                'click',
                fecharDicionario
            );

            overlay.addEventListener('click', (event) => {
                if (event.target === overlay) {
                    fecharDicionario();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (
                    event.key === 'Escape' &&
                    overlay.classList.contains('on')
                ) {
                    fecharDicionario();
                }
            });
        }


        function dataBR(valor) {
            if (!valor) {
                return '-';
            }

            const [ano, mes, dia] = valor.slice(0, 10).split('-');
            return `${dia}/${mes}/${ano}`;
        }

        const TRANSACOES_EXCLUIDAS = new Set([
            32, 53, 701, 772, 780
        ]);

        function transacoesSelecionadas() {
            return Array.from(
                document.querySelectorAll(
                    '#transacao-opcoes input[type="checkbox"]:checked'
                )
            ).map(input => input.value);
        }

        function atualizarRotuloTransacoes() {
            const selecionadas = transacoesSelecionadas();
            const todas = $('transacao-todas');

            if (!selecionadas.length) {
                todas.checked = true;
                $('transacao-label').textContent = 'Todas';
                return;
            }

            todas.checked = false;

            if (selecionadas.length === 1) {
                const input = document.querySelector(
                    `#transacao-opcoes input[value="${selecionadas[0]}"]`
                );
                $('transacao-label').textContent =
                    input?.dataset.rotulo ?? selecionadas[0];
                return;
            }

            $('transacao-label').textContent =
                `${selecionadas.length} selecionadas`;
        }

        function preencherTransacoes(itens) {
            const selecionadasAntes = new Set(transacoesSelecionadas());

            const permitidas = itens.filter(item =>
                !TRANSACOES_EXCLUIDAS.has(
                    Number(item.codigo_transacao)
                )
            );

            $('transacao-opcoes').innerHTML = permitidas.map(item => {
                const codigo = String(item.codigo_transacao);
                const descricao = item.descricao
                    ? ` - ${item.descricao}`
                    : '';
                const rotulo = `${codigo}${descricao}`;
                const checked = selecionadasAntes.has(codigo)
                    ? ' checked'
                    : '';

                return `
                    <label class="multi-select-option">
                        <input
                            type="checkbox"
                            value="${codigo}"
                            data-rotulo="${rotulo.replace(/"/g, '&quot;')}"
                            ${checked}
                        >
                        <span>${rotulo}</span>
                    </label>
                `;
            }).join('');

            atualizarRotuloTransacoes();
        }

        function resetarTransacoes() {
            document.querySelectorAll(
                '#transacao-opcoes input[type="checkbox"]'
            ).forEach(input => {
                input.checked = false;
            });

            $('transacao-todas').checked = true;
            $('transacao-label').textContent = 'Todas';
        }

        function abrirFecharTransacoes(forcar = null) {
            const multi = $('transacao-multi');
            const menu = $('transacao-menu');
            const aberto = !menu.hidden;
            const novoEstado = forcar === null
                ? !aberto
                : Boolean(forcar);

            menu.hidden = !novoEstado;
            multi.classList.toggle('open', novoEstado);
            $('transacao-toggle').setAttribute(
                'aria-expanded',
                novoEstado ? 'true' : 'false'
            );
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

                const transacoes = transacoesSelecionadas();
                if (transacoes.length) {
                    query.set('transacoes', transacoes.join(','));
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

                    preencherTransacoes(
                        dados.filtros.transacoes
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

                dadosDetalhesAtuais = {
                    abertos: dados.detalhes ?? [],
                    sem_carga: dados.detalhes_sem_carga ?? []
                };
                periodoSemCarga = dados.periodo_sem_carga ?? null;
                renderizarDetalhesAtuais();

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
                        <td colspan="16" class="empty">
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
                    <td>${num.format(item.total_emitido)}</td>
                    <td>${brl.format(item.valor_emitido)}</td>
                    <td>${brl.format(item.valor_faturado)}</td>
                    <td>${num.format(item.total_digitado)}</td>
                    <td>${num.format(item.total_processado)}</td>
                    <td>${num.format(item.total_aberto)}</td>
                    <td>${brl.format(item.valor_aberto)}</td>
                    <td>${num.format(item.total_faturado)}</td>
                    <td>${num.format(item.nfs_canceladas)}</td>
                    <td>${num.format(item.pedidos_com_carga)}</td>
                    <td>${num.format(item.pedidos_sem_carga)}</td>
                    <td>${num.format(item.pedidos_sairam ?? 0)}</td>
                    <td>${num.format(item.cargas_sairam ?? 0)}</td>
                </tr>
            `).join('');
        }

        function renderizarDetalhesAtuais() {
            const semCarga = modoDetalhes === 'sem_carga';
            const detalhes = semCarga
                ? dadosDetalhesAtuais.sem_carga
                : dadosDetalhesAtuais.abertos;

            const total = detalhes.length;
            const totalPaginas = Math.max(1, Math.ceil(total / ITENS_POR_PAGINA));

            if (paginaDetalhes > totalPaginas) {
                paginaDetalhes = totalPaginas;
            }

            const inicio = (paginaDetalhes - 1) * ITENS_POR_PAGINA;
            const fim = Math.min(inicio + ITENS_POR_PAGINA, total);
            const pagina = detalhes.slice(inicio, fim);

            $('modo-abertos').classList.toggle('active', !semCarga);
            $('modo-sem-carga').classList.toggle('active', semCarga);

            $('titulo-detalhes').textContent = semCarga
                ? 'Pedidos sem carga — últimos 10 dias'
                : 'Pedidos com maior tempo em aberto';

            const periodoSemCargaTexto = semCarga && periodoSemCarga
                ? ` • ${dataBR(periodoSemCarga.inicio)} a ${dataBR(periodoSemCarga.fim)}`
                : '';

            $('status-detalhes').textContent =
                ` • ${num.format(total)} registro(s)${periodoSemCargaTexto}`;

            $('paginacao-info').textContent = total
                ? `Exibindo ${num.format(inicio + 1)}–${num.format(fim)} de ${num.format(total)}`
                : 'Exibindo 0 de 0';

            $('pagina-atual').textContent =
                `Página ${paginaDetalhes} de ${totalPaginas}`;

            $('pagina-anterior').disabled = paginaDetalhes <= 1;
            $('pagina-proxima').disabled = paginaDetalhes >= totalPaginas;

            if (semCarga) {
                $('thead-detalhes').innerHTML = `
                    <tr>
                        <th>Pedido</th>
                        <th>Data Fat.</th>
                        <th>Sit. Pedido</th>
                        <th>Transação</th>
                        <th>Categoria</th>
                        <th>Cliente</th>
                        <th>Carga Atual</th>
                        <th>Placa</th>
                        <th>Motorista</th>
                        <th>Origem</th>
                    </tr>
                `;
            } else {
                $('thead-detalhes').innerHTML = `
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
                `;
            }

            if (!total) {
                $('tbody-detalhes').innerHTML = `
                    <tr>
                        <td colspan="10" class="empty">
                            Nenhum pedido encontrado.
                        </td>
                    </tr>
                `;
                return;
            }

            if (semCarga) {
                $('tbody-detalhes').innerHTML = pagina.map((item) => `
                    <tr>
                        <td>${item.numero_pedido}</td>
                        <td>${dataBR(item.data_faturamento)}</td>
                        <td>${item.situacao_pedido ?? '-'}</td>
                        <td>${item.codigo_transacao ?? '-'}</td>
                        <td>${item.categoria_transacao ?? '-'}</td>
                        <td>${item.codigo_cliente ?? '-'}</td>
                        <td>${item.numero_carga_atual ?? '-'}</td>
                        <td>${item.placa ?? '-'}</td>
                        <td>${item.motorista ?? '-'}</td>
                        <td>${item.origem_status_carga ?? '-'}</td>
                    </tr>
                `).join('');
                return;
            }

            $('tbody-detalhes').innerHTML = pagina.map((item) => `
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

        function exportarDetalhesExcel() {
            const semCarga = modoDetalhes === 'sem_carga';
            const detalhes = semCarga
                ? dadosDetalhesAtuais.sem_carga
                : dadosDetalhesAtuais.abertos;

            if (!detalhes.length) {
                alert('Não há registros para exportar.');
                return;
            }

            if (typeof XLSX === 'undefined') {
                alert('O componente de exportação para Excel não foi carregado.');
                return;
            }

            const linhas = semCarga
                ? detalhes.map((item) => ({
                    Pedido: item.numero_pedido,
                    'Data Faturamento': dataBR(item.data_faturamento),
                    'Situação Pedido': item.situacao_pedido ?? '',
                    Transação: item.codigo_transacao ?? '',
                    Categoria: item.categoria_transacao ?? '',
                    Cliente: item.codigo_cliente ?? '',
                    'Carga Atual': item.numero_carga_atual ?? '',
                    Placa: item.placa ?? '',
                    Motorista: item.motorista ?? '',
                    Origem: item.origem_status_carga ?? ''
                }))
                : detalhes.map((item) => ({
                    Pedido: item.numero_pedido,
                    Data: dataBR(item.data_digitacao),
                    Status: item.situacao_pedido,
                    Transação: item.codigo_transacao,
                    Categoria: item.categoria_transacao,
                    Cliente: item.codigo_cliente ?? '',
                    Dias: item.dias_em_aberto,
                    SKUs: item.quantidade_sku,
                    Volumes: item.quantidade_volume,
                    Valor: Number(item.valor_pedido ?? 0)
                }));

            const planilha = XLSX.utils.json_to_sheet(linhas);
            const pasta = XLSX.utils.book_new();
            const nomeAba = semCarga ? 'Sem carga 37 dias' : 'Maior tempo aberto';

            XLSX.utils.book_append_sheet(pasta, planilha, nomeAba);

            const dataArquivo = new Date().toISOString().slice(0, 10);
            const nomeArquivo = semCarga
                ? `pedidos_sem_carga_37_dias_${dataArquivo}.xlsx`
                : `pedidos_maior_tempo_aberto_${dataArquivo}.xlsx`;

            XLSX.writeFile(pasta, nomeArquivo);
        }



        // =====================================================
        // CONSULTA PEDIDO / CLIENTE
        // =====================================================
        function htmlSeguro(valor) {
            return String(valor ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function valorApi(objeto, chave, padrao = '-') {
            const valor = objeto?.[chave];
            return valor === null || valor === undefined || valor === ''
                ? padrao
                : valor;
        }

        function moedaApi(valor) {
            const numero = Number(valor ?? 0);
            return Number.isFinite(numero) ? brl.format(numero) : '-';
        }

        function abrirConsulta() {
            $('consulta-overlay').classList.add('on');
            $('consulta-overlay').setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            setTimeout(() => $('consulta-termo').focus(), 50);
        }

        function fecharConsulta() {
            $('consulta-overlay').classList.remove('on');
            $('consulta-overlay').setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function setConsultaLoading(ativo) {
            $('consulta-loading').classList.toggle('on', ativo);
            $('executar-consulta').disabled = ativo;
        }

        function limparResultadoConsulta() {
            $('consulta-feedback').textContent = '';
            $('consulta-resultados').hidden = true;
            $('consulta-resultados-body').innerHTML = '';
            $('pedido-detalhe').innerHTML = '';
        }

        async function fetchJsonSeguro(url) {
            const resposta = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            const texto = await resposta.text();
            let dados;

            try {
                dados = JSON.parse(texto);
            } catch {
                throw new Error(
                    `Resposta inválida da consulta (HTTP ${resposta.status}).`
                );
            }

            if (!resposta.ok || dados.ok === false) {
                throw new Error(
                    dados.erro || `Falha na consulta (HTTP ${resposta.status}).`
                );
            }

            return dados;
        }

        async function executarConsulta() {
            const termo = $('consulta-termo').value.trim();
            const tipo = $('consulta-tipo').value;

            if (!termo) {
                $('consulta-feedback').textContent = 'Informe um termo para pesquisar.';
                $('consulta-termo').focus();
                return;
            }

            limparResultadoConsulta();
            setConsultaLoading(true);

            try {
                const query = new URLSearchParams({
                    acao: 'pesquisar',
                    q: termo,
                    tipo
                });

                const dados = await fetchJsonSeguro(
                    `api_consulta_pedido.php?${query.toString()}`
                );

                const resultados = dados.resultados ?? [];
                const duracao = dados.proxy_ms ?? dados.duracao_ms;

                $('consulta-feedback').textContent =
                    `${num.format(resultados.length)} resultado(s)` +
                    (duracao ? ` • ${num.format(duracao)} ms` : '');

                if (!resultados.length) {
                    $('consulta-resultados').hidden = false;
                    $('consulta-resultados-body').innerHTML = `
                        <tr>
                            <td colspan="9" class="consulta-empty">
                                Nenhum resultado encontrado.
                            </td>
                        </tr>
                    `;
                    return;
                }

                renderizarResultadosConsulta(resultados);

                const pedidosUnicos = [
                    ...new Set(
                        resultados
                            .map(item => item.NUMEROPEDIDO)
                            .filter(Boolean)
                    )
                ];

                if (pedidosUnicos.length === 1) {
                    await carregarPedidoConsulta(pedidosUnicos[0]);
                }
            } catch (erro) {
                $('consulta-feedback').textContent = erro.message;
            } finally {
                setConsultaLoading(false);
            }
        }

        function renderizarResultadosConsulta(resultados) {
            $('consulta-resultados').hidden = false;

            $('consulta-resultados-body').innerHTML = resultados.map((item) => {
                const pedido = htmlSeguro(valorApi(item, 'NUMEROPEDIDO'));
                const cliente = htmlSeguro(valorApi(item, 'NOMECLIENTE'));
                const documento = htmlSeguro(valorApi(item, 'DOCUMENTOCLIENTE'));
                const situacao = htmlSeguro(valorApi(item, 'SITUACAOPEDIDO'));
                const data = dataBR(valorApi(item, 'DATAIMPLANTACAO', ''));
                const faturamento = dataBR(valorApi(item, 'DATAFATURAMENTO', ''));
                const valor = moedaApi(
                    valorApi(item, 'VALORPEDIDO', valorApi(item, 'VALORNOTA', 0))
                );
                const carga = htmlSeguro(
                    valorApi(item, 'NUMEROCARGA',
                        valorApi(item, 'CARGAATUAL', '-'))
                );
                const origem = htmlSeguro(valorApi(item, 'ORIGEMBUSCA'));

                return `
                    <tr data-pedido="${pedido}">
                        <td><strong>${pedido}</strong></td>
                        <td>${cliente}</td>
                        <td>${documento}</td>
                        <td>${situacao}</td>
                        <td>${data}</td>
                        <td>${faturamento}</td>
                        <td>${valor}</td>
                        <td>${carga}</td>
                        <td>${origem}</td>
                    </tr>
                `;
            }).join('');

            $('consulta-resultados-body')
                .querySelectorAll('tr[data-pedido]')
                .forEach((linha) => {
                    linha.addEventListener('click', () => {
                        carregarPedidoConsulta(linha.dataset.pedido);
                    });
                });
        }

        function formatarDocumento(documento) {
            const digitos = String(documento ?? '').replace(/\D/g, '');

            if (digitos.length === 14) {
                return digitos.replace(
                    /^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/,
                    '$1.$2.$3/$4-$5'
                );
            }

            if (digitos.length === 11) {
                return digitos.replace(
                    /^(\d{3})(\d{3})(\d{3})(\d{2})$/,
                    '$1.$2.$3-$4'
                );
            }

            return documento || '-';
        }

        function dataHoraApi(data, hora) {
            const d = dataBR(data || '');
            const h = hora || '';

            if (d === '-' && !h) {
                return '-';
            }

            return `${d === '-' ? '' : d}${h ? ` ${h}` : ''}`.trim();
        }

        async function carregarPedidoConsulta(numeroPedido) {
            if (!numeroPedido) {
                return;
            }

            setConsultaLoading(true);
            $('pedido-detalhe').innerHTML = '';

            try {
                const query = new URLSearchParams({
                    acao: 'pedido',
                    pedido: numeroPedido
                });

                const dados = await fetchJsonSeguro(
                    `api_consulta_pedido.php?${query.toString()}`
                );

                renderizarPedidoConsulta(dados);
            } catch (erro) {
                $('pedido-detalhe').innerHTML = `
                    <div class="consulta-empty">${htmlSeguro(erro.message)}</div>
                `;
            } finally {
                setConsultaLoading(false);
            }
        }

        function renderizarPedidoConsulta(dados) {
            const pedido = dados.pedido ?? {};
            const notas = dados.notas ?? [];
            const cargas = dados.cargas ?? [];
            const logistica = dados.status_logistico ?? {};

            const statusLogistico = valorApi(logistica, 'status', '-');
            const classeStatus = statusLogistico === 'SAIU_EMPRESA'
                ? 'saiu'
                : statusLogistico === 'COM_CARGA'
                    ? 'com-carga'
                    : 'sem-carga';

            const cargaStatus = statusLogistico === 'SAIU_EMPRESA'
                ? cargas.find(
                    (item) => String(item?.numero_carga ?? '') ===
                        String(logistica?.numero_carga ?? '')
                )
                : null;

            const timeline = [
                ['Implantado', pedido.DATAIMPLANTACAO, pedido.HORAIMPLANTACAO],
                ['Digitado', pedido.DATADIGITACAO, pedido.HORADIGITACAO],
                ['Processado', pedido.DATAPROCESSAMENTO, pedido.HORAPROCESSAMENTO],
                ['Faturado', pedido.DATAFATURAMENTO, pedido.HORAFATURAMENTO],
                ['Carga', pedido.DATACARGA, pedido.HORACARGA],
                [
                    'Saída física',
                    cargaStatus?.dados?.DATASAIDA ?? '',
                    cargaStatus?.dados?.HORASAIDA ?? ''
                ],
                ['Cancelado', pedido.DATACANCELAMENTO, pedido.HORACANCELAMENTO]
            ];

            const notasHtml = notas.length
                ? notas.map((nota, index) => `
                    <div class="nota-bloco">
                        <div class="pedido-grid">
                            ${campoPedido('NF', valorApi(nota, 'NUMERONOTA'))}
                            ${campoPedido('Série', valorApi(nota, 'SERIE'))}
                            ${campoPedido('Data', dataBR(valorApi(nota, 'DATADOCUMENTO', '')))}
                            ${campoPedido('Valor', moedaApi(valorApi(nota, 'VALORNOTA', 0)))}
                            ${campoPedido('Situação NFe', valorApi(nota, 'SITUACAONFE'))}
                            ${campoPedido('Carga atual', valorApi(nota, 'CARGAATUAL'))}
                            ${campoPedido('Carga auxiliar', valorApi(nota, 'CARGAAUXILIAR'))}
                            ${campoPedido('Cancelamento', dataBR(valorApi(nota, 'DATACANCELAMENTONOTA', '')))}
                        </div>
                    </div>
                `).join('')
                : '<div class="consulta-empty">Nenhuma nota fiscal encontrada.</div>';

            const cargasHtml = cargas.length
                ? cargas.map((item) => {
                    const carga = item.dados ?? {};
                    const origens = (item.origens ?? []).join(', ') || '-';

                    return `
                        <div class="carga-bloco">
                            <div class="pedido-grid">
                                ${campoPedido('Carga', item.numero_carga ?? '-')}
                                ${campoPedido('Origem', origens)}
                                ${campoPedido('Situação', valorApi(carga, 'SITUACAOCARGA'))}
                                ${campoPedido('Rota', valorApi(carga, 'CODIGOROTA'))}
                                ${campoPedido('Placa', valorApi(carga, 'PLACA'))}
                                ${campoPedido('Motorista', valorApi(carga, 'MOTORISTA'))}
                                ${campoPedido('Carregada', valorApi(carga, 'CARREGADA'))}
                                ${campoPedido('Confirmada', valorApi(carga, 'CONFIRMADA'))}
                                ${campoPedido('Fechada', valorApi(carga, 'FECHADO'))}
                                ${campoPedido('Saída', dataHoraApi(
                                    valorApi(carga, 'DATASAIDA', ''),
                                    valorApi(carga, 'HORASAIDA', '')
                                ))}
                            </div>
                        </div>
                    `;
                }).join('')
                : '<div class="consulta-empty">Nenhuma carga relacionada.</div>';

            $('pedido-detalhe').innerHTML = `
                <div class="pedido-resumo">
                    <div class="pedido-card">
                        <div class="k">Pedido</div>
                        <div class="v">#${htmlSeguro(valorApi(pedido, 'NUMEROPEDIDO'))}</div>
                    </div>

                    <div class="pedido-card">
                        <div class="k">Situação do pedido</div>
                        <div class="v">${htmlSeguro(valorApi(pedido, 'SITUACAOPEDIDO'))}</div>
                    </div>

                    <div class="pedido-card">
                        <div class="k">Status logístico</div>
                        <div class="v">
                            <span class="status-badge ${classeStatus}">
                                ${htmlSeguro(statusLogistico)}
                            </span>
                        </div>
                    </div>

                    <div class="pedido-card">
                        <div class="k">Valor do pedido</div>
                        <div class="v">${moedaApi(valorApi(pedido, 'VALORPEDIDO', 0))}</div>
                    </div>
                </div>

                <div class="pedido-secoes">
                    <section class="pedido-secao">
                        <h3>Cliente e pedido</h3>
                        <div class="pedido-grid">
                            ${campoPedido('Cliente', valorApi(pedido, 'NOMECLIENTE'))}
                            ${campoPedido('Código', valorApi(pedido, 'CODIGOCLIENTE'))}
                            ${campoPedido('CPF/CNPJ', formatarDocumento(valorApi(pedido, 'DOCUMENTOCLIENTE')))}
                            ${campoPedido('Representante', valorApi(pedido, 'NOMEREPRESENTANTE'))}
                            ${campoPedido('Transação', valorApi(pedido, 'CODIGOTRANSACAO'))}
                            ${campoPedido('Tipo documento', valorApi(pedido, 'TIPODOCUMENTO'))}
                            ${campoPedido('Itens', valorApi(pedido, 'TOTALITENS'))}
                            ${campoPedido('Volume', valorApi(pedido, 'VOLUME'))}
                            ${campoPedido('Peso', valorApi(pedido, 'PESOTOTAL'))}
                            ${campoPedido('Rota', valorApi(pedido, 'CODIGOROTA'))}
                        </div>
                    </section>

                    <section class="pedido-secao">
                        <h3>Linha do tempo</h3>
                        <div class="timeline-list">
                            ${timeline.map(([rotulo, data, hora]) => {
                                const preenchido = Boolean(data || hora);
                                return `
                                    <div class="timeline-item ${preenchido ? 'ok' : ''}">
                                        <span class="timeline-dot"></span>
                                        <span class="timeline-label">${htmlSeguro(rotulo)}</span>
                                        <span class="timeline-date">${htmlSeguro(dataHoraApi(data, hora))}</span>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </section>

                    <section class="pedido-secao">
                        <h3>Entrega</h3>
                        <div class="pedido-grid">
                            ${campoPedido('Carga atual', valorApi(logistica, 'numero_carga',
                                valorApi(pedido, 'CARGAPEDIDO')))}
                            ${campoPedido('Placa do pedido', valorApi(pedido, 'PLACAPEDIDO'))}
                            ${campoPedido('Motorista do pedido', valorApi(pedido, 'MOTORISTAPEDIDO'))}
                            ${campoPedido('Data prevista', dataBR(valorApi(pedido, 'DATAPREVISTAENTREGA', '')))}
                            ${campoPedido('Entrega final', dataBR(valorApi(pedido, 'DATAENTREGAFINAL', '')))}
                            ${campoPedido('Local', valorApi(pedido, 'LOCALENTREGA'))}
                            ${campoPedido('Endereço', valorApi(pedido, 'ENDERECOENTREGA'))}
                            ${campoPedido('CEP', valorApi(pedido, 'CEPENTREGA'))}
                        </div>
                    </section>

                    <section class="pedido-secao">
                        <h3>Leitura operacional</h3>
                        <div class="pedido-grid">
                            ${campoPedido('Status', statusLogistico)}
                            ${campoPedido('Origem da regra', valorApi(logistica, 'origem'))}
                            ${campoPedido('Carga considerada', valorApi(logistica, 'numero_carga'))}
                            ${campoPedido('Observação', valorApi(logistica, 'observacao'))}
                            ${campoPedido('Tempo API', `${valorApi(dados, 'duracao_ms', 0)} ms`)}
                            ${campoPedido('Tempo total', `${valorApi(dados, 'proxy_ms', 0)} ms`)}
                        </div>
                    </section>

                    <section class="pedido-secao">
                        <h3>Notas fiscais (${notas.length})</h3>
                        ${notasHtml}
                    </section>

                    <section class="pedido-secao">
                        <h3>Cargas relacionadas (${cargas.length})</h3>
                        ${cargasHtml}
                    </section>
                </div>
            `;
        }

        function campoPedido(rotulo, valor) {
            return `
                <div class="pedido-campo">
                    <div class="k">${htmlSeguro(rotulo)}</div>
                    <div class="v">${htmlSeguro(valor ?? '-')}</div>
                </div>
            `;
        }


        function atualizarTotais(totais) {
            $('total-emitido').textContent = num.format(totais.total_emitido);
            $('valor-emitido').textContent = brl.format(totais.valor_emitido);

            $('total-faturado').textContent = num.format(totais.total_faturado);
            $('valor-faturado').textContent = brl.format(totais.valor_faturado);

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
                `${num.format(totais.cargas_sairam ?? 0)} cargas saíram no período`;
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
                            label: 'Total Emitido',
                            data: diario.map((item) => item.total_emitido),
                            backgroundColor: '#12c94a'
                        },
                        {
                            label: 'Total Aberto',
                            data: diario.map((item) => item.total_aberto),
                            backgroundColor: '#ff9e18'
                        },
                        {
                            label: 'Total Faturado',
                            data: diario.map((item) => item.total_faturado),
                            backgroundColor: '#00a6c7'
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
            resetarTransacoes();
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

        $('modo-abertos').addEventListener('click', () => {
            modoDetalhes = 'abertos';
            paginaDetalhes = 1;
            renderizarDetalhesAtuais();
        });

        $('modo-sem-carga').addEventListener('click', () => {
            modoDetalhes = 'sem_carga';
            paginaDetalhes = 1;
            renderizarDetalhesAtuais();
        });

        $('pagina-anterior').addEventListener('click', () => {
            if (paginaDetalhes > 1) {
                paginaDetalhes--;
                renderizarDetalhesAtuais();
            }
        });

        $('pagina-proxima').addEventListener('click', () => {
            const detalhes = modoDetalhes === 'sem_carga'
                ? dadosDetalhesAtuais.sem_carga
                : dadosDetalhesAtuais.abertos;
            const totalPaginas = Math.max(
                1,
                Math.ceil(detalhes.length / ITENS_POR_PAGINA)
            );

            if (paginaDetalhes < totalPaginas) {
                paginaDetalhes++;
                renderizarDetalhesAtuais();
            }
        });

        $('exportar-detalhes').addEventListener('click', exportarDetalhesExcel);

        $('abrir-consulta').addEventListener('click', abrirConsulta);
        $('fechar-consulta').addEventListener('click', fecharConsulta);
        $('executar-consulta').addEventListener('click', executarConsulta);

        $('consulta-termo').addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                executarConsulta();
            }
        });

        // Não fecha ao clicar/arrastar fora do modal.
        // Isso evita perder a consulta ao selecionar texto e soltar o mouse
        // sobre o fundo. O fechamento fica somente no X ou na tecla Escape.

        document.addEventListener('keydown', (event) => {
            if (
                event.key === 'Escape' &&
                $('consulta-overlay').classList.contains('on')
            ) {
                fecharConsulta();
            }
        });

        $('transacao-toggle').addEventListener('click', (event) => {
            event.stopPropagation();
            abrirFecharTransacoes();
        });

        $('transacao-menu').addEventListener('click', (event) => {
            event.stopPropagation();
        });

        $('transacao-todas').addEventListener('change', () => {
            if ($('transacao-todas').checked) {
                resetarTransacoes();
            }
        });

        $('transacao-opcoes').addEventListener('change', (event) => {
            if (event.target.matches('input[type="checkbox"]')) {
                atualizarRotuloTransacoes();
            }
        });

        document.addEventListener('click', (event) => {
            if (!$('transacao-multi').contains(event.target)) {
                abrirFecharTransacoes(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                abrirFecharTransacoes(false);
            }
        });

        $('aplicar').addEventListener('click', carregar);
        $('limpar').addEventListener('click', limparFiltros);

        inicializarDicionario();
        carregar();

        setInterval(carregar, 60000);
    </script>
</body>
</html>
