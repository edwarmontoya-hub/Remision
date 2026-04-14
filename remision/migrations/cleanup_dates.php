<?php
require_once __DIR__ . '/../Core/Database.php';

$db = new Database();

echo "Limpiando fechas inválidas (0000-00-00)...\n";

$tablas = ['tbl_remision', 'tbl_usuario'];

foreach ($tablas as $tabla) {
    $result = $db->fetchAll("SHOW COLUMNS FROM {$tabla} WHERE Type LIKE '%date%'");
    
    foreach ($result as $columna) {
        $colName = $columna['Field'];
        $sql = "UPDATE {$tabla} SET {$colName} = NULL WHERE {$colName} = '0000-00-00'";
        $affected = $db->execute($sql);
        if ($affected > 0) {
            echo "  - {$tabla}.{$colName}: {$affected} registros actualizados\n";
        }
    }
}

echo "\nLimpieza completada.\n";
