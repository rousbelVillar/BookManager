<?php
require_once __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda();
$tienda = $modelo->find($_GET['id'] ?? '');
if (!$tienda) { header('Location: index.php'); exit; }

$modo    = 'editar';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tienda  = Tienda::datos(['id_tienda' => $tienda['id_tienda']] + $_POST); // the ID always comes from the DB
    $errores = Tienda::errores($tienda);
    if (!$errores) {
        $modelo->guardar($tienda, false);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Editar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Editar tienda</h1>
<?php require __DIR__ . '/form.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>