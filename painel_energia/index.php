<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['painel_csrf'])) $_SESSION['painel_csrf'] = bin2hex(random_bytes(24));
$token = $_SESSION['painel_csrf'];
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Painel de Energia • Executivo</title>
<style>
:root{color-scheme:dark;--bg:#090f1a;--panel:#121f32;--panel2:#192a40;--line:#2b405b;--ink:#f1f6ff;--muted:#9eafc7;--blue:#67a1ff;--amber:#ffbe62;--mint:#48d6b2}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px system-ui,'Segoe UI',sans-serif}.page{max-width:1560px;margin:auto;padding:18px 26px 24px}.top{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:16px}.brand small{display:block;color:var(--blue);font-size:12px;font-weight:750;letter-spacing:1.5px}.brand h1{font-size:28px;line-height:1.13;margin:5px 0}.brand p{color:var(--muted);font-size:13px;margin:0}.switch{display:flex;gap:8px}button{font:inherit;font-size:14px;font-weight:750;border-radius:10px;padding:12px 16px;cursor:pointer;border:1px solid #3a5373;background:#182b44;color:var(--ink)}button.active,button.primary{background:#2d66df;border-color:#6696ff;color:white}button:disabled{opacity:.55;cursor:progress}.filters{background:#111d2e;border:1px solid var(--line);border-radius:14px;padding:14px 17px;display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:16px}.filter{display:flex;align-items:center;gap:10px;color:#b9cae2;font-size:14px;font-weight:700}.filter select{min-width:170px;background:#1e324c;color:white;border:1px solid #365174;padding:10px;border-radius:9px;font-size:16px;font-weight:750}.filter select#month{min-width:120px}.meta{font-size:12px;color:var(--muted);margin-left:auto}.summaryhead{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}.summaryhead h2{font-size:19px;margin:0}.period{font-size:15px;color:#bdd2ef}.kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:16px}.kpi{background:var(--panel);border:1px solid var(--line);border-top:4px solid var(--blue);border-radius:14px;padding:20px 23px;min-height:159px}.kpi.enel{border-top-color:var(--amber)}.kpi.auto{border-top-color:var(--mint)}.kpi .name{font-size:16px;font-weight:750}.kpi .number{font-size:clamp(28px,3.3vw,46px);font-weight:800;letter-spacing:-1.3px;margin:12px 0 4px;white-space:nowrap}.kpi .number span{font-size:20px;letter-spacing:0;color:var(--muted);font-weight:600}.kpi .detail{font-size:13px;color:var(--muted);min-height:19px}.middle{display:grid;grid-template-columns:1.1fr .9fr;gap:14px}.panel{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:21px 23px;min-height:255px}.panel h3{font-size:19px;margin:0 0 7px}.sub{color:var(--muted);font-size:13px;margin-bottom:22px}.barrow{display:grid;grid-template-columns:145px 1fr 115px;gap:13px;align-items:center;margin:20px 0}.barlabel{font-weight:700;font-size:16px}.track{height:22px;background:#273952;border-radius:7px;overflow:hidden}.fill{height:100%;border-radius:7px;background:var(--amber);min-width:0}.barvalue{text-align:right;font-size:19px;font-weight:800;font-variant-numeric:tabular-nums}.status{display:flex;align-items:center;gap:13px;margin-top:18px;background:#1c3047;border:1px solid #375273;padding:15px;border-radius:12px}.status .mark{font-size:25px;flex:none}.status strong{display:block;font-size:20px}.status p{color:#c0cee1;margin:5px 0 0;font-size:14px;line-height:1.4}.footer{display:flex;justify-content:space-between;gap:20px;color:var(--muted);font-size:12px;margin-top:14px}.hidden{display:none!important}.warning{margin-bottom:12px;border-left:4px solid var(--amber);background:#3b2a1e;padding:10px 13px;border-radius:8px;color:#ffdcaa;font-size:13px}.technical{display:grid;grid-template-columns:1fr 1fr;gap:14px}.technical .panel{min-height:0}.technical p{color:#c1d0e5}.technical table{width:100%;border-collapse:collapse;font-size:14px}.technical th{text-align:left;color:#aac0dd;background:#1d3049}.technical td,.technical th{padding:10px 8px;border-bottom:1px solid var(--line)}.technical .scroll{max-height:360px;overflow:auto}.technical .wide{grid-column:1/-1}.technical .files{font-size:12px;overflow-wrap:anywhere}.empty{color:var(--muted);font-size:15px}@media(min-width:1150px) and (min-height:790px){.page{padding-top:20px}.kpi{min-height:175px}.panel{min-height:290px}}@media(max-width:1050px){.middle,.technical{grid-template-columns:1fr}.kpis{grid-template-columns:1fr 1fr}.panel{min-height:0}.meta{margin-left:0}}@media(max-width:650px){.page{padding:12px}.top{flex-direction:column;align-items:flex-start}.filters{align-items:stretch}.filter{width:100%;justify-content:space-between}.filter select{width:65%}.kpis{grid-template-columns:1fr}.barrow{grid-template-columns:85px 1fr 95px;gap:7px}.barlabel{font-size:13px}.barvalue{font-size:15px}.footer{display:block}}

.evolutionTop{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:2px 0 16px}.evolutionKicker{font-size:12px;letter-spacing:1.3px;font-weight:800;color:var(--blue)}.evolutionTop h2{font-size:28px;margin:4px 0}.evolutionTop p{color:var(--muted);font-size:14px;margin:0}.evolutionGrid{display:grid;grid-template-columns:1.35fr .95fr;gap:15px}.evolutionPanel{min-height:430px}.evolutionTitle{display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap}.evolutionTitle h3{margin:0}.evolutionNote{font-size:13px;color:var(--muted);margin:9px 0 16px;line-height:1.4}.legend{display:flex;gap:16px;flex-wrap:wrap;font-size:13px;color:#d4e1f3}.legend span{display:inline-flex;align-items:center;gap:6px}.legendDot{display:inline-block;width:12px;height:12px;border-radius:3px}.enelDot{background:var(--amber)}.solarDot{background:var(--blue)}.autoDot{background:var(--mint)}.enelFailure{color:#ff777e!important;font-weight:850}.enelFailureNote{color:#ff989f!important;font-weight:750}.enelMissingTag{font-size:9px;font-weight:850;fill:#ff878c;pointer-events:none}.monthlyChart{height:292px;min-width:0}.monthlyChart svg{width:100%;height:100%;display:block;overflow:visible}.intervalChart{display:flex;flex-direction:column;gap:13px;min-height:194px;max-height:260px;overflow:auto}.intervalRow{display:grid;gap:5px}.intervalLine{display:flex;align-items:center;justify-content:space-between;gap:12px;font-size:14px}.intervalValue{font-weight:800;font-size:18px}.intervalTrack{height:15px;background:#293b52;border-radius:6px;overflow:hidden}.intervalFill{height:100%;background:var(--mint);border-radius:6px}.historyNotice{font-size:14px;line-height:1.5;color:#c9dcf3;padding:13px;border:1px solid #405c7d;border-radius:10px;background:#1a3048}.evolutionFooter{font-size:13px;color:var(--muted);margin-top:13px}.chartEmpty{color:var(--muted);padding:35px 10px;text-align:center;font-size:15px}.yearEmpty{font-size:13px;color:var(--muted)}@media(max-width:1100px){.evolutionGrid{grid-template-columns:1fr}.evolutionPanel{min-height:0}}@media(max-width:700px){.evolutionTop{align-items:flex-start}.evolutionTop h2{font-size:23px}.evolutionTitle{align-items:flex-start}.monthlyChart{height:250px}.evolutionPanel{padding:14px}}

/* V4: contraste reforçado na Evolução Mensal, sem alterar o Resumo Executivo. */
#evolucao .evolutionPanel{background:linear-gradient(155deg,#172a43 0%,#101f35 100%);border-color:#3c5b80;box-shadow:0 12px 35px rgba(0,0,0,.16);min-height:0}
#evolucao .evolutionPanel h3{font-size:21px;color:#ffffff}
#evolucao .evolutionNote{color:#d6e7fb;font-size:14px;margin:8px 0 12px}
#evolucao .evolutionKicker{color:#87b9ff}
#evolucao .evolutionTop h2{font-size:31px}
#evolucao .legend{font-size:14px;font-weight:700;color:#f3f7ff}
#evolucao .legendDot{width:14px;height:14px;box-shadow:0 0 0 2px rgba(255,255,255,.1)}
#evolucao .monthlyChart{height:292px}
#evolucao .intervalChart{min-height:0;max-height:186px;gap:18px;margin-bottom:17px}
#evolucao .intervalLine{font-size:15px;color:#eaf4ff;font-weight:650}
#evolucao .intervalValue{font-size:22px;color:#fff}
#evolucao .intervalTrack{height:19px;background:#304b69}
#evolucao .intervalFill{background:linear-gradient(90deg,#28bda0,#55ecc9);box-shadow:0 0 16px rgba(70,220,180,.25)}
#evolucao .historyNotice{font-size:13px;line-height:1.42;padding:10px 12px;border-color:#4e7199;background:#203852;color:#e0edff}
.financeCard{margin:0 0 13px;background:linear-gradient(110deg,#163c50,#1e354c);border:1px solid #408b9c;border-left:5px solid #45e5c1;padding:13px 17px;border-radius:12px}
.financeLabel{font-size:12px;letter-spacing:.8px;font-weight:800;color:#aee8dd}
.financeNumber{font-size:clamp(26px,2.6vw,38px);line-height:1.18;font-weight:850;color:white;margin:7px 0 3px;font-variant-numeric:tabular-nums}
.financePeriod{font-size:13px;color:#d2e8ee}
@media(max-width:700px){#evolucao .evolutionPanel h3{font-size:18px}#evolucao .monthlyChart{height:245px}.financeNumber{font-size:29px}}

/* V5 - seleção direta por gráfico e empresa */
.companyQuick{display:none!important}
.companyQuick button{font-size:14px;padding:8px 15px;border-radius:999px;border-color:#557aa3;background:#233c5a;color:#edf6ff}
.companyQuick button.active{background:#2d66df;color:#fff;border-color:#8db4ff}
#monthlyChart svg [data-month]{cursor:pointer;transition:opacity .15s,filter .15s}
#monthlyChart svg [data-month]:hover{filter:brightness(1.25)}
#monthlyChart svg [data-month]:focus{outline:none;filter:brightness(1.3)}
#monthlyChart svg [data-month]:focus-visible{stroke:#fff;stroke-width:2}
#intervalChart .intervalRow[data-end-month]{cursor:pointer;border:1px solid transparent;border-radius:9px;padding:5px 6px;transition:background .15s,border-color .15s}
#intervalChart .intervalRow[data-end-month]:hover,#intervalChart .intervalRow[data-end-month]:focus-visible{background:#284461;outline:none}
#intervalChart .intervalRow.intervalSelected{border-color:#55e7c3;background:rgba(72,214,178,.12)}
.financeCard{transition:box-shadow .15s}
.financeCard:focus-within{box-shadow:0 0 0 2px #5dd6c1}
/* V6: apuração da auto-leitura e valor da fatura são indicadores distintos. */
.evolutionValues{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:0 0 11px}
.evolutionValues .financeCard{margin:0;padding:11px 13px;min-width:0}
.evolutionValues .financeNumber{font-size:clamp(22px,2.1vw,30px);margin:6px 0 2px}
.evolutionValues .financePeriod{font-size:12px;line-height:1.35}
.autoResultCard{background:linear-gradient(110deg,#123e39,#173e46);border:1px solid #3baf9e;border-left:5px solid #49e2bc;border-radius:12px;padding:11px 13px}
.autoResultCard .financeLabel{color:#a6f6e4}
.autoResultCard .financeNumber{font-size:clamp(22px,2.1vw,30px);margin:6px 0 2px}
.autoResultCard .financePeriod{font-size:12px;line-height:1.35;color:#d4eee9}
#intervalChart .intervalRow.intervalSelected{border-color:#77f5d4;box-shadow:inset 0 0 0 1px rgba(119,245,212,.4);background:rgba(72,214,178,.16)}
@media(max-width:680px){.evolutionValues{grid-template-columns:1fr}}


/* V7 — fontes independentes, sem associar intervalos ao mês da fatura. */
#evolucao .evolutionGrid{grid-template-columns:1.27fr .95fr;align-items:stretch}
#evolucao .evolutionPanel{padding:20px;min-height:0}
#evolucao .evolutionNote{margin-bottom:12px}
.evolutionMonthlyDetails{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
.sourceDetail{border:1px solid #436384;border-radius:12px;background:#20344d;padding:13px 15px;min-width:0}
.sourceDetail.enelDetail{border-top:3px solid var(--amber)}
.sourceDetail.enelDetail.readingFailed{border:2px solid #ff5967;border-top:4px solid #ff5967;background:linear-gradient(135deg,#432332,#292239);box-shadow:0 0 0 1px rgba(255,89,103,.14)}
 .sourceDetail.enelDetail.readingFailed .sourceLabel{color:#ffb8bf}
.sourceDetail.enelDetail.readingExecuted{border:2px solid #42dba6;border-top:4px solid #42dba6;background:linear-gradient(135deg,#153d39,#1b3445)}
.sourceDetail.enelDetail.readingEstimated{border:2px solid #ffbf6b;border-top:4px solid #ffbf6b;background:linear-gradient(135deg,#40321f,#273145)}
.enelReadingAlert.ok{background:#167852;color:#edfff5}
.enelReadingAlert.estimated{background:#936016;color:#fff2cf}
.climateBox{grid-column:1/-1;border:1px solid #436384;border-top:3px solid #79b9fa;border-radius:12px;background:#1b3047;padding:14px 16px}
.climateHeading{font-size:13px;font-weight:850;letter-spacing:.4px;color:#cde4ff;margin-bottom:8px}
.climateSummary{font-size:13px;color:#d6e7fb;line-height:1.5}
.climateInsight{display:inline-block;margin-top:10px;padding:8px 11px;border-radius:999px;background:#244765;border:1px solid #4e7ea8;color:#f2f8ff;font-size:12px;font-weight:850;letter-spacing:.35px}
.climateMetrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-top:12px}
.climateMetric{background:#22394f;border:1px solid #466788;border-radius:10px;padding:10px 11px;min-width:0}
.climateMetric span{display:block;font-size:11px;color:#b6d0eb;margin-bottom:5px;text-transform:uppercase;letter-spacing:.35px}
.climateMetric strong{display:block;font-size:19px;color:#fff;line-height:1.2}
.climateMetric small{display:block;font-size:12px;color:#b7cfe8;margin-top:4px;line-height:1.35}
.climateChart{display:flex;flex-direction:column;gap:10px;margin-top:13px}
.climateBarRow{display:grid;gap:6px}
.climateBarHead{display:flex;align-items:center;justify-content:space-between;gap:12px;font-size:13px;color:#e7f1ff;flex-wrap:wrap}
.climateBarLabel{font-weight:800}
.climateBarMeta{font-size:12px;color:#c8ddf3}
.climateBarTrack{height:14px;background:#2a3f57;border-radius:999px;overflow:hidden}
.climateBarFill{height:100%;border-radius:999px;min-width:0}
.climateBarFill.nublado{background:linear-gradient(90deg,#6aa8ff,#89bfff)}
.climateBarFill.chuva{background:linear-gradient(90deg,#50d0ff,#76c8ff)}
.climateBarFill.ensolarado{background:linear-gradient(90deg,#ffd36b,#ffbe62)}
.climateBarFill.neblina{background:linear-gradient(90deg,#9fd3d1,#b7e5e4)}
.climateBarFill.parcial{background:linear-gradient(90deg,#8ea7ff,#b7c1ff)}
.climateBarFill.outro{background:linear-gradient(90deg,#8199b5,#b6c3d6)}
.climateNote{font-size:12px;color:#a9c5e4;margin-top:10px;line-height:1.45}
@media(max-width:760px){.climateMetrics{grid-template-columns:1fr}}

.enelReadingAlert{display:inline-block;margin:6px 0 8px;padding:7px 10px;border-radius:7px;background:#a92b3a;color:white;font-size:12px;font-weight:850;letter-spacing:.35px}
.sourceDetail.solarDetail{border-top:3px solid var(--blue)}
.sourceDetail .sourceLabel{font-size:12px;font-weight:800;letter-spacing:.35px;color:#d8e6fb}
.sourceDetail .sourceNumber{font-size:clamp(25px,2.3vw,34px);font-weight:850;color:#fff;line-height:1.2;margin:5px 0}
.sourceDetail .sourceNumber small{font-size:15px;color:#c4d8f0}
.sourceDetail .sourceNote{font-size:13px;line-height:1.4;color:#d7e5f6;overflow-wrap:anywhere}
.sourceDetail .sourceMoney{margin-top:8px;font-size:15px;font-weight:750;color:#ffd08b}
#evolucao .autoResultCard{margin:13px 0 10px}
#evolucao .autoResultCard .financeNumber{font-size:clamp(30px,2.8vw,40px)}
#evolucao .intervalChart{max-height:215px;min-height:0}
#evolucao .intervalRow{padding:7px 9px!important}
#evolucao .historyNotice{margin-top:8px}
.evolutionHint{font-size:13px;color:#c5d9f3;margin-top:10px;line-height:1.35}
#monthlyChart svg [data-month]:focus-visible{outline:none;stroke:#fff;stroke-width:2}
@media(max-width:1170px){#evolucao .evolutionGrid{grid-template-columns:1fr}}
@media(max-width:650px){.evolutionMonthlyDetails{grid-template-columns:1fr}}

/* V8: todas as datas de AUTO-LEITURA, incluindo leitura inicial e sem medição */
#evolucao .intervalChart{max-height:none;overflow:visible;gap:9px}
#evolucao .autoReadingRow{cursor:pointer;min-height:66px;border:1px solid #3c5979;border-radius:10px;background:#1c3048;padding:10px 13px!important}
#evolucao .autoReadingRow:hover,#evolucao .autoReadingRow:focus-visible{background:#294563;border-color:#7eaff0;outline:none}
#evolucao .autoReadingRow.intervalSelected{background:#17463f;border:2px solid #4ce5c0;box-shadow:none}
#evolucao .autoReadingRow .intervalLine{font-size:15px}
#evolucao .autoReadingRow .intervalLine small{display:block;color:#c2d6ed;font-size:12px;font-weight:500;margin-top:3px}
#evolucao .autoReadingRow .intervalValue{font-size:18px;text-align:right}
#evolucao .autoReadingRow.missing .intervalValue{color:#ffcd87}
#evolucao .autoReadingRow.baseline .intervalValue{color:#bed2ec}
#evolucao .autoReadingDescription{font-size:12px;color:#c6d9ed;margin-top:5px;line-height:1.3}
#evolucao .autoResultCard .financePeriod{font-size:13px;line-height:1.4}
/* V9: leitura anterior e atual sempre visíveis, mesmo sem cálculo */
#evolucao .autoReadingRow{min-height:59px}
#evolucao .autoReadingRow .intervalLine small{font-size:13px;color:#dce9f9;margin-top:6px}
#evolucao .autoReadingRow .intervalValue{font-size:16px;max-width:130px}
#evolucao .autoReadingDetail{margin-top:10px}
#evolucao .readingMetrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
#evolucao .readingMetric{background:rgba(4,18,31,.29);border:1px solid #396a70;padding:10px;border-radius:9px;min-width:0}
#evolucao .readingMetric span{display:block;font-size:12px;color:#b3e1dd;margin-bottom:6px}
#evolucao .readingMetric strong{display:block;font-size:17px;color:#fff;overflow-wrap:anywhere}
#evolucao .readingReason{font-size:13px;line-height:1.35;color:#dbfaf2;margin-top:11px}
#evolucao .readingReason.missing{color:#ffe0aa}
@media(max-width:650px){#evolucao .readingMetrics{grid-template-columns:repeat(2,minmax(0,1fr))}}
/* Identificação dos registradores físicos 103 e 003 no detalhamento. */
#evolucao .readingGroupTitle{grid-column:1/-1;font-size:13px;font-weight:850;letter-spacing:.35px;padding:8px 2px 2px;color:#6df0cf}
#evolucao .readingGroupTitle.consumption{color:#9ac5ff;border-top:1px solid #3b6971;margin-top:3px;padding-top:13px}
#evolucao .readingMetrics .readingMetric.consumption{border-color:#41658e}
#evolucao .readingMetrics .readingMetric.consumption span{color:#a9d2ff}
/* V10: foco no mês clicado; sem reaproveitar auto-leituras de outros meses. */
#evolucao .autoMonthEmpty{border:1px dashed #4c6988;border-radius:12px;background:#192c43;padding:23px 16px;font-size:16px;line-height:1.5;color:#d5e6fb}
#evolucao .autoMonthEmpty b{display:block;color:#fff;font-size:19px;margin-bottom:5px}

/* V12 — visão executiva em uma tela (desktop), clima ilustrado e condensado. */
@media(min-width:1180px){
 .page{max-width:1760px;padding:10px 20px 14px}
 .top{margin-bottom:9px;gap:10px}
 .brand h1{font-size:24px;margin:2px 0}
 .brand p,.brand small{font-size:11px}
 .switch button{padding:9px 12px;font-size:12px}
 .filters{padding:9px 12px;margin-bottom:10px;gap:10px}
 .filter{font-size:12px;gap:7px}
 .filter select{padding:7px;min-width:145px;font-size:13px}
 .filter select#month{min-width:105px}
 .filters button{padding:8px 11px;font-size:12px}
 .meta{font-size:10px}
 #evolucao .evolutionTop{margin:0 0 8px;gap:8px}
 #evolucao .evolutionTop h2{font-size:23px;margin:0}
 #evolucao .evolutionTop p{font-size:11px}
 #evolucao .evolutionKicker{font-size:10px}
 #evolucao .companyQuick{margin-top:5px;gap:5px}
 #evolucao .companyQuick button{padding:5px 10px;font-size:11px}
 #evolucao .evolutionGrid{gap:10px;grid-template-columns:1.28fr .98fr}
 #evolucao .evolutionPanel{padding:12px 14px}
 #evolucao .evolutionPanel h3{font-size:17px}
 #evolucao .evolutionNote{font-size:11px;margin:3px 0 6px;line-height:1.3}
 #evolucao .legend{font-size:11px;gap:9px}
 #evolucao .legendDot{width:10px;height:10px}
 #evolucao .monthlyChart{height:205px}
 #evolucao .evolutionMonthlyDetails{gap:7px;margin-top:5px}
 #evolucao .sourceDetail{padding:8px 10px;border-radius:9px}
 #evolucao .sourceDetail .sourceLabel{font-size:10px}
 #evolucao .sourceDetail .sourceNumber{font-size:25px;margin:2px 0}
 #evolucao .sourceDetail .sourceNote{font-size:10px;line-height:1.2}
 #evolucao .sourceDetail .sourceMoney{font-size:11px;margin-top:3px}
 #evolucao .enelReadingAlert{padding:4px 7px;margin:3px 0;font-size:10px}
 #evolucao .climateBox{padding:9px 12px;border-radius:10px}
 #evolucao .climateHeading{font-size:11px;margin-bottom:3px}
 #evolucao .climateSummary{font-size:10px;line-height:1.15}
 #evolucao .climateInsight{margin-top:5px;padding:5px 9px;font-size:11px}
 #evolucao .climateMetrics{gap:6px;margin-top:7px}
 #evolucao .climateMetric{padding:6px 8px;border-radius:7px}
 #evolucao .climateMetric span{font-size:9px;margin-bottom:2px}
 #evolucao .climateMetric strong{font-size:16px}
 #evolucao .climateMetric small{font-size:10px;margin-top:2px}
 #evolucao .climateChart{gap:6px;margin-top:7px}
 #evolucao .climateBarRow{gap:3px}
 #evolucao .climateBarHead{font-size:11px}
 #evolucao .climateBarMeta{font-size:10px}
 #evolucao .climateBarTrack{height:7px}
 #evolucao .climateNote{margin-top:5px;font-size:10px;line-height:1.25}
 #evolucao .intervalChart{gap:5px}
 #evolucao .autoReadingRow{min-height:0;padding:6px 8px!important}
 #evolucao .autoReadingRow .intervalLine{font-size:12px}
 #evolucao .autoReadingRow .intervalLine small{font-size:11px;margin-top:2px}
 #evolucao .autoReadingRow .intervalValue{font-size:14px}
 #evolucao .autoResultCard{margin:7px 0;padding:8px 10px}
 #evolucao .autoResultCard .financeLabel{font-size:10px}
 #evolucao .autoReadingDetail{margin-top:5px}
 #evolucao .readingMetrics{gap:5px}
 #evolucao .readingMetric{padding:6px 7px;border-radius:6px}
 #evolucao .readingMetric span{font-size:10px;margin-bottom:3px}
 #evolucao .readingMetric strong{font-size:14px}
 #evolucao .readingGroupTitle{font-size:10px;padding:4px 0 0}
 #evolucao .readingGroupTitle.consumption{padding-top:5px}
 #evolucao .readingReason{font-size:10px;margin-top:5px;line-height:1.25}
 #evolucao .historyNotice{padding:7px 9px;font-size:10px;line-height:1.25}
 #evolucao .evolutionFooter{font-size:10px;margin-top:6px}
}
@media(max-width:1179px){
 #evolucao .climateBarHead{gap:5px}
 #evolucao .climateBox{padding:11px}
 #evolucao .climateNote{font-size:11px}
}

/* V12 — gráficos amplos à esquerda, indicadores ENEL/SOLARMAN à direita. */
#evolucao .evolutionGrid{grid-template-columns:minmax(0,1.42fr) minmax(0,.98fr);gap:12px;align-items:stretch}
#evolucao .evolutionGrid > .evolutionPanel{min-width:0;padding:13px 15px}
#evolucao .monthlyChart{height:clamp(280px,36vh,365px)}
#evolucao .evolutionGrid > .evolutionPanel:first-child > .climateBox{margin-top:9px}
#evolucao .evolutionSidePanel .evolutionMonthlyDetails{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin:0 0 12px}
#evolucao .evolutionSidePanel .sourceDetail{padding:10px 12px;min-height:132px}
#evolucao .evolutionSidePanel .sourceNumber{font-size:clamp(19px,1.7vw,28px);overflow-wrap:anywhere}
#evolucao .evolutionSidePanel .sourceNote{font-size:11px;line-height:1.25}
#evolucao .evolutionSidePanel .sourceMoney{font-size:12px;margin-top:5px}
#evolucao .evolutionSidePanel .enelReadingAlert{font-size:10px;padding:4px 6px;line-height:1.25}
#evolucao .evolutionSidePanel > h3{margin:0 0 4px;padding-top:3px;border-top:1px solid #38516c}
#evolucao .evolutionSidePanel > .evolutionNote{margin:2px 0 8px}
#evolucao .evolutionSidePanel .autoResultCard{margin-top:8px}
#evolucao .evolutionSidePanel .historyNotice{margin-top:6px}
#evolucao .climateBox{padding:11px 13px}
#evolucao .climateMetrics{margin-top:7px}
#evolucao .climateChart{margin-top:8px;gap:7px}
@media(min-width:1180px) and (max-height:900px){
 #evolucao .monthlyChart{height:clamp(250px,32vh,305px)}
 #evolucao .evolutionGrid > .evolutionPanel{padding:10px 12px}
 #evolucao .evolutionSidePanel .sourceDetail{min-height:0;padding:8px 10px}
 #evolucao .evolutionSidePanel .evolutionMonthlyDetails{margin-bottom:7px}
 #evolucao .climateBox{padding:8px 10px}
 #evolucao .climateMetrics{margin-top:5px}
 #evolucao .climateChart{margin-top:6px;gap:5px}
}
@media(max-width:1179px){
 #evolucao .evolutionGrid{grid-template-columns:1fr}
 #evolucao .monthlyChart{height:300px}
}
@media(max-width:600px){
 #evolucao .monthlyChart{height:245px}
 #evolucao .evolutionSidePanel .evolutionMonthlyDetails{grid-template-columns:1fr}
}

/* Legibilidade dos numeros de dias, percentuais e medias no grafico climatico. */
#evolucao .climateBarMeta{font-size:14px;font-weight:800;color:#ffffff;line-height:1.35;font-variant-numeric:tabular-nums;text-shadow:0 1px 1px rgba(0,0,0,.25)}
#evolucao .climateBarHead{font-size:14px;color:#ffffff;gap:10px}
#evolucao .climateBarLabel{font-size:14px;color:#ffffff;font-weight:800}
@media(max-width:700px){#evolucao .climateBarMeta{font-size:13px}}
/* Auditoria: comparação exclusiva de intervalos físicos, nunca competência mensal. */
#evolucao .intervalAudit{margin:8px 0 10px;border:1px solid #50718f;border-radius:12px;background:linear-gradient(180deg,#152c40,#112436);padding:12px}
#evolucao .intervalAudit h4{margin:0 0 5px;font-size:15px;color:#fff}
#evolucao .intervalAudit .auditPeriod{font-size:12px;color:#c7def5;line-height:1.4}
#evolucao .auditHero{margin:10px 0 8px;border-radius:11px;padding:11px 12px;border:1px solid #3f6e90;background:#1d3950}
#evolucao .auditHero.positive{border-color:#e59c6a;background:linear-gradient(180deg,#4d3328,#382a24)}
#evolucao .auditHero.negative{border-color:#47caa0;background:linear-gradient(180deg,#173b39,#173038)}
#evolucao .auditHero.neutral{border-color:#5d7ea4;background:linear-gradient(180deg,#233b55,#1d3147)}
#evolucao .auditHeroLabel{font-size:11px;font-weight:800;letter-spacing:.5px;color:#d7ebff;text-transform:uppercase}
#evolucao .auditHeroValue{font-size:clamp(26px,2.6vw,38px);line-height:1.05;font-weight:900;color:#fff;margin-top:5px;font-variant-numeric:tabular-nums}
#evolucao .auditHeroSub{font-size:12px;color:#d8e9fb;line-height:1.35;margin-top:5px}
#evolucao .auditNumbers{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:7px;margin:10px 0}
#evolucao .auditNumber{background:#203b52;border-radius:8px;padding:9px 8px;min-width:0;border:1px solid rgba(104,142,175,.26)}
#evolucao .auditNumber span{display:block;font-size:11px;color:#c2d7ed;line-height:1.25}
#evolucao .auditNumber strong{display:block;color:#fff;font-size:17px;margin-top:5px;overflow-wrap:anywhere;font-variant-numeric:tabular-nums}
#evolucao .auditNumber.difference{border-color:#8cb9ea;background:#294560}
#evolucao .auditNumber.coverage{border-color:#5c8f87;background:#214246}
#evolucao .auditFlag{padding:8px 9px;border-radius:8px;border:1px solid #9c7438;background:#3e3125;color:#ffe2ac;font-size:12px;line-height:1.45}
#evolucao .auditFlag.complete{background:#1b403b;border-color:#2a8e76;color:#c7ffe6}
#evolucao .auditFine{font-size:11px;color:#bdd1e4;line-height:1.4;margin-top:7px}
#evolucao .autoReadingPrompt{margin:6px 0 0;padding:9px 11px;border:1px dashed #49749b;border-radius:10px;background:#172d41;color:#c8def4;font-size:12px;line-height:1.4}
#evolucao .isHidden{display:none!important}
#evolucao .autoResultCard.isHidden{display:none}
@media(max-width:850px){#evolucao .auditNumbers{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){#evolucao .auditNumbers{grid-template-columns:1fr}}

/* V15: três fontes sempre visíveis e detalhes expansíveis. */
#evolucao .evolutionSidePanel .evolutionMonthlyDetails{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin-bottom:10px}
#evolucao .evolutionSidePanel .sourceDetail{min-height:110px;padding:10px 9px;min-width:0}
#evolucao .evolutionSidePanel .sourceLabel{font-size:12px;font-weight:800;display:block;color:#f6faff}
#evolucao .evolutionSidePanel .sourceNumber{font-size:clamp(18px,1.45vw,25px);white-space:normal;overflow-wrap:anywhere}
#evolucao .evolutionSidePanel .sourceNote{font-size:11px;color:#d6e8f8}
#evolucao .autoDetail{border:1px solid #43bd9d;border-top:3px solid #48d6b2;color:#fff;background:#173e40;text-align:left;font-family:inherit;cursor:pointer;border-radius:12px}
#evolucao .autoDetail:disabled{opacity:.65;cursor:default}
#evolucao .autoDetail:not(:disabled):hover,#evolucao .autoDetail[aria-expanded="true"]{background:#205650;border-color:#65f1cc}
#evolucao .autoDetail .autoToggleHint{display:block;margin-top:7px;font-size:11px;color:#a7f8e0;font-weight:800}
#evolucao .auditSectionHeading{font-size:15px!important;border-top:none!important;padding:0!important;margin:2px 0 4px!important;color:#fff}
#evolucao .intervalAudit{padding:10px 12px;margin:0 0 8px}
#evolucao .auditMiniPeriod{font-size:12px;font-weight:700;color:#d2e5fa;margin-bottom:8px}
#evolucao .auditPair{display:grid;grid-template-columns:1fr 1fr;gap:8px}
#evolucao .auditPair>div{background:#253e52;padding:10px;border-radius:9px;min-width:0}
#evolucao .auditPair span{display:block;color:#e0f0ff;font-size:11px;font-weight:800}
#evolucao .auditPair strong{display:block;color:#fff;font-size:clamp(17px,1.6vw,24px);font-weight:850;margin-top:5px;overflow-wrap:anywhere}
#evolucao .auditPair small{font-size:12px;font-weight:500}
#evolucao .auditDelta{border:1px solid #d99b61;background:linear-gradient(110deg,#4b322c,#382d36);border-radius:10px;margin-top:9px;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:5px}
#evolucao .auditDelta span{font-size:12px;font-weight:850;color:#ffdfbc}
#evolucao .auditDelta strong{font-size:clamp(23px,2.2vw,33px);color:#fff;font-weight:900;font-variant-numeric:tabular-nums}
#evolucao .auditDelta b{font-size:14px;color:#ffe0b9}
#evolucao .auditCoverage{font-size:12px;font-weight:750;margin-top:8px;color:#ffdfb2}
#evolucao .auditCoverage.good{color:#a3f6d7}
#evolucao .autoDetailHeading{display:flex;justify-content:space-between;align-items:center;gap:10px;font-size:12px;color:#b9f9de;font-weight:850}
#evolucao .autoDetailHeading button{padding:5px 9px;font-size:12px;background:#21564e;border:1px solid #54b89d}
#evolucao .intervalChart{max-height:110px;overflow:auto}
#evolucao .autoReadingRow{min-height:0;padding:6px 9px!important}
@media(max-width:760px){#evolucao .evolutionSidePanel .evolutionMonthlyDetails{grid-template-columns:1fr 1fr}#evolucao .autoDetail{grid-column:1/-1}}

/* V16 — separa geracao/injecao de consumo das contas consumidoras Souza. */
#evolucao .consumerPanel{margin-top:12px;padding:15px 17px;background:linear-gradient(155deg,#15283f 0%,#102036 100%);border:1px solid #3c5b80;border-radius:14px}
#evolucao .consumerHeader{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:8px}
#evolucao .consumerHeader h3{margin:0;color:#fff;font-size:19px}
#evolucao .consumerHeader p{margin:4px 0 0;color:#c8d9ef;font-size:12px;line-height:1.35}
#evolucao .consumerLegend{display:flex;gap:12px;flex-wrap:wrap;font-size:11px;font-weight:750;color:#e6f1ff}
#evolucao .consumerLegend span{display:inline-flex;align-items:center;gap:6px}
#evolucao .consumerLegend i{width:10px;height:10px;border-radius:50%;display:inline-block}
#evolucao .consumerChart{height:270px;min-width:0}
#evolucao .consumerChart svg{width:100%;height:100%;display:block;overflow:visible}
#evolucao .consumerNote{margin-top:7px;color:#aebfd5;font-size:11px;line-height:1.35}
@media(max-width:700px){#evolucao .consumerChart{height:245px}#evolucao .consumerPanel{padding:12px}}


/* PROTÓTIPO APRESENTAÇÃO — Comparativo entre geradoras + Fechamento GD2 */
#comparativo .compareHero{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:14px}
#comparativo .compareHero h2{margin:0 0 4px;font-size:28px}#comparativo .compareHero p{margin:0;color:var(--muted);font-size:13px}
#comparativo .compareControls{display:flex;gap:10px;flex-wrap:wrap;align-items:center;background:#111d2e;border:1px solid var(--line);padding:12px 14px;border-radius:12px;margin-bottom:14px}
#comparativo .compareControls label{font-size:13px;font-weight:800;color:#d9e8fb;display:flex;align-items:center;gap:7px}
#comparativo .compareControls select{background:#1e324c;color:#fff;border:1px solid #365174;border-radius:8px;padding:8px 10px;font-weight:750}
#comparativo .companyChecks{display:flex;gap:8px;flex-wrap:wrap}.companyCheck{display:flex;align-items:center;gap:6px;background:#1b3048;border:1px solid #405d7c;border-radius:999px;padding:7px 10px;font-size:12px;font-weight:800}.companyCheck input{accent-color:#4f8cff}
#comparativo .compareGrid{display:block}.comparePanel{background:linear-gradient(155deg,#172a43,#101f35);border:1px solid #3c5b80;border-radius:14px;padding:16px;min-width:0}
#comparativo .comparePanel h3{margin:0 0 5px;font-size:18px}.comparePanel .hint{color:#c8d9ef;font-size:12px;line-height:1.4;margin-bottom:12px}
#comparativo .compareTableWrap{overflow:auto}.compareTable{width:100%;border-collapse:collapse;font-size:12px}.compareTable th{position:sticky;top:0;background:#1d3049;color:#cfe0f5;text-align:left;padding:9px;border-bottom:1px solid #3c5573}.compareTable td{padding:9px;border-bottom:1px solid #263c55;color:#ecf4ff;vertical-align:middle}.compareTable tr:hover td{background:rgba(103,161,255,.05)}
#comparativo .readingBadge{display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:4px 7px;font-size:10px;font-weight:900}.readingBadge.ok{background:#147c58;color:#effff8}.readingBadge.fail{background:#9e2f3c;color:#fff1f2}.readingBadge.med{background:#8a5c17;color:#fff1c8}.readingBadge.min{background:#42546b;color:#e7f0fb}.readingBadge.none{background:#33465f;color:#cbd9eb}
#comparativo .compareCards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:12px}.compareCard{background:#1d3149;border:1px solid #3e5d80;border-radius:11px;padding:12px}.compareCard span{display:block;font-size:10px;color:#aac4e2;font-weight:800;text-transform:uppercase;letter-spacing:.4px}.compareCard strong{display:block;font-size:22px;color:#fff;margin-top:5px}.compareCard small{display:block;color:#c4d5e8;font-size:11px;margin-top:4px}
#comparativo .gd2Card{background:linear-gradient(145deg,#163a35,#182d3f);border:1px solid #3caf92;border-left:5px solid #48d6b2;border-radius:13px;padding:15px}.gd2Card h3{margin:0 0 4px}.gd2Card .gd2Sub{font-size:11px;color:#bfe6dc;margin-bottom:12px}.gd2Line{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid rgba(145,205,195,.2);font-size:13px}.gd2Line b{font-variant-numeric:tabular-nums}.gd2Line.negative b{color:#8ee8ce}.gd2Line.total{font-size:15px}.gd2Line.total b{color:#fff}.gd2Bill{margin-top:12px;background:#0e5a46;border:1px solid #49d4ad;border-radius:10px;padding:12px}.gd2Bill span{display:block;font-size:10px;font-weight:900;color:#baf5e3;text-transform:uppercase}.gd2Bill strong{display:block;font-size:30px;color:#fff;margin-top:4px}.gd2Validation{margin-top:10px;padding:9px 10px;border-radius:9px;background:#1d4052;border:1px solid #3f7182;font-size:11px;color:#d8edf7;line-height:1.4}
#comparativo .gd2Validation.ok{background:#174b3c;border-color:#389879;color:#d9fff1}
#comparativo .gd2Note{font-size:11px;color:#a8bed6;margin-top:9px;line-height:1.4}
#comparativo .trendBars{display:flex;gap:7px;align-items:flex-end;height:150px;padding:10px 2px 25px;position:relative;border-bottom:1px solid #405a77}.trendGroup{flex:1;display:flex;gap:3px;align-items:flex-end;justify-content:center;height:100%;position:relative}.trendBar{width:18%;min-width:8px;border-radius:3px 3px 0 0}.trendLabel{position:absolute;bottom:-20px;font-size:9px;color:#c8daef;white-space:nowrap}.trendLegend{display:flex;gap:12px;flex-wrap:wrap;margin-top:9px;font-size:10px;color:#d6e4f6}.trendLegend span{display:inline-flex;gap:5px;align-items:center}.trendLegend i{width:9px;height:9px;border-radius:2px;display:inline-block}
@media(max-width:1100px){#comparativo .compareGrid{grid-template-columns:1fr}#comparativo .compareCards{grid-template-columns:1fr 1fr}}
@media(max-width:700px){#comparativo .compareCards{grid-template-columns:1fr}.companyChecks{width:100%}}


/* V17 — matriz mensal executiva do Comparativo & GD2 */
#comparativo .matrixHint{
  margin:16px 0 9px;
  color:#9fb5d1;
  font-size:11px;
  font-weight:800;
  letter-spacing:.45px;
  text-transform:uppercase;
}
#comparativo .compareMatrix{
  display:flex;
  flex-direction:column;
  gap:12px;
}
#comparativo .monthBand{
  border:1px solid #355371;
  border-radius:13px;
  background:linear-gradient(145deg,#14263d,#101d30);
  overflow:hidden;
}
#comparativo .monthBandHeader{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  padding:10px 14px;
  background:#1c314a;
  border-bottom:1px solid #365474;
}
#comparativo .monthBandHeader strong{
  font-size:17px;
  color:#fff;
}
#comparativo .monthBandHeader span{
  color:#a9bed8;
  font-size:11px;
}
#comparativo .monthCompanies{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:10px;
  padding:11px;
}
#comparativo .generatorCell{
  min-width:0;
  background:#1a2d45;
  border:1px solid #3b5878;
  border-radius:11px;
  padding:12px;
}
#comparativo .generatorCell.fail{
  border-color:#b54652;
  background:linear-gradient(145deg,#342534,#1d2c42);
}
#comparativo .generatorCell.missing{
  opacity:.72;
  border-style:dashed;
}
#comparativo .generatorName{
  color:#a9c7e8;
  font-size:10px;
  font-weight:900;
  letter-spacing:.55px;
  text-transform:uppercase;
  margin-bottom:8px;
}
#comparativo .cellPrimary{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:8px;
}
#comparativo .metricMini{
  border:1px solid #385675;
  background:#16283d;
  border-radius:8px;
  padding:8px 9px;
}
#comparativo .metricMini span{
  display:block;
  color:#9fb7d3;
  font-size:9px;
  font-weight:800;
  text-transform:uppercase;
  letter-spacing:.35px;
  margin-bottom:4px;
}
#comparativo .metricMini strong{
  display:block;
  font-size:17px;
  color:#fff;
  line-height:1.15;
  overflow-wrap:anywhere;
}
#comparativo .cellStatus{
  display:flex;
  gap:5px;
  flex-wrap:wrap;
  align-items:center;
  margin:9px 0 8px;
  min-height:23px;
}
#comparativo .cellBill{
  display:flex;
  justify-content:space-between;
  gap:10px;
  align-items:center;
  border-top:1px solid #304a67;
  padding-top:8px;
  color:#b9cce2;
  font-size:11px;
}
#comparativo .cellBill strong{
  color:#fff;
  font-size:14px;
  font-variant-numeric:tabular-nums;
}
#comparativo .gd2Inline{
  margin-top:9px;
  background:linear-gradient(135deg,#0f5a47,#123f3b);
  border:1px solid #49d3ac;
  border-left:4px solid #55e4bd;
  border-radius:9px;
  padding:9px 10px;
}
#comparativo .gd2Inline span{
  display:block;
  color:#baf5e4;
  font-size:9px;
  font-weight:900;
  text-transform:uppercase;
  letter-spacing:.45px;
}
#comparativo .gd2Inline strong{
  display:block;
  color:#fff;
  font-size:22px;
  line-height:1.1;
  margin:3px 0;
  font-variant-numeric:tabular-nums;
}
#comparativo .gd2Inline small{
  color:#bfe8de;
  font-size:10px;
}
#comparativo .monthAlert{
  display:inline-flex;
  align-items:center;
  gap:5px;
  font-size:10px;
  color:#ffb6bd;
  font-weight:800;
}
#comparativo .compareCards{
  grid-template-columns:repeat(3,minmax(0,1fr));
}
#comparativo .compareCard{
  border-top:3px solid #5a86b7;
}
#comparativo .compareCard strong{
  font-size:24px;
}
@media(max-width:980px){
  #comparativo .monthCompanies{grid-template-columns:1fr}
  #comparativo .cellPrimary{grid-template-columns:1fr 1fr}
}
@media(max-width:560px){
  #comparativo .cellPrimary{grid-template-columns:1fr}
}


/* V18 — scroll interno para 6/12 meses e estado explícito do GD2 */
#comparativo .compareMatrix.scrollable{
  max-height:560px;
  overflow-y:auto;
  padding-right:6px;
  scrollbar-gutter:stable;
}
#comparativo .compareMatrix.scrollable::-webkit-scrollbar{width:10px}
#comparativo .compareMatrix.scrollable::-webkit-scrollbar-track{background:#0e1928;border-radius:10px}
#comparativo .compareMatrix.scrollable::-webkit-scrollbar-thumb{background:#385474;border-radius:10px}
#comparativo .compareMatrix.scrollable::-webkit-scrollbar-thumb:hover{background:#4a6c92}
#comparativo .monthBandHeader{
  position:sticky;
  top:0;
  z-index:2;
}
#comparativo .gd2Missing{
  margin-top:9px;
  border:1px dashed #49627c;
  border-radius:9px;
  padding:8px 10px;
  background:#14263a;
}
#comparativo .gd2Missing span{
  display:block;
  color:#9db2cc;
  font-size:9px;
  font-weight:900;
  text-transform:uppercase;
  letter-spacing:.45px;
}
#comparativo .gd2Missing strong{
  display:block;
  color:#c6d6e8;
  font-size:13px;
  margin-top:3px;
}


/* V20 — carrossel de competências: sempre 3 meses visíveis */
#comparativo .compareMatrix.scrollable{
  max-height:none;
  overflow:visible;
  padding-right:0;
}
#comparativo .monthBandHeader{position:static}
#comparativo .carouselShell{
  position:relative;
  margin-top:10px;
}
#comparativo .carouselViewport{
  overflow:hidden;
  border-radius:13px;
}
#comparativo .carouselTrack{
  display:flex;
  transition:transform .28s ease;
  will-change:transform;
}
#comparativo .carouselPage{
  flex:0 0 100%;
  min-width:0;
  display:flex;
  flex-direction:column;
  gap:12px;
}
#comparativo .carouselNav{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  margin:12px 0 2px;
}
#comparativo .carouselBtn{
  min-width:44px;
  min-height:38px;
  border:1px solid #416184;
  background:#1b3049;
  color:#fff;
  border-radius:9px;
  font-weight:900;
  cursor:pointer;
}
#comparativo .carouselBtn:disabled{
  opacity:.35;
  cursor:not-allowed;
}
#comparativo .carouselDots{
  display:flex;
  gap:6px;
  align-items:center;
}
#comparativo .carouselDot{
  width:9px;
  height:9px;
  border-radius:50%;
  border:0;
  background:#50657d;
  padding:0;
  cursor:pointer;
}
#comparativo .carouselDot.active{background:#d6e5f6}
#comparativo .carouselPageLabel{
  min-width:110px;
  text-align:center;
  color:#b8cbe1;
  font-size:11px;
  font-weight:800;
}
@media (prefers-reduced-motion:reduce){
  #comparativo .carouselTrack{transition:none}
}


/* V21 — Expansão Solar 747: evolução da geração base + LJ2 */
#expansao .expHero{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:14px}
#expansao .expHero h2{margin:0 0 4px;font-size:28px}
#expansao .expHero p{margin:0;color:var(--muted);font-size:13px;line-height:1.45}
#expansao .expBadge{display:inline-flex;align-items:center;gap:7px;padding:8px 11px;border-radius:999px;background:#173c52;border:1px solid #3c7192;color:#d9efff;font-size:11px;font-weight:850;white-space:nowrap}
#expansao .expCards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:12px}
#expansao .expCard{background:#172a40;border:1px solid #3b5877;border-radius:12px;padding:13px 14px;min-width:0}
#expansao .expCard span{display:block;color:#a9c2df;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.4px}
#expansao .expCard strong{display:block;color:#fff;font-size:clamp(21px,2vw,30px);margin:5px 0 2px;font-variant-numeric:tabular-nums}
#expansao .expCard small{display:block;color:#bdd0e6;font-size:11px;line-height:1.35}
#expansao .expCard.lj2{border-top:3px solid #59d7b0}
#expansao .expCard.base{border-top:3px solid #69a4ff}
#expansao .expCard.total{border-top:3px solid #ffbf62}
#expansao .expCard.share{border-top:3px solid #c79cff}
#expansao .expPanel{background:linear-gradient(155deg,#172a43,#101f35);border:1px solid #3c5b80;border-radius:14px;padding:16px}
#expansao .expTitle{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:6px}
#expansao .expTitle h3{margin:0;font-size:19px}
#expansao .expLegend{display:flex;gap:12px;flex-wrap:wrap;color:#d6e5f7;font-size:11px;font-weight:800}
#expansao .expLegend span{display:inline-flex;align-items:center;gap:6px}
#expansao .expLegend i{width:10px;height:10px;border-radius:3px;display:inline-block}
#expansao .expNote{font-size:12px;color:#b9cce2;line-height:1.45;margin-bottom:10px}
#expansao .expChart{height:330px;min-width:0}
#expansao .expChart svg{width:100%;height:100%;display:block;overflow:visible}
#expansao .expInsight{margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:10px}
#expansao .expInsightBox{background:#1b3048;border:1px solid #3e5e7e;border-radius:10px;padding:11px 12px;color:#dbe9f8;font-size:12px;line-height:1.45}
#expansao .expInsightBox strong{color:#fff}
#expansao .expWarning{margin-top:10px;padding:10px 12px;border-radius:10px;border:1px solid #88652f;background:#3b2d1d;color:#ffe1ad;font-size:12px;line-height:1.45}
@media(max-width:1050px){#expansao .expCards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){#expansao .expCards{grid-template-columns:1fr}#expansao .expInsight{grid-template-columns:1fr}#expansao .expChart{height:270px}}


/* V22 — Geração própria 2025×2026 com checkpoints de expansão */
#expansao .checkpointLine{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;margin:0 0 12px}
#expansao .checkpoint{position:relative;background:#152a40;border:1px solid #3b5877;border-radius:10px;padding:10px 11px;min-width:0}
#expansao .checkpoint::before{content:"";position:absolute;left:10px;top:-5px;width:9px;height:9px;border-radius:50%;background:#67a1ff;border:2px solid #0b1421}
#expansao .checkpoint.new::before{background:#48d6b2}
#expansao .checkpoint span{display:block;color:#93afd0;font-size:9px;font-weight:900;text-transform:uppercase;letter-spacing:.4px}
#expansao .checkpoint strong{display:block;color:#fff;font-size:12px;margin:4px 0 2px}
#expansao .checkpoint small{display:block;color:#bfd2e6;font-size:10px;line-height:1.3}
#expansao .expPeriodNote{margin:8px 0 12px;padding:9px 11px;border:1px solid #41607f;background:#172e46;border-radius:9px;color:#d6e6f8;font-size:11px;line-height:1.4}
@media(max-width:1100px){#expansao .checkpointLine{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:700px){#expansao .checkpointLine{grid-template-columns:1fr}}


/* V23 — gráfico horizontal comparando 2025 x 2026 */
#expansao .expHorizontalChart{
  display:flex;
  flex-direction:column;
  gap:10px;
  margin-top:12px;
}
#expansao .expAxisHead,
#expansao .expMonthRow{
  display:grid;
  grid-template-columns:90px 1fr 150px 1fr;
  gap:10px;
  align-items:center;
}
#expansao .expAxisHead{
  padding:0 4px 6px;
  border-bottom:1px solid #365474;
  color:#bcd0e6;
  font-size:11px;
  font-weight:800;
  text-transform:uppercase;
  letter-spacing:.45px;
}
#expansao .expMonthRow{
  background:#16283e;
  border:1px solid #314b69;
  border-radius:10px;
  padding:10px 12px;
}
#expansao .expMonthLabel{
  display:flex;
  flex-direction:column;
  gap:5px;
  color:#fff;
  font-size:14px;
  font-weight:900;
}
#expansao .expBarSide{min-width:0}
#expansao .expBarMeta{
  display:flex;
  justify-content:space-between;
  gap:10px;
  margin-bottom:5px;
  font-size:11px;
  color:#d7e7f8;
  font-weight:750;
}
#expansao .expTrack{
  position:relative;
  height:16px;
  border-radius:999px;
  background:#21364f;
  overflow:hidden;
  border:1px solid #324b67;
}
#expansao .expFill{
  height:100%;
  border-radius:999px;
  min-width:0;
}
#expansao .expFill.y2025{background:linear-gradient(90deg,#4e87e8,#72a8ff)}
#expansao .expFill.y2026{background:linear-gradient(90deg,#f0ae4f,#ffcb70)}
#expansao .expDelta{
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:4px;
  min-width:0;
  text-align:center;
}
#expansao .expDeltaLine{
  width:100%;
  height:2px;
  border-radius:999px;
  background:#496784;
  position:relative;
}
#expansao .expDeltaLine::after{
  content:"";
  position:absolute;
  right:0;
  top:50%;
  width:8px;
  height:8px;
  border-top:2px solid #7dd9b7;
  border-right:2px solid #7dd9b7;
  transform:translateY(-50%) rotate(45deg);
}
#expansao .expDelta.up .expDeltaLine{background:#3fa98a}
#expansao .expDelta.down .expDeltaLine{background:#a85a5f}
#expansao .expDelta.down .expDeltaLine::after{
  border-top-color:#ff9aa1;
  border-right-color:#ff9aa1;
}
#expansao .expDelta strong{
  color:#fff;
  font-size:16px;
  line-height:1.1;
}
#expansao .expDelta small{
  color:#b9d1ea;
  font-size:11px;
  font-weight:700;
}
#expansao .expMarkerWrap{
  display:flex;
  flex-wrap:wrap;
  gap:4px;
}
#expansao .expMarker{
  display:inline-flex;
  align-items:center;
  gap:4px;
  padding:3px 7px;
  border-radius:999px;
  border:1px dashed #63dcb6;
  background:#163d3a;
  color:#cffff0;
  font-size:9px;
  font-weight:900;
  letter-spacing:.35px;
  text-transform:uppercase;
}
#expansao .expMarker.secondary{
  border-color:#76b5ff;
  background:#17324e;
  color:#d8ebff;
}
@media(max-width:1100px){
  #expansao .expAxisHead,
  #expansao .expMonthRow{
    grid-template-columns:80px 1fr 120px 1fr;
  }
}
@media(max-width:760px){
  #expansao .expAxisHead{display:none}
  #expansao .expMonthRow{grid-template-columns:1fr;gap:8px}
  #expansao .expDelta{order:4}
}


/* V26 — melhorias visuais/legibilidade da aba de expansão, sem alterar lógica */
#expansao .checkpointLegend{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:7px 14px;
  margin:4px 0 8px;
  color:#e2edf9;
  font-size:11px;
  font-weight:800;
}
#expansao .checkpointLegend span{
  display:inline-flex;
  align-items:center;
  gap:5px;
}
#expansao .checkpointLegend b{
  font-size:15px;
}
#expansao .checkpointLegend small{
  color:#9fb6ce;
  font-size:10px;
  font-weight:600;
}
#expansao .annualChip.partial{
  border-style:dashed;
  position:relative;
}
#expansao .annualChip.partial::after{
  content:"PARCIAL";
  font-size:8px;
  color:#ffd38b;
  margin-left:4px;
  font-weight:900;
}
.warning{
  position:relative;
  max-height:34px;
  overflow:hidden;
  cursor:pointer;
  padding-right:100px;
  transition:max-height .2s ease;
}
.warning::after{
  content:"⚠ Ver detalhes";
  position:absolute;
  right:12px;
  top:9px;
  font-size:10px;
  font-weight:900;
  color:#ffd18b;
}
.warning.expanded{
  max-height:160px;
}
.warning.expanded::after{
  content:"▲ Recolher";
}
#expansao .expInsight{
  gap:10px;
  margin-top:10px;
}
#expansao .expInsightBox{
  background:#1d354f;
  border:1px solid #4a6b8d;
  padding:12px 14px;
  border-radius:10px;
  color:#f2f7ff;
  font-size:14px;
  line-height:1.4;
  font-weight:650;
}
#expansao .expInsightBox strong{
  color:#ffffff;
  font-size:14px;
  font-weight:900;
}


