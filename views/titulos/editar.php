<?php
require_once __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo();
$titulo = $modelo->find($_GET['id'] ?? '');
if (!$titulo) { header('Location: index.php'); exit; }

$modo         = 'editar';
$errores      = [];
$publicadores = $modelo->publicadores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo  = Titulo::datos(['id_titulo' => $titulo['id_titulo']] + $_POST); // the ID always comes from the DB
    $errores = Titulo::errores($titulo);
    if (!$errores) {
        $modelo->guardar($titulo, false);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Editar título';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Editar título</h1>
<?php require __DIR__ . '/form.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>