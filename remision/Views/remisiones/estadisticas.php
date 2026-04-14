<h2>Estadísticas de Remisiones</h2>
<p><strong>Total de Remisiones:</strong> <?= number_format($total) ?></p>

<table>
    <thead>
        <tr>
            <th>Programa</th>
            <th>Cantidad</th>
            <th>Primera Fecha</th>
            <th>Última Fecha</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stats as $s): ?>
            <tr>
                <td><?= Security::escape($s['Programa']) ?></td>
                <td><?= number_format($s['total']) ?></td>
                <td><?= Security::escape($s['primera_fecha']) ?></td>
                <td><?= Security::escape($s['ultima_fecha']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