/* V27 — estrutura histórica correta / correção de compatibilidade */
#expansao .expChartLarge{height:500px}
#expansao .expAnnualSummary{display:flex;gap:8px;flex-wrap:wrap;margin:8px 0 6px}
#expansao .annualChip{display:inline-flex;align-items:center;gap:7px;padding:6px 9px;border-radius:999px;border:1px solid #3d5d7d;background:#182d45;color:#dceaf8;font-size:10px;font-weight:800}
#expansao .annualChip strong{color:#fff;font-size:11px}
#expansao .annualChip.up{border-color:#3f987d;background:#163c36}
#expansao .annualChip.down{border-color:#9a555a;background:#3b252b}
#expansao .annualChip.partial{border-style:dashed}
@media(max-width:800px){#expansao .expChartLarge{height:430px}}


#expansao .expMonthCompareFilter{
  margin-left:auto;
  display:flex;
  align-items:center;
  gap:8px;
  white-space:nowrap;
}
#expansao .expMonthCompareFilter select{
  min-width:145px;
  background:#1e324c;
  color:#fff;
  border:1px solid #456789;
  border-radius:8px;
  padding:7px 9px;
  font-size:12px;
  font-weight:800;
}

</style></head><body>
<main class="page">
<div class="top"><div class="brand"><small>FACILITIES · CONTROLE DE ENERGIA</small><h1>Painel de Energia</h1><p>Leitura rápida para gestão e diretoria</p></div><nav class="switch" aria-label="Visualização"><button data-tab="executivo">Resumo executivo</button><button class="active" data-tab="evolucao">Evolução mensal</button><button data-tab="tecnico">Detalhes técnicos</button><button data-tab="expansao">Expansão Solar 747</button><button data-tab="comparativo">Comparando Empresas</button></nav></div>
<div class="filters"><label class="filter">Empresa <select id="unit" aria-label="Empresa"></select></label><label class="filter" id="monthFilter">Competência <select id="month" aria-label="Competência"></select></label><button class="primary" id="process">Atualizar dados</button><span class="meta" id="updated">Carregando resultados...</span></div>
<div id="warning" class="warning hidden"></div>
<section id="executivo" class="hidden"><div class="summaryhead"><h2 id="heading">Resumo da unidade</h2><span class="period" id="period"></span></div><div class="kpis" id="kpis"></div><div class="middle"><section class="panel"><h3>Energia injetada reconhecida pela ENEL</h3><div class="sub" id="barsCaption">Comparação das unidades nesta competência</div><div id="bars"></div></section><section class="panel"><h3>Situação da unidade</h3><div class="sub" id="statusPeriod">Leitura dos registros disponíveis</div><div id="status"></div></section></div><div class="footer"><span>Geração SOLARMAN ≠ energia injetada. Valores de fontes distintas não devem ser subtraídos sem alinhar os períodos.</span><span>Detalhes dos medidores e faturas na aba técnica.</span></div></section>
<section id="evolucao">
  <div class="evolutionTop"><div><div class="evolutionKicker">EVOLUÇÃO DA ENERGIA</div><h2 id="evolutionCompany">Empresa</h2><p id="evolutionSubtitle">Histórico por competência</p><div id="companyQuick" class="companyQuick" aria-label="Trocar empresa diretamente no painel"></div></div><label class="filter">Ano <select id="year" aria-label="Ano da evolução"></select></label></div>
  <div class="evolutionGrid">
    <section class="panel evolutionPanel">
      <div class="evolutionTitle"><h3>Geração e injeção por mês</h3><div class="legend"><span><i class="legendDot enelDot"></i>ENEL · injetada</span><span><i class="legendDot solarDot"></i>SOLARMAN · produzida</span><span><i class="legendDot autoDot"></i>AUTO-LEITURA · apurada</span></div></div>
      <div class="evolutionNote">Visão de geração: ENEL = energia injetada; SOLARMAN = produção; AUTO-LEITURA = apuração física. Quando SOUZA 747 estiver selecionada, as contas consumidoras do complexo aparecem em um gráfico separado abaixo.</div>
      <div id="monthlyChart" class="monthlyChart"></div>
      <div class="climateBox"><div class="climateHeading">CLIMA REGISTRADO NO SOLARMAN · <span id="climateMonthLabel">—</span></div><div class="climateSummary" id="climateSummary">Verificando informações diárias...</div><div class="climateInsight" id="climateInsight">Aguardando processamento</div><div class="climateMetrics" id="climateMetrics"></div><div class="climateChart" id="climateChart"></div><div class="climateNote" id="climateNote"></div></div>
    </section>
    <section class="panel evolutionPanel evolutionSidePanel">
      <div class="evolutionMonthlyDetails">
        <div class="sourceDetail enelDetail"><div class="sourceLabel">⚡ ENEL · <span id="enelMonthLabel">—</span></div><div class="sourceNumber" id="enelMonthValue">—</div><div class="sourceNote" id="enelMonthDetails">Selecione uma competência</div><div class="sourceMoney" id="evolutionBillValue">—</div></div>
        <div class="sourceDetail solarDetail"><div class="sourceLabel">☀️ SOLARMAN · <span id="solarMonthLabel">—</span></div><div class="sourceNumber" id="solarMonthValue">—</div><div class="sourceNote" id="solarMonthDetails">Produção do mês-calendário</div></div>
        <button type="button" class="sourceDetail autoDetail" id="autoMonthCard" aria-controls="autoResultCard" aria-expanded="false"><span class="sourceLabel">🟢 AUTO-LEITURA · <span id="autoCardMonthLabel">—</span></span><span class="sourceNumber" id="autoMonthCardValue">—</span><span class="sourceNote" id="autoCardPeriod">Intervalo da medição</span><span class="autoToggleHint" id="autoCardToggleHint">Ver detalhes 103 / 003 ▾</span></button>
      </div>
      <h3 class="auditSectionHeading">AUTO-LEITURA × SOLARMAN · COMPARAÇÃO REAL</h3>
      <div id="intervalAudit" class="intervalAudit" aria-live="polite"></div>
      <div id="intervalChart" class="intervalChart"></div>
      <div id="autoResultCard" class="autoResultCard isHidden"><div class="autoDetailHeading"><span>REGISTRADORES 103 / 003</span><button id="closeAutoDetails" type="button" aria-label="Fechar detalhes da auto-leitura">✕ Fechar</button></div><div id="autoReadingDetail" class="autoReadingDetail">Selecione uma auto-leitura.</div></div>
    </section>
  </div>
  <section class="consumerPanel" id="consumerPanel">
    <div class="consumerHeader">
      <div><h3>Consumo mensal · contas consumidoras Souza</h3><p>Este gráfico usa o consumo faturado pela ENEL. Ele é separado da geração para não tratar contas normais como se fossem unidades geradoras.</p></div>
      <div class="consumerLegend" id="consumerLegend"></div>
    </div>
    <div id="consumerChart" class="consumerChart"></div>
    <div class="consumerNote">Unidades exibidas: SOUZA 747, SOUZA 1512, SOUZA 1512 CS2 e TUIUTI 680. A SOUZA 747 aparece também na visão de geração/injeção por possuir geração própria. A SOUZA 747 LJ2 participa somente da visão de geração.</div>
  </section>
  <div class="evolutionFooter" id="evolutionFooter"></div>
</section>
<section id="tecnico" class="technical hidden"><section class="panel"><h3>Períodos utilizados</h3><div id="technicalPeriods"></div></section><section class="panel"><h3>Auto-leitura e conciliação</h3><div id="technicalAudit"></div></section><section class="panel"><h3>Faturas ENEL</h3><div class="scroll" id="enelTable"></div></section><section class="panel"><h3>Registros de AUTO-LEITURA</h3><div class="scroll" id="autoTable"></div></section><section class="panel wide"><h3>Fontes de dados e qualidade</h3><div id="sourceInfo" class="files"></div></section></section>



<section id="expansao" class="hidden">
  <div class="expHero" style="margin-bottom:10px">
    <div>
      <div class="evolutionKicker">GERAÇÃO PRÓPRIA · EVOLUÇÃO HISTÓRICA</div>
      <h2>Evolução da geração solar · todas as plantas</h2>
      <p>Histórico consolidado da geração própria. A linha mostra a produção total mensal e os checkpoints identificam quando cada planta foi incorporada ao parque solar.</p>
    </div>
  </div>

  <section class="expPanel">
    <div class="expTitle">
      <div>
        <h3>Geração própria mensal · histórico completo</h3>
        <div class="expNote">Visualização contínua de todos os anos disponíveis, com comparação anual e marcação das expansões.</div>
      </div>
      <label class="filter expMonthCompareFilter">Comparar mês
        <select id="expMonthCompare" aria-label="Comparar o mesmo mês entre os anos">
          <option value="">Todos os meses</option>
          <option value="01">Janeiro</option>
          <option value="02">Fevereiro</option>
          <option value="03">Março</option>
          <option value="04">Abril</option>
          <option value="05">Maio</option>
          <option value="06">Junho</option>
          <option value="07">Julho</option>
          <option value="08">Agosto</option>
          <option value="09">Setembro</option>
          <option value="10">Outubro</option>
          <option value="11">Novembro</option>
          <option value="12">Dezembro</option>
        </select>
      </label>
    </div>

    <div id="expAnnualSummary" class="expAnnualSummary"></div>
    <div id="expansionChart" class="expChart expChartLarge"></div>

    <div class="expInsight">
      <div class="expInsightBox" id="expBestMonth">Aguardando histórico mensal.</div>
      <div class="expInsightBox" id="expLj2Contribution">Aguardando dados das expansões.</div>
    </div>

    <div id="expansionWarning" class="expWarning hidden"></div>
  </section>
