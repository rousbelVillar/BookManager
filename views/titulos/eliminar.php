<?php
require_once __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo();
$id     = $_GET['id'] ?? '';
$titulo = $modelo->find($id);
if (!$titulo) { header('Location: index.php'); exit; }

$relacionados = $modelo->relacionados($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$relacionados) {
    $modelo->eliminar($id);
    header('Location: index.php');
    exit;
}

$pageTitle = 'Eliminar título';
require_once __DIR__ . '/../../includes/header.php';
?>
<h1 class="h3 mb-4">Eliminar título</h1>
<div class="card shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <p>¿Eliminar <strong><?= htmlspecialchars($titulo['titulo']) ?></strong>
           (<?= htmlspecialchars($titulo['id_titulo']) ?>)?</p>
            <form method="post" class="d-inline"><button class="btn btn-danger">Eliminar</button></form>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>