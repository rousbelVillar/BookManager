<?php
$items = [
    'Títulos' => ['/views/titulos/index.php', '/titulos'],
    'Tiendas' => ['/views/tiendas/index.php', '/tiendas'],
];
$current = $_SERVER['REQUEST_URI'] ?? '';
?>
<aside class="d-flex flex-column flex-shrink-0 p-3 text-white position-sticky top-0"
       style="width: 280px; background-color: #005A9C; height: 100vh;">
    <a href="<?= $base ?>/index.php" class="fs-4 text-white text-decoration-none">Gestión de Libros</a>
    <hr>
    <ul class="nav nav-pills flex-column">
        <?php foreach ($items as $label => [$path, $match]): ?>
            <li class="nav-item">
                <a href="<?= $base . $path ?>"
                   class="nav-link <?= str_contains($current, $match) ? 'active' : 'text-white' ?>"><?= $label ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>