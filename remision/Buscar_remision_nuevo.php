<?php
$skipAuth = true;
$pageTitle = 'Buscar Remisiones';
$pageIcon = 'bi-search';

ob_start();
?>

<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-search me-2"></i>Búsqueda de Remisiones
            </div>
            <div class="card-body">
                <form method="GET" action="Buscar_remision_resultados.php">
                    <div class="mb-3">
                        <label class="form-label">Número de Identificación:</label>
                        <input type="text" name="identificacion" class="form-control" placeholder="Ingrese número de identificación">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre:</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ingrese nombre del paciente">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Desde:</label>
                        <input type="date" name="fecha_desde" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Hasta:</label>
                        <input type="date" name="fecha_hasta" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Buscar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list me-2"></i>Resultados
            </div>
            <div class="card-body">
                <p class="text-muted text-center">Realice una búsqueda para ver resultados.</p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/templates/main_header.php';
echo $content;
require_once __DIR__ . '/templates/main_footer.php';
