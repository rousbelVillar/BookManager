<?php
$campos = [
    'id_tienda'     => ['ID', 4],
    'nombre_tienda' => ['Nombre', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad'        => ['Ciudad', 20],
    'estado'        => ['Estado', 2],
    'pais'          => ['País', 3],
    'cod_postal'    => ['Cód. postal', 5],
];
?>
<form method="post" class="card card-body shadow-sm" style="max-width: 720px;">
    <?php foreach ($campos as $name => [$label, $max]): ?>
        <div class="mb-3">
            <label class="form-label"><?= $label ?></label>
            <input name="<?= $name ?>" maxlength="<?= $max ?>"
                   class="form-control <?= isset($errores[$name]) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($tienda[$name] ?? '') ?>"
                   <?= ($name === 'id_tienda' && $modo === 'editar') ? 'readonly' : '' ?>>
            <div class="invalid-feedback"><?= $errores[$name] ?? '' ?></div>
        </div>
    <?php endforeach; ?>

    <div class="mb-3">
        <label class="form-label">Términos</label>
        <select name="terminos" class="form-select">
            <?php foreach (['Net 30', 'Net 60'] as $op): ?>
                <option <?= ($tienda['terminos'] ?? '') === $op ? 'selected' : '' ?>><?= $op ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="d-flex gap-2">
        <button class="btn text-white" style="background-color:#005A9C">Guardar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>