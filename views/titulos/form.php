<?php
$campos = [
    'id_titulo'    => ['ID', 'text', 'maxlength="6"'],
    'titulo'       => ['Título', 'text', 'maxlength="60"'],
    'tipo'         => ['Tipo', 'select', array_combine(Titulo::TIPOS, Titulo::TIPOS)],
    'id_pub'       => ['Publicador', 'select', $publicadores],
    'precio'       => ['Precio', 'number', 'step="0.01" min="0"'],
    'avance'       => ['Avance', 'number', 'step="0.01" min="0"'],
    'total_ventas' => ['Total ventas', 'number', 'min="0"'],
    'fecha_pub'    => ['Fecha de publicación', 'date', ''],
    'contrato'     => ['Contrato', 'select', ['1' => 'Sí', '0' => 'No']],
    'notas'        => ['Notas', 'textarea', 'maxlength="255" rows="3"'],
];
?>
<form method="post" class="card card-body shadow-sm" style="max-width: 720px;">
    <?php foreach ($campos as $name => [$label, $type, $extra]):
        $valor = (string) ($titulo[$name] ?? '');
        $clase = 'form-control' . (isset($errores[$name]) ? ' is-invalid' : '');
    ?>
        <div class="mb-3">
            <label class="form-label"><?= $label ?></label>

            <?php if ($type === 'select'): ?>
                <select name="<?= $name ?>" class="form-select">
                    <?php foreach ($extra as $v => $texto): ?>
                        <option value="<?= $v ?>" <?= (string) $v === $valor ? 'selected' : '' ?>><?= htmlspecialchars($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php elseif ($type === 'textarea'): ?>
                <textarea name="<?= $name ?>" class="<?= $clase ?>" <?= $extra ?>><?= htmlspecialchars($valor) ?></textarea>
            <?php else: ?>
                <input type="<?= $type ?>" name="<?= $name ?>" class="<?= $clase ?>" <?= $extra ?>
                       value="<?= htmlspecialchars($name === 'fecha_pub' ? substr($valor, 0, 10) : $valor) ?>"
                       <?= ($name === 'id_titulo' && $modo === 'editar') ? 'readonly' : '' ?>>
            <?php endif; ?>

            <div class="invalid-feedback"><?= $errores[$name] ?? '' ?></div>
        </div>
    <?php endforeach; ?>

    <div class="d-flex gap-2">
        <button class="btn text-white" style="background-color:#005A9C">Guardar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        <?php if ($modo === 'editar'): ?>
            <a href="eliminar.php?id=<?= urlencode($titulo['id_titulo']) ?>" class="btn btn-outline-danger ms-auto">Eliminar</a>
        <?php endif; ?>
    </div>
</form>