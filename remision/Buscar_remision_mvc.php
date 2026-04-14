<?php
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';
require_once $basePath . 'Core/Auth.php';
require_once $basePath . 'Utils/Security.php';
require_once $basePath . 'Models/RemisionModel.php';

$model = new RemisionModel();
$title = 'Buscar Remisiones - Sistema de Remisiones';
Security::setSecurityHeaders();
Auth::requireLogin();

$user = ['login' => Auth::getLogin(), 'tipo' => Auth::getTipo()];
$termino = $_GET['q'] ?? '';
$remisiones = [];

if ($termino) {
    $remisiones = $model->search($termino);
}

require_once 'Views/templates/header.php';
?>
<h2>Buscar Remisiones</h2>
<form method="get" action="" style="margin-bottom: 20px;">
    <div class="form-group">
        <label>Buscar por identificación, nombres o apellidos:</label>
        <input type="text" name="q" value="<?= Security::escape($termino) ?>" placeholder="Escriba para buscar...">
    </div>
    <button type="submit" class="btn">Buscar</button>
</form>

<?php if (!empty($remisiones)): ?>
    <p>Resultados: <?= count($remisiones) ?></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Identificación</th>
                <th>Nombre Completo</th>
                <th>Programa</th>
                <th>Fecha Visita</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($remisiones as $r): ?>
                <tr>
                    <td><?= Security::escape($r['Id']) ?></td>
                    <td><?= Security::escape($r['Identificacion']) ?></td>
                    <td><?= Security::escape(($r['Nombres'] ?? '') . ' ' . ($r['Apellidos'] ?? '')) ?></td>
                    <td><?= Security::escape($r['Programa']) ?></td>
                    <td><?= Security::escape($r['Fecha_visita']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($termino): ?>
    <p>No se encontraron resultados para "<?= Security::escape($termino) ?>"</p>
<?php endif; ?>

<?php require_once 'Views/templates/footer.php'; ?>
