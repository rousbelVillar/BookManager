<?php
$titulo = $pageTitle ?? 'Gestión de Libros';
$base = defined('BASE_URL') ? BASE_URL : '';
$currentPath = $_SERVER['REQUEST_URI'] ?? '';

function navActive(string $needle, string $current): string
{
    return str_contains($current, $needle) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg" style="background-color:#005A9C">
    <div class="container">
        <a class="navbar-brand text-white" href="<?= $base ?>/index.php"> Gestión de Libros</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-white <?= navActive('/titulos', $currentPath) ?>"
                       href="<?= $base ?>/views/titulos/index.php">Títulos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= navActive('/tiendas', $currentPath) ?>"
                       href="<?= $base ?>/views/tiendas/index.php">Tiendas</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container flex-grow-1 py-4">