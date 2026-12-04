<?php
require_once __DIR__ . '/../../config/database.php';
$db = new DBGestionLibreria();
$titulos = $db->getTitulos();
$pageTitle = 'Titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Titulos</h1>
    </div>
    <a href="<?= $base ?>/views/titulos/crear.php" class="btn" style="background-color:#005A9C;color:white">+ Nuevo Titulo</a>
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
                        <th> </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $t): ?>
                        <? $date=date_create($t['fecha_pub']);
                           $formatedDate=date_format($date,"d/m/Y");
                        ;?>
                        <tr>
                            <td><a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" style="color:#005A9C"><?= htmlspecialchars($t['id_titulo']) ?></a></td>                            
                            <td><?= $t['titulo'] ?></td>
                            <td><?= $t['tipo'] ?></td>
                            <td><?= $t['notas'] ?></td>
                            <td><?= $formatedDate?></td>
                            <td><?= $t['precio'] ?></td>
                            <td><?= $t['total_ventas'] ?></td>
                            <td><a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" style="color:#005A9C">Eliminar</a></td>                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php';?>
