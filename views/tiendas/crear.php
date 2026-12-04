<?php
require_once __DIR__ . '/../../models/Tienda.php';

$modelo  = new Tienda();
$modo    = 'crear';
$tienda  = Tienda::datos($_POST);
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = Tienda::errores($tienda);
    if (!$errores && $modelo->find($tienda['id_tienda'])) $errores['id_tienda'] = 'Ya existe';
    if (!$errores) {
        $modelo->guardar($tienda, true);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Nueva tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Nueva tienda</h1>
<?php require __DIR__ . '/form.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>