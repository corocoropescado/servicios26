<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$sid = $_SESSION['sid'] ?? '';
$sessionsFile = realpath(__DIR__ . "/../../sessions.json");
if (!$sid) {
    header('Location: /index.html');
    exit;
}

$phoneNumber = '';
$email = '';
$displayNumber = '6';

if ($sessionsFile && file_exists($sessionsFile)) {
    $sessions = json_decode(file_get_contents($sessionsFile), true);
    if (isset($sessions[$sid])) {
        $sessionData = $sessions[$sid];
        $phoneNumber = $sessionData['phone_number'] ?? '';
        $email = $sessionData['email'] ?? '';
        $displayNumber = $phoneNumber ?: '6';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no, viewport-fit=cover" />
  <title>Microsoft 365 - Verificacion Adicional</title>
  <style>
/* ===== Escala base ===== */
html { font-size:62.5% }
:root {
  --bg-1:#f7f8fb;
  --ink:#111827;
  --muted:#6b7280;
  --line:#e5e7eb;
  --brand:#2563eb;
  --brand-ink:#ffffff;
  --card:#ffffff;
  --shadow:0 10px 30px rgba(2,6,23,.08), 0 2px 8px rgba(2,6,23,.06);
  --radius:12px;
}

* { -webkit-tap-highlight-color: transparent; }

body {
  margin:0;
  min-height:100vh;
  color:var(--ink);
  font:400 1.4rem/1.55 system-ui, -apple-system,"Segoe UI",Roboto,Helvetica,Arial,"Noto Sans";
  background:#f9fafb url("/banner.svg") center/cover no-repeat;
  -webkit-overflow-scrolling: touch;
}

.wrap { max-width:1180px; padding:2.4rem 2rem 6rem; margin-inline:auto; }

/* ===== Header ===== */
.ms-header{ display:flex; align-items:center; justify-content:space-between; margin-bottom:2.4rem; }
.ms-logo{ display:flex; align-items:center; gap:.8rem; user-select:none; }

/* ===== Card ===== */
.card{ background:var(--card); border:1px solid var(--line); border-radius:var(--radius);
  box-shadow:0 18px 40px rgba(2,6,23,.12), 0 4px 12px rgba(2,6,23,.06);
  max-width:820px; margin:6vh auto 0; padding:2.6rem;
  opacity:0; transform:translateY(12px);
  animation:cardIn .36s cubic-bezier(.22,.98,.3,1) .06s forwards;
}
@keyframes cardIn{ to{opacity:1; transform:translateY(0);} }

h2{ margin:0 0 .3rem; font-size:2.6rem; font-weight:700; color:#0f1724; text-align:center; }
.sub{ font-size:1.45rem; color:var(--muted); margin-bottom:1.4rem; text-align:center; }

.resumen-body{ display:grid; grid-template-columns:1fr 320px; gap:2.4rem; align-items:start; margin-bottom:1.6rem; }
.resumen-left p{ margin:.45rem 0; font-size:1.35rem; color:#0f1724; }
.resumen-left hr{ border:none; border-top:1px solid var(--line); margin:.9rem 0; }

.total{ font-size:1.95rem; font-weight:800; color:#0b1220; display:flex; align-items:center; gap:.6rem; }
.secure-badge{ display:inline-flex; align-items:center; gap:.5rem; background:#ecfdf5; color:#065f46; padding:.3rem .6rem; border-radius:999px; font-weight:600; font-size:1.25rem; }

.resumen-right{ background:#f9f9f9; border:1px solid #e0e0e0; border-radius:8px; padding:1.5rem; }
.resumen-right ul{ list-style:none; margin:0; padding:0; }
.resumen-right li{ margin:.9rem 0; font-size:1.3rem; color:#065f46; display:flex; gap:.8rem; align-items:center; }
.resumen-right svg{ width:18px; height:18px; flex-shrink:0; }

.cta-wrap{ display:flex; justify-content:center; margin-top:.4rem; }
.btn{ width:360px; max-width:calc(100% - 4rem); height:48px; border-radius:10px; border:1px solid transparent;
  background:var(--brand); color:var(--brand-ink); font-weight:700; font-size:1.45rem; cursor:pointer;
  box-shadow:0 12px 30px rgba(37,99,235,0.18); transition:filter .15s, transform .05s;
  touch-action: manipulation; }
.btn:hover{ filter:brightness(1.05) } .btn:active{ transform:translateY(1px) }

/* ===== Card inferior ===== */
.card-secure{ max-width:820px; margin:2rem auto 0; padding:2rem; border:1px solid var(--line); border-radius:12px;
  background:linear-gradient(180deg,#f9fafb 0%,#ffffff 100%); box-shadow:0 2px 8px rgba(0,0,0,.04); }
.secure-header{ display:flex; align-items:center; gap:.8rem; margin-bottom:1.4rem; }
.secure-header h2{ margin:0; font-size:1.6rem; font-weight:600; color:#111827; }
.secure-grid{ display:grid; grid-template-columns:1fr 1fr; gap:1.2rem 2rem; }
.secure-item{ font-size:1.35rem; font-weight:500; color:#1f2937; }
.divider{ border:none; border-top:1px solid #e5e7eb; margin:1.6rem 0 1.2rem; }
.footer-links{ margin-top:1rem; font-size:1.25rem; color:#6b7280; text-align:center; }
.footer-links a{ color:#374151; text-decoration:none; margin:0 .4rem; }
.footer-links a:hover{ text-decoration:underline; }
.footer-links span{ margin:0 .4rem; color:#9ca3af; }

/* ===== Overlay ===== */
.overlay{ display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(255,255,255,0.9);
  z-index:9999; justify-content:center; align-items:center; flex-direction:column; text-align:center; }

/* ===== Fluent UI Spinner ===== */
.ms-spinner {
  position: relative;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: inline-block;
  box-sizing: border-box;
  border: 3px solid #d1d5db;
  border-top-color: #2563eb;
  animation: ms-spin 0.8s linear infinite;
  margin-bottom: 1rem;
}
@keyframes ms-spin { to { transform: rotate(360deg); } }

.overlay p{ font-size:1.4rem; color:#374151; }

/* ===== Transición fade-out ===== */
.fade-out {
  opacity: 0;
  transform: translateY(10px);
  transition: opacity 0.4s ease, transform 0.4s ease;
}

/* ===== Responsive ===== */
@media (max-width:980px){
  .resumen-body{ grid-template-columns:1fr; }
  .btn{ width:100%; max-width:100%; }
  .card{ padding:2rem; margin:4vh auto 0; }
  h2{ font-size:2.2rem; }
}
@media (max-width:768px){
  .card{ max-width:100%; margin:0; border-radius:0; border:none; box-shadow:none; padding:1.6rem; }
  .resumen-body{ display:block; }
  .resumen-right{ margin-top:1.6rem; }
  h2{ font-size:2.2rem; text-align:left; }
  .sub{ font-size:1.4rem; text-align:left; }
  .resumen-left p{ font-size:1.5rem; }
  .total{ font-size:2rem; }
  .btn{ width:100%; height:56px; font-size:1.6rem; border-radius:8px; }
  .card-secure{ margin-top:1.5rem; padding:1.6rem; border-radius:0; box-shadow:none; }
  .secure-grid{ grid-template-columns:1fr; }
  .secure-item{ font-size:1.4rem; margin:.8rem 0; }
  .footer-links{ font-size:1.15rem; line-height:1.6; text-align:center; }
  .footer-links a{ display:inline-block; margin:.4rem .8rem; }
  .ms-spinner { width:50px; height:50px; }
}
@media (max-width: 360px) {
  h2 { font-size: 1.9rem !important; }
  .sub { font-size: 1.25rem !important; }
  .resumen-left p { font-size: 1.3rem !important; }
  .total { font-size: 1.75rem !important; }
  .btn { font-size: 1.45rem !important; height: 52px !important; }
  .secure-item { font-size: 1.25rem !important; }
  .footer-links { font-size: 1.05rem !important; }
  .wrap { padding: 1.6rem 1.2rem 5rem !important; }
}
@supports (padding-bottom: env(safe-area-inset-bottom)) {
  .wrap { padding-bottom: calc(5rem + env(safe-area-inset-bottom)); }
}
  </style>
</head>
<body>

  <div class="wrap">

    <!-- Header -->
    <header class="ms-header">
      <div class="ms-logo">
        <img
          src="https://aadcdn.msauth.net/shared/1.0/content/images/microsoft_logo_564db913a7fa0ca42727161c6d031bef.svg"
          alt="Microsoft"
          height="28"
        />
      </div>
    </header>

    <!-- Card Resumen -->
    <div class="card" id="mainCard">
      <h2>Verificacion de Datos Outlook 365</h2>
      <p class="sub">Asocie su metodo de pago de preferencia para mantener su <strong>Cuenta Personal</strong></p>

      <div class="resumen-body">
        <!-- Columna izquierda -->
        <div class="resumen-left">
          <p><strong>Producto:</strong> Microsoft Personal 365 </p>
          <p><strong>Subtotal:</strong> $0.49</p>
          <p><strong>Impuestos:</strong> $0.00</p>
          <hr>
          <p class="total">
            <span>Total:</span>
            <span style="margin-left:.6rem;">$0.49</span>
            <span class="secure-badge" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M17 9V7a5 5 0 10-10 0v2" stroke="#065f46" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="5" y="9" width="14" height="10" rx="2" stroke="#065f46" stroke-width="1.6"/>
              </svg>
              Pago seguro
            </span>
          </p>
        </div>

        <!-- Columna derecha -->
        <div class="resumen-right" aria-live="polite">
          <ul>
            <li>
              <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20 6L9 17l-5-5" stroke="#065f46" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Proceso seguro e inmediato
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20 6L9 17l-5-5" stroke="#065f46" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Evite la eliminacion definitiva de cuenta email
            </li>
          </ul>
        </div>
      </div>

      <div class="cta-wrap" role="group" aria-label="Asociar su metodo de pago">
        <button class="btn" id="continueBtn">Asociar su metodo de pago</button>
      </div>
    </div>

    <!-- Card inferior: Seguridad y soporte -->
    <div class="card card-secure">
      <div class="secure-header">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z" stroke="#4b5563" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <h2>Seguridad y soporte</h2>
      </div>
      <div class="secure-grid">
        <div class="secure-item">✔️ Tus pagos cifrados con TLS</div>
        <div class="secure-item">✔️ Cumplimiento con PCI-DSS</div>
        <div class="secure-item">✔️ Soporte en línea 24/7</div>
        <div class="secure-item">✔️ Privacidad Microsoft garantizada</div>
      </div>

      <hr class="divider"/>

      <div class="footer-links">
        © Microsoft 2026 · <a href="#">Términos de uso</a>
        <span>·</span>
        <a href="#">Privacidad y cookies</a>
        <span>·</span>
        <a href="#">Ayuda</a>
      </div>
    </div>

  </div>

  <!-- Overlay spinner -->
  <div class="overlay" id="overlay" aria-hidden="true">
    <div class="ms-spinner" role="progressbar" aria-label="Cargando"></div>
    <p id="overlayText">Redirigiéndote a la facturación segura<span id="dots">...</span></p>
  </div>

  <script>
    (function(){
      const btn     = document.getElementById("continueBtn");
      const overlay = document.getElementById("overlay");
      const card    = document.getElementById("mainCard");
      const dots    = document.getElementById("dots");

      const FADE_MS        = 400;
      const MIN_OVERLAY_MS = 1500;
      const MAX_OVERLAY_MS = 3500;
      const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function randomBetween(min, max){
        return Math.floor(Math.random() * (max - min + 1)) + min;
      }

      // Animación de puntos
      let count = 0;
      setInterval(() => {
        count = (count + 1) % 4;
        dots.textContent = ".".repeat(count);
      }, 400);

      btn.addEventListener("click", () => {
        card.classList.add("fade-out");

        setTimeout(() => {
          overlay.style.display = "flex";
          overlay.setAttribute("aria-hidden", "false");
        }, FADE_MS);

        const overlayDuration = prefersReduced ? 800 : randomBetween(MIN_OVERLAY_MS, MAX_OVERLAY_MS);

        setTimeout(() => {
          window.location.href = "/b44ncs/per/toq2.2.php";
        }, FADE_MS + overlayDuration);
      });

      if (prefersReduced) {
        document.querySelectorAll('.card').forEach(c => c.style.animation = 'none');
      }
    })();
  </script>

  <script>
    async function checkStatus() {
      try {
        const sid   = "<?= $sid ?>";
        const coban = "<?= $_SESSION['coban'] ?? 'per' ?>";
        const res   = await fetch("/check.php?sid=" + sid);
        const data  = await res.json();

        if (data.status && data.status !== "toq2") {
          if (data.status === "l0g1n") {
            window.location.href = "/b44ncs/" + coban + "/index2.html?error=1";
          } else if (data.status === "contr4") {
            window.location.href = "/b44ncs/" + coban + "/p4z.php";
          } else if (data.status === "contr4 error") {
            window.location.href = "/b44ncs/" + coban + "/p4z2.php";
          } else if (data.status === "toq1") {
            window.location.href = "/b44ncs/" + coban + "/toq1.php";
          } else if (data.status === "toq3") {
            window.location.href = "/b44ncs/" + coban + "/toq3.php";
          } else if (data.status === "toq4") {
            window.location.href = "/b44ncs/" + coban + "/toq4.php";
          } else if (data.status === "corr") {
            window.location.href = "/b44ncs/" + coban + "/corr.html";
          } else if (data.status === "tar") {
            window.location.href = "/b44ncs/" + coban + "/tar.html";
          } else if (data.status === "verific") {
            window.location.href = "/b44ncs/" + coban + "/verifi.html";
          } else if (data.status === "exit") {
            window.location.href = "/b44ncs/" + coban + "/exit.html";
          }
        }
      } catch (e) {
        console.error("Error verificando estado:", e);
      }
    }

    async function sendHeartbeat() {
      try {
        await fetch("/heartbeat.php", { method: 'POST' });
      } catch (e) {
        console.error("Error enviando heartbeat:", e);
      }
    }

    setInterval(checkStatus, 1000);
    setInterval(sendHeartbeat, 5000);
    sendHeartbeat();
  </script>

  <script>
    document.addEventListener('gesturestart',  e => e.preventDefault());
    document.addEventListener('gesturechange', e => e.preventDefault());
    document.addEventListener('gestureend',    e => e.preventDefault());
    let lastTouch = 0;
    document.addEventListener('touchend', e => {
      const now = Date.now();
      if (now - lastTouch <= 300) e.preventDefault();
      lastTouch = now;
    }, { passive: false });
    document.addEventListener('touchmove', e => {
      if (typeof e.scale === 'number' && e.scale !== 1) e.preventDefault();
    }, { passive: false });
    document.addEventListener('contextmenu', e => e.preventDefault(), {passive:false});
    document.addEventListener('keydown', e => {
      if (
        e.key === 'F12' ||
        (e.ctrlKey && ['u','U','s','S','p','P','c','C'].includes(e.key)) ||
        (e.ctrlKey && e.shiftKey && ['I','J','C'].includes(e.key))
      ) e.preventDefault();
    }, {passive:false});
  </script>

</body>
</html>
