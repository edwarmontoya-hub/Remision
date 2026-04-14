<?php
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/Migration.php';

$migration = new Migration();

$migration->up('001_add_indexes', function($db) {
    $db->execute("ALTER TABLE `tbl_remision` ADD INDEX `idx_identificacion` (`Identificacion`)");
    $db->execute("ALTER TABLE `tbl_remision` ADD INDEX `idx_programa` (`Programa`)");
    $db->execute("ALTER TABLE `tbl_remision` ADD INDEX `idx_fecha_digitacion` (`Fecha_digitacion`)");
    $db->execute("ALTER TABLE `tbl_usuario` ADD INDEX `idx_identificacion` (`Identificacion`)");
});

$migration->up('002_add_primary_keys', function($db) {
    $db->execute("ALTER TABLE `barrios` ADD PRIMARY KEY (`Codigo`)");
    $db->execute("ALTER TABLE `eps` ADD PRIMARY KEY (`codigo_eps`)");
    $db->execute("ALTER TABLE `remision_pyp` ADD PRIMARY KEY (`Codigo`)");
    $db->execute("ALTER TABLE `remision_pyp_ingreso` ADD PRIMARY KEY (`Codigo`)");
    $db->execute("ALTER TABLE `remision_secretaria` ADD PRIMARY KEY (`Codigo`)");
    $db->execute("ALTER TABLE `remision_secretaria_ingreso` ADD PRIMARY KEY (`Codigo`)");
    $db->execute("ALTER TABLE `tbl_usuario` ADD PRIMARY KEY (`Id`)");
    $db->execute("ALTER TABLE `tbl_remision` ADD PRIMARY KEY (`Id`)");
    $db->execute("ALTER TABLE `usuarios` ADD PRIMARY KEY (`login`)");
});

$migration->up('003_add_foreign_keys', function($db) {
    $db->execute("ALTER TABLE `tbl_usuario` 
        ADD CONSTRAINT `fk_usuario_barrio` 
        FOREIGN KEY (`Barrio`) REFERENCES `barrios`(`Codigo`) 
        ON DELETE SET NULL ON UPDATE CASCADE");
});

$migration->up('004_add_timestamps', function($db) {
    $db->execute("ALTER TABLE `tbl_usuario` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    $db->execute("ALTER TABLE `tbl_usuario` ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    $db->execute("ALTER TABLE `tbl_remision` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    $db->execute("ALTER TABLE `tbl_remision` ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
});

echo "\nEstado de migraciones:\n";
$migration->status();
