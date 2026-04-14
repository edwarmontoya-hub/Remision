<?php
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';
require_once $basePath . 'Core/Auth.php';
require_once $basePath . 'Utils/Security.php';
require_once $basePath . 'Models/RemisionModel.php';

$title = 'Estadísticas - Sistema de Remisiones';
Security::setSecurityHeaders();
Auth::requireLogin();

$model = new RemisionModel();
$stats = $model->getEstadisticas();
$total = $model->count();

require_once 'Views/templates/header.php';
?>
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

<?php require_once 'Views/templates/footer.php'; ?>
