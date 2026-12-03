<?php
require_once __DIR__ . '/../../config/database.php';

$db = new DBGestionLibreria();
$tiendas = $db->getTiendas();

function e(?string $v): string
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$pageTitle = 'Tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>


<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Tiendas</h1>
        <small class="text-muted"><?= count($tiendas) ?> tiendas registradas</small>
    </div>
    <a href="<?= $base ?>/views/tiendas/crear.php" class="btn btn-primary">+ Nueva tienda</a>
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
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><span text-bg-secondary"><?= e($t['id_tienda']) ?></span></td>
                            <td class="fw-semibold"><?= e($t['nombre_tienda']) ?></td>
                            <td><?= e($t['direcc_tienda']) ?></td>
                            <td><?= e($t['ciudad']) ?></td>
                            <td><?= e($t['estado']) ?></td>
                            <td><?= e($t['cod_postal']) ?></td>
                            <td>
                                <span  <?= $t['terminos'] === 'Net 30' ? 'text-bg-success' : 'text-bg-warning' ?>">
                                    <?= e($t['terminos']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php';?>