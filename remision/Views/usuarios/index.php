<h2>Lista de Usuarios</h2>
<?php if (!empty($usuarios)): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Identificación</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= Security::escape($u['Id']) ?></td>
                    <td><?= Security::escape($u['Identificacion']) ?></td>
                    <td><?= Security::escape($u['Nombres']) ?></td>
                    <td><?= Security::escape($u['Apellidos']) ?></td>
                    <td><?= Security::escape($u['Telefono'] ?? '') ?></td>
                    <td class="actions">
                        <a href="ver.php?id=<?= $u['Id'] ?>" class="btn">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay usuarios registrados.</p>
<?php endif; ?>
