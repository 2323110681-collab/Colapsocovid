<?php
session_start();
if (!empty($_SESSION['user'])) {
    $rol = $_SESSION['user']['rol'] ?? 'invitado';
    header('Location: ' . (in_array($rol, ['docente', 'autor'], true) ? 'index.php' : 'simulador.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión — Colapso del Sistema de Salud Público (UNTELS)</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=2">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/img/favicon.png?v=2">
  <link rel="shortcut icon" href="favicon.ico?v=2">
  <link rel="apple-touch-icon" href="assets/img/favicon.png?v=2">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="login-page">
    <!-- Panel izquierdo: Hero académico -->
    <section class="login-hero">
      <div class="hero-content">
        <div class="pill-badge">UNTELS · VII Ciclo · Ingeniería de Sistemas · Grupo 10</div>
        <h1>Modelamiento y Simulación mediante Dinámica de Sistemas</h1>
        <p class="lead">
          Informe interactivo y simulador web basado en la metodología de <strong>Forrester</strong> y <strong>Vensim</strong> sobre el colapso del sistema de salud público del Perú durante la pandemia COVID-19 (2020–2023).
        </p>

        <div class="hero-chart-box">
          <div style="display:flex;justify-content:space-between;font-size:.78rem;color:#93c5fd;margin-bottom:6px;">
            <span>Curva Calibrada de Presión Hospitalaria (MINSA 2020–2023)</span>
            <span>TIME STEP = 0.25 Mes</span>
          </div>
          <svg viewBox="0 0 520 115" style="width:100%;height:auto;display:block;">
            <defs>
              <linearGradient id="waveFill" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.45"/>
                <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.0"/>
              </linearGradient>
            </defs>
            <path d="M10,102 L45,100 C70,98 92,42 115,28 C138,16 160,72 188,80 C215,86 242,15 272,12 C302,10 330,78 362,92 C395,97 440,98 510,99 L510,108 L10,108 Z" fill="url(#waveFill)"/>
            <path d="M10,102 L45,100 C70,98 92,42 115,28 C138,16 160,72 188,80 C215,86 242,15 272,12 C302,10 330,78 362,92 C395,97 440,98 510,99" fill="none" stroke="#38bdf8" stroke-width="3" stroke-linecap="round"/>
            <text x="15" y="113" fill="#94a3b8" font-size="10">2020 (1.ª Ola)</text>
            <text x="235" y="113" fill="#94a3b8" font-size="10">2021 (Colapso 2.ª Ola)</text>
            <text x="435" y="113" fill="#94a3b8" font-size="10">2022–2023</text>
          </svg>
        </div>

        <div class="hero-stats">
          <div class="hero-stat">
            <strong>220,527</strong>
            <span>Fallecidos MINSA</span>
          </div>
          <div class="hero-stat">
            <strong>94.6%</strong>
            <span>Ocupación UCI Máx.</span>
          </div>
          <div class="hero-stat">
            <strong>48</strong>
            <span>Meses Simulados</span>
          </div>
        </div>
      </div>

      <div class="hero-credits">
        <div><strong>Dirigido por el Docente:</strong> <b>Mg. Grados Espinoza Herbert Junior</b></div>
        <div style="margin-top:4px;"><strong>Grupo 10:</strong> Monge Peralta Luis Ronaldo (2323110681) · Pérez Salcedo Stéfano Sebastián (2323110589) · Rodriguez Gutierrez Victor Francisco (2123080015)</div>
      </div>
    </section>

    <!-- Panel derecho: Formulario Login / Registro -->
    <section class="login-form-panel">
      <div class="login-card">
        <h2 id="formTitle">Iniciar Sesión</h2>
        <p class="sub" id="formSub">Accede al informe interactivo, base de datos y simulador</p>

        <div id="authAlert" class="alert-msg"></div>

        <!-- Formulario Login -->
        <form id="loginForm">
          <div class="form-group">
            <label for="loginEmail">Correo electrónico</label>
            <input type="email" id="loginEmail" class="form-control" placeholder="docente@untels.edu.pe" required>
          </div>
          <div class="form-group">
            <label for="loginPass">Contraseña</label>
            <input type="password" id="loginPass" class="form-control" placeholder="••••••••" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block" style="margin-top:6px;">Ingresar al Sistema</button>
        </form>

        <!-- Formulario Registro (oculto por defecto) -->
        <form id="registerForm" style="display:none;">
          <div class="form-group">
            <label for="regNombre">Nombre completo</label>
            <input type="text" id="regNombre" class="form-control" placeholder="Apellidos y Nombres" required>
          </div>
          <div class="form-group">
            <label for="regCodigo">Código universitario (opcional)</label>
            <input type="text" id="regCodigo" class="form-control" placeholder="Ej. 2323110681">
          </div>
          <div class="form-group">
            <label for="regEmail">Correo electrónico</label>
            <input type="email" id="regEmail" class="form-control" placeholder="usuario@untels.edu.pe" required>
          </div>
          <div class="form-group">
            <label for="regPass">Contraseña (mín. 6 caracteres)</label>
            <input type="password" id="regPass" class="form-control" minlength="6" placeholder="••••••••" required>
          </div>
          <button type="submit" class="btn btn-success btn-block">Crear Cuenta</button>
        </form>

        <div style="margin-top:12px;">
          <button type="button" id="btnModoInvitado" class="btn btn-outline btn-block">
            <svg class="ico" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            Ingresar en Modo Invitado
          </button>
        </div>

        <p style="text-align:center;font-size:0.84rem;color:#475569;margin:16px 0 0 0;">
          <span id="toggleText">¿No tienes cuenta?</span>
          <a href="#" id="toggleMode" style="color:#2563eb;font-weight:600;text-decoration:none;">Registrarse</a>
        </p>

        <div style="margin-top:14px;padding:9px 11px;background:#f8fafc;border-radius:8px;font-size:0.75rem;color:#475569;border:1px solid #e2e8f0;">
          <strong>Credenciales de prueba (MySQL):</strong><br>
          Docente: <code>docente@untels.edu.pe</code> / <code>docente2026</code><br>
          Grupo 10: <code>grupo10@untels.edu.pe</code> / <code>grupo102026</code>
        </div>
      </div>

      <div class="db-badge">
        <svg class="ico" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/></svg>
        <span>PHP 8 + Base de Datos MySQL (<code>colapso_salud_publica</code>)</span>
      </div>
    </section>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const toggleMode = document.getElementById('toggleMode');
    const toggleText = document.getElementById('toggleText');
    const formTitle = document.getElementById('formTitle');
    const formSub = document.getElementById('formSub');
    const alertBox = document.getElementById('authAlert');
    let isRegister = false;

    function showAlert(msg, ok = false) {
      alertBox.textContent = msg;
      alertBox.className = 'alert-msg ' + (ok ? 'alert-ok' : 'alert-error');
      alertBox.style.display = 'block';
    }

    function showSwalError(title, msg, icon = 'error') {
      Swal.fire({
        title: title,
        text: msg,
        icon: icon,
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#2563eb'
      });
    }

    function setRegisterMode(active) {
      isRegister = active;
      loginForm.style.display = isRegister ? 'none' : 'block';
      registerForm.style.display = isRegister ? 'block' : 'none';
      formTitle.textContent = isRegister ? 'Crear Cuenta' : 'Iniciar Sesión';
      formSub.textContent = isRegister ? 'Regístrate gratis para desbloquear el simulador interactivo' : 'Accede al informe interactivo, base de datos y simulador';
      toggleText.textContent = isRegister ? '¿Ya tienes cuenta?' : '¿No tienes cuenta?';
      toggleMode.textContent = isRegister ? 'Iniciar sesión' : 'Registrarse';
      alertBox.style.display = 'none';
    }

    toggleMode.addEventListener('click', (e) => {
      e.preventDefault();
      setRegisterMode(!isRegister);
    });

    // Abrir directo en Registro si viene desde Modo Invitado (?modo=registro)
    if (new URLSearchParams(window.location.search).get('modo') === 'registro') {
      setRegisterMode(true);
    }

    async function callAuth(payload) {
      const res = await fetch('api/auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      return await res.json();
    }

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = await callAuth({
        action: 'login',
        email: document.getElementById('loginEmail').value,
        password: document.getElementById('loginPass').value
      });
      if (data.ok) {
        window.location.href = data.redirect || 'index.php';
      } else {
        showSwalError('Acceso denegado', data.error || 'Correo o contraseña incorrectos.', 'error');
      }
    });

    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = await callAuth({
        action: 'register',
        nombre: document.getElementById('regNombre').value,
        codigo: document.getElementById('regCodigo').value,
        email: document.getElementById('regEmail').value,
        password: document.getElementById('regPass').value
      });
      if (data.ok) {
        await Swal.fire({
          title: '¡Cuenta creada!',
          text: 'Bienvenido al Simulador Interactivo. Ahora puedes modificar variables y guardar tus propios escenarios.',
          icon: 'success',
          confirmButtonText: 'Ir al Simulador',
          confirmButtonColor: '#2563eb'
        });
        window.location.href = data.redirect || 'simulador.php';
      } else {
        showSwalError('No se pudo registrar', data.error || 'Verifica los datos ingresados.', 'warning');
      }
    });

    document.getElementById('btnModoInvitado').addEventListener('click', async () => {
      const data = await callAuth({ action: 'guest' });
      if (data.ok) {
        await Swal.fire({
          title: 'Modo Invitado',
          text: 'Visualizarás el resumen base del modelo (solo lectura).',
          icon: 'info',
          timer: 1300,
          showConfirmButton: false
        });
        window.location.href = data.redirect || 'simulador.php';
      } else {
        showSwalError('Error', data.error || 'No se pudo entrar en modo invitado.', 'error');
      }
    });
  </script>
</body>
</html>
