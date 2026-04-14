<h2>Detalle de Remisión #<?= Security::escape($remision['Id']) ?></h2>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div class="content-section">
        <h3>Datos del Paciente</h3>
        <table>
            <tr><td><strong>Identificación:</strong></td><td><?= Security::escape($remision['Identificacion']) ?></td></tr>
            <tr><td><strong>Tipo ID:</strong></td><td><?= Security::escape($remision['Tipo_id']) ?></td></tr>
            <tr><td><strong>Nombres:</strong></td><td><?= Security::escape($remision['Nombres']) ?></td></tr>
            <tr><td><strong>Apellidos:</strong></td><td><?= Security::escape($remision['Apellidos']) ?></td></tr>
            <tr><td><strong>Sexo:</strong></td><td><?= Security::escape($remision['Sexo']) ?></td></tr>
            <tr><td><strong>Edad:</strong></td><td><?= Security::escape($remision['Edad']) ?></td></tr>
        </table>
    </div>
    
    <div class="content-section">
        <h3>Datos de la Remisión</h3>
        <table>
            <tr><td><strong>Programa:</strong></td><td><?= Security::escape($remision['Programa']) ?></td></tr>
            <tr><td><strong>Fecha Visita:</strong></td><td><?= Security::escape($remision['Fecha_visita']) ?></td></tr>
            <tr><td><strong>Fecha Digitación:</strong></td><td><?= Security::escape($remision['Fecha_digitacion']) ?></td></tr>
        </table>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="buscar.php" class="btn">Volver</a>
</div>
