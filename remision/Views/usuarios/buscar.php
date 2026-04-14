<h2>Buscar Usuario</h2>

<form method="get" action="">
    <div class="form-group">
        <label>Número de Identificación:</label>
        <input type="text" name="id" value="<?= Security::escape($identificacion ?? '') ?>" required>
    </div>
    <button type="submit" class="btn">Buscar</button>
</form>

<?php if (isset($usuario) && $usuario): ?>
    <div class="alert alert-success">
        <p><strong>Usuario encontrado:</strong> <?= Security::escape($usuario['Nombres'] . ' ' . $usuario['Apellidos']) ?></p>
    </div>
    <p><a href="ver.php?id=<?= $usuario['Id'] ?>" class="btn">Ver Detalle</a></p>
<?php elseif (isset($identificacion) && $identificacion): ?>
    <div class="alert alert-error">
        <p>No se encontró usuario con identificación: <?= Security::escape($identificacion) ?></p>
    </div>
    <p><a href="crear.php?id=<?= Security::escape($identificacion) ?>" class="btn btn-success">Crear Nuevo Usuario</a></p>
<?php endif; ?>
