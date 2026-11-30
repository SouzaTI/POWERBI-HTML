<?php
declare(strict_types=1);
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>Análise comercial e logística</title>
    <link rel="stylesheet" href="assets/css/theme.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
<main class="dashboard-shell">
    <?php require __DIR__.'/components/header.php'; ?>
    <?php require __DIR__.'/components/filters.php'; ?>
    <?php require __DIR__.'/components/kpis.php'; ?>
    <?php require __DIR__.'/components/charts.php'; ?>
    <?php require __DIR__.'/components/comparison.php'; ?>
    <?php require __DIR__.'/components/consolidated.php'; ?>
    <?php require __DIR__.'/components/audit.php'; ?>
</main>
<?php require __DIR__.'/components/order_modal.php'; ?>
<script type="module" src="assets/js/app.js"></script>
</body>
</html>
