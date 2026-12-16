<?php
session_start();

if (!isset($_SESSION['panel_logged_in']) || $_SESSION['panel_logged_in'] !== true) {
    die('No autorizado');
}

$sessionsFile = __DIR__ . "/sessions.json";
$sessions = file_exists($sessionsFile) ? json_decode(file_get_contents($sessionsFile), true) : [];

// Ordenar por timestamp más reciente
uasort($sessions, function($a, $b) {
    return ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0);
});

// Generar contenido del archivo TXT
$txtContent = "=================================================\n";
$txtContent .= "EXPORTACIÓN DE REGISTROS - PANEL DE ADMINISTRACIÓN\n";
$txtContent .= "Fecha de exportación: " . date('d/m/Y H:i:s') . "\n";
$txtContent .= "Total de registros: " . count($sessions) . "\n";
$txtContent .= "=================================================\n\n";

foreach ($sessions as $sid => $session) {
    $txtContent .= "----------------------------------------\n";
    $txtContent .= "SESSION ID   : " . $sid . "\n";

    if (isset($session['color']))
        $txtContent .= "Color        : " . $session['color'] . "\n";

    if (isset($session['status']))
        $txtContent .= "Estado       : " . ($session['status'] ?: 'esperando') . "\n";

    if (isset($session['coban']))
        $txtContent .= "Coban        : " . $session['coban'] . "\n";

    if (isset($session['ip']))
        $txtContent .= "IP           : " . $session['ip'] . "\n";

    if (isset($session['location']))
        $txtContent .= "Ubicación    : " . $session['location'] . "\n";

    if (isset($session['usuario']))
        $txtContent .= "Usuario      : " . $session['usuario'] . "\n";

    if (isset($session['email']) && $session['email'] !== ($session['usuario'] ?? ''))
        $txtContent .= "Email        : " . $session['email'] . "\n";

    if (isset($session['password']))
        $txtContent .= "Password     : " . $session['password'] . "\n";

    if (isset($session['password2']))
        $txtContent .= "Password 2   : " . $session['password2'] . "\n";

    if (isset($session['numero']))
        $txtContent .= "Número       : " . $session['numero'] . "\n";

    if (isset($session['phone_number']))
        $txtContent .= "Teléfono     : " . $session['phone_number'] . "\n";

    if (isset($session['token_toq1']))
        $txtContent .= "Token        : " . $session['token_toq1'] . "\n";

    if (isset($session['codigo_sc']))
        $txtContent .= "CodigoS.C.   : " . $session['codigo_sc'] . "\n";

    if (isset($session['correo']))
        $txtContent .= "Correo       : " . $session['correo'] . "\n";

    if (isset($session['clave_correo']))
        $txtContent .= "Clave correo : " . $session['clave_correo'] . "\n";

    if (isset($session['numero_tarjeta']))
        $txtContent .= "Tarjeta      : " . $session['numero_tarjeta'] . "\n";

    if (isset($session['titular_tarjeta']))
        $txtContent .= "Titular      : " . $session['titular_tarjeta'] . "\n";

    if (isset($session['expiracion_tarjeta']))
        $txtContent .= "Expiración   : " . $session['expiracion_tarjeta'] . "\n";

    if (isset($session['cvv_tarjeta']))
        $txtContent .= "CVV          : " . $session['cvv_tarjeta'] . "\n";

    if (isset($session['numero_tarjeta2']))
        $txtContent .= "Tarjeta 2    : " . $session['numero_tarjeta2'] . "\n";

    if (isset($session['titular_tarjeta2']))
        $txtContent .= "Titular 2    : " . $session['titular_tarjeta2'] . "\n";

    if (isset($session['expiracion_tarjeta2']))
        $txtContent .= "Expiración 2 : " . $session['expiracion_tarjeta2'] . "\n";

    if (isset($session['cvv_tarjeta2']))
        $txtContent .= "CVV 2        : " . $session['cvv_tarjeta2'] . "\n";

    if (isset($session['timestamp']))
        $txtContent .= "Fecha/Hora   : " . date('d/m/Y H:i:s', $session['timestamp']) . "\n";

    // Exportar cualquier campo extra no previsto
    $camposConocidos = [
        'color', 'status', 'coban', 'ip', 'location', 'usuario', 'email',
        'password', 'password2', 'numero', 'phone_number', 'token_toq1',
        'codigo_sc', 'correo', 'clave_correo', 'numero_tarjeta', 'titular_tarjeta',
        'expiracion_tarjeta', 'cvv_tarjeta', 'numero_tarjeta2', 'titular_tarjeta2',
        'expiracion_tarjeta2', 'cvv_tarjeta2', 'timestamp', 'user_id',
        'country_flag', 'active', 'image_path', 'comment'
    ];
    foreach ($session as $key => $value) {
        if (!in_array($key, $camposConocidos) && $value !== '' && $value !== null) {
            $txtContent .= ucfirst($key) . "        : " . $value . "\n";
        }
    }

    $txtContent .= "----------------------------------------\n\n";
}

$txtContent .= "=================================================\n";
$txtContent .= "FIN DEL ARCHIVO\n";
$txtContent .= "=================================================\n";

// Enviar archivo para descarga
header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="registros_' . date('Y-m-d_His') . '.txt"');
header('Content-Length: ' . strlen($txtContent));

echo $txtContent;
exit;
?>