</section>
<section id="comparativo" class="hidden">
  <div class="compareHero"><div><div class="evolutionKicker">ANÁLISE GERENCIAL</div><h2>Comparativo de geradoras & fechamento GD2</h2><p>Visão para gestão: comportamento recente, qualidade da leitura ENEL e conciliação financeira da energia compensada.</p></div></div>
  <div class="compareControls">
    <label>Janela <select id="compareWindow"><option value="3">Últimos 3 meses</option><option value="6">Últimos 6 meses</option><option value="12">Últimos 12 meses</option></select></label>
    <div class="companyChecks"><label class="companyCheck"><input type="checkbox" class="compareCompany" value="TNT / Academia" checked> TNT / Academia</label><label class="companyCheck"><input type="checkbox" class="compareCompany" value="STUK" checked> STUK</label><label class="companyCheck"><input type="checkbox" class="compareCompany" value="SOUZA 747" checked> SOUZA 747</label></div>
  </div>
  <div class="compareGrid">
    <section class="comparePanel">
      <h3>Comparação recente por competência</h3>
      <div class="hint">Cada faixa representa uma competência. As três geradoras aparecem lado a lado, sempre na mesma ordem. O status de leitura, o tipo de faturamento, a fatura e o GD2 ficam destacados dentro do próprio card.</div>
      <div id="compareCards" class="compareCards"></div>
      <div id="compareTrend"></div>
      <div class="matrixHint">Detalhamento mensal · mesma competência, mesmas posições, leitura imediata</div>
      <div id="compareMatrix" class="compareMatrix"></div>
    </section>
  </div>
