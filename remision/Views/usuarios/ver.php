<h2>Detalle del Usuario</h2>

<table>
    <tr><td><strong>Identificación:</strong></td><td><?= Security::escape($usuario['Identificacion']) ?></td></tr>
    <tr><td><strong>Tipo ID:</strong></td><td><?= Security::escape($usuario['Tipo_id']) ?></td></tr>
    <tr><td><strong>Nombres:</strong></td><td><?= Security::escape($usuario['Nombres']) ?></td></tr>
    <tr><td><strong>Apellidos:</strong></td><td><?= Security::escape($usuario['Apellidos']) ?></td></tr>
    <tr><td><strong>Sexo:</strong></td><td><?= Security::escape($usuario['Sexo']) ?></td></tr>
    <tr><td><strong>Fecha Nacimiento:</strong></td><td><?= Security::escape($usuario['Fecha_nacimiento']) ?></td></tr>
    <tr><td><strong>Dirección:</strong></td><td><?= Security::escape($usuario['Direccion']) ?></td></tr>
    <tr><td><strong>Teléfono:</strong></td><td><?= Security::escape($usuario['Telefono'] ?? '') ?></td></tr>
    <tr><td><strong>Celular:</strong></td><td><?= Security::escape($usuario['Celular'] ?? '') ?></td></tr>
    <tr><td><strong>Barrio:</strong></td><td><?= Security::escape($usuario['Barrio'] ?? '') ?></td></tr>
    <tr><td><strong>EPS:</strong></td><td><?= Security::escape($usuario['Aseguradora'] ?? '') ?></td></tr>
</table>

<div style="margin-top: 20px;">
    <a href="index.php" class="btn">Volver</a>
</div>
