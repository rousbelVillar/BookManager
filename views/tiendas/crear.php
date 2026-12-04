<?php
// Expects: $tienda (array), $errores (array), $modo ('crear' | 'editar')
$campos = [
    'id_tienda'     => ['ID',          4,  'col-md-3'],
    'nombre_tienda' => ['Nombre',      40, 'col-md-9'],
    'direcc_tienda' => ['Dirección',   40, 'col-12'],
    'ciudad'        => ['Ciudad',      15, 'col-md-5'],
    'estado'        => ['Estado',      2,  'col-md-2'],
    'pais'          => ['País',        3,  'col-md-2'],
    'cod_postal'    => ['Cód. postal', 5,  'col-md-3'],
];
?>
<div class="card shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form method="post" novalidate>
            <div class="row g-3">
                <?php foreach ($campos as $name => [$label, $max, $col]): ?>
                    <div class="<?= $col ?>">
                        <label for="<?= $name ?>" class="form-label"><?= $label ?></label>
                        <input type="text" id="<?= $name ?>" name="<?= $name ?>"
                               class="form-control <?= isset($errores[$name]) ? 'is-invalid' : '' ?>"
                               maxlength="<?= $max ?>" value="<?= e($tienda[$name] ?? '') ?>"
                               <?= ($name === 'id_tienda' && $modo === 'editar') ? 'readonly' : 'required' ?>>
                        <div class="invalid-feedback"><?= e($errores[$name] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>

                <div class="col-md-4">
                    <label for="terminos" class="form-label">Términos</label>
                    <select id="terminos" name="terminos" class="form-select">
                        <?php foreach (['Net 30', 'Net 60'] as $op): ?>
                            <option <?= ($tienda['terminos'] ?? '') === $op ? 'selected' : '' ?>><?= $op ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn text-white" style="background-color:#005A9C">Guardar</button>
                <a href="<?= $base ?>/views/tiendas/index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>