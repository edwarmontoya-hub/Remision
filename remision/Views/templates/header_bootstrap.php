<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema de Remisiones' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --envigado-color: #1a5276;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .header-card {
            background: linear-gradient(135deg, var(--envigado-color) 0%, #2980b9 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 30px;
            text-align: center;
        }
        .header-card h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .header-card h2 {
            font-size: 1.2rem;
            font-weight: 400;
            opacity: 0.9;
        }
        .header-card h3 {
            font-size: 1rem;
            font-weight: 300;
            opacity: 0.8;
            margin-top: 15px;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            border-radius: 25px;
        }
        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }
        .form-select {
            border-radius: 10px;
            padding: 12px;
        }
        .footer-text {
            text-align: center;
            color: #6c757d;
            font-size: 0.85rem;
            margin-top: 20px;
        }
        .menu-card {
            border-radius: 15px;
        }
        .menu-card .card-header {
            background: var(--envigado-color);
            color: white;
            border-radius: 15px 15px 0 0;
            font-weight: 600;
        }
        .menu-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        .menu-item:hover {
            background: #f8f9fa;
            padding-left: 30px;
        }
        .menu-item:last-child {
            border-bottom: none;
        }
        .menu-item a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }
        .menu-item a:hover {
            color: var(--primary-color);
        }
        .welcome-badge {
            background: var(--primary-color);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
        }
        .navbar-brand {
            font-weight: 700;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead th {
            background: var(--envigado-color);
            color: white;
            border: none;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        .btn-action {
            padding: 5px 15px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--envigado-color);">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-building"></i> Secretaría de Salud Envigado
            </a>
            <?php if (isset($user)): ?>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($user) ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container my-4">
