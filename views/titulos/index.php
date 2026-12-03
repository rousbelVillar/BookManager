<?php require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';
$db = new DBGestionLibreria();
$titulos = $db->getTitulos();
$pageTitle = 'Titulos';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Titulos</h1>
    </div>
    <a href="<?= $base ?>/views/tittulos/crear.php" class="btn" style="background-color:#005A9C;color:white">+ Nuevo Titulo</a>
</div>

<?php if (empty($titulos)): ?>
    <div class="alert alert-info">Aún no hay titulos registrados.</div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Fecha de publicación</th>
                        <th>Precio</th>
                        <th>Total Ventas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $t): ?>
                        
                        <tr>
                            <td><span class="text-decoration-underline" style="color:#005A9C"><?= $t['id_titulo'] ?></span></td>
                            <td class="fw-semibold"><?= $t['titulo'] ?></td>
                            <td><?= $t['tipo'] ?></td>
                            <td><?= $t['notas'] ?></td>
                            <td><?= $t['fecha_pub']?></td>
                            <td><?= $t['precio'] ?></td>
                            <td><?= $t['total_ventas'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php';?>
