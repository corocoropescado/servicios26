<?php
session_start();

require_once 'panel_credentials.php';

if (isset($_SESSION['panel_logged_in']) && $_SESSION['panel_logged_in'] === true) {
    header('Location: panel.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($usuario === PANEL_USER && $password === PANEL_PASS) {
        $_SESSION['panel_logged_in'] = true;
        header('Location: panel.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Panel de Administración</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: #111;
            border: 1px solid #222;
            padding: 48px 40px;
            border-radius: 0;
            width: 100%;
            max-width: 380px;
        }

        .lock-icon {
            text-align: center;
            margin-bottom: 8px;
        }

        .lock-icon svg { width: 32px; height: 32px; }

        .login-container h1 {
            color: #fff;
            margin-bottom: 6px;
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .subtitle {
            text-align: center;
            color: #555;
            font-size: 13px;
            margin-bottom: 36px;
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #888;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .form-group input {
            width: 100%;
            padding: 11px 14px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 0;
            font-size: 14px;
            color: #fff;
            transition: border-color 0.2s;
        }

        .form-group input::placeholder { color: #444; }

        .form-group input:focus {
            outline: none;
            border-color: #00c853;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            background: #00c853;
            color: #000;
            border: none;
            border-radius: 0;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.4px;
            transition: background 0.2s;
        }

        .btn-login:hover { background: #00e676; }

        .error-message {
            background: #1a0a0a;
            border: 1px solid #3a1a1a;
            color: #ff5555;
            padding: 10px 14px;
            border-radius: 0;
            margin-bottom: 20px;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="lock-icon">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5" y="11" width="14" height="10" rx="2" stroke="#00c853" stroke-width="1.5"/>
                <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke="#00c853" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="12" cy="16" r="1.5" fill="#00c853"/>
            </svg>
        </div>
        <h1>Panel de Administración</h1>
        <p class="subtitle">Acceso restringido</p>

        <?php if ($error): ?>
            <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Tu usuario" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Ingresar</button>
        </form>
    </div>
</body>
</html>