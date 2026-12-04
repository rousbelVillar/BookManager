<?php
require_once __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda();
$id     = $_GET['id'] ?? '';
$tienda = $modelo->find($id);
if (!$tienda) { header('Location: index.php'); exit; }

if (!function_exists('e')) {
    function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
}

$ventas = $modelo->ventas($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$ventas) {
    $modelo->eliminar($id);
    header('Location: index.php');
    exit;
}

$pageTitle = 'Eliminar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Eliminar tienda</h1>
<div class="card shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <p>¿Eliminar <strong><?= e($tienda['nombre_tienda']) ?></strong>
           (<?= e($tienda['id_tienda']) ?>), <?= e($tienda['ciudad']) ?>?</p>
            <form method="post" class="d-inline"><button class="btn btn-danger">Eliminar</button></form>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>