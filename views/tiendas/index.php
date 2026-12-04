<?php
require_once __DIR__ . '/../../config/database.php';
$db = new DBGestionLibreria();
$tiendas = $db->getTiendas();
$pageTitle = 'Tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Tiendas</h1>
    </div>
    <a href="<?= $base ?>/views/tiendas/crear.php" class="btn" style="background-color:#005A9C;color:white">+ Nueva tienda</a>
</div>

<?php if (empty($tiendas)): ?>
    <div class="alert alert-info">Aún no hay tiendas registradas.</div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>Cód. postal</th>
                        <th>Términos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" style="color:#005A9C"><?= htmlspecialchars($t['id_tienda']) ?></a></td>                            
                            <td><?= $t['nombre_tienda'] ?></td>
                            <td><?= $t['direcc_tienda'] ?></td>
                            <td><?= $t['ciudad'] ?></td>
                            <td><?= $t['estado'] ?></td>
                            <td><?= $t['cod_postal']?></td>
                            <td><?= $t['terminos'] ?></td>
                           <td><a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" style="color:#005A9C">Eliminar</a></td>                            

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php';?>