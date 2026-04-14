<?php
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';

header('Content-Type: application/json');

$tipo = $_POST['tipo'] ?? '';

if (empty($tipo)) {
    echo json_encode([]);
    exit;
}

$db = new Database();
$usuarios = $db->fetchAll(
    "SELECT login FROM usuarios WHERE tipo = ? ORDER BY login ASC",
    [$tipo]
);

echo json_encode($usuarios);
