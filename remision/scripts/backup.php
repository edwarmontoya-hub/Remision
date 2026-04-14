<?php
define('DEBUG_MODE', false);

$date = date('Y-m-d_His');
$backupDir = __DIR__ . '/../backups';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$dbName = 'remision';
$dbUser = 'root';
$dbPass = '';

$backupFile = $backupDir . '/remision_' . $date . '.sql';
$zipFile = $backupDir . '/remision_' . $date . '.sql.gz';

echo "Iniciando backup de base de datos...\n";

$command = "mysqldump -u {$dbUser}";
if ($dbPass) {
    $command .= " -p" . escapeshellarg($dbPass);
}
$command .= " {$dbName} > " . escapeshellarg($backupFile);

exec($command, $output, $returnCode);

if ($returnCode === 0) {
    echo "Backup completado: {$backupFile}\n";
    
    $zip = gzopen($zipFile, 'w9');
    gzwrite($zip, file_get_contents($backupFile));
    gzclose($zip);
    
    unlink($backupFile);
    echo "Archivo comprimido: {$zipFile}\n";
    
    $files = glob($backupDir . '/remision_*.sql.gz');
    $thirtyDaysAgo = strtotime('-30 days');
    
    foreach ($files as $file) {
        if (filemtime($file) < $thirtyDaysAgo) {
            unlink($file);
            echo "Eliminado backup antiguo: {$file}\n";
        }
    }
    
    echo "Proceso completado exitosamente.\n";
} else {
    echo "ERROR: Falló el backup\n";
    echo "Detalles: " . implode("\n", $output) . "\n";
    exit(1);
}
