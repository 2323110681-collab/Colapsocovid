<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
$rol = $user['rol'] ?? 'invitado';
// Si es Docente o Grupo 10, redirigir a la app completa
if (in_array($rol, ['docente', 'autor'], true)) {
    header('Location: index.php');
    exit;
}
$isGuest = ($rol === 'invitado');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isGuest ? 'Resumen del Modelo (Modo Invitado)' : 'Simulador Interactivo — Usuario Registrado' ?> · Salud Pública Perú</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=2">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/img/favicon.png?v=2">
  <link rel="shortcut icon" href="favicon.ico?v=2">
  <link rel="apple-touch-icon" href="assets/img/favicon.png?v=2">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .top-navbar {
      background: #0f172a;
      color: #fff;
      padding: 12px 28px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 50;
      box-shadow: 0 4px 16px rgba(15,23,42,0.18);
    }
    .nav-brand-row { display: flex; align-items: center; gap: 12px; }
    .nav-brand-row img { width: 36px; height: 36px; border-radius: 9px; }
    .nav-brand-row strong { font-size: 1rem; color: #fff; display: block; }
    .nav-brand-row span { font-size: 0.75rem; color: #94a3b8; }
    .role-pill-guest {
      background: rgba(217, 119, 6, 0.22);
      color: #fcd34d;
      border: 1px solid rgba(251, 191, 36, 0.4);
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
    }
    .role-pill-reg {
      background: rgba(16, 185, 129, 0.2);
      color: #6ee7b7;
      border: 1px solid rgba(52, 211, 153, 0.4);
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
    }
    .sim-container {
      max-width: 1360px;
      margin: 0 auto;
      padding: 22px 26px 46px 26px;
    }
    .info-strip {
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      color: #1e3a8a;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.85rem;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 16px;
    }
    .locked-card {
      position: relative;
      cursor: pointer;
    }
    .locked-card input[type="range"] {
      pointer-events: none;
      opacity: 0.45;
    }
    .delta-pill {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 1px 7px;
      border-radius: 999px;
      margin-left: 6px;
      vertical-align: middle;
    }
    .delta-good { background: #dcfce7; color: #166534; }
    .delta-bad  { background: #fee2e2; color: #991b1b; }
    .delta-eq   { background: #f1f5f9; color: #475569; }
    @media (max-width: 768px) {
      .top-navbar { padding: 12px 14px; }
      .nav-brand-row strong { font-size: 0.9rem; }
      .sim-container { padding: 14px 12px 32px 12px; }
    }
  </style>
</head>
<body>

  <!-- BARRA SUPERIOR (SIN SIDEBAR COMPLETO) -->
  <nav class="top-navbar">
    <div class="nav-brand-row">
      <img src="assets/img/logo.svg" alt="Logo">
      <div>
        <strong>Colapso del Sistema de Salud Público (Perú 2020–2023)</strong>
        <span>Simulador de Dinámica de Sistemas · UNTELS · Grupo 10</span>
      </div>
      <?php if ($isGuest): ?>
        <span class="role-pill-guest">Modo Invitado · Solo Lectura</span>
      <?php else: ?>
        <span class="role-pill-reg">Usuario Registrado</span>
      <?php endif; ?>
    </div>

    <div style="display:flex;align-items:center;gap:12px;">
      <?php if ($isGuest): ?>
        <a href="logout.php" class="btn btn-outline btn-sm" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.2);">Iniciar Sesión</a>
        <a href="logout.php" id="btnTopRegister" class="btn btn-primary btn-sm">Crear Cuenta Gratis</a>
      <?php else: ?>
        <span style="font-size:0.84rem;color:#e2e8f0;font-weight:600;"><?= htmlspecialchars($user['nombre']) ?></span>
        <a href="logout.php" class="btn btn-outline btn-sm" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.2);">Cerrar Sesión</a>
      <?php endif; ?>
    </div>
  </nav>

  <main class="sim-container">
    <!-- BANNER INFORMATIVO -->
    <div class="info-strip">
      <svg class="ico" style="width:18px;height:18px;color:#2563eb;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
      <?php if ($isGuest): ?>
        <span><strong>Resumen en Modo Invitado:</strong> Estás visualizando los resultados base calibrados (2020–2023). Si deseas <strong>modificar variables y simular tus propios escenarios</strong>, crea una cuenta gratuita.</span>
      <?php else: ?>
        <span><strong>Acceso de Simulador:</strong> Puedes modificar parámetros en tiempo real, comparar contra la curva base, exportar tu simulación a CSV y guardar tus propios escenarios. El informe completo de 7 secciones es exclusivo para el Docente y el Grupo 10.</span>
      <?php endif; ?>
    </div>

    <!-- BARRA DE CONTROLES SUPERIORES -->
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;">
      <div class="seg-toggle" id="horizonToggle">
        <button class="seg-btn active" data-horizon="48">Serie 2020–2023 (48 meses)</button>
        <button class="seg-btn" data-horizon="12">2.ª Ola 2021 (12 meses)</button>
      </div>

      <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <select id="compareSelect" class="form-control" style="width:auto;padding:6px 10px;font-size:0.82rem;">
          <option value="base">Comparar con: Escenario Base Calibrado</option>
          <option value="">Sin curva de comparación</option>
        </select>
        <button type="button" id="btnSaveMyScenario" class="btn btn-success btn-sm">
          <svg class="ico" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Guardar Mi Escenario
        </button>
        <button type="button" id="btnExportMyCsv" class="btn btn-outline btn-sm">
          <svg class="ico" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Exportar Simulación (CSV)
        </button>
      </div>
    </div>

    <!-- 4 TARJETAS KPI -->
    <div class="kpi-grid">
      <div class="kpi-card red">
        <div class="kpi-label">Demanda Pico Simulada</div>
        <div class="kpi-value"><span id="kpiDemanda">—</span><span id="deltaDemanda" class="delta-pill delta-eq">Base</span></div>
        <div class="kpi-sub">Pacientes activos simultáneos</div>
      </div>
      <div class="kpi-card blue">
        <div class="kpi-label">Personal Médico Mínimo</div>
        <div class="kpi-value"><span id="kpiPersonal">—</span><span id="deltaPersonal" class="delta-pill delta-eq">Base</span></div>
        <div class="kpi-sub">Dotación inicial: 50 profesionales</div>
      </div>
      <div class="kpi-card purple">
        <div class="kpi-label">Confianza Ciudadana Mín.</div>
        <div class="kpi-value"><span id="kpiConfianza">—</span><span id="deltaConfianza" class="delta-pill delta-eq">Base</span></div>
        <div class="kpi-sub">Nivel inicial: 80.0%</div>
      </div>
      <div class="kpi-card teal">
        <div class="kpi-label">Calidad de Atención Mín.</div>
        <div class="kpi-value"><span id="kpiCalidad">—</span><span id="deltaCalidad" class="delta-pill delta-eq">Base</span></div>
        <div class="kpi-sub">Durante el pico de saturación</div>
      </div>
    </div>

    <!-- LAYOUT SIMULADOR: SLIDERS + 4 GRÁFICOS -->
    <div class="sim-layout">
      <div class="card <?= $isGuest ? 'locked-card' : '' ?>" id="slidersPanel" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
          <h3 style="margin:0;">Parámetros del Simulador</h3>
          <?php if ($isGuest): ?>
            <span class="badge badge-const" style="display:inline-flex;align-items:center;gap:4px;">
              <svg class="ico" style="width:12px;height:12px;" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              Bloqueado
            </span>
          <?php endif; ?>
        </div>

        <div class="slider-row">
          <div class="slider-head"><span>Contratación mensual</span><b id="valContratacion">2</b></div>
          <input type="range" id="slContratacion" min="0" max="10" step="0.5" value="2" <?= $isGuest ? 'disabled' : '' ?>>
        </div>
        <div class="slider-row">
          <div class="slider-head"><span>Presupuesto estatal (S/)</span><b id="valPresupuesto">500,000</b></div>
          <input type="range" id="slPresupuesto" min="200000" max="1200000" step="50000" value="500000" <?= $isGuest ? 'disabled' : '' ?>>
        </div>
        <div class="slider-row">
          <div class="slider-head"><span>Gasto prevención</span><b id="valGastoPrev">0.05</b></div>
          <input type="range" id="slGastoPrev" min="0.01" max="0.15" step="0.01" value="0.05" <?= $isGuest ? 'disabled' : '' ?>>
        </div>
        <div class="slider-row">
          <div class="slider-head"><span>Porcentaje inversión</span><b id="valPorcInv">0.12</b></div>
          <input type="range" id="slPorcInv" min="0.05" max="0.25" step="0.01" value="0.12" <?= $isGuest ? 'disabled' : '' ?>>
        </div>
        <div class="slider-row">
          <div class="slider-head"><span>Camas base (TB_CAMAS_F500)</span><b id="valCamas">210</b></div>
          <input type="range" id="slCamas" min="100" max="450" step="10" value="210" <?= $isGuest ? 'disabled' : '' ?>>
        </div>
        <div class="slider-row">
          <div class="slider-head"><span>Factor de riesgo clínico</span><b id="valRiesgo">0.193</b></div>
          <input type="range" id="slRiesgo" min="0.08" max="0.30" step="0.005" value="0.193" <?= $isGuest ? 'disabled' : '' ?>>
        </div>

        <button type="button" id="btnResetParams" class="btn btn-outline btn-block btn-sm">
          <svg class="ico" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
          Restaurar Base Calibrada
        </button>
      </div>

      <div class="charts-2x2">
        <div class="chart-card">
          <h4>Demanda de Atención Médica (Pacientes)</h4>
          <div class="chart-wrap"><canvas id="chartDemanda"></canvas></div>
        </div>
        <div class="chart-card">
          <h4>Personal Médico Activo (Personas)</h4>
          <div class="chart-wrap"><canvas id="chartPersonal"></canvas></div>
        </div>
        <div class="chart-card">
          <h4>Calidad de Atención vs. Estrés / Burnout (%)</h4>
          <div class="chart-wrap"><canvas id="chartCalidadEstres"></canvas></div>
        </div>
        <div class="chart-card">
          <h4>Confianza Ciudadana (%) y Financiamiento (M S/)</h4>
          <div class="chart-wrap"><canvas id="chartConfianzaFin"></canvas></div>
        </div>
      </div>
    </div>

    <?php if (!$isGuest): ?>
    <!-- MÓDULO PROPIO DEL USUARIO REGISTRADO: MIS ESCENARIOS GUARDADOS -->
    <div class="card" style="margin-top:18px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <div>
          <h3 style="margin:0;">Mis Escenarios Guardados (Solo tu cuenta)</h3>
          <p style="font-size:0.82rem;color:#64748b;margin:2px 0 0 0;">Solo tú puedes ver, cargar o eliminar los escenarios que guardes con tu cuenta.</p>
        </div>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nombre del Escenario</th><th>Horizonte</th><th>Parámetros</th><th>Demanda Pico</th><th>Personal Mín.</th><th>Confianza Mín.</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody id="myScenariosBody">
            <tr><td colspan="7" style="text-align:center;color:#64748b;">Aún no has guardado escenarios. Modifica los sliders y pulsa "Guardar Mi Escenario".</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <!-- RESUMEN CORTO DE RESULTADOS -->
    <div class="card" style="margin-top:18px;">
      <h3>Resumen de Resultados del Modelo (Perú 2020–2023)</h3>
      <p style="font-size:0.87rem;color:#334155;margin:0;">
        La simulación calibrada con datos oficiales del <strong>MINSA</strong> y <strong>SUSALUD (TB_CAMAS_F500)</strong> reproduce las dos grandes olas de saturación hospitalaria (jul–ago 2020 y el colapso de la 2.ª ola en mar–jun 2021 con 94.6% de ocupación UCI), evidenciando cómo la sobrecarga dispara el agotamiento (<em>burnout</em>), provoca la caída del personal médico (50 → 42) y deteriora la calidad y la confianza ciudadana, antes de la estabilización progresiva en 2022–2023.
      </p>
    </div>
  </main>

  <script src="assets/js/simulator.js"></script>
  <script>
    const IS_GUEST = <?= $isGuest ? 'true' : 'false' ?>;
    let currentParams = { ...DEFAULT_PARAMS };
    let lastSim = null;
    let baseSimCache = {};
    let myScenarios = [];

    function promptGuestRegister() {
      Swal.fire({
        title: 'Regístrate para Simular',
        text: 'En Modo Invitado solo puedes ver el resumen base. Crea una cuenta gratuita para modificar variables, comparar curvas y guardar tus propios escenarios.',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Registrarme ahora',
        cancelButtonText: 'Seguir viendo resumen',
        confirmButtonColor: '#2563eb'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch('logout.php').finally(() => {
            window.location.href = 'login.php?modo=registro';
          });
        }
      });
    }

    function getBaseSim(horizonte) {
      if (!baseSimCache[horizonte]) {
        baseSimCache[horizonte] = runVensimSimulation({ ...DEFAULT_PARAMS, horizonte });
      }
      return baseSimCache[horizonte];
    }

    function setDelta(elId, current, base, lowerIsBetter) {
      const el = document.getElementById(elId);
      const diffPct = ((current - base) / Math.max(0.01, base)) * 100;
      if (Math.abs(diffPct) < 0.3) {
        el.textContent = 'Base';
        el.className = 'delta-pill delta-eq';
        return;
      }
      const sign = diffPct > 0 ? '+' : '';
      el.textContent = `${sign}${diffPct.toFixed(1)}%`;
      const isGood = lowerIsBetter ? (diffPct < 0) : (diffPct > 0);
      el.className = 'delta-pill ' + (isGood ? 'delta-good' : 'delta-bad');
    }

    function updateSim() {
      currentParams.contratacion = parseFloat(document.getElementById('slContratacion').value);
      currentParams.presupuesto = parseFloat(document.getElementById('slPresupuesto').value);
      currentParams.gastoPrev = parseFloat(document.getElementById('slGastoPrev').value);
      currentParams.porcInv = parseFloat(document.getElementById('slPorcInv').value);
      currentParams.camasBase = parseInt(document.getElementById('slCamas').value, 10);
      currentParams.factorRiesgo = parseFloat(document.getElementById('slRiesgo').value);

      document.getElementById('valContratacion').textContent = currentParams.contratacion;
      document.getElementById('valPresupuesto').textContent = currentParams.presupuesto.toLocaleString('es-PE');
      document.getElementById('valGastoPrev').textContent = currentParams.gastoPrev.toFixed(2);
      document.getElementById('valPorcInv').textContent = currentParams.porcInv.toFixed(2);
      document.getElementById('valCamas').textContent = currentParams.camasBase;
      document.getElementById('valRiesgo').textContent = currentParams.factorRiesgo.toFixed(3);

      lastSim = runVensimSimulation(currentParams);
      const baseSim = getBaseSim(currentParams.horizonte);

      document.getElementById('kpiDemanda').textContent = Math.round(lastSim.kpis.demandaPico).toLocaleString('es-PE') + ' pac.';
      document.getElementById('kpiPersonal').textContent = lastSim.kpis.personalMin.toFixed(1) + ' pers.';
      document.getElementById('kpiConfianza').textContent = lastSim.kpis.confianzaMin.toFixed(1) + '%';
      document.getElementById('kpiCalidad').textContent = lastSim.kpis.calidadMin.toFixed(1) + '%';

      setDelta('deltaDemanda', lastSim.kpis.demandaPico, baseSim.kpis.demandaPico, true);
      setDelta('deltaPersonal', lastSim.kpis.personalMin, baseSim.kpis.personalMin, false);
      setDelta('deltaConfianza', lastSim.kpis.confianzaMin, baseSim.kpis.confianzaMin, false);
      setDelta('deltaCalidad', lastSim.kpis.calidadMin, baseSim.kpis.calidadMin, false);

      const compVal = document.getElementById('compareSelect').value;
      if (compVal === 'base' && !IS_GUEST) {
        renderSimCharts(lastSim, baseSim, 'Base Calibrada');
      } else if (compVal && compVal !== 'base' && !IS_GUEST) {
        const s = myScenarios.find(x => String(x.id) === String(compVal));
        if (s) {
          const cSim = runVensimSimulation({
            horizonte: currentParams.horizonte,
            contratacion: parseFloat(s.contratacion_mensual),
            presupuesto: parseFloat(s.presupuesto_estatal),
            gastoPrev: parseFloat(s.gasto_prevencion),
            porcInv: parseFloat(s.porcentaje_inversion),
            camasBase: parseInt(s.camas_base, 10),
            factorRiesgo: parseFloat(s.factor_riesgo)
          });
          renderSimCharts(lastSim, cSim, s.nombre_escenario);
          return;
        }
        renderSimCharts(lastSim, null, '');
      } else {
        renderSimCharts(lastSim, null, '');
      }
    }

    async function loadMyScenarios() {
      if (IS_GUEST) return;
      const res = await fetch('api/escenarios.php');
      const json = await res.json();
      if (!json.ok) return;
      myScenarios = json.data;

      const sel = document.getElementById('compareSelect');
      const prev = sel.value;
      sel.innerHTML = '<option value="base">Comparar con: Escenario Base Calibrado</option><option value="">Sin curva de comparación</option>' +
        myScenarios.map(s => `<option value="${s.id}">Comparar: ${s.nombre_escenario}</option>`).join('');
      if ([...sel.options].some(o => o.value === prev)) sel.value = prev;

      const tbody = document.getElementById('myScenariosBody');
      if (!myScenarios.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#64748b;">Aún no has guardado escenarios. Modifica los sliders y pulsa "Guardar Mi Escenario".</td></tr>';
        return;
      }
      tbody.innerHTML = myScenarios.map(s => `
        <tr>
          <td><strong>${s.nombre_escenario}</strong><div style="font-size:0.75rem;color:#64748b;">${s.descripcion || ''}</div></td>
          <td>${s.horizonte_meses}m</td>
          <td style="font-size:0.78rem;">Contr: <b>${s.contratacion_mensual}</b> · Presup: <b>S/${Number(s.presupuesto_estatal).toLocaleString('es-PE')}</b> · Prev: <b>${s.gasto_prevencion}</b> · Camas: <b>${s.camas_base}</b></td>
          <td><strong style="color:#dc2626;">${Math.round(s.demanda_pico).toLocaleString('es-PE')}</strong></td>
          <td><strong style="color:#2563eb;">${Number(s.personal_minimo).toFixed(1)}</strong></td>
          <td><strong style="color:#7c3aed;">${Number(s.confianza_minima).toFixed(1)}%</strong></td>
          <td style="white-space:nowrap;">
            <button class="btn btn-primary btn-sm" onclick="loadScenario(${s.id})">Cargar</button>
            <button class="btn btn-danger btn-sm" onclick="removeScenario(${s.id})">Eliminar</button>
          </td>
        </tr>
      `).join('');
    }

    function showToast(title, icon = 'success') {
      Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800, timerProgressBar: true }).fire({ icon, title });
    }

    window.loadScenario = function(id) {
      const s = myScenarios.find(x => Number(x.id) === Number(id));
      if (!s) return;
      document.getElementById('slContratacion').value = s.contratacion_mensual;
      document.getElementById('slPresupuesto').value = s.presupuesto_estatal;
      document.getElementById('slGastoPrev').value = s.gasto_prevencion;
      document.getElementById('slPorcInv').value = s.porcentaje_inversion;
      document.getElementById('slCamas').value = s.camas_base;
      document.getElementById('slRiesgo').value = s.factor_riesgo;
      currentParams.horizonte = Number(s.horizonte_meses);
      document.querySelectorAll('#horizonToggle .seg-btn').forEach(b => b.classList.toggle('active', Number(b.dataset.horizon) === currentParams.horizonte));
      updateSim();
      showToast(`Escenario "${s.nombre_escenario}" cargado`, 'success');
    };

    window.removeScenario = async function(id) {
      const confirm = await Swal.fire({
        title: '¿Eliminar escenario?',
        text: 'Esta acción eliminará el escenario de tu cuenta.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc2626'
      });
      if (!confirm.isConfirmed) return;
      const res = await fetch(`api/escenarios.php?id=${id}`, { method: 'DELETE' });
      const json = await res.json();
      if (json.ok) {
        await loadMyScenarios();
        updateSim();
        Swal.fire({ title: 'Eliminado', icon: 'success', timer: 1300, showConfirmButton: false });
      }
    };

    document.addEventListener('DOMContentLoaded', () => {
      if (IS_GUEST) {
        document.getElementById('btnTopRegister')?.addEventListener('click', (e) => {
          e.preventDefault();
          fetch('logout.php').finally(() => window.location.href = 'login.php?modo=registro');
        });
        document.getElementById('slidersPanel').addEventListener('click', promptGuestRegister);
        document.getElementById('horizonToggle').addEventListener('click', promptGuestRegister);
        document.getElementById('compareSelect').addEventListener('mousedown', (e) => { e.preventDefault(); promptGuestRegister(); });
        document.getElementById('btnSaveMyScenario').addEventListener('click', promptGuestRegister);
        document.getElementById('btnExportMyCsv').addEventListener('click', promptGuestRegister);
      } else {
        ['slContratacion','slPresupuesto','slGastoPrev','slPorcInv','slCamas','slRiesgo'].forEach(id => {
          document.getElementById(id).addEventListener('input', updateSim);
        });
        document.getElementById('compareSelect').addEventListener('change', updateSim);
        document.querySelectorAll('#horizonToggle .seg-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            document.querySelectorAll('#horizonToggle .seg-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentParams.horizonte = Number(btn.dataset.horizon);
            updateSim();
          });
        });
        document.getElementById('btnResetParams').addEventListener('click', () => {
          document.getElementById('slContratacion').value = DEFAULT_PARAMS.contratacion;
          document.getElementById('slPresupuesto').value = DEFAULT_PARAMS.presupuesto;
          document.getElementById('slGastoPrev').value = DEFAULT_PARAMS.gastoPrev;
          document.getElementById('slPorcInv').value = DEFAULT_PARAMS.porcInv;
          document.getElementById('slCamas').value = DEFAULT_PARAMS.camasBase;
          document.getElementById('slRiesgo').value = DEFAULT_PARAMS.factorRiesgo;
          updateSim();
          showToast('Parámetros restaurados a la base calibrada', 'info');
        });

        // Confirmación al cerrar sesión
        document.querySelectorAll('a[href="logout.php"]').forEach(link => {
          link.addEventListener('click', (e) => {
            e.preventDefault();
            Swal.fire({
              title: '¿Cerrar sesión?',
              text: 'Saldrás del simulador interactivo.',
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Sí, cerrar sesión',
              cancelButtonText: 'Cancelar',
              confirmButtonColor: '#2563eb'
            }).then((r) => {
              if (r.isConfirmed) window.location.href = 'logout.php';
            });
          });
        });

        // Guardar escenario propio con SweetAlert2
        document.getElementById('btnSaveMyScenario').addEventListener('click', async () => {
          const { value: formValues } = await Swal.fire({
            title: 'Guardar Mi Escenario',
            html:
              '<input id="swal-nombre" class="swal2-input" placeholder="Nombre del escenario">' +
              '<input id="swal-desc" class="swal2-input" placeholder="Descripción breve (opcional)">',
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Guardar en MySQL',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#059669',
            preConfirm: () => {
              const nombre = document.getElementById('swal-nombre').value.trim();
              if (!nombre) { Swal.showValidationMessage('Escribe un nombre para tu escenario'); return false; }
              return { nombre, desc: document.getElementById('swal-desc').value.trim() };
            }
          });
          if (!formValues) return;
          const res = await fetch('api/escenarios.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              nombre_escenario: formValues.nombre,
              descripcion: formValues.desc,
              horizonte_meses: currentParams.horizonte,
              contratacion_mensual: currentParams.contratacion,
              presupuesto_estatal: currentParams.presupuesto,
              gasto_prevencion: currentParams.gastoPrev,
              porcentaje_inversion: currentParams.porcInv,
              camas_base: currentParams.camasBase,
              factor_riesgo: currentParams.factorRiesgo,
              demanda_pico: lastSim.kpis.demandaPico,
              personal_minimo: lastSim.kpis.personalMin,
              confianza_minima: lastSim.kpis.confianzaMin
            })
          });
          const json = await res.json();
          if (json.ok) {
            await loadMyScenarios();
            Swal.fire({ title: '¡Escenario guardado!', text: 'Ahora puedes cargarlo o compararlo en cualquier momento.', icon: 'success', confirmButtonColor: '#2563eb' });
          } else {
            Swal.fire({ title: 'Error', text: json.error || 'No se pudo guardar.', icon: 'error' });
          }
        });

        // Exportar simulación actual a CSV
        document.getElementById('btnExportMyCsv').addEventListener('click', () => {
          let csv = '\uFEFFPaso,Periodo,Demanda_Pacientes,Personal_Medico,Financiamiento_M_Soles,Confianza_Pct,Calidad_Pct,Estres_Pct\n';
          for (let i = 0; i < lastSim.D.length; i++) {
            csv += `${i+1},"${lastSim.labels[i] || ''}",${lastSim.D[i]},${lastSim.P[i]},${lastSim.F[i]},${lastSim.C[i]},${lastSim.calidad[i]},${lastSim.estres[i]}\n`;
          }
          const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
          const a = document.createElement('a');
          a.href = URL.createObjectURL(blob);
          a.download = `mi_simulacion_salud_${currentParams.horizonte}m.csv`;
          a.click();
          showToast('Simulación exportada en CSV', 'success');
        });

        loadMyScenarios();
      }
      updateSim();
    });
  </script>
</body>
</html>
