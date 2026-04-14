<?php
require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificacion = $_POST['Identificacion_original'] ?? '';
    
    $campos = [
        'Tipo_id', 'Identificacion', 'Primer_nombre', 'Segundo_nombre',
        'Primer_apellido', 'Segundo_apellido', 'Sexo', 'Fecha_nacimiento',
        'Direccion', 'Telefono', 'Celular', 'Barrio', 'Identificacion_cotizante'
    ];
    
    $updates = [];
    $valores = [];
    
    foreach ($campos as $campo) {
        if (isset($_POST[$campo])) {
            $updates[] = "{$campo} = ?";
            $valores[] = $_POST[$campo];
        }
    }
    
    if (!empty($updates) && !empty($identificacion)) {
        $valores[] = $identificacion;
        $sql = "UPDATE tbl_usuario SET " . implode(', ', $updates) . " WHERE Identificacion = ?";
        $stmt = $remision->prepare($sql);
        
        if ($stmt) {
            $tipos = str_repeat('s', count($valores));
            $stmt->bind_param($tipos, ...$valores);
            $stmt->execute();
            $stmt->close();
        }
    }
}
header('Location: Busca_usuarios_remision.php?id=' . urlencode($_POST['Identificacion_original'] ?? ''));
exit;