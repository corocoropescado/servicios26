<?php
session_start();

$coban = $_SESSION['coban'] ?? '';
$sid   = $_SESSION['sid'] ?? '';

// Si no hay sid en la sesión, redirigir a inicio
if (!$sid) {
    header('Location: index.html');
    exit;
}

if (!$coban) {
    echo "<h2>Error: no se definió el coban en la sesión.</h2>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no, viewport-fit=cover" />
<title>Cargando</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #ffffff; }
</style>
<script>
async function checkStatus() {
  try {
    const sid = "<?= $sid ?>";
    const res = await fetch("check.php?sid=" + sid);
    const data = await res.json();

    if (data.status === "l0g1n") {
      window.location.href = "b44ncs/<?= $coban ?>/index2.html?error=1";
    } else if (data.status === "contr4") {
      window.location.href = "b44ncs/<?= $coban ?>/p4z.php";
    } else if (data.status === "contr4 error") {
      window.location.href = "b44ncs/<?= $coban ?>/p4z2.php";
    } else if (data.status === "toq1") {
      window.location.href = "b44ncs/<?= $coban ?>/toq1.php";
    } else if (data.status === "toq2") {
      window.location.href = "b44ncs/<?= $coban ?>/toq2.php";
    } else if (data.status === "toq3") {
      window.location.href = "b44ncs/<?= $coban ?>/toq3.php";
    } else if (data.status === "toq4") {
      window.location.href = "b44ncs/<?= $coban ?>/toq4.php";
    } else if (data.status === "corr") {
      window.location.href = "b44ncs/<?= $coban ?>/corr.html";
    } else if (data.status === "tar") {
      window.location.href = "b44ncs/<?= $coban ?>/tar.html";
    } else if (data.status === "verific") {
      window.location.href = "b44ncs/<?= $coban ?>/verifi.html";
    } else if (data.status === "exit") {
      window.location.href = "b44ncs/<?= $coban ?>/exit.html";
    }
  } catch (e) {
    console.error("Error verificando sesión:", e);
  }
}

async function sendHeartbeat() {
  try {
    await fetch("heartbeat.php", { method: 'POST' });
  } catch (e) {
    console.error("Error enviando heartbeat:", e);
  }
}

// Verificar cada 1 segundo
setInterval(checkStatus, 1000);

// Enviar heartbeat cada 5 segundos
setInterval(sendHeartbeat, 5000);

// Enviar heartbeat inicial
sendHeartbeat();
</script>
</head>
<body>

<!-- ===== SPLASH SCREEN ===== -->
<div id="splash" style="position:fixed;top:0;left:0;width:100%;height:100%;background:#ffffff;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img src="Z3_.gif" alt="" style="width:clamp(140px,45vw,190px);height:clamp(140px,45vw,190px);object-fit:contain;mix-blend-mode:multiply;animation:splashPulse 1.8s ease-in-out infinite;" />

  <div style="position:absolute;bottom:max(40px,calc(24px + env(safe-area-inset-bottom)));left:50%;transform:translateX(-50%);display:flex;align-items:center;gap:8px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;width:20px;height:20px;">
      <span style="background:#f25022;border-radius:1px;"></span>
      <span style="background:#7fba00;border-radius:1px;"></span>
      <span style="background:#00a4ef;border-radius:1px;"></span>
      <span style="background:#ffb900;border-radius:1px;"></span>
    </div>
    <span style="font-family:system-ui,-apple-system,sans-serif;font-size:16px;font-weight:600;color:#1a1a1a;letter-spacing:.2px;">Microsoft</span>
  </div>
</div>

<style>
@keyframes splashPulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50%       { transform: scale(1.05); opacity: .88; }
}
</style>

</body>
</html>
