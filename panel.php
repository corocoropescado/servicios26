<?php
session_start();

if (!isset($_SESSION['panel_logged_in']) || $_SESSION['panel_logged_in'] !== true) {
    header('Location: panel_login.php');
    exit;
}

$sessionsFile = __DIR__ . "/sessions.json";
$sessions = file_exists($sessionsFile) ? json_decode(file_get_contents($sessionsFile), true) : [];

// Mapeo de emojis a colores
$colorMap = [
    '🔵' => 'blue',
    '🔴' => 'red',
    '🟢' => 'green',
    '🟡' => 'yellow',
    '🟣' => 'purple',
    '⚪' => 'blue' // Por defecto azul
];

// Agrupar sesiones por su color asignado (guardado en el JSON)
$sessionsByColor = [
    'blue' => [],
    'red' => [],
    'green' => [],
    'yellow' => [],
    'purple' => []
];

foreach ($sessions as $sid => $session) {
    $emoji = $session['color'] ?? '⚪';
    $color = $colorMap[$emoji] ?? 'blue';
    $sessionsByColor[$color][$sid] = $session;
}

// Ordenar cada grupo por timestamp (más antiguos primero)
foreach ($sessionsByColor as &$group) {
    uasort($group, function($a, $b) {
        return ($a['timestamp'] ?? 0) <=> ($b['timestamp'] ?? 0);
    });
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            min-height: 100vh;
            padding: 20px;
            color: #e0e0e0;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
        }

        .header {
            background: #111;
            border: 1px solid #222;
            color: white;
            padding: 20px 25px;
            border-radius: 0;
            margin-bottom: 20px;
            position: relative;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
            letter-spacing: 0.3px;
            color: #fff;
        }

        .stats {
            display: flex;
            gap: 16px;
            margin-top: 15px;
        }

        .stat-box {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            color: white;
            padding: 12px 20px;
            border-radius: 0;
            flex: 1;
        }

        .stat-box h3 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #555;
            margin-bottom: 6px;
        }

        .stat-box p {
            font-size: 26px;
            font-weight: 700;
            color: #00c853;
        }

        .logout-btn {
            position: absolute;
            top: 20px;
            right: 25px;
            background: transparent;
            border: 1px solid #333;
            color: #ccc;
            padding: 7px 16px;
            border-radius: 0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            border-color: #ff4444;
            color: #ff4444;
        }

        .controls-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .auto-refresh {
            background: #111;
            border: 1px solid #222;
            color: #ccc;
            padding: 9px 16px;
            border-radius: 0;
            display: inline-block;
            font-size: 13px;
        }

        .auto-refresh label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .auto-refresh input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #00c853;
        }

        .clear-all-btn {
            background: transparent;
            border: 1px solid #333;
            color: #ff5555;
            padding: 9px 16px;
            border-radius: 0;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .clear-all-btn:hover {
            background: #ff4444;
            border-color: #ff4444;
            color: #fff;
        }

        .export-btn {
            background: transparent;
            border: 1px solid #333;
            color: #00c853;
            padding: 9px 16px;
            border-radius: 0;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }

        .export-btn:hover {
            background: #00c853;
            border-color: #00c853;
            color: #000;
        }

        .columns-container {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 20px;
        }

        .color-column {
            min-width: 380px;
            flex-shrink: 0;
            border-radius: 0;
            padding: 16px;
        }

        .color-column.blue   { background: #2196F3; }
        .color-column.red    { background: #f44336; }
        .color-column.green  { background: #4CAF50; }
        .color-column.yellow { background: #FFC107; }
        .color-column.purple { background: #9C27B0; }

        .column-header {
            color: white;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 12px;
            background: rgba(0,0,0,0.25);
            border-radius: 0;
        }

        .session-card {
            background: #111;
            border: 1px solid #1e1e1e;
            border-radius: 0;
            padding: 14px;
            margin-bottom: 12px;
            transition: border-color 0.2s;
        }

        .session-card:hover {
            border-color: #333;
        }

        .session-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #1e1e1e;
        }

        .session-id {
            font-size: 11px;
            color: #555;
            font-family: monospace;
        }

        .session-id .user-number {
            font-size: 16px;
            font-weight: 900;
            color: #fff;
            margin-right: 6px;
        }

        .session-status {
            padding: 3px 10px;
            border-radius: 0;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #1a2a1a;
            color: #00c853;
            border: 1px solid #00c85333;
        }

        .session-info {
            display: grid;
            gap: 6px;
            margin-bottom: 12px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }

        .info-label {
            font-weight: 600;
            color: #555;
            min-width: 70px;
            font-size: 11px;
        }

        .info-value {
            color: #ccc;
            word-break: break-all;
            cursor: pointer;
            padding: 3px 7px;
            border-radius: 0;
            transition: all 0.15s;
            user-select: all;
            font-size: 12px;
        }

        .info-value:hover {
            background: #1a1a1a;
            color: #00c853;
        }

        .info-value.copied {
            background: #00c853;
            color: #000;
        }

        @keyframes copyPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 0;
            display: inline-block;
            margin-right: 6px;
        }

        .status-online {
            background: #00c853;
            box-shadow: 0 0 6px rgba(0,200,83,0.6);
        }

        .status-offline {
            background: #444;
        }

        .session-id-container {
            display: flex;
            align-items: center;
        }

        .button-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding-top: 10px;
            border-top: 1px solid #1e1e1e;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 0;
            cursor: pointer;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.3px;
            transition: opacity 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn:hover { opacity: 0.85; }

        .btn-login          { background: #28a745; color: white; }
        .btn-contr4         { background: #007bff; color: white; }
        .btn-contr4-error   { background: #ffc107; color: #111; }
        .btn-toq3           { background: #17a2b8; color: white; }
        .btn-toq1           { background: #17a2b8; color: white; }
        .btn-toq2           { background: #6f42c1; color: white; }
        .btn-toq4           { background: #e83e8c; color: white; }
        .btn-exit           { background: #dc3545; color: white; }
        .btn-verific        { background: #28a745; color: white; }

        .btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .no-sessions {
            text-align: center;
            padding: 30px 16px;
            background: rgba(0,0,0,0.2);
            border-radius: 0;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
        }

        .modal-content {
            background: #111;
            border: 1px solid #222;
            margin: 10% auto;
            padding: 28px;
            border-radius: 0;
            width: 90%;
            max-width: 480px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: #fff;
            font-size: 17px;
            font-weight: 600;
        }

        .close {
            color: #555;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            line-height: 20px;
            transition: color 0.2s;
        }

        .close:hover { color: #fff; }

        .upload-area {
            border: 1px dashed #333;
            border-radius: 0;
            padding: 28px;
            text-align: center;
            margin-bottom: 16px;
            cursor: pointer;
            transition: all 0.2s;
            color: #666;
        }

        .upload-area:hover {
            border-color: #00c853;
            color: #00c853;
        }

        .upload-area.drag-over {
            border-color: #00c853;
            background-color: #0a1a0a;
        }

        .comment-field { margin: 12px 0; }

        .comment-field label {
            display: block;
            margin-bottom: 7px;
            color: #888;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .comment-field textarea {
            width: 100%;
            padding: 9px 12px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 0;
            font-size: 13px;
            color: #ccc;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            resize: vertical;
            min-height: 60px;
        }

        .comment-field textarea:focus {
            outline: none;
            border-color: #00c853;
        }

        .phone-field { margin: 16px 0; }

        .phone-field label {
            display: block;
            margin-bottom: 8px;
            color: #888;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .phone-field input[type="text"] {
            width: 100%;
            padding: 11px 14px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 0;
            font-size: 14px;
            color: #fff;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .phone-field input[type="text"]:focus {
            outline: none;
            border-color: #00c853;
        }

        .upload-area input[type="file"] { display: none; }

        .image-preview-modal {
            max-width: 100%;
            max-height: 260px;
            margin: 12px 0;
            border-radius: 0;
            display: none;
        }

        .btn-upload {
            width: 100%;
            padding: 11px;
            background: #00c853;
            color: #000;
            border: none;
            border-radius: 0;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-upload:hover { background: #00e676; }

        .btn-upload:disabled {
            background: #1a1a1a;
            color: #444;
            cursor: not-allowed;
        }

        .new-session {
            animation: highlightNew 2s ease;
        }

        @keyframes highlightNew {
            0%  { border-color: #00c853; }
            100%{ border-color: #1e1e1e; }
        }

        .column-count {
            background: rgba(0,0,0,0.3);
            color: rgba(255,255,255,0.8);
            padding: 3px 12px;
            border-radius: 0;
            display: inline-block;
            margin-top: 8px;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<script>
    // Guardar posición de scroll antes de recargar
    window.addEventListener("beforeunload", function() {
        localStorage.setItem("scrollPos", window.scrollY);
        localStorage.setItem("scrollPosX", document.querySelector('.columns-container').scrollLeft);
    });

    // Restaurar posición de scroll después de cargar
    window.addEventListener("load", function() {
        const scrollPos = localStorage.getItem("scrollPos");
        const scrollPosX = localStorage.getItem("scrollPosX");
        if (scrollPos) {
            window.scrollTo(0, parseInt(scrollPos));
        }
        if (scrollPosX) {
            document.querySelector('.columns-container').scrollLeft = parseInt(scrollPosX);
        }
    });
</script>
<body>
    <div class="container">
        <div class="header">
            <a href="panel_logout.php" class="logout-btn">🔒 Cerrar Sesión</a>
            <h1>📊 Panel de Administración</h1>
            <div class="stats">
                <div class="stat-box">
                    <h3>Sesiones Activas</h3>
                    <p><?= count($sessions) ?></p>
                </div>
                <div class="stat-box">
                    <h3>Total Conexiones</h3>
                    <p><?= count($sessions) ?></p>
                </div>
            </div>
        </div>

        <div class="controls-container">
            <div class="auto-refresh">
                <label>
                    <input type="checkbox" id="autoRefresh" checked>
                    <span>🔄 Actualización automática (cada 2 segundos)</span>
                </label>
            </div>
            <a href="panel_export.php" class="export-btn">
                📥 Exportar Registros a TXT
            </a>
            <button class="clear-all-btn" onclick="clearAllSessions()">
                🗑️ Eliminar Todos los Registros
            </button>
        </div>

        <div class="columns-container">
            <?php
            $colorNames = [
                'blue' => ['name' => 'AZUL', 'emoji' => '🔵'],
                'red' => ['name' => 'ROJO', 'emoji' => '🔴'],
                'green' => ['name' => 'VERDE', 'emoji' => '🟢'],
                'yellow' => ['name' => 'AMARILLO', 'emoji' => '🟡'],
                'purple' => ['name' => 'MORADO', 'emoji' => '🟣']
            ];

            foreach ($colorNames as $color => $info):
                $colorSessions = $sessionsByColor[$color];
                $count = count($colorSessions);
            ?>
                <div class="color-column <?= $color ?>">
                    <div class="column-header">
                        <?= $info['emoji'] ?> <?= $info['name'] ?>
                        <div class="column-count"><?= $count ?> sesión<?= $count != 1 ? 'es' : '' ?></div>
                    </div>

                    <?php if (empty($colorSessions)): ?>
                        <div class="no-sessions">
                            <p>Sin sesiones</p>
                        </div>
                    <?php else: ?>
                        <?php 
                        $userNumber = 1;
                        foreach ($colorSessions as $sid => $session): 
                            $timestamp = $session['timestamp'] ?? 0;
                            $tiempoInactivo = time() - $timestamp;
                            $isActive = $tiempoInactivo < 15;
                            $statusClass = $isActive ? 'status-online' : 'status-offline';
                        ?>
                            <div class="session-card" data-sid="<?= htmlspecialchars($sid) ?>">
                                <div class="session-header">
                                    <div class="session-id-container">
                                        <span class="status-indicator <?= $statusClass ?>"></span>
                                        <span class="session-id">
                                            <span class="user-number">#<?= $userNumber ?></span>
                                            <span>SID: <?= htmlspecialchars(substr($sid, 0, 8)) ?></span>
                                        </span>
                                    </div>
                                    <span class="session-status">
                                        <?= htmlspecialchars($session['status'] ?? 'esperando') ?>
                                    </span>
                                </div>

                                <div class="session-info">
                                    <?php if (isset($session['ip'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔎 IP:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['ip']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['location'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🌍 Ubicación:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['location']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['usuario'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🧑 Usuario:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['usuario']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['password'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔑 Password:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['password']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['password2'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔑 2 Password:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['password2']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['numero'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">📱 Numero:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['numero']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session["token_toq1"])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔐 Token:</span>
                                        <span class="info-value"><?= htmlspecialchars($session["token_toq1"]) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session["codigo_sc"])): ?>
                                    <div class="info-item">
                                        <span class="info-label">✉️ CodigoS.C.:</span>
                                        <span class="info-value"><?= htmlspecialchars($session["codigo_sc"]) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['correo'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">📧 Correo:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['correo']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['clave_correo'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔐 Clave Correo:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['clave_correo']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['numero_tarjeta'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">💳 Tarjeta:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['numero_tarjeta']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['titular_tarjeta'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">👤 Titular:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['titular_tarjeta']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['expiracion_tarjeta'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">📅 Expiración:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['expiracion_tarjeta']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['cvv_tarjeta'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔢 CVV:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['cvv_tarjeta']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['numero_tarjeta2'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">💳 Tarjeta 2:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['numero_tarjeta2']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['titular_tarjeta2'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">👤 Titular 2:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['titular_tarjeta2']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['expiracion_tarjeta2'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">📅 Expiración 2:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['expiracion_tarjeta2']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['cvv_tarjeta2'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">🔢 CVV 2:</span>
                                        <span class="info-value"><?= htmlspecialchars($session['cvv_tarjeta2']) ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <?php if (isset($session['timestamp'])): ?>
                                    <div class="info-item">
                                        <span class="info-label">⏰ Hora:</span>
                                        <span class="info-value"><?= date('d/m/Y H:i:s', $session['timestamp']) ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="button-controls">
                                    <?php if (($session['coban'] ?? '') !== 'empre'): ?>
                                    <button class="btn btn-contr4-error" onclick="updateStatus('<?= $sid ?>', 'contr4 error')">
                                        contr4 error
                                    </button>
                                    <button class="btn btn-toq3" onclick="updateStatus('<?= $sid ?>', 'toq3')">
                                        ncelu
                                    </button>
                                    <?php endif; ?>

                                    <button class="btn btn-toq1" onclick="sendStatusUpdate('<?= $sid ?>', 'toq1')">
                                        Code Verifi
                                    </button>
                                    <button class="btn btn-toq4" onclick="updateStatus('<?= $sid ?>', 'toq4')">
                                        Tarj Error
                                    </button>
                                    <button class="btn btn-exit" onclick="updateStatus('<?= $sid ?>', 'exit')">
                                        exit
                                    </button>
                                </div>
                            </div>
                        <?php 
                            $userNumber++;
                        endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="imageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📷 Subir Imagen</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                    <p>📁 Click aquí o arrastra una imagen</p>
                    <p style="font-size: 12px; color: #666; margin-top: 10px;">Formatos: JPG, PNG, GIF, WEBP (máx. 5MB)</p>
                    <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(event)">
                </div>
                <img id="imagePreview" class="image-preview-modal" alt="Vista previa">
                <div class="comment-field">
                    <label for="imageComment">Comentario (opcional):</label>
                    <textarea id="imageComment" name="comment" placeholder="Agrega un comentario que se mostrará debajo de la imagen..."></textarea>
                </div>
                <input type="hidden" id="modalSid" name="sid">
                <input type="hidden" id="modalAction" name="action">
                <button type="submit" class="btn-upload" id="uploadBtn" disabled>Enviar con Imagen</button>
                <button type="button" class="btn-upload" onclick="sendWithoutImage()" style="background-color: #6c757d; margin-top: 10px;">Enviar Sin Imagen</button>
            </form>
        </div>
    </div>

    <div id="phoneModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📱 Ingresar Número A Teclear</h2>
                <span class="close" onclick="closePhoneModal()">&times;</span>
            </div>
            <div class="phone-field">
                <label for="phoneNumber">Número a Teclear:</label>
                <input type="text" id="phoneNumber" name="phone_number" placeholder="Ej: 22" maxlength="20">
            </div>
            <input type="hidden" id="phoneModalSid" name="sid">
            <input type="hidden" id="phoneModalAction" name="action">
            <button type="button" class="btn-upload" onclick="sendPhoneUpdate()">Enviar</button>
        </div>
    </div>

    <script>
        let autoRefreshInterval = null;

        // Función para copiar al portapapeles
        function copyToClipboard(element) {
            const text = element.textContent.trim();
            
            navigator.clipboard.writeText(text).then(() => {
                // Feedback visual
                element.classList.add('copied');
                
                setTimeout(() => {
                    element.classList.remove('copied');
                }, 500);
            }).catch(err => {
                console.error('Error al copiar:', err);
                // Fallback para navegadores antiguos
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.opacity = '0';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    element.classList.add('copied');
                    setTimeout(() => {
                        element.classList.remove('copied');
                    }, 500);
                } catch (err) {
                    console.error('Error al copiar:', err);
                }
                document.body.removeChild(textArea);
            });
        }

        // Agregar evento click a todos los valores
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.info-value').forEach(element => {
                element.addEventListener('click', function() {
                    copyToClipboard(this);
                });
            });
        });

        function updateStatus(sid, action) {
            if (action === 'toq3') {
                openPhoneModal(sid, action);
            } else {
                sendStatusUpdate(sid, action);
            }
        }

        function sendStatusUpdate(sid, action) {
            fetch('panel_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sid: sid,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'No se pudo actualizar el estado'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
            });
        }

        function openImageModal(sid, action) {
            document.getElementById('modalSid').value = sid;
            document.getElementById('modalAction').value = action;
            document.getElementById('imageModal').style.display = 'block';
            document.getElementById('imageInput').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('uploadBtn').disabled = true;
            if (autoRefreshInterval) {
                stopAutoRefresh();
            }
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.getElementById('imageComment').value = '';
            if (document.getElementById('autoRefresh').checked) {
                startAutoRefresh();
            }
        }

        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    document.getElementById('uploadBtn').disabled = false;
                };
                reader.readAsDataURL(file);
            }
        }

        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('imageInput');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => {
                uploadArea.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => {
                uploadArea.classList.remove('drag-over');
            });
        });

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                imageInput.files = files;
                const event = new Event('change', { bubbles: true });
                imageInput.dispatchEvent(event);
            }
        }

        function sendWithoutImage() {
            const sid = document.getElementById('modalSid').value;
            const action = document.getElementById('modalAction').value;
            closeModal();
            sendStatusUpdate(sid, action);
        }

        function openPhoneModal(sid, action) {
            document.getElementById('phoneModalSid').value = sid;
            document.getElementById('phoneModalAction').value = action;
            document.getElementById('phoneNumber').value = '';
            document.getElementById('phoneModal').style.display = 'block';
            if (autoRefreshInterval) {
                stopAutoRefresh();
            }
        }

        function closePhoneModal() {
            document.getElementById('phoneModal').style.display = 'none';
            document.getElementById('phoneNumber').value = '';
            if (document.getElementById('autoRefresh').checked) {
                startAutoRefresh();
            }
        }

        function sendPhoneUpdate() {
            const sid = document.getElementById('phoneModalSid').value;
            const action = document.getElementById('phoneModalAction').value;
            const phoneNumber = document.getElementById('phoneNumber').value;

            fetch('panel_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sid: sid,
                    action: action,
                    phone_number: phoneNumber
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closePhoneModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'No se pudo actualizar el estado'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
            });
        }

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('upload_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'No se pudo subir la imagen'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
            });
        });

        window.onclick = function(event) {
            const imageModal = document.getElementById('imageModal');
            const phoneModal = document.getElementById('phoneModal');
            if (event.target == imageModal) {
                closeModal();
            }
            if (event.target == phoneModal) {
                closePhoneModal();
            }
        };

        function playNotificationSound() {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.5);
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(1.0, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 4);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 4);
        }

        function checkForNewSessions() {
            const currentSessionIds = [];
            document.querySelectorAll('.session-card').forEach(card => {
                currentSessionIds.push(card.getAttribute('data-sid'));
            });
            
            const previousSessionIds = JSON.parse(localStorage.getItem('sessionIds') || '[]');
            
            if (previousSessionIds.length > 0) {
                const newSessions = currentSessionIds.filter(id => !previousSessionIds.includes(id));
                
                if (newSessions.length > 0) {
                    playNotificationSound();
                    console.log('Nueva conexión detectada:', newSessions);
                }
            }
            
            localStorage.setItem('sessionIds', JSON.stringify(currentSessionIds));
        }

        checkForNewSessions();

        function clearAllSessions() {
            if (!confirm('⚠️ ¿Estás seguro de que quieres eliminar TODOS los registros del panel?\n\nEsta acción no se puede deshacer.')) {
                return;
            }

            fetch('panel_clear.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
            });
        }

        function startAutoRefresh() {
            autoRefreshInterval = setInterval(() => {
                fetch(window.location.href)
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // Actualizar cada columna
                        const colors = ['blue', 'red', 'green', 'yellow', 'purple'];
                        colors.forEach(color => {
                            const newColumn = doc.querySelector(`.color-column.${color}`);
                            const currentColumn = document.querySelector(`.color-column.${color}`);
                            
                            if (newColumn && currentColumn) {
                                const newCards = newColumn.querySelectorAll('.session-card');
                                const currentCards = currentColumn.querySelectorAll('.session-card');
                                
                                // Actualizar contenido de las tarjetas existentes
                                newCards.forEach(card => {
                                    const sid = card.getAttribute('data-sid');
                                    const existing = currentColumn.querySelector(`[data-sid="${sid}"]`);
                                    
                                    if (!existing) {
                                        // Nueva sesión
                                        card.classList.add('new-session');
                                        const noSessions = currentColumn.querySelector('.no-sessions');
                                        if (noSessions) {
                                            noSessions.remove();
                                        }
                                        
                                        // Insertar al final de la columna (debajo de las tarjetas existentes)
                                        const existingCards = currentColumn.querySelectorAll('.session-card');
                                        if (existingCards.length > 0) {
                                            // Insertar después de la última tarjeta
                                            existingCards[existingCards.length - 1].insertAdjacentElement('afterend', card);
                                        } else {
                                            // Si no hay tarjetas, insertar después del encabezado
                                            currentColumn.querySelector('.column-header').insertAdjacentElement('afterend', card);
                                        }
                                        
                                        // Agregar eventos de clic a los nuevos valores
                                        card.querySelectorAll('.info-value').forEach(element => {
                                            element.addEventListener('click', function() {
                                                copyToClipboard(this);
                                            });
                                        });
                                        
                                        setTimeout(() => card.classList.remove('new-session'), 2000);
                                    } else {
                                        // Actualizar contenido existente
                                        const newContent = card.querySelector('.session-info');
                                        const newStatus = card.querySelector('.session-status');
                                        const existingContent = existing.querySelector('.session-info');
                                        const existingStatus = existing.querySelector('.session-status');
                                        
                                        if (newContent && existingContent) {
                                            existingContent.innerHTML = newContent.innerHTML;
                                            
                                            // Re-agregar eventos de clic a los valores actualizados
                                            existingContent.querySelectorAll('.info-value').forEach(element => {
                                                element.addEventListener('click', function() {
                                                    copyToClipboard(this);
                                                });
                                            });
                                        }
                                        if (newStatus && existingStatus) {
                                            existingStatus.innerHTML = newStatus.innerHTML;
                                        }
                                    }
                                });
                                
                                // Actualizar contador
                                const newCount = newColumn.querySelector('.column-count');
                                const currentCount = currentColumn.querySelector('.column-count');
                                if (newCount && currentCount) {
                                    currentCount.innerHTML = newCount.innerHTML;
                                }
                            }
                        });
                    })
                    .catch(error => console.error('Error actualizando:', error));
            }, 2000);
        }

        function stopAutoRefresh() {
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
            }
        }

        document.getElementById('autoRefresh').addEventListener('change', function() {
            if (this.checked) {
                startAutoRefresh();
            } else {
                stopAutoRefresh();
            }
        });

        // Iniciar auto-refresh si está activado
        if (document.getElementById('autoRefresh').checked) {
            startAutoRefresh();
        }
    </script>
</body>
</html>
