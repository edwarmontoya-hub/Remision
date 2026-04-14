<?php if (!empty($remisiones)): ?>
    <h2>Lista de Remisiones</h2>
    <p>Total: <?= count($remisiones) ?> registros</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Identificación</th>
                <th>Nombres</th>
                <th>Programa</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($remisiones as $r): ?>
                <tr>
                    <td><?= Security::escape($r['Id']) ?></td>
                    <td><?= Security::escape($r['Fecha_visita']) ?></td>
                    <td><?= Security::escape($r['Identificacion']) ?></td>
                    <td><?= Security::escape(($r['Nombres'] ?? '') . ' ' . ($r['Apellidos'] ?? '')) ?></td>
                    <td><?= Security::escape($r['Programa']) ?></td>
                    <td class="actions">
                        <a href="ver.php?id=<?= $r['Id'] ?>" class="btn">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay remisiones para mostrar.</p>
<?php endif; ?>
