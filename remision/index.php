<?php
session_start();
session_destroy();
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';
require_once $basePath . 'Utils/Security.php';

Security::setSecurityHeaders();

if (isset($_SESSION['auth_logged_in']) && $_SESSION['auth_logged_in']) {
    header('Location: Principal.php');
    exit;
}

$db = new Database();
$tipos = $db->fetchAll("SELECT DISTINCT tipo FROM usuarios ORDER BY tipo ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REMISIONES - Municipio de Envigado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-naranja: #EB7711;
            --color-verde: #008400;
            --color-naranja-hover: #d4690f;
            --color-verde-hover: #007000;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e0e5ec 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            max-width: 500px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .header-card {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 40px 30px;
            text-align: center;
        }
        .header-card .logo {
            max-width: 80px;
            margin-bottom: 15px;
            filter: brightness(0) invert(1);
        }
        .header-card h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .header-card h2 {
            font-size: 1rem;
            font-weight: 400;
            opacity: 0.95;
        }
        .header-card h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-top: 15px;
        }
        .body-card {
            padding: 40px 30px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-naranja);
            box-shadow: 0 0 0 0.2rem rgba(235, 119, 17, 0.2);
        }
        .btn-login {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            border: none;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(235, 119, 17, 0.4);
            color: white;
        }
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        #usuarioField, #passwordField {
            display: none;
        }
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        .step {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #e9ecef;
            transition: all 0.3s ease;
        }
        .step.active {
            background: var(--color-naranja);
            transform: scale(1.2);
        }
        .step.completed {
            background: var(--color-verde);
        }
        .color-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--color-naranja) 0%, var(--color-verde) 100%);
        }
    </style>
</head>
<body>
    <div class="color-bar"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="login-card">
                <div class="card">
                    <div class="header-card">
                        <img src="assets/escudo.png" alt="Escudo Envigado" class="logo">
                        <h1>MUNICIPIO DE ENVIGADO</h1>
                        <h2>Secretaría de Salud</h2>
                        <h3><i class="bi bi-file-earmark-medical"></i> SISTEMA DE REMISIONES</h3>
                    </div>
                    <div class="body-card">
                        <div class="step-indicator">
                            <div class="step active" id="step1"></div>
                            <div class="step" id="step2"></div>
                            <div class="step" id="step3"></div>
                        </div>

                        <form id="loginForm" method="POST" action="Principal.php">
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="bi bi-building me-2"></i>Entidad Responsable:
                                </label>
                                <select name="txt_tipo" id="tipoSelect" class="form-select" required onchange="loadUsers()">
                                    <option value="">-- Seleccione Entidad --</option>
                                    <?php foreach ($tipos as $tipo): ?>
                                        <option value="<?= Security::escape($tipo['tipo']) ?>">
                                            <?= Security::escape($tipo['tipo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div id="usuarioField">
                                <div class="mb-4">
                                    <label class="form-label">
                                        <i class="bi bi-person me-2"></i>Usuario:
                                    </label>
                                    <select name="txt_usuario" id="usuarioSelect" class="form-select" required onchange="showPassword()">
                                        <option value="">-- Seleccione Usuario --</option>
                                    </select>
                                    <div class="error-message" id="userError">Error al cargar usuarios</div>
                                </div>
                            </div>

                            <div id="passwordField">
                                <div class="mb-4">
                                    <label class="form-label">
                                        <i class="bi bi-lock me-2"></i>Contraseña:
                                    </label>
                                    <input type="password" name="txt_clave" id="passwordInput" class="form-control" placeholder="Ingrese su contraseña" required>
                                </div>
                                <input type="hidden" name="hid_tipo" id="hidTipo">
                                <button type="submit" class="btn btn-login w-100" id="submitBtn" disabled>
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    <span id="btnText">Iniciar Sesión</span>
                                </button>
                            </div>
                        </form>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger mt-3 text-center">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Usuario o contraseña incorrectos
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadUsers() {
            const tipo = document.getElementById('tipoSelect').value;
            const usuarioField = document.getElementById('usuarioField');
            const usuarioSelect = document.getElementById('usuarioSelect');
            const passwordField = document.getElementById('passwordField');
            const submitBtn = document.getElementById('submitBtn');
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const hidTipo = document.getElementById('hidTipo');

            if (tipo === '') {
                usuarioField.style.display = 'none';
                passwordField.style.display = 'none';
                submitBtn.disabled = true;
                step1.classList.add('active');
                step1.classList.remove('completed');
                step2.classList.remove('active');
                return;
            }

            hidTipo.value = tipo;
            usuarioSelect.innerHTML = '<option value="">Cargando usuarios...</option>';
            usuarioField.style.display = 'block';
            passwordField.style.display = 'none';
            submitBtn.disabled = true;
            step1.classList.add('completed');
            step1.classList.remove('active');
            step2.classList.add('active');

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'get_usuarios.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    try {
                        const usuarios = JSON.parse(xhr.responseText);
                        usuarioSelect.innerHTML = '<option value="">-- Seleccione Usuario --</option>';
                        usuarios.forEach(function(usuario) {
                            const option = document.createElement('option');
                            option.value = usuario.login;
                            option.textContent = usuario.login;
                            usuarioSelect.appendChild(option);
                        });
                    } catch (e) {
                        usuarioSelect.innerHTML = '<option value="">Error al cargar</option>';
                        document.getElementById('userError').style.display = 'block';
                    }
                }
            };
            xhr.send('tipo=' + encodeURIComponent(tipo));
        }

        function showPassword() {
            const usuario = document.getElementById('usuarioSelect').value;
            const passwordField = document.getElementById('passwordField');
            const submitBtn = document.getElementById('submitBtn');
            const step2 = document.getElementById('step2');
            const step3 = document.getElementById('step3');

            if (usuario === '') {
                passwordField.style.display = 'none';
                submitBtn.disabled = true;
                step2.classList.add('active');
                step2.classList.remove('completed');
                step3.classList.remove('active');
                return;
            }

            passwordField.style.display = 'block';
            submitBtn.disabled = false;
            step2.classList.add('completed');
            step2.classList.remove('active');
            step3.classList.add('active');
            document.getElementById('passwordInput').focus();
        }
    </script>
</body>
</html>