</section>
</main><script>
'use strict';
const TOKEN=<?= json_encode($token, JSON_UNESCAPED_UNICODE) ?>;
let evolutionMonthOverride=null;let selectedAutoReadingKey=null;let autoDetailsOpen=false;
const $=id=>document.getElementById(id);let D=null;
const fmt=v=>v===null||v===undefined||!Number.isFinite(Number(v))?'—':Number(v).toLocaleString('pt-BR',{maximumFractionDigits:2});
const qty=v=>v==null?'—':fmt(v);const br=s=>s?String(s).slice(0,10).split('-').reverse().join('/'):'—';const mm=s=>s?String(s).slice(5,7)+'/'+String(s).slice(0,4):'—';
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const sum=a=>a.reduce((n,v)=>n+(Number(v)||0),0);
// Diferencia leitura não executada de leitura real realizada após falha anterior.
function enelReadingNotExecuted(status){
 const s=String(status||'').trim().toLowerCase();
 if(/leitura\s+real\s+ap[oó]s|realizada\s+ap[oó]s|efetivada\s+ap[oó]s/.test(s))return false;
 return /n[aã]o\s*exec|impediment|sem\s*leitura|leitura\s*n[aã]o\s*realizada|n[aã]o\s*realizada/.test(s);
}
// Classificação conservadora baseada somente no status fornecido pela fatura.
function enelReadingClassification(status,hasRecord){
 if(!hasRecord)return {kind:'unknown',message:'SEM REGISTRO DA ENEL'};
 const s=String(status||'').trim().toLowerCase();
 const realized=/leitura\s+real\s+ap[oó]s|realizada\s+ap[oó]s|efetivada\s+ap[oó]s|leitura\s+real|leitura\s+executada|leitura\s+efetiva|lido\s+em|leitura\s+realizada/.test(s);
 if(realized)return {kind:'executed',message:'✓ LEITURA EXECUTADA PELA ENEL'};
 if(/m[eé]dia|estimad|estimativ|faturad[oa]\s+por\s+m[eé]dia|consumo\s+presumido/.test(s))return {kind:'estimated',message:'◷ FATURAMENTO POR MÉDIA / ESTIMATIVA'};
 if(enelReadingNotExecuted(s))return {kind:'failed',message:'⚠ LEITURA NÃO EXECUTADA PELA ENEL'};
 return {kind:'unknown',message:'STATUS DE LEITURA NÃO CONFIRMADO'};
}
// Aceita detalhes diários se o processamento cache.php já os disponibilizar.
// Nunca deduz chuva/neblina exclusivamente da geração baixa.
function solarWeatherRecords(data,unit,month){
 const sources=[data.solarDaily,data.solarmanDaily,data.solarDailyRecords,data.solarmanDays,data.solarWeather,data.climateDaily,data.solarman?.daily,data.solar?.daily];
 const records=sources.flatMap(v=>Array.isArray(v)?v:[]);
 const aliases=[unit.toLowerCase()];
 if(/academia|tnt/i.test(unit))aliases.push('souza 3 (academia)','academia','tnt');
 if(/stuk/i.test(unit))aliases.push('souza 2 (mercado stuk)','stuk');
 const pick=(x,keys)=>keys.find(k=>x[k]!==undefined&&x[k]!==null);
 return records.filter(r=>{
   const dateKey=pick(r,['date','day','data','dia','dataDia']);
   const unitKey=pick(r,['unit','company','empresa','plant','plantName','plant_name','nomePlanta','nome_planta']);
   const date=dateKey?String(r[dateKey]).slice(0,10):'';
   const name=unitKey?String(r[unitKey]).trim().toLowerCase():'';
   return date.startsWith(month)&&(!name||aliases.some(a=>name===a||name.includes(a)));
 }).map(r=>{
   const weatherKey=pick(r,['weather','climate','clima','condition','tempo','weatherCondition']);
   const productionKey=pick(r,['production','produced','producao','produção','productionKwh','production_kwh']);
   const dateKey=pick(r,['date','day','data','dia','dataDia']);
   return {date:String(r[dateKey]).slice(0,10),weather:weatherKey?String(r[weatherKey]).trim():'',production:productionKey?Number(r[productionKey]):null};
 }).filter(r=>r.weather);
}
function normalizeClimate(raw){
 const original=String(raw||'').trim();
 const s=original.toLowerCase();
 if(/n[eé]voa|neblina|nevoeiro/.test(s))return {label:'Neblina / Nevoeiro',key:'neblina',emoji:'🌫️'};
 if(/chuva|chuvos|chuvis|garoa|tempestad/.test(s))return {label:'Chuva / Chuvisco',key:'chuva',emoji:'🌧️'};
 if(/parcial|sol entre nuvens|vari[aá]vel/.test(s))return {label:'Parcialmente nublado',key:'parcial',emoji:'⛅'};
 if(/nublad|encobert/.test(s))return {label:'Nublado',key:'nublado',emoji:'☁️'};
 if(/ensolar|aberto|sol/.test(s))return {label:'Ensolarado',key:'ensolarado',emoji:'☀️'};
 return {label:original||'Outro',key:'outro',emoji:'🌤️'};
}
function renderClimate(unit,month){
 $('climateMonthLabel').textContent=mm(month);
 const days=solarWeatherRecords(D,unit,month);
 const climateChart=$('climateChart');
 const climateMetrics=$('climateMetrics');
 const climateInsight=$('climateInsight');
 if(!days.length){
  $('climateSummary').textContent='Os dados diários de clima ainda não estão disponíveis no cache do painel.';
  climateInsight.textContent='SEM DADOS CLIMÁTICOS PROCESSADOS';
  climateMetrics.innerHTML='';
  climateChart.innerHTML='';
  $('climateNote').textContent='A planilha SOLARMAN possui a linha Clima; é necessário exportá-la no processamento para transformar os dias em indicadores visuais.';
  return;
 }
 const grouped=new Map();
 let productionTotal=0,productionDays=0;
 for(const d of days){
   const info=normalizeClimate(d.weather);
   if(!grouped.has(info.label))grouped.set(info.label,{label:info.label,key:info.key,emoji:info.emoji,count:0,productionTotal:0,productionDays:0});
   const g=grouped.get(info.label);
   g.count++;
   if(d.production!=null&&Number.isFinite(Number(d.production))){g.productionTotal+=Number(d.production);g.productionDays++;productionTotal+=Number(d.production);productionDays++;}
 }
 const items=[...grouped.values()].sort((a,b)=>b.count-a.count||a.label.localeCompare(b.label,'pt-BR'));
 const totalDays=days.length;
 const dominant=items[0];
 const dominantPct=Math.round(dominant.count/totalDays*1000)/10;
 const productionAverage=productionDays?productionTotal/productionDays:null;
 let verdict='CLIMA DIVERSIFICADO NO MÊS';
 if(dominant.count===totalDays) verdict='TODOS OS DIAS REGISTRADOS: '+dominant.label.toUpperCase();
 else if(dominant.count/totalDays>=0.7) verdict='MÊS PREDOMINANTEMENTE '+dominant.label.toUpperCase();
 else if(dominant.count/totalDays>=0.5) verdict='MÊS MAJORITARIAMENTE '+dominant.label.toUpperCase();
 climateInsight.textContent=dominant.emoji+' '+verdict;
 const calendarDays=new Date(Number(month.slice(0,4)),Number(month.slice(5,7)),0).getDate();
 $('climateSummary').textContent=totalDays+' de '+calendarDays+' dias registrados · '+fmt(dominantPct)+'% dos registros: '+dominant.label+'.';
 climateMetrics.innerHTML=[
   '<div class="climateMetric"><span>📅 Dias monitorados</span><strong>'+qty(totalDays)+' / '+qty(calendarDays)+'</strong><small>Com clima registrado</small></div>',
   '<div class="climateMetric"><span>'+dominant.emoji+' Clima dominante</span><strong>'+esc(dominant.label)+'</strong><small>'+qty(dominant.count)+' dias · '+fmt(dominantPct)+'%</small></div>',
   '<div class="climateMetric"><span>⚡ Geração média/dia</span><strong>'+(productionAverage==null?'—':fmt(productionAverage)+' kWh')+'</strong><small>Média diária com base nos dias com produção registrada</small></div>'
 ].join('');
 climateChart.innerHTML=items.map(item=>{
   const pct=item.count/totalDays*100;
   const avg=item.productionDays?item.productionTotal/item.productionDays:null;
   return '<div class="climateBarRow"><div class="climateBarHead"><span class="climateBarLabel">'+item.emoji+' '+esc(item.label)+'</span><span class="climateBarMeta">'+qty(item.count)+' dia(s) · '+fmt(pct)+'%'+(avg==null?'':' · média '+fmt(avg)+' kWh')+'</span></div><div class="climateBarTrack"><div class="climateBarFill '+esc(item.key)+'" style="width:'+Math.max(4,pct)+'%"></div></div></div>';
 }).join('');
 $('climateNote').textContent='Clima conforme SOLARMAN. Menor geração em dias de chuva ou neblina é compatível com menor irradiância, mas não confirma a causa isoladamente.';
}
const GENERATORS=['TNT / Academia','STUK','SOUZA 747','SOUZA 747 LJ2'];
function refreshOptions(){
 const old=$('unit').value,available=new Set(D.units||[]);
 const generators=GENERATORS.filter(x=>available.has(x)||(D.enelSummary||[]).some(r=>r.unit===x)||(D.solarMonthly||[]).some(r=>r.unit===x));
 const units=['GERAL',...generators];
 $('unit').innerHTML=units.map(x=>`<option value="${esc(x)}">${esc(x)}</option>`).join('');
 $('unit').value=units.includes(old)?old:'GERAL';
 refreshMonths();refreshYears();
}
function refreshMonths(){
 const u=$('unit').value,old=$('month').value,units=u==='GERAL'?GENERATORS:[u];
 let all=[
  ...(D.enelSummary||[]).filter(x=>units.includes(x.unit)).map(x=>String(x.month||'').slice(0,7)),
  ...(D.solarMonthly||[]).filter(x=>units.includes(x.unit)).map(x=>x.month),
  ...(D.autoReadings||[]).filter(x=>units.includes(x.unit)).map(x=>String(x.date||'').slice(0,7))
 ].filter(x=>/^\d{4}-\d\d$/.test(x));
 all=[...new Set(all)].sort();
 if(u==='GERAL'){
   $('month').innerHTML='<option value="GERAL">GERAL</option>'+all.map(x=>`<option value="${x}">${mm(x)}</option>`).join('');
   $('month').value=(old==='GERAL'||!old||!all.includes(old))?'GERAL':old;
 }else{
   $('month').innerHTML=all.map(x=>`<option value="${x}">${mm(x)}</option>`).join('');
   $('month').value=all.includes(old)?old:(all.at(-1)||'');
 }
}
function refreshYears(){
 const u=$('unit').value,old=$('year').value,units=u==='GERAL'?GENERATORS:[u];
 const dates=[
  ...(D.enelSummary||[]).filter(x=>units.includes(x.unit)).map(x=>x.month),
  ...(D.solarMonthly||[]).filter(x=>units.includes(x.unit)).map(x=>x.month),
  ...(D.autoReadings||[]).filter(x=>units.includes(x.unit)).map(x=>x.date)
 ];
 const years=[...new Set(dates.map(x=>String(x||'').slice(0,4)).filter(x=>/^\d{4}$/.test(x)))].sort();
 $('year').innerHTML=years.map(y=>`<option value="${y}">${y}</option>`).join('');
 const selected=($('month').value||'').slice(0,4);
 $('year').value=years.includes(old)?old:(years.includes(selected)?selected:(years.at(-1)||''));
}
function renderSouzaConsumption(year){
 const panel=$('consumerPanel'),chart=$('consumerChart'),legend=$('consumerLegend');
 if(!panel||!chart||!legend)return;
 const show=$('unit').value==='SOUZA 747';
 panel.classList.toggle('hidden',!show);
 if(!show)return;
 const consumers=['SOUZA 747','SOUZA 1512','SOUZA 1512 CS2','TUIUTI 680'];
 const palette=['#7bb0ff','#d59cff','#57d7b3','#ff9b72'];
 const months=['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
 const monthKey=i=>year+'-'+String(i+1).padStart(2,'0');
 const series=consumers.map((unit,idx)=>({unit,color:palette[idx],values:Array.from({length:12},(_,i)=>{
   const row=(D.enelSummary||[]).find(x=>x.unit===unit&&String(x.month||'').slice(0,7)===monthKey(i));
   return row?.consumed==null?null:Number(row.consumed);
 })}));
 const all=series.flatMap(s=>s.values).filter(v=>v!==null&&Number.isFinite(v));
 legend.innerHTML=series.map(s=>`<span><i style="background:${s.color}"></i>${esc(s.unit)}</span>`).join('');
 if(!year||!all.length){chart.innerHTML='<div class="chartEmpty">Sem dados de consumo das contas consumidoras neste ano.</div>';return;}
 const mx=Math.max(1,...all),top=18,base=215,plot=base-top,left=56,right=742,step=(right-left)/11;
 let svg='<svg viewBox="0 0 760 250" role="img" aria-label="Consumo mensal das contas consumidoras Souza" preserveAspectRatio="xMidYMid meet">';
 for(let t=0;t<=4;t++){
   const val=mx*t/4,y=base-plot*t/4;
   svg+=`<line x1="${left}" y1="${y}" x2="${right}" y2="${y}" stroke="#405a77" stroke-width="1"/><text x="${left-8}" y="${y+4}" fill="#cfe0f4" font-size="11" text-anchor="end">${esc(Math.round(val).toLocaleString('pt-BR'))}</text>`;
 }
 months.forEach((m,i)=>{const x=left+i*step;svg+=`<text x="${x}" y="239" fill="#d9e8f8" font-size="11" text-anchor="middle">${m}</text>`;});
 for(const s of series){
   let prev=null;
   s.values.forEach((v,i)=>{
     if(v===null||!Number.isFinite(v)){prev=null;return;}
     const x=left+i*step,y=base-(v/mx*plot);
     if(prev)svg+=`<line x1="${prev.x}" y1="${prev.y}" x2="${x}" y2="${y}" stroke="${s.color}" stroke-width="3" stroke-linecap="round"/>`;
     svg+=`<circle cx="${x}" cy="${y}" r="4.5" fill="${s.color}" stroke="#0d1726" stroke-width="2"><title>${esc(s.unit+' · '+months[i]+' '+year+': '+fmt(v)+' kWh consumidos')}</title></circle>`;
     prev={x,y};
   });
 }
 svg+='</svg>';
 chart.innerHTML=svg;
}


function renderGeneralEvolution(){
 const year=$('year').value;
 const selectedMonth=(evolutionMonthOverride&&String(evolutionMonthOverride).startsWith(year+'-'))?evolutionMonthOverride:null;
 $('evolutionCompany').textContent='GERAL · GERADORAS';
 $('companyQuick').innerHTML='';
 $('evolutionSubtitle').textContent=year?'Janeiro a dezembro de '+year+' · consolidado das geradoras':'Sem histórico disponível';
 if(!year){$('monthlyChart').innerHTML='<div class="chartEmpty">Sem histórico mensal disponível.</div>';return;}
 const monthKey=i=>year+'-'+String(i+1).padStart(2,'0');
 const en=Array.from({length:12},(_,i)=>{const rows=(D.enelSummary||[]).filter(x=>GENERATORS.includes(x.unit)&&String(x.month||'').slice(0,7)===monthKey(i));return rows.length?sum(rows.map(x=>x.injected)):null});
 const so=Array.from({length:12},(_,i)=>{const rows=(D.solarMonthly||[]).filter(x=>GENERATORS.includes(x.unit)&&x.month===monthKey(i));return rows.length?sum(rows.map(x=>x.production)):null});
 const au=Array.from({length:12},(_,i)=>{const rows=(D.autoIntervals||[]).filter(x=>GENERATORS.includes(x.unit)&&String(x.end||'').slice(0,7)===monthKey(i)&&x.manualInjected!=null);return rows.length?sum(rows.map(x=>x.manualInjected)):null});
 const sumPresent=a=>{const v=a.filter(x=>x!==null&&Number.isFinite(Number(x)));return v.length?sum(v):null};
 let enelValue,solarValue,autoValue,detailText,labelText;
 if(selectedMonth){
   const idx=Number(selectedMonth.slice(5,7))-1;
   enelValue=en[idx];solarValue=so[idx];autoValue=au[idx];labelText=mm(selectedMonth);detailText='Visão consolidada das três geradoras nesta competência';
 }else{
   enelValue=sumPresent(en);solarValue=sumPresent(so);autoValue=sumPresent(au);labelText='ANO '+year;detailText='Acumulado anual das três geradoras';
 }
 $('enelMonthLabel').textContent=labelText;$('enelMonthValue').textContent=enelValue==null?'Sem dado':fmt(enelValue)+' kWh';
 const enelCard=document.querySelector('#evolucao .sourceDetail.enelDetail');enelCard.classList.remove('readingFailed','readingExecuted','readingEstimated');
 const oldAlert=enelCard.querySelector('.enelReadingAlert');if(oldAlert)oldAlert.remove();
 const alert=document.createElement('div');alert.className='enelReadingAlert';alert.style.background='#334a65';alert.style.color='#dcecff';alert.textContent='VISÃO GERAL · SOMA DAS GERADORAS';$('enelMonthValue').insertAdjacentElement('afterend',alert);
 $('enelMonthDetails').textContent=detailText;
 $('evolutionBillValue').textContent='Faturas individuais disponíveis ao filtrar a geradora';
 $('solarMonthLabel').textContent=labelText;$('solarMonthValue').textContent=solarValue==null?'Sem dado':fmt(solarValue)+' kWh';$('solarMonthDetails').textContent=selectedMonth?'Soma da produção SOLARMAN das geradoras no mês':'Produção SOLARMAN acumulada no ano';
 $('autoCardMonthLabel').textContent=labelText;$('autoMonthCardValue').textContent=autoValue==null?'Sem apuração':fmt(autoValue)+' kWh';$('autoCardPeriod').textContent=selectedMonth?'Intervalos encerrados nesta competência':'Soma dos intervalos físicos encerrados no ano';$('autoMonthCard').disabled=true;$('autoCardToggleHint').textContent='Selecione uma geradora para detalhes 103 / 003';
 $('climateMonthLabel').textContent=selectedMonth?mm(selectedMonth):year;$('climateSummary').textContent='Selecione TNT / Academia, STUK ou SOUZA 747 para analisar o clima da planta.';$('climateInsight').textContent='VISÃO GERAL';$('climateMetrics').innerHTML='';$('climateChart').innerHTML='';$('climateNote').textContent='O clima permanece por geradora para não misturar plantas diferentes.';
 const values=[...en,...so,...au].filter(v=>v!==null&&Number.isFinite(Number(v))).map(Number),months=['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
 if(!values.length){$('monthlyChart').innerHTML='<div class="chartEmpty">Não há valores mensais disponíveis neste ano.</div>';}else{
  const mx=Math.max(1,...values),top=20,base=235,plot=base-top,block=57,start=58;let svg='<svg viewBox="0 0 755 275" role="img" aria-label="Visão geral mensal das geradoras" preserveAspectRatio="xMidYMid meet">';
  for(let t=0;t<=4;t++){const val=mx*t/4,y=base-plot*t/4;svg+=`<line x1="54" y1="${y}" x2="746" y2="${y}" stroke="#47617d" stroke-width="1"/><text x="46" y="${y+4}" fill="#d4e5f7" font-size="12" text-anchor="end">${esc(Math.round(val).toLocaleString('pt-BR'))}</text>`;}
  for(let i=0;i<12;i++){const x=start+i*block,month=monthKey(i),selected=selectedMonth===month;svg+=`<rect data-month="${month}" role="button" tabindex="0" aria-label="Consultar ${months[i]} de ${year}" x="${x-6}" y="11" width="53" height="233" rx="6" fill="${selected?'#70a8ff':'transparent'}" fill-opacity="${selected?'.12':'0'}" stroke="${selected?'#6eaeff':'none'}" stroke-width="1" stroke-opacity=".5"/>`;for(const [value,offset,color,source] of [[en[i],0,'#ffc163','ENEL total'],[so[i],15,'#5c9fff','SOLARMAN total'],[au[i],30,'#48d6b2','AUTO-LEITURA total']]){if(value===null)continue;const h=Math.max(Number(value)>0?2:0,Math.max(0,Number(value)/mx*plot));svg+=`<rect x="${x+offset}" y="${base-h}" width="13" height="${h}" rx="2" fill="${color}" style="pointer-events:none"><title>${esc(months[i]+' '+year+' · '+source+': '+fmt(value)+' kWh')}</title></rect>`;}svg+=`<text x="${x+20}" y="257" text-anchor="middle" fill="#e1efff" font-size="13">${months[i]}</text>`;}svg+='</svg>';$('monthlyChart').innerHTML=svg;
 }
 $('intervalChart').innerHTML='<div class="chartEmpty">Selecione uma geradora para consultar as leituras físicas.</div>';
 $('autoReadingDetail').textContent='Visão geral: detalhes 103 / 003 aparecem após selecionar uma geradora.';
 $('intervalAudit').innerHTML='<div class="auditBlank">Selecione uma geradora para comparar AUTO-LEITURA × SOLARMAN no mesmo intervalo.</div>';
 const consumerPanel=$('consumerPanel');if(consumerPanel)consumerPanel.classList.add('hidden');
 $('evolutionFooter').textContent='Último processamento: '+(D.generatedAt?new Date(D.generatedAt).toLocaleString('pt-BR'):'—')+' · Visão geral agregada das três geradoras. Clique em um mês para recortar a análise.';
}
function renderEvolution(){
 if(!D)return;
 const u=$('unit').value,year=$('year').value;
 if(u==='GERAL'){renderGeneralEvolution();return;}
 const availableMonths=[...new Set([
  ...(D.enelSummary||[]).filter(x=>x.unit===u&&String(x.month||'').startsWith(year+'-')).map(x=>String(x.month).slice(0,7)),
  ...(D.solarMonthly||[]).filter(x=>x.unit===u&&String(x.month||'').startsWith(year+'-')).map(x=>String(x.month).slice(0,7)),
  ...(D.autoReadings||[]).filter(x=>x.unit===u&&String(x.date||'').startsWith(year+'-')).map(x=>String(x.date).slice(0,7))
 ])].sort();
 const selectedMonth=(evolutionMonthOverride&&String(evolutionMonthOverride).startsWith(year+'-'))
  ?evolutionMonthOverride
  :(availableMonths.at(-1)||null);
 if(!selectedMonth){
  $('evolutionCompany').textContent=u;
  $('evolutionSubtitle').textContent=year?'Janeiro a dezembro de '+year:'Sem histórico disponível';
  $('monthlyChart').innerHTML='<div class="chartEmpty">Não há dados mensais disponíveis para esta geradora neste ano.</div>';
  $('consumerPanel')?.classList.add('hidden');
  return;
 }
 const enel=D.enelSummary.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===selectedMonth);
 const enelPeriod=D.enelDetail.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===selectedMonth);
 const solar=D.solarMonthly.find(x=>x.unit===u&&x.month===selectedMonth);
 $('evolutionCompany').textContent=u;
 $('companyQuick').innerHTML='';
 $('evolutionSubtitle').textContent=year?'Janeiro a dezembro de '+year:'Sem histórico disponível';
 $('enelMonthLabel').textContent=mm(selectedMonth);
 $('enelMonthValue').textContent=enel?.injected==null?'Sem dado':fmt(enel.injected)+' kWh';
 const enelStatus=String(enel?.status||enelPeriod?.status||'').trim();
 const enelDates=enelPeriod?.start&&enelPeriod?.end?br(enelPeriod.start)+' a '+br(enelPeriod.end):'Ciclo não informado';
 const reading=enelReadingClassification(enelStatus,Boolean(enel||enelPeriod));
 const enelCard=document.querySelector('#evolucao .sourceDetail.enelDetail');
 enelCard.classList.toggle('readingFailed',reading.kind==='failed');
 enelCard.classList.toggle('readingExecuted',reading.kind==='executed');
 enelCard.classList.toggle('readingEstimated',reading.kind==='estimated');
 const enelAlert=enelCard.querySelector('.enelReadingAlert');
 if(enelAlert)enelAlert.remove();
 const alert=document.createElement('div');
 alert.className='enelReadingAlert'+(reading.kind==='executed'?' ok':reading.kind==='estimated'?' estimated':'');
 alert.textContent=reading.message;
 if(reading.kind==='unknown'){
  alert.style.background='#334a65';
  alert.style.color='#dcecff';
 }
 $('enelMonthValue').insertAdjacentElement('afterend',alert);
 $('enelMonthDetails').textContent=enel?'Período: '+enelDates+(enelStatus?' · '+enelStatus:''):'Sem fatura desta competência';
 const amount=enel?.value;
 $('evolutionBillValue').textContent=amount==null||!Number.isFinite(Number(amount))?'Fatura: sem valor':'Fatura: '+Number(amount).toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
 $('solarMonthLabel').textContent=mm(selectedMonth);
 const solarLinked=/TNT \/ Academia|STUK|SOUZA 747/i.test(u);
 $('solarMonthValue').textContent=solar?.production==null?(solarLinked?'Sem dado':'Não vinculado'):fmt(solar.production)+' kWh';
 $('solarMonthDetails').textContent=solar?.production!=null?'Produção do mês · dados disponíveis':(solarLinked?'Sem produção processada para este mês':'Esta unidade não possui planta SOLARMAN vinculada ao painel');
 const monthAutoIntervals=(D.autoIntervals||[]).filter(x=>x.unit===u&&String(x.end||'').slice(0,7)===selectedMonth&&x.manualInjected!=null).sort((a,b)=>String(a.end).localeCompare(String(b.end)));
 const monthAuto=monthAutoIntervals.at(-1)||null;
 $('autoCardMonthLabel').textContent=mm(selectedMonth);
 $('autoMonthCardValue').textContent=monthAuto?fmt(monthAuto.manualInjected)+' kWh':'Sem apuração';
 $('autoCardPeriod').textContent=monthAuto?br(monthAuto.start)+' a '+br(monthAuto.end):'Nenhum intervalo concluído';
 $('autoMonthCard').disabled=!monthAuto;
 $('autoMonthCard').setAttribute('aria-expanded',String(autoDetailsOpen&&Boolean(monthAuto)));
 $('autoCardToggleHint').textContent=autoDetailsOpen&&monthAuto?'Ocultar detalhes 103 / 003 ▴':'Ver detalhes 103 / 003 ▾';

 renderClimate(u,selectedMonth);
 if(!year){
   $('monthlyChart').innerHTML='<div class="chartEmpty">Sem histórico mensal disponível.</div>';
   $('intervalChart').innerHTML='<div class="chartEmpty">Sem histórico de AUTO-LEITURA.</div>';
   $('autoReadingDetail').textContent='Nenhum registro disponível';
   showIntervalAudit(null);
   return;
 }
 // AUTO-LEITURA: exibe a energia apurada no mês em que termina o intervalo físico.
 // Não redistribui a energia para meses anteriores nem converte ausência em zero.
 const monthKey=i=>year+'-'+String(i+1).padStart(2,'0');
 const enelRecords=Array.from({length:12},(_,i)=>D.enelSummary.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===monthKey(i))||null);
 const enelDetails=Array.from({length:12},(_,i)=>D.enelDetail.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===monthKey(i))||null);
 const en=enelRecords.map(x=>x?.injected??null);
 const so=Array.from({length:12},(_,i)=>D.solarMonthly.find(x=>x.unit===u&&x.month===monthKey(i))?.production??null);
 const au=Array.from({length:12},(_,i)=>{
   const month=monthKey(i);
   const intervals=(D.autoIntervals||[]).filter(x=>x.unit===u&&String(x.end||'').slice(0,7)===month&&x.manualInjected!=null&&Number.isFinite(Number(x.manualInjected)));
   if(intervals.length)return sum(intervals.map(x=>x.manualInjected));
   // Só usa cálculo de leitura quando não existe intervalo calculado para o mês.
   const readings=(D.autoReadings||[]).filter(x=>x.unit===u&&String(x.date||'').slice(0,7)===month&&x.injectedCalc!=null&&Number.isFinite(Number(x.injectedCalc)));
   return readings.length?sum(readings.map(x=>x.injectedCalc)):null;
 });
 const values=[...en,...so,...au].filter(v=>v!==null&&Number.isFinite(Number(v))).map(Number);
 const months=['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
 if(!values.length){const hasEnelRecords=enelRecords.some(Boolean);$('monthlyChart').innerHTML='<div class="chartEmpty">'+(hasEnelRecords?'Há faturas ENEL neste ano, porém sem energia injetada registrada para compor este gráfico. Consulte o Resumo/Detalhes técnicos para consumo, valor e status da leitura.':'Não há valores mensais disponíveis para esta unidade neste ano.')+'</div>';}else{
   const mx=Math.max(1,...values),top=20,base=235,plot=base-top,block=57,start=58;
   let svg='<svg viewBox="0 0 755 275" role="img" aria-label="Gráfico mensal ENEL, SOLARMAN e AUTO-LEITURA" preserveAspectRatio="xMidYMid meet">';
   for(let t=0;t<=4;t++){
     const val=mx*t/4,y=base-plot*t/4;
     svg+=`<line x1="54" y1="${y}" x2="746" y2="${y}" stroke="#47617d" stroke-width="1"/><text x="46" y="${y+4}" fill="#d4e5f7" font-size="12" text-anchor="end">${esc(Math.round(val).toLocaleString('pt-BR'))}</text>`;
   }
   for(let i=0;i<12;i++){
     const x=start+i*block,month=monthKey(i),selected=selectedMonth===month;
     const enelStatus=String(enelRecords[i]?.status||enelDetails[i]?.status||'').trim();
     const semLeitura=Boolean(enelRecords[i]||enelDetails[i])&&enelReadingNotExecuted(enelStatus);
     const tipoFaturamento=String(enelRecords[i]?.type||enelDetails[i]?.type||'').trim().toUpperCase();

     svg+=`<rect data-month="${month}" role="button" tabindex="0" aria-label="Consultar ${months[i]} de ${year}${semLeitura?' · ENEL sem leitura':''}" x="${x-6}" y="11" width="53" height="233" rx="6" fill="${semLeitura?'#ff5967':selected?'#70a8ff':'transparent'}" fill-opacity="${semLeitura?'.08':selected?'.12':'0'}" stroke="${semLeitura?'#ff5967':selected?'#6eaeff':'none'}" stroke-width="${semLeitura?'2':'1'}" stroke-opacity=".7"/>`;

     if(semLeitura)svg+=`<text x="${x+20}" y="22" text-anchor="middle" fill="#ff7d87" font-weight="850" font-size="6" style="pointer-events:none">SEM LEITURA</text>`;
     if(tipoFaturamento)svg+=`<text x="${x+20}" y="${semLeitura?33:22}" text-anchor="middle" fill="${tipoFaturamento==='MED'?'#ffbe62':tipoFaturamento==='LID'?'#65e4b7':'#b8cbe1'}" font-weight="900" font-size="9" style="pointer-events:none">${esc(tipoFaturamento)}</text>`;

     for(const [value,offset,color,source] of [[en[i],0,semLeitura?'#ff5967':'#ffc163','ENEL'],[so[i],15,'#5c9fff','SOLARMAN'],[au[i],30,'#48d6b2','AUTO-LEITURA']]){
       if(value===null)continue;
       const height=Math.max(Number(value)>0?2:0,Math.max(0,Number(value)/mx*plot));
       svg+=`<rect data-month="${month}" x="${x+offset}" y="${base-height}" width="13" height="${height}" rx="2" fill="${color}" style="pointer-events:none"><title>${esc(months[i]+' '+year+' · '+source+': '+fmt(value)+' kWh'+(source==='ENEL'&&semLeitura?' · LEITURA NÃO EXECUTADA':'')+(source==='AUTO-LEITURA'?' (intervalo encerrado neste mês)':''))}</title></rect>`;
     }

     svg+=`<text x="${x+20}" y="257" text-anchor="middle" fill="${semLeitura?'#ff7d87':'#e1efff'}" font-weight="${semLeitura?'850':'400'}" font-size="13" style="pointer-events:none">${months[i]}</text>`;
   }
   svg+='</svg>';$('monthlyChart').innerHTML=svg;
 }
 // Exibe APENAS os registros datados no mês clicado no gráfico.
 // O histórico completo permanece disponível somente para localizar a leitura anterior.
 const history=(D.autoReadings||[]).filter(x=>x.unit===u)
   .sort((a,b)=>String(a.date||'').localeCompare(String(b.date||'')));
 const readings=history.filter(x=>String(x.date||'').slice(0,7)===selectedMonth);
 const readingKey=x=>String(x.meter||'')+'|'+String(x.date||'');
 const selectedReading=readings.find(x=>readingKey(x)===selectedAutoReadingKey)||(autoDetailsOpen?readings.at(-1):null);
 const auditReading=selectedReading||readings.at(-1)||null;
 // A conciliação usa a soma diária da mesma unidade no período (início, fim].
 
function showIntervalAudit(reading) {
    const root = $('intervalAudit');

    if (!reading) {
        root.innerHTML = '<div class="auditBlank">Sem auto-leitura para comparar neste mês.</div>';
        return;
    }

    const interval = (D.autoIntervals || []).find(i =>
        i.unit === u &&
        String(i.meter || '') === String(reading.meter || '') &&
        String(i.end || '') === String(reading.date || '')
    );

    if (!interval || interval.manualInjected == null || !interval.start || !interval.end) {
        root.innerHTML = '<div class="auditBlank">Aguardando duas leituras válidas do medidor.</div>';
        return;
    }

    const start = String(interval.start).slice(0, 10);
    const end = String(interval.end).slice(0, 10);

    const solar = interval.solarSameInterval == null
        ? null
        : Number(interval.solarSameInterval);

    const auto = Number(interval.manualInjected);

    const diff = solar == null || !Number.isFinite(solar)
        ? null
        : auto - solar;

    const percent = diff != null && solar > 0
        ? (diff / solar) * 100
        : null;

    root.innerHTML =
        '<div class="auditMiniPeriod">' +
            esc(br(start)) + ' — ' + esc(br(end)) + ' · mesmo intervalo' +
        '</div>' +

        '<div class="auditPair">' +
            '<div>' +
                '<span>🟢 AUTO-LEITURA 103</span>' +
                '<strong>' + fmt(auto) + ' <small>kWh</small></strong>' +
            '</div>' +
            '<div>' +
                '<span>☀️ SOLARMAN</span>' +
                '<strong>' + (
                    solar == null
                        ? 'Sem dado'
                        : fmt(solar) + ' <small>kWh</small>'
                ) + '</strong>' +
            '</div>' +
        '</div>' +

        '<div class="auditDelta">' +
            '<span>⚖️ DIFERENÇA ENTRE AS FONTES</span>' +
            '<strong>' + (
                diff == null
                    ? '—'
                    : (diff > 0 ? '+' : '') + fmt(diff) + ' kWh'
            ) + '</strong>' +
            '<b>' + (
                percent == null
                    ? ''
                    : fmt(Math.abs(percent)) + '%'
            ) + '</b>' +
        '</div>';
}



 // Usa a leitura anterior da planilha; em último caso, a última válida de meses anteriores.
 function previousReading(x){
   const prior=history.filter(p=>String(p.meter||'')===String(x.meter||'')&&String(p.date||'')<String(x.date||'')&&p.r103!=null).at(-1)||null;
   const n=x.r103Prev!=null&&Number.isFinite(Number(x.r103Prev))?Number(x.r103Prev):prior?Number(prior.r103):null;
   return {value:n,date:prior?.date||null};
 }
 function statusOf(x){
   const prior=previousReading(x),current=x.r103==null?null:Number(x.r103);
   const constant=x.constant==null?null:Number(x.constant);
   const delta=prior.value!=null&&current!=null?current-prior.value:null;
   const interval=(D.autoIntervals||[]).find(i=>i.unit===u&&String(i.meter||'')===String(x.meter||'')&&String(i.end||'')===String(x.date||''));
   if(current===null)return {prior,current,delta:null,energy:null,label:'Não realizada',reason:'Leitura 103 atual não informada nesta data. Não é possível calcular a diferença nem a energia injetada.',kind:'missing',constant};
   if(prior.value===null)return {prior,current,delta:null,energy:null,label:'Leitura inicial',reason:'Não há leitura 103 anterior. Este registro servirá de referência para a próxima medição.',kind:'baseline',constant};
   if(delta<0)return {prior,current,delta,energy:null,label:'Verificar leitura',reason:'Leitura atual menor que a anterior. Confira o medidor antes de calcular.',kind:'missing',constant};
   if(constant===null||!Number.isFinite(constant)||constant<=0)return {prior,current,delta,energy:null,label:'Sem constante',reason:'Constante do medidor ausente ou inválida. Não é possível calcular os kWh.',kind:'missing',constant};
   const energy=interval?.manualInjected!=null?Number(interval.manualInjected):x.injectedCalc!=null?Number(x.injectedCalc):delta*constant;
   return {prior,current,delta,energy,label:fmt(energy)+' kWh',reason:'Energia apurada desde a leitura anterior ('+br(prior.date)+'), não necessariamente apenas neste mês.',kind:'calculated',constant};
 }
 if(!readings.length){
   selectedAutoReadingKey=null;
   showIntervalAudit(null);
   
   $('autoResultCard').classList.add('isHidden');
   $('intervalChart').innerHTML='<div class="autoMonthEmpty"><b>Sem AUTO-LEITURA em '+mm(selectedMonth)+'</b>Nenhum registro do medidor foi feito neste mês. Isso não significa energia injetada igual a zero.</div>';
   $('autoReadingDetail').innerHTML='<div class="readingReason">Não há leitura atual ou cálculo disponível para '+mm(selectedMonth)+'. Selecione agosto, setembro ou outubro (quando houver registro) para consultar a medição correspondente.</div>';
 }else if(!selectedReading){
   selectedAutoReadingKey=null;
   showIntervalAudit(auditReading);
   
   $('autoResultCard').classList.add('isHidden');
   $('intervalChart').innerHTML=readings.map(x=>{
     const v=statusOf(x),key=readingKey(x),selected=key===selectedAutoReadingKey;
     const last=v.prior.value==null?'—':fmt(v.prior.value),now=v.current==null?'Não realizada':fmt(v.current);
     return `<div class="intervalRow autoReadingRow ${selected?'intervalSelected':''} ${v.kind}" data-reading-key="${esc(key)}" role="button" tabindex="0" aria-pressed="${selected}" aria-label="${br(x.date)}: anterior ${last}, atual ${now}"><div class="intervalLine"><span><b>${br(x.date)}</b><small>Anterior: ${last} → Atual: ${now}</small></span><span class="intervalValue">${esc(v.label)}</span></div></div>`;
   }).join('');
   $('autoReadingDetail').innerHTML='<div class="readingReason">Clique em uma das auto-leituras acima para abrir os detalhes completos dos registradores 103 e 003.</div>';
 }else{
   selectedAutoReadingKey=readingKey(selectedReading);
   showIntervalAudit(auditReading);
   
   $('autoResultCard').classList.toggle('isHidden',!autoDetailsOpen);
   const st=statusOf(selectedReading);
   const field=(name,value,cls='')=>`<div class="readingMetric ${cls}"><span>${name}</span><strong>${value}</strong></div>`;
   // Registro 003: consumo físico, separado do registro 103 de injeção.
   // Não considera ausência de dado como zero e não mistura intervalos.
   const prior003=history.filter(p=>String(p.meter||'')===String(selectedReading.meter||'')&&String(p.date||'')<String(selectedReading.date||'')&&p.r003!=null).at(-1)||null;
   const prev003=selectedReading.r003Prev!=null&&Number.isFinite(Number(selectedReading.r003Prev))?Number(selectedReading.r003Prev):prior003?Number(prior003.r003):null;
   const now003=selectedReading.r003==null||!Number.isFinite(Number(selectedReading.r003))?null:Number(selectedReading.r003);
   const delta003=prev003!=null&&now003!=null&&now003>=prev003?now003-prev003:null;
   const energy003=delta003!=null&&st.constant!=null&&Number.isFinite(st.constant)&&st.constant>0?delta003*st.constant:null;
   $('autoReadingDetail').innerHTML=`<div class="readingMetrics">
     ${field('Data da auto-leitura',br(selectedReading.date))}
     ${field('Constante do medidor',st.constant==null?'—':fmt(st.constant))}
     <div class="readingGroupTitle">REGISTRO 103 · ENERGIA INJETADA NA REDE</div>
     ${field('103 · Leitura anterior',st.prior.value==null?'—':fmt(st.prior.value))}
     ${field('103 · Leitura atual',st.current==null?'Não realizada':fmt(st.current))}
     ${field('103 · Diferença',st.delta==null?'—':fmt(st.delta))}
     ${field('103 · Energia injetada',st.energy==null?'Não calculada':fmt(st.energy)+' kWh')}
     <div class="readingGroupTitle consumption">REGISTRO 003 · ENERGIA CONSUMIDA DA REDE</div>
     ${field('003 · Leitura anterior',prev003==null?'—':fmt(prev003),'consumption')}
     ${field('003 · Leitura atual',now003==null?'Não informada':fmt(now003),'consumption')}
     ${field('003 · Diferença',delta003==null?'—':fmt(delta003),'consumption')}
     ${field('003 · Energia consumida',energy003==null?'Não calculada':fmt(energy003)+' kWh','consumption')}
   </div><div class="readingReason ${st.kind}">${esc(st.reason)}</div><div class="readingReason">003: consumo calculado apenas entre duas leituras válidas do mesmo medidor, com a constante informada. 103 e 003 representam fluxos distintos.</div>`;
   $('intervalChart').innerHTML=readings.map(x=>{
     const v=statusOf(x),key=readingKey(x),selected=key===selectedAutoReadingKey;
     const last=v.prior.value==null?'—':fmt(v.prior.value),now=v.current==null?'Não realizada':fmt(v.current);
     return `<div class="intervalRow autoReadingRow ${selected?'intervalSelected':''} ${v.kind}" data-reading-key="${esc(key)}" role="button" tabindex="0" aria-pressed="${selected}" aria-label="${br(x.date)}: anterior ${last}, atual ${now}"><div class="intervalLine"><span><b>${br(x.date)}</b><small>Anterior: ${last} → Atual: ${now}</small></span><span class="intervalValue">${esc(v.label)}</span></div></div>`;
   }).join('');
 }
 renderSouzaConsumption(year);
 $('evolutionFooter').textContent='Último processamento: '+(D.generatedAt?new Date(D.generatedAt).toLocaleString('pt-BR'):'—')+' · A ENEL utiliza ciclos de faturamento; o SOLARMAN utiliza meses-calendário; a AUTO-LEITURA utiliza intervalos físicos.';
}
function kpi(name,value,color,subtitle){return `<article class="kpi ${color}"><div class="name">${name}</div><div class="number">${value===null?'—':qty(value)+' <span>kWh</span>'}</div><div class="detail">${esc(subtitle)}</div></article>`}

function renderGeneralSummary(){
 const m=$('month').value;
 const isAll=m==='GERAL';
 const years=[...new Set([
  ...(D.enelSummary||[]).filter(x=>GENERATORS.includes(x.unit)).map(x=>String(x.month||'').slice(0,4)),
  ...(D.solarMonthly||[]).filter(x=>GENERATORS.includes(x.unit)).map(x=>String(x.month||'').slice(0,4)),
  ...(D.autoIntervals||[]).filter(x=>GENERATORS.includes(x.unit)).map(x=>String(x.end||'').slice(0,4))
 ].filter(x=>/^\d{4}$/.test(x)))].sort();
 const year=years.at(-1)||String(new Date().getFullYear());
 const matchMonth=x=>isAll?String(x||'').startsWith(year+'-'):String(x||'').slice(0,7)===m;
 const enelRows=(D.enelSummary||[]).filter(x=>GENERATORS.includes(x.unit)&&matchMonth(x.month));
 const solarRows=(D.solarMonthly||[]).filter(x=>GENERATORS.includes(x.unit)&&matchMonth(x.month));
 const autoRows=(D.autoIntervals||[]).filter(x=>GENERATORS.includes(x.unit)&&matchMonth(x.end)&&x.manualInjected!=null);
 const enelVals=enelRows.map(x=>x.injected).filter(v=>v!=null&&Number.isFinite(Number(v)));
 const solarVals=solarRows.map(x=>x.production).filter(v=>v!=null&&Number.isFinite(Number(v)));
 const autoVals=autoRows.map(x=>x.manualInjected).filter(v=>v!=null&&Number.isFinite(Number(v)));
 const enelTotal=enelVals.length?sum(enelVals):null,solarTotal=solarVals.length?sum(solarVals):null,autoTotal=autoVals.length?sum(autoVals):null;
 const periodLabel=isAll?'Acumulado '+year:'Competência '+mm(m);
 $('heading').textContent='Visão geral das geradoras';$('period').textContent=periodLabel;
 $('kpis').innerHTML=kpi('ENEL · total injetado',enelTotal,'enel',isAll?'Soma das três geradoras em '+year:'Soma das geradoras com registro em '+mm(m))+kpi('SOLARMAN · produção total',solarTotal,'',isAll?'Produção acumulada das plantas geradoras em '+year:'Soma das plantas geradoras com dados em '+mm(m))+kpi('AUTO-LEITURA · total apurado',autoTotal,'auto',autoRows.length?(isAll?autoRows.length+' intervalo(s) concluído(s) em '+year:autoRows.length+' intervalo(s) encerrado(s) nesta competência'):(isAll?'Sem intervalos concluídos no ano':'Sem intervalos encerrados nesta competência'));
 const all=GENERATORS.map(name=>{
   const rows=(D.enelSummary||[]).filter(x=>x.unit===name&&matchMonth(x.month));
   const vals=rows.map(x=>x.injected).filter(v=>v!=null&&Number.isFinite(Number(v)));
   return {name,value:vals.length?sum(vals):null};
 }),max=Math.max(1,...all.map(x=>x.value||0));
 $('barsCaption').textContent=isAll?'Comparação acumulada das geradoras em '+year:'Comparação das unidades nesta competência';
 $('bars').innerHTML=all.map(x=>`<div class="barrow"><div class="barlabel">${esc(x.name)}</div><div class="track"><div class="fill" style="width:${x.value==null?0:Math.max(0,Math.min(100,100*x.value/max))}%"></div></div><div class="barvalue">${qty(x.value)}</div></div>`).join('');
 $('statusPeriod').textContent=isAll?'Geradoras · '+year:'Geradoras · '+mm(m);$('status').innerHTML=`<div class="status"><div class="mark">✓</div><div><strong>Visão consolidada</strong><p>${isAll?'Acumulado anual das três geradoras. Use a competência para recortar um mês específico.':'Comparação mensal das três geradoras. Volte para GERAL para enxergar o acumulado do ano.'}</p></div></div><div class="status"><div class="mark">◷</div><div><strong>Cobertura ENEL</strong><p>${isAll?new Set(enelRows.map(x=>x.unit)).size+' de '+GENERATORS.length+' geradora(s) com registros no ano':enelRows.length+' de '+GENERATORS.length+' geradora(s) com registro nesta competência'}.</p></div></div>`;
 $('technicalPeriods').innerHTML='<p><b>Visão geral selecionada.</b></p><p>Escolha uma geradora no filtro para consultar os períodos técnicos.</p>';$('technicalAudit').innerHTML='<p>Conciliações técnicas não são somadas entre medidores diferentes.</p>';$('enelTable').innerHTML='<p class="empty">Selecione uma geradora para visualizar as faturas.</p>';$('autoTable').innerHTML='<p class="empty">Selecione uma geradora para visualizar as AUTO-LEITURAS.</p>';
 $('sourceInfo').innerHTML=`<p><b>SOLARMAN:</b> ${(D.sources?.solarman?.files||[]).map(esc).join(' | ')||'Nenhum arquivo'}</p><p><b>ENEL:</b> ${esc(D.sources?.enel?.file||'—')}</p><p><b>AUTO-LEITURA:</b> ${esc(D.sources?.autoLeitura?.file||'—')}</p>`;
 renderEvolution();$('updated').textContent='Atualizado: '+new Date(D.generatedAt).toLocaleString('pt-BR');const warnings=D.warnings||[];$('warning').classList.toggle('hidden',!warnings.length);$('warning').textContent=warnings.join(' | ');
}
function render(){if(!D)return;const u=$('unit').value,m=$('month').value;if(!u)return;if(u==='GERAL'){renderGeneralSummary();return;}const en=D.enelSummary.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===m),solar=D.solarMonthly.find(x=>x.unit===u&&x.month===m),detail=D.enelDetail.find(x=>x.unit===u&&String(x.month||'').slice(0,7)===m);const allAuto=D.autoReadings.filter(x=>x.unit===u).sort((a,b)=>String(a.date).localeCompare(String(b.date)));const intervals=D.autoIntervals.filter(x=>x.unit===u&&x.manualInjected!=null).sort((a,b)=>String(a.end).localeCompare(String(b.end)));const ending=intervals.filter(x=>String(x.end||'').slice(0,7)===m);const recent=intervals.filter(x=>x.end&&x.end.slice(0,7)<=m).at(-1);const lastRead=allAuto.filter(x=>x.r103!=null&&x.date?.slice(0,7)<=m).at(-1);const autoThisMonth=ending.length?sum(ending.map(x=>x.manualInjected)):null;
$('heading').textContent='Empresa: '+u;$('period').textContent='Competência '+mm(m);
$('kpis').innerHTML=kpi('ENEL · injetada reconhecida',en?.injected??null,'enel','Competência '+mm(m))+kpi('SOLARMAN · energia produzida',solar?.production??null,'','Mês-calendário '+mm(m))+kpi('AUTO-LEITURA · energia apurada',autoThisMonth,'auto',ending.length?`Intervalo(s) encerrado(s) em ${mm(m)} · verificar datas`:'Sem intervalo concluído nesta competência');
const generatorUnits=['TNT / Academia','STUK','SOUZA 747','SOUZA 747 LJ2'];;const all=generatorUnits.map(name=>({name,value:D.enelSummary.find(x=>x.unit===name&&String(x.month||'').slice(0,7)===m)?.injected??null}));const max=Math.max(1,...all.map(x=>x.value||0));$('bars').innerHTML=all.map(x=>`<div class="barrow"><div class="barlabel">${esc(x.name)}</div><div class="track"><div class="fill" style="width:${x.value==null?0:Math.max(0,Math.min(100,100*x.value/max))}%"></div></div><div class="barvalue">${qty(x.value)}</div></div>`).join('')||'<p class="empty">Sem unidades nesta competência.</p>';
let title='',msg='',symbol='ⓘ';if(!en){title='Sem registro da ENEL';msg='Não há valor informado para '+mm(m)+'.';}else if(!ending.length){title='Auto-leitura pendente';msg=lastRead?'Última leitura válida: '+br(lastRead.date)+'. Não há intervalo encerrado nesta competência.':'Ainda não existe leitura física válida para esta unidade.';}else{title='Auto-leitura disponível';const end=ending.at(-1);msg='Último intervalo encerrado: '+br(end.start)+' a '+br(end.end)+'. Compare com a ENEL apenas após alinhar as datas.';symbol='✓';}
$('statusPeriod').textContent='Empresa '+u+' · '+mm(m);$('status').innerHTML=`<div class="status"><div class="mark">${symbol}</div><div><strong>${esc(title)}</strong><p>${esc(msg)}</p></div></div><div class="status"><div class="mark">◷</div><div><strong>Período ENEL</strong><p>${detail?.start&&detail?.end?br(detail.start)+' a '+br(detail.end):'Ciclo não informado para esta competência'}</p></div></div>`;
$('technicalPeriods').innerHTML=`<p><b>Empresa:</b> ${esc(u)}</p><p><b>Competência:</b> ${mm(m)}</p><p><b>ENEL:</b> ${br(detail?.start)} a ${br(detail?.end)}</p><p><b>SOLARMAN:</b> mês ${mm(m)} (dias efetivamente disponíveis)</p><p><b>AUTO-LEITURA:</b> ${recent?br(recent.start)+' a '+br(recent.end):'sem intervalo até a competência'}</p><p>As grandezas e períodos não são diretamente equivalentes.</p>`;
const audit=D.audits.find(x=>x.unit===u);$('technicalAudit').innerHTML=`<p><b>Última leitura 103 válida:</b> ${qty(lastRead?.r103)} (${br(lastRead?.date)})</p><p><b>Último intervalo apurado:</b> ${recent?qty(recent.manualInjected)+' kWh':'—'}</p>${audit?`<p><b>Conciliação ENEL × medidor:</b> ${qty(audit.physicalInjected)} kWh físicos desde ${br(audit.enelBaseDate)}.</p><p><b>Diferença bruta:</b> ${qty(audit.difference)} kWh — não é comprovação de erro de faturamento.</p>`:''}`;
const enRows=D.enelDetail.filter(x=>x.unit===u).sort((a,b)=>String(b.end).localeCompare(String(a.end)));$('enelTable').innerHTML=`<table><thead><tr><th>Mês</th><th>Período</th><th>Injetada</th></tr></thead><tbody>${enRows.map(x=>`<tr><td>${mm(x.month)}</td><td>${br(x.start)}–${br(x.end)}</td><td>${qty(x.injected)}</td></tr>`).join('')}</tbody></table>`;
$('autoTable').innerHTML=`<table><thead><tr><th>Data</th><th>Medidor</th><th>Registro 103</th><th>kWh intervalo</th></tr></thead><tbody>${allAuto.map(x=>`<tr><td>${br(x.date)}</td><td>${esc(x.meter)}</td><td>${qty(x.r103)}</td><td>${qty(x.injectedCalc)}</td></tr>`).join('')}</tbody></table>`;
$('sourceInfo').innerHTML=`<p><b>SOLARMAN:</b> ${(D.sources?.solarman?.files||[]).map(esc).join(' | ')||'Nenhum arquivo'}</p><p><b>ENEL:</b> ${esc(D.sources?.enel?.file||'—')}</p><p><b>AUTO-LEITURA:</b> ${esc(D.sources?.autoLeitura?.file||'—')}</p><p><b>Dados processados:</b> ${esc(D.generatedAt||'—')} · <b>Registros:</b> ${qty(D.counts?.enelMonths)} ENEL, ${qty(D.counts?.autoReadings)} auto-leituras.</p>`;
renderEvolution();$('updated').textContent='Atualizado: '+new Date(D.generatedAt).toLocaleString('pt-BR');const warnings=D.warnings||[];$('warning').classList.toggle('hidden',!warnings.length);$('warning').textContent=warnings.join(' | ');
}

function compareSelectedCompanies(){return [...document.querySelectorAll('.compareCompany:checked')].map(x=>x.value)}
function compareMonths(windowSize){
 const rows=(D?.enelSummary||[]).filter(r=>GENERATORS.includes(r.unit)&&r.month).map(r=>String(r.month).slice(0,7)).filter(x=>/^\d{4}-\d{2}$/.test(x));
 const latest=[...new Set(rows)].sort().at(-1);if(!latest)return [];
 const [y,m]=latest.split('-').map(Number),out=[];for(let i=windowSize-1;i>=0;i--){const d=new Date(y,m-1-i,1);out.push(d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0'))}return out;
}
function readingBadge(row){
 if(!row)return '<span class="readingBadge none">SEM DADO</span>';
 const type=String(row.type||'').toUpperCase();const status=String(row.status||'');
 if(enelReadingNotExecuted(status))return '<span class="readingBadge fail">SEM LEITURA</span>'+(type==='MED'?'<span class="readingBadge med">MED</span>':'');
 if(type==='MED')return '<span class="readingBadge med">MED</span>';
 if(type==='MIN')return '<span class="readingBadge min">MIN</span>';
 return '<span class="readingBadge ok">LEITURA OK</span>';
}
function gd2Prototype(unit,month){
 // V19 — somente valores expressamente informados nos relatórios prontos enviados pelo usuário.
 // Não calcula nem estima meses ausentes.
 const map={
  'TNT / Academia':{
    '2026-05':8189.25,
    '2026-06':3463.40,
    '2026-07':3312.49,
    '2026-08':2331.78,
    '2026-09':67.06,
    '2026-10':6649.97
  },
  'STUK':{
    '2026-05':7626.62,
    '2026-06':4270.60,
    '2026-07':3219.32,
    '2026-08':5102.38,
    '2026-09':3923.52,
    '2026-10':4767.27
  },
  'SOUZA 747':{
    '2026-05':4069.20,
    '2026-06':3100.72,
    '2026-07':3182.38,
    '2026-08':9957.41,
    '2026-09':7638.02,
    '2026-10':5918.52
  }
 };
 const v=map[unit]?.[month];
 return v==null?null:{boleto:v,label:'Boleto GD2',source:'relatorio'};
}

function renderSolarExpansion(){
 if(!D)return;
 const chart=$('expansionChart'),warning=$('expansionWarning'),annual=$('expAnnualSummary');
 if(!chart)return;

 const monthsShort=['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
 const GENERATION_UNITS=['TNT / Academia','STUK','SOUZA 747','SOUZA 747 LJ2'];

 function totalMonth(key){
   const rows=(D.solarMonthly||[]).filter(r=>
     GENERATION_UNITS.includes(r.unit) &&
     String(r.month||'').slice(0,7)===key &&
     r.production!=null &&
     Number.isFinite(Number(r.production))
   );
   return rows.length?sum(rows.map(r=>Number(r.production))):null;
 }

 const allMonths=[...new Set(
   (D.solarMonthly||[])
     .filter(r=>GENERATION_UNITS.includes(r.unit)&&/^\d{4}-\d{2}/.test(String(r.month||'')))
     .map(r=>String(r.month).slice(0,7))
 )].sort();

 if(!allMonths.length){
   chart.innerHTML='<div class="chartEmpty">Sem histórico SOLARMAN disponível.</div>';
   warning.classList.remove('hidden');
   warning.textContent='Reprocesse os relatórios históricos do SOLARMAN.';
   if(annual)annual.innerHTML='';
   return;
 }

 const firstMonth=allMonths[0];
 const lastMonth=allMonths.at(-1);

 function monthRange(startKey,endKey){
   const [sy,sm]=startKey.split('-').map(Number);
   const [ey,em]=endKey.split('-').map(Number);
   const out=[];
   let y=sy,m=sm;
   while(y<ey||(y===ey&&m<=em)){
     out.push(y+'-'+String(m).padStart(2,'0'));
     m++;
     if(m===13){m=1;y++;}
   }
   return out;
 }

 const timeline=monthRange(firstMonth,lastMonth);
 const values=timeline.map(key=>totalMonth(key));
 const valid=values.filter(v=>v!=null&&Number.isFinite(Number(v))).map(Number);

 if(!valid.length){
   chart.innerHTML='<div class="chartEmpty">Sem valores mensais válidos no histórico SOLARMAN.</div>';
   if(annual)annual.innerHTML='';
   return;
 }
 warning.classList.add('hidden');

 // Resumo anual: mantém os cálculos existentes e altera apenas a forma de exibição.
 const years=[...new Set(timeline.map(m=>m.slice(0,4)))];
 const annualRows=years.map(year=>{
   const vals=timeline.map((m,i)=>m.startsWith(year)?values[i]:null).filter(v=>v!=null&&Number.isFinite(Number(v))).map(Number);
   const monthsCount=vals.length;
   return {year,total:vals.length?sum(vals):null,monthsCount};
 });

 if(annual)annual.innerHTML=annualRows.map(r=>{
   if(r.total==null)return '';
   const partial=r.monthsCount<12;
   const cls='annualChip'+(partial?' partial':'');
   return '<span class="'+cls+'"><strong>'+r.year+'</strong> '+fmt(r.total)+' kWh</span>';
 }).join('');

 const selectedCompareMonth=$('expMonthCompare')?.value||'';
 if(selectedCompareMonth){
   const monthIndex=Number(selectedCompareMonth)-1;
   const monthName=monthsShort[monthIndex]||selectedCompareMonth;

   const monthRows=years.map(year=>{
     const key=year+'-'+selectedCompareMonth;
     const value=totalMonth(key);
     return {year,key,value};
   }).filter(r=>r.value!=null&&Number.isFinite(Number(r.value)));

   if(!monthRows.length){
     chart.innerHTML='<div class="chartEmpty">Sem dados de '+esc(monthName)+' nos anos disponíveis.</div>';
     $('expBestMonth').innerHTML='<strong>Comparação mensal:</strong> sem anos comparáveis para '+esc(monthName)+'.';
     $('expLj2Contribution').innerHTML='<strong>Filtro ativo:</strong> '+esc(monthName)+' em todos os anos disponíveis.';
     return;
   }

   const monthValues=monthRows.map(r=>Number(r.value));
   const rawMonthMax=Math.max(1,...monthValues);
   const monthAxisStep=10000;
   const monthMax=Math.max(monthAxisStep,Math.ceil(rawMonthMax/monthAxisStep)*monthAxisStep);

   const Wm=1000,Hm=420,lm=86,rm=960,tm=54,bm=330;
   const plotWm=rm-lm,plotHm=bm-tm;
   const xStep=monthRows.length>1?plotWm/(monthRows.length-1):0;
   const xm=i=>monthRows.length===1?(lm+rm)/2:lm+i*xStep;
   const ym=v=>bm-(Number(v)/monthMax)*plotHm;

   let svgM='<svg viewBox="0 0 '+Wm+' '+Hm+'" role="img" aria-label="Comparação de '+esc(monthName)+' entre os anos" preserveAspectRatio="xMidYMid meet">';

   for(let val=0;val<=monthMax;val+=monthAxisStep){
     const y=bm-(val/monthMax)*plotHm;
     svgM+=`<line x1="${lm}" y1="${y}" x2="${rm}" y2="${y}" stroke="#3d5672" stroke-width="1"/>`;
     svgM+=`<text x="${lm-10}" y="${y+4}" fill="#b9cde3" font-size="11" text-anchor="end">${val===0?'0':(val/1000).toLocaleString('pt-BR')+' mil'}</text>`;
   }
   svgM+=`<text x="20" y="${tm-14}" fill="#a9bed8" font-size="10" font-weight="800">kWh</text>`;

   let pathM='';
   monthRows.forEach((r,i)=>{
     const x=xm(i),y=ym(r.value);
     pathM+=(i?' L ':' M ')+x+' '+y;
   });
   svgM+=`<path d="${pathM}" fill="none" stroke="#ffbe62" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>`;

   monthRows.forEach((r,i)=>{
     const x=xm(i),y=ym(r.value);
     svgM+=`<circle cx="${x}" cy="${y}" r="6" fill="#ffbe62" stroke="#0b1421" stroke-width="2"><title>${esc(monthName+' '+r.year+' · '+fmt(r.value)+' kWh')}</title></circle>`;
     svgM+=`<text x="${x}" y="${bm+26}" fill="#e1efff" font-size="13" font-weight="900" text-anchor="middle">${r.year}</text>`;
     svgM+=`<text x="${x}" y="${y-14}" fill="#ffffff" font-size="11" font-weight="850" text-anchor="middle">${esc(fmt(r.value))}</text>`;
   });

   if(monthRows.length>1){
     for(let i=1;i<monthRows.length;i++){
       const prev=Number(monthRows[i-1].value),curr=Number(monthRows[i].value);
       const diff=curr-prev;
       const mid=(xm(i-1)+xm(i))/2;
       const topY=Math.min(ym(prev),ym(curr))-28;
       svgM+=`<text x="${mid}" y="${Math.max(tm+18,topY)}" fill="${diff>=0?'#74e2bd':'#ff9ca5'}" font-size="10" font-weight="900" text-anchor="middle">${diff>=0?'+':''}${esc(fmt(diff))} kWh</text>`;
     }
   }

   svgM+='</svg>';
   chart.innerHTML=svgM;

   const first=monthRows[0],last=monthRows.at(-1);
   const totalDiff=Number(last.value)-Number(first.value);
   $('expBestMonth').innerHTML='<strong>'+esc(monthName)+' · primeiro x último ano:</strong> '+(totalDiff>=0?'+':'')+fmt(totalDiff)+' kWh.';
   $('expLj2Contribution').innerHTML='<strong>Filtro ativo:</strong> '+esc(monthName)+' comparado em '+monthRows.length+' ano(s) com dados.';
   $('checkpointLegend')?.remove();
   return;
 }

 const checkpoints=[
   {date:'2023-11',n:'①',label:'Souza Atacadista',dateLabel:'09/11/2023',color:'#67a1ff'},
   {date:'2024-05',n:'②',label:'STUK',dateLabel:'16/05/2024',color:'#67a1ff'},
   {date:'2024-06',n:'③',label:'TNT / Academia',dateLabel:'28/06/2024',color:'#67a1ff'},
   {date:'2026-01',n:'④',label:'Souza adicional 1',dateLabel:'08/01/2026',color:'#48d6b2'},
   {date:'2026-01',n:'⑤',label:'747 LJ2 · Souza 3 lado1',dateLabel:'08/01/2026',color:'#9d8cff'}
 ];

 const W=1220,H=500,left=78,right=1182,top=82,bottom=385;
 const plotW=right-left,plotH=bottom-top;

 const rawMax=Math.max(1,...valid);
 const axisStep=10000;
 const max=Math.max(axisStep,Math.ceil(rawMax/axisStep)*axisStep);

 const xAt=i=>timeline.length<=1?left:left+(i/(timeline.length-1))*plotW;
 const yAt=v=>bottom-(Number(v)/max)*plotH;

 let svg='<svg viewBox="0 0 '+W+' '+H+'" role="img" aria-label="Evolução histórica da geração própria" preserveAspectRatio="xMidYMid meet">';

 // Faixas anuais mais contrastadas + divisor em janeiro.
 years.forEach((year,yi)=>{
   const indices=timeline.map((m,i)=>m.startsWith(year)?i:null).filter(i=>i!==null);
   if(!indices.length)return;

   const half=plotW/Math.max(1,timeline.length-1)/2;
   const x1=Math.max(left,xAt(indices[0])-half);
   const x2=Math.min(right,xAt(indices.at(-1))+half);

   svg+=`<rect x="${x1}" y="${top}" width="${Math.max(0,x2-x1)}" height="${plotH}" fill="${yi%2===0?'#67a1ff':'#48d6b2'}" opacity="${yi%2===0?'.055':'.035'}"/>`;
   svg+=`<line x1="${x1}" y1="${top}" x2="${x1}" y2="${bottom}" stroke="#7d9aba" stroke-width="1.2" opacity=".55"/>`;
   svg+=`<text x="${x1+9}" y="${top+17}" fill="#b9d7ff" font-size="13" font-weight="900">${year}</text>`;
 });

 // Eixo Y arredondado.
 for(let val=0;val<=max;val+=axisStep){
   const y=bottom-(val/max)*plotH;
   svg+=`<line x1="${left}" y1="${y}" x2="${right}" y2="${y}" stroke="#3d5672" stroke-width="1"/>`;
   svg+=`<text x="${left-10}" y="${y+4}" fill="#b9cde3" font-size="11" text-anchor="end">${
     val===0?'0':(val/1000).toLocaleString('pt-BR')+' mil'
   }</text>`;
 }
 svg+=`<text x="18" y="${top-12}" fill="#a9bed8" font-size="10" font-weight="800">kWh</text>`;

 // Checkpoints numerados para evitar sobreposição visual.
 checkpoints.forEach((cp,index)=>{
   const idx=timeline.indexOf(cp.date);
   if(idx<0)return;

   const x=xAt(idx);
   const cy=top-12-(index%2)*22;

   svg+=`<line x1="${x}" y1="${top}" x2="${x}" y2="${bottom}" stroke="${cp.color}" stroke-width="1.5" stroke-dasharray="5 5" opacity=".82"/>`;

   svg+=`<circle cx="${x}" cy="${top}" r="4.5" fill="${cp.color}">
      <title>${esc(cp.label+' · '+cp.dateLabel)}</title>
   </circle>`;

   svg+=`<circle cx="${x}" cy="${cy}" r="11" fill="#14283d" stroke="${cp.color}" stroke-width="1.5">
      <title>${esc(cp.n+' '+cp.label+' · '+cp.dateLabel)}</title>
   </circle>`;

   svg+=`<text x="${x}" y="${cy+4}" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="900" style="pointer-events:none">${cp.n}</text>`;
 });

 const firstValidIndex=values.findIndex(v=>v!=null&&Number.isFinite(Number(v)));
 const secondValidIndex=values.findIndex((v,i)=>i>firstValidIndex&&v!=null&&Number.isFinite(Number(v)));

 // Linha principal.
 let path='',active=false;
 values.forEach((v,i)=>{
   if(v==null||!Number.isFinite(Number(v))){active=false;return;}
   const x=xAt(i),y=yAt(v);
   path+=(active?' L ':' M ')+x+' '+y;
   active=true;
 });
 svg+=`<path d="${path}" fill="none" stroke="#ffbe62" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>`;

 // Primeiro trecho tracejado quando a série começa em zero.
 if(
   firstValidIndex>=0 &&
   secondValidIndex>firstValidIndex &&
   Number(values[firstValidIndex])===0
 ){
   const x1=xAt(firstValidIndex);
   const y1=yAt(values[firstValidIndex]);
   const x2=xAt(secondValidIndex);
   const y2=yAt(values[secondValidIndex]);

   svg+=`<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#ffbe62" stroke-width="4" stroke-dasharray="6 5"/>`;

   svg+=`<circle cx="${x1}" cy="${y1}" r="7" fill="#172a43" stroke="#ffbe62" stroke-width="2">
      <title>Início da coleta/operação · ${esc(mm(timeline[firstValidIndex]))}</title>
   </circle>`;

   svg+=`<text x="${x1+10}" y="${y1-9}" fill="#ffd28a" font-size="9" font-weight="850">INÍCIO DA COLETA</text>`;
 }

 // Pontos mensais + tooltip exato.
 values.forEach((v,i)=>{
   if(v==null||!Number.isFinite(Number(v))||(i===firstValidIndex&&Number(v)===0))return;
   const x=xAt(i),y=yAt(v),key=timeline[i];
   svg+=`<circle cx="${x}" cy="${y}" r="4.2" fill="#ffbe62" stroke="#0b1421" stroke-width="2">
      <title>${esc('Competência '+mm(key)+' · Geração total: '+fmt(v)+' kWh')}</title>
   </circle>`;
 });

 // Eixo X trimestral.
 timeline.forEach((key,i)=>{
   const month=Number(key.slice(5,7));
   if(month===1||month===4||month===7||month===10||i===timeline.length-1){
     const x=xAt(i);
     const label=monthsShort[month-1]+'/'+key.slice(2,4);
     svg+=`<line x1="${x}" y1="${bottom}" x2="${x}" y2="${bottom+5}" stroke="#657e99"/>`;
     svg+=`<text x="${x}" y="${bottom+22}" fill="#d8e6f6" font-size="10" text-anchor="middle">${label}</text>`;
   }
 });

 // Indicador primeiro x último mês removido por baixa relevância gerencial.

 svg+='</svg>';

 $('checkpointLegend')?.remove();
 chart.innerHTML=svg;

 chart.insertAdjacentHTML('afterend',
   '<div class="checkpointLegend" id="checkpointLegend">'+
   checkpoints.map(cp=>
      '<span title="'+esc(cp.label+' · '+cp.dateLabel)+'">'+
      '<b style="color:'+cp.color+'">'+cp.n+'</b> '+
      esc(cp.label)+' <small>'+esc(cp.dateLabel)+'</small>'+
      '</span>'
   ).join('')+
   '</div>'
 );

 // Indicadores inferiores: mantém cálculos existentes.
 const yearComparisons=[];
 for(let i=1;i<annualRows.length;i++){
   const curr=annualRows[i],prev=annualRows[i-1];
   if(curr.total==null||prev.total==null)continue;

   const comparable=curr.monthsCount<12;
   let prevComparable=prev.total;

   if(comparable){
     const prevVals=timeline
       .map((m,idx)=>m.startsWith(prev.year)?values[idx]:null)
       .filter(v=>v!=null&&Number.isFinite(Number(v)))
       .map(Number)
       .slice(0,curr.monthsCount);

     prevComparable=prevVals.length?sum(prevVals):prev.total;
   }

   if(prevComparable>0){
     yearComparisons.push({year:curr.year,pct:(curr.total-prevComparable)/prevComparable*100});
   }
 }

 if(yearComparisons.length){
   const best=yearComparisons.reduce((a,b)=>b.pct>a.pct?b:a);
   $('expBestMonth').innerHTML='<strong>Maior crescimento anual:</strong> '+best.year+' · '+(best.pct>=0?'+':'')+fmt(best.pct)+'%.';
 }else{
   $('expBestMonth').innerHTML='<strong>Crescimento anual:</strong> aguardando anos comparáveis.';
 }

 const lj2Rows=(D.solarMonthly||[]).filter(r=>
   r.unit==='SOUZA 747 LJ2' &&
   r.production!=null &&
   Number.isFinite(Number(r.production))
 ).sort((a,b)=>String(a.month).localeCompare(String(b.month)));

 const lj2Total=lj2Rows.length?sum(lj2Rows.map(r=>Number(r.production))):null;
 const lj2First=lj2Rows[0]?.month||null;

 $('expLj2Contribution').innerHTML=lj2Total==null
   ?'<strong>747 LJ2:</strong> sem produção separada disponível.'
   :'<strong>747 LJ2:</strong> '+fmt(lj2Total)+' kWh acumulados desde '+mm(lj2First)+'.';
}

function renderCompare(){
 if(!D)return;
 const size=Number($('compareWindow')?.value||3),companies=compareSelectedCompanies(),months=compareMonths(size);
 const cards=$('compareCards'),trend=$('compareTrend'),matrix=$('compareMatrix');
 if(!cards||!trend||!matrix)return;


 const rows=[];
 for(const month of months){
  const byUnit={};
  for(const unit of companies){
   const en=(D.enelSummary||[]).find(x=>x.unit===unit&&String(x.month||'').slice(0,7)===month);
   const sol=(D.solarMonthly||[]).find(x=>x.unit===unit&&x.month===month);
   byUnit[unit]={unit,month,en,sol,gd2:gd2Prototype(unit,month)};
  }
  rows.push({month,byUnit});
 }

 const flat=rows.flatMap(r=>companies.map(u=>r.byUnit[u]));
 const stats=companies.map(unit=>{
  const rs=flat.filter(r=>r.unit===unit);
  const inj=rs.filter(r=>r.en?.injected!=null).reduce((a,r)=>a+Number(r.en.injected),0);
  const med=rs.filter(r=>String(r.en?.type||'').toUpperCase()==='MED').length;
  const fail=rs.filter(r=>enelReadingNotExecuted(r.en?.status)).length;
  return {unit,inj,med,fail};
 });
 cards.innerHTML=stats.map(x=>
  '<div class="compareCard"><span>'+esc(x.unit)+'</span><strong>'+fmt(x.inj)+' kWh</strong><small>'+
  months.length+' mês(es) · '+x.fail+' sem leitura · '+x.med+' MED</small></div>'
 ).join('');

 const vals=flat.flatMap(r=>[r.en?.injected,r.sol?.production]).filter(v=>v!=null&&Number.isFinite(Number(v))).map(Number);
 const mx=Math.max(1,...vals);
 const colors={'TNT / Academia':'#ffbe62','STUK':'#67a1ff','SOUZA 747':'#48d6b2'};
 trend.innerHTML='<div class="trendBars">'+months.map(month=>
   '<div class="trendGroup">'+companies.map(unit=>{
    const r=rows.find(x=>x.month===month)?.byUnit[unit];
    const v=r?.en?.injected;
    const h=v==null?0:Math.max(2,Number(v)/mx*100);
    return '<div class="trendBar" title="'+esc(unit+' · '+mm(month)+': '+(v==null?'sem dado':fmt(v)+' kWh'))+
    '" style="height:'+h+'%;background:'+colors[unit]+'"></div>';
   }).join('')+'<span class="trendLabel">'+mm(month).slice(0,2)+'</span></div>'
 ).join('')+'</div><div class="trendLegend">'+companies.map(u=>
   '<span><i style="background:'+colors[u]+'"></i>'+esc(u)+'</span>'
 ).join('')+'</div>';

 const monthHtml=row=>{
  const monthFailed=companies.some(unit=>{
   const en=row.byUnit[unit]?.en;
   return en&&enelReadingNotExecuted(en.status);
  });
  const companyCards=companies.map(unit=>{
   const r=row.byUnit[unit],en=r.en,sol=r.sol;
   const failed=en?enelReadingNotExecuted(en.status):false;
   const cls='generatorCell'+(!en&&!sol?' missing':'')+(failed?' fail':'');
   const enText=en?.injected==null?'—':fmt(en.injected)+' kWh';
   const solText=sol?.production==null?'—':fmt(sol.production)+' kWh';
   const billText=en?.value==null?'—':Number(en.value).toLocaleString('pt-BR',{style:'currency',currency:'BRL'});
   const gd2=r.gd2?'<div class="gd2Inline"><span>Boleto interno GD2</span><strong>'+
     Number(r.gd2.boleto).toLocaleString('pt-BR',{style:'currency',currency:'BRL'})+
     '</strong><small>Valor informado no relatório pronto</small></div>':
     '<div class="gd2Missing"><span>Boleto interno GD2</span><strong>Relatório não enviado</strong></div>';
   return '<article class="'+cls+'">'+
     '<div class="generatorName">'+esc(unit)+'</div>'+
     '<div class="cellPrimary">'+
       '<div class="metricMini"><span>ENEL injetada</span><strong>'+enText+'</strong></div>'+
       '<div class="metricMini"><span>SOLARMAN</span><strong>'+solText+'</strong></div>'+
     '</div>'+
     '<div class="cellStatus">'+readingBadge(en)+(en?.type?'<span class="readingBadge none">'+esc(String(en.type).toUpperCase())+'</span>':'')+'</div>'+
     '<div class="cellBill"><span>Fatura ENEL</span><strong>'+billText+'</strong></div>'+
     gd2+
   '</article>';
  }).join('');
  return '<section class="monthBand">'+
    '<div class="monthBandHeader"><strong>'+mm(row.month)+'</strong>'+
    (monthFailed?'<span class="monthAlert">⚠ há geradora sem leitura real</span>':'<span>competência comparada</span>')+
    '</div><div class="monthCompanies">'+companyCards+'</div></section>';
 };

 const pages=[];
 for(let i=0;i<rows.length;i+=3) pages.push(rows.slice(i,i+3));
 let currentPage=0;

 matrix.innerHTML=
  '<div class="carouselShell">'+
   '<div class="carouselViewport"><div class="carouselTrack" id="compareCarouselTrack">'+
    pages.map((page,idx)=>'<div class="carouselPage" data-page="'+idx+'">'+page.map(monthHtml).join('')+'</div>').join('')+
   '</div></div>'+
   (pages.length>1?'<div class="carouselNav">'+
    '<button type="button" class="carouselBtn" id="comparePrev" aria-label="3 meses anteriores">‹</button>'+
    '<div class="carouselDots" id="compareDots">'+pages.map((_,idx)=>'<button type="button" class="carouselDot'+(idx===0?' active':'')+'" data-page="'+idx+'" aria-label="Página '+(idx+1)+'"></button>').join('')+'</div>'+
    '<div class="carouselPageLabel" id="comparePageLabel"></div>'+
    '<button type="button" class="carouselBtn" id="compareNext" aria-label="Próximos 3 meses">›</button>'+
   '</div>':'')+
  '</div>';

 const track=$('compareCarouselTrack'),prev=$('comparePrev'),next=$('compareNext'),dots=$('compareDots'),pageLabel=$('comparePageLabel');
 const updateCarousel=()=>{
  if(!track)return;
  track.style.transform='translateX(-'+(currentPage*100)+'%)';
  if(prev)prev.disabled=currentPage===0;
  if(next)next.disabled=currentPage===pages.length-1;
  if(dots) dots.querySelectorAll('.carouselDot').forEach((d,i)=>d.classList.toggle('active',i===currentPage));
  if(pageLabel){
   const page=pages[currentPage]||[];
   pageLabel.textContent=page.length?(mm(page[0].month)+' → '+mm(page[page.length-1].month)):'';
  }
 };
 if(prev)prev.addEventListener('click',()=>{if(currentPage>0){currentPage--;updateCarousel();}});
 if(next)next.addEventListener('click',()=>{if(currentPage<pages.length-1){currentPage++;updateCarousel();}});
 if(dots)dots.querySelectorAll('.carouselDot').forEach(btn=>btn.addEventListener('click',()=>{currentPage=Number(btn.dataset.page||0);updateCarousel();}));
 updateCarousel();
}


async function load(force=false){const b=$('process');b.disabled=true;if(force)b.textContent='Atualizando...';try{const opt=force?{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({acao:'processar',token:TOKEN}),cache:'no-store'}:{cache:'no-store'};const r=await fetch('cache.php',opt);const j=await r.json();if(!r.ok)throw Error(j.error||'Erro HTTP '+r.status);D=j;refreshOptions();render();}catch(e){$('warning').classList.remove('hidden');$('warning').textContent=(D?'Falha na atualização, mantendo dados anteriores: ':'Não foi possível abrir o cache: ')+e.message;}finally{b.disabled=false;b.textContent='Atualizar dados';}}
function selectMonthFromDashboard(month){
 if(!/^\d{4}-\d{2}$/.test(month))return;
 const year=month.slice(0,4);
 if([...$('year').options].some(o=>o.value===year))$('year').value=year;
 // O mês clicado controla as três fontes exibidas; a leitura anterior é usada só como referência.
 evolutionMonthOverride=month;
 selectedAutoReadingKey=null;autoDetailsOpen=false;
 renderEvolution();
}
$('monthlyChart').addEventListener('click',e=>{const el=e.target.closest('[data-month]');if(el)selectMonthFromDashboard(el.dataset.month)});
$('monthlyChart').addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){const el=e.target.closest('[data-month]');if(el){e.preventDefault();selectMonthFromDashboard(el.dataset.month)}}});
$('intervalChart').addEventListener('click',e=>{const el=e.target.closest('[data-reading-key]');if(el){autoDetailsOpen=!(autoDetailsOpen&&selectedAutoReadingKey===el.dataset.readingKey);selectedAutoReadingKey=autoDetailsOpen?el.dataset.readingKey:null;renderEvolution()}});
$('intervalChart').addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){const el=e.target.closest('[data-reading-key]');if(el){e.preventDefault();autoDetailsOpen=!(autoDetailsOpen&&selectedAutoReadingKey===el.dataset.readingKey);selectedAutoReadingKey=autoDetailsOpen?el.dataset.readingKey:null;renderEvolution();const selected=[...$('intervalChart').querySelectorAll('[data-reading-key]')].find(x=>x.dataset.readingKey===selectedAutoReadingKey);selected?.focus()}}});
$('autoMonthCard').addEventListener('click',()=>{if($('autoMonthCard').disabled)return;autoDetailsOpen=!autoDetailsOpen;selectedAutoReadingKey=null;renderEvolution();});
$('closeAutoDetails').addEventListener('click',()=>{autoDetailsOpen=false;selectedAutoReadingKey=null;autoDetailsOpen=false;renderEvolution();$('autoMonthCard').focus();});
$('companyQuick').addEventListener('click',e=>{const btn=e.target.closest('button[data-unit]');if(!btn||!D?.units?.includes(btn.dataset.unit))return;$('unit').value=btn.dataset.unit;evolutionMonthOverride=null;selectedAutoReadingKey=null;autoDetailsOpen=false;refreshMonths();refreshYears();render()});
$('process').onclick=()=>load(true);$('unit').onchange=()=>{evolutionMonthOverride=null;selectedAutoReadingKey=null;autoDetailsOpen=false;refreshMonths();if($('unit').value==='GERAL')$('month').value='GERAL';refreshYears();render()};$('month').onchange=()=>{evolutionMonthOverride=null;selectedAutoReadingKey=null;autoDetailsOpen=false;render();if($('year').value!==$('month').value.slice(0,4)&&[...$('year').options].some(x=>x.value===$('month').value.slice(0,4)))$('year').value=$('month').value.slice(0,4);renderEvolution()};$('year').onchange=()=>{evolutionMonthOverride=null;selectedAutoReadingKey=null;autoDetailsOpen=false;renderEvolution()};document.querySelectorAll('[data-tab]').forEach(btn=>btn.onclick=()=>{document.querySelectorAll('[data-tab]').forEach(x=>x.classList.toggle('active',x===btn));$('executivo').classList.toggle('hidden',btn.dataset.tab!=='executivo');$('tecnico').classList.toggle('hidden',btn.dataset.tab!=='tecnico');$('evolucao').classList.toggle('hidden',btn.dataset.tab!=='evolucao');$('expansao').classList.toggle('hidden',btn.dataset.tab!=='expansao');$('comparativo').classList.toggle('hidden',btn.dataset.tab!=='comparativo');$('monthFilter').classList.toggle('hidden',btn.dataset.tab==='evolucao'||btn.dataset.tab==='expansao'||btn.dataset.tab==='comparativo');if(btn.dataset.tab==='evolucao'){if($('unit').value==='GERAL')evolutionMonthOverride=null;renderEvolution()}if(btn.dataset.tab==='expansao')renderSolarExpansion();if(btn.dataset.tab==='comparativo')renderCompare()});$('warning')?.addEventListener('click',()=>{$('warning').classList.toggle('expanded');});document.getElementById('expMonthCompare')?.addEventListener('change',renderSolarExpansion);document.getElementById('compareWindow')?.addEventListener('change',renderCompare);document.querySelectorAll('.compareCompany').forEach(x=>x.addEventListener('change',renderCompare));load();
</script></body></html>
