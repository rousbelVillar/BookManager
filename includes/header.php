<?php
$pageTitle = $pageTitle ?? 'Gestión de Libros';
$base = defined('BASE_URL') ? BASE_URL : '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet"> -->
</head>
<body>
<div class="d-flex min-vh-100">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-grow-1 p-4" style="min-width: 0;">