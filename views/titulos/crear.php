<?php
require_once __DIR__ . '/../../models/Titulo.php';

$modelo       = new Titulo();
$modo         = 'crear';
$titulo       = Titulo::datos($_POST);
$errores      = [];
$publicadores = $modelo->publicadores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = Titulo::errores($titulo);
    if (!$errores && $modelo->find($titulo['id_titulo'])) $errores['id_titulo'] = 'Ya existe';
    if (!$errores) {
        $modelo->guardar($titulo, true);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Nuevo título';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Nuevo título</h1>
<?php require __DIR__ . '/form.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>