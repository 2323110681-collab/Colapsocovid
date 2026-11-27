<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
// Solo Docente y Grupo 10 (autor) tienen acceso al informe completo de 7 secciones
if (!in_array($user['rol'] ?? '', ['docente', 'autor'], true)) {
    header('Location: simulador.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Colapso del Sistema de Salud Público (2020–2023) — Dinámica de Sistemas UNTELS</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg?v=2">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/img/favicon.png?v=2">
  <link rel="shortcut icon" href="favicon.ico?v=2">
  <link rel="apple-touch-icon" href="assets/img/favicon.png?v=2">
  <link rel="stylesheet" href="assets/css/styles.css">
  <!-- Chart.js & SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- KaTeX para ecuaciones matemáticas -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
  <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js"></script>
</head>
<body>
<!-- BARRA SUPERIOR MÓVIL (HAMBURGUESA) -->
<div class="mobile-header">
  <div class="mobile-brand">
    <img src="assets/img/logo.svg" alt="Logo">
    <div>
      <strong>Dinámica de Sistemas</strong>
      <span>UNTELS · Grupo 10</span>
    </div>
  </div>
  <button type="button" class="hamburger-btn" id="btnOpenDrawer" aria-label="Abrir menú">
    <svg class="ico" style="width:22px;height:22px;" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
  </button>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="appSidebar">
    <div class="brand">
      <div class="brand-icon"><img src="assets/img/logo.svg" alt="Logo Sistema de Salud"></div>
      <div class="brand-text">
        <strong>Dinámica de Sistemas</strong>
        <span>UNTELS · Grupo 10 · 2020–2023</span>
      </div>
      <button type="button" class="sidebar-close-btn" id="btnCloseDrawer" aria-label="Cerrar menú">
        <svg class="ico" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>

    <div class="nav-label">Informe Final (Rúbrica 1–7)</div>
    <button class="nav-item active" data-section="sec-1"><span class="nav-num">1</span>Caso y Problemática</button>
    <button class="nav-item" data-section="sec-2"><span class="nav-num">2</span>Variables y Relaciones</button>
    <button class="nav-item" data-section="sec-3"><span class="nav-num">3</span>Diagramas Causal / Forrester</button>
    <button class="nav-item" data-section="sec-4"><span class="nav-num">4</span>Ecuaciones Matemáticas</button>
    <button class="nav-item" data-section="sec-5"><span class="nav-num">5</span>Parámetros y Datos SQL</button>
    <button class="nav-item" data-section="sec-6"><span class="nav-num">6</span>Video en Vensim</button>
    <button class="nav-item" data-section="sec-7"><span class="nav-num">7</span>Simulador y Resultados</button>

    <div class="sidebar-footer">
      <div class="user-pill">
        <strong>Team DS</strong>
        <span><?= htmlspecialchars($user['email']) ?> <span class="role-tag"><?= htmlspecialchars($user['rol']) ?></span></span>
      </div>
      <a href="logout.php" class="btn btn-outline btn-block btn-sm" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.18);">Cerrar Sesión</a>
    </div>
  </aside>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="main-area">
    <header class="topbar">
      <div>
        <h1 id="pageTitle">1. Descripción del Caso y Problemática</h1>
        <p id="pageSub">Modelamiento del Colapso del Sistema de Salud Público del Perú (COVID-19, 2020–2023) — Metodología de Forrester &amp; Vensim</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="assets/downloads/Colapso_Sistema_Salud.mdl" download class="btn btn-outline btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Descargar .MDL</a>
        <a href="ver_pdf.php" target="_blank" class="btn btn-primary btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Guía Calibrada PDF</a>
      </div>
    </header>

    <!-- =================================================================== -->
    <!-- SECCIÓN 1: CASO Y PROBLEMÁTICA                                      -->
    <!-- =================================================================== -->
    <section id="sec-1" class="section-panel active">
      <div class="card" style="background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 100%);color:#fff;border:none;">
        <div style="font-size:0.78rem;text-transform:uppercase;letter-spacing:.08em;color:#93c5fd;font-weight:700;margin-bottom:6px;">
          Universidad Nacional Tecnológica de Lima Sur (UNTELS) · Ingeniería de Sistemas · VII Ciclo
        </div>
        <h2 style="color:#fff;font-size:1.45rem;margin-bottom:10px;">Modelado Dinámico del Colapso del Sistema de Salud Público (COVID-19, Perú 2020–2023)</h2>
        <div class="grid-2" style="margin-top:12px;gap:14px;">
          <div style="background:rgba(255,255,255,0.09);padding:12px 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);">
            <div style="font-size:0.74rem;color:#93c5fd;text-transform:uppercase;font-weight:700;">Dirigido por el Docente</div>
            <div style="font-size:1rem;font-weight:700;margin-top:3px;">Mg. Grados Espinoza Herbert Junior</div>
            <div style="font-size:0.8rem;color:#cbd5e1;margin-top:2px;">Asignatura: Dinámica de Sistemas</div>
          </div>
          <div style="background:rgba(255,255,255,0.09);padding:12px 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);">
            <div style="font-size:0.74rem;color:#93c5fd;text-transform:uppercase;font-weight:700;">Presentado por el Grupo 10</div>
            <ul style="margin:4px 0 0 18px;padding:0;font-size:0.86rem;color:#f1f5f9;">
              <li>Monge Peralta Luis Ronaldo — <strong>2323110681</strong></li>
              <li>Pérez Salcedo Stéfano Sebastián — <strong>2323110589</strong></li>
              <li>Rodriguez Gutierrez Victor Francisco — <strong>2123080015</strong></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="kpi-grid">
        <div class="kpi-card red">
          <div class="kpi-label">Fallecidos Reales (MINSA)</div>
          <div class="kpi-value">220,527</div>
          <div class="kpi-sub">Registros limpios 2020–2023 (pico: 23,092 en abr-2021)</div>
        </div>
        <div class="kpi-card blue">
          <div class="kpi-label">Casos Positivos (MINSA)</div>
          <div class="kpi-value">4,555,854</div>
          <div class="kpi-sub">48 meses validados (pico Ómicron: 1.01M ene-2022)</div>
        </div>
        <div class="kpi-card amber">
          <div class="kpi-label">Ocupación UCI COVID Máx.</div>
          <div class="kpi-value">94.6%</div>
          <div class="kpi-sub">4 meses consecutivos en colapso (≥90%, mar–jun 2021)</div>
        </div>
        <div class="kpi-card teal">
          <div class="kpi-label">Correlación Validada</div>
          <div class="kpi-value">r = 0.855</div>
          <div class="kpi-sub">Fallecidos vs. Camas COVID ocupadas (SUSALUD F500)</div>
        </div>
      </div>

      <div class="grid-2">
        <div class="card">
          <h3>Descripción de la Problemática</h3>
          <p>Durante la emergencia sanitaria por COVID-19 (2020–2023), el sistema hospitalario público del Perú experimentó episodios severos de <strong>saturación y colapso estructural</strong>. El incremento abrupto de la demanda desbordó la capacidad instalada de camas y Unidades de Cuidados Intensivos (UCI), disparando la carga laboral del personal de salud.</p>
          <p>Este desequilibrio activó bucles de realimentación perversos: el agotamiento (<em>burnout</em>) incrementó las renuncias y el ausentismo médico, redujo el tiempo efectivo de consulta, deterioró la calidad de atención, elevó las complicaciones clínicas y reingresos hospitalarios, y erosionó la confianza ciudadana en los establecimientos públicos.</p>
        </div>
        <div class="card">
          <h3>Fuentes Oficiales y Limpieza de Datos</h3>
          <ul style="font-size:0.88rem;color:#334155;padding-left:18px;">
            <li><strong><code>fallecidos_covid.csv</code> (MINSA):</strong> 220,918 → <strong>220,527</strong> registros limpios (duplicados UUID eliminados, departamentos corregidos por UBIGEO, periodo 2020–2023).</li>
            <li><strong><code>TB_CAMAS_F500.csv</code> (SUSALUD):</strong> 510,883 → <strong>274,840</strong> reportes del sector público (MINSA/GR, EsSalud, Sanidades); atípicos &gt;10× mediana depurados. Mediana real: <strong>210 camas</strong> por hospital regional.</li>
            <li><strong><code>positivos_covid.csv</code> (MINSA):</strong> 4,585,360 → <strong>4,555,854</strong> casos válidos decodificados por método (AG, PCR, PR).</li>
            <li><strong><code>INEI</code> y <code>RENIPRESS</code>:</strong> Población anual oficial (32.6M–33.7M) y padrón de 10,599 IPRESS públicas.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 2: VARIABLES Y RELACIONES                                   -->
    <!-- =================================================================== -->
    <section id="sec-2" class="section-panel">
      <div class="card">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;">
          <div class="seg-toggle" id="varFilterGroup">
            <button class="seg-btn active" data-type="all">Todas (33)</button>
            <button class="seg-btn" data-type="Nivel">Niveles (4)</button>
            <button class="seg-btn" data-type="Flujo">Flujos (7)</button>
            <button class="seg-btn" data-type="Auxiliar">Auxiliares (7)</button>
            <button class="seg-btn" data-type="Constante">Constantes (14)</button>
            <button class="seg-btn" data-type="Lookup">Lookup (1)</button>
          </div>
          <input type="text" id="varSearch" class="form-control" style="max-width:260px;" placeholder="Buscar variable...">
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Variable (Nombre en Vensim)</th>
                <th>Tipo</th>
                <th>Unidades</th>
                <th>Descripción y Relaciones Causales</th>
              </tr>
            </thead>
            <tbody id="varsTableBody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 3: DIAGRAMA CAUSAL Y DIAGRAMA DE FORRESTER                  -->
    <!-- =================================================================== -->
    <section id="sec-3" class="section-panel">
      <div class="grid-2">
        <!-- Diagrama Causal SVG -->
        <div class="card">
          <h3>Diagrama Causal (CLD) — Bucles de Realimentación</h3>
          <p style="font-size:0.85rem;color:#475569;margin-bottom:10px;">Síntesis estructural de los bucles reforzadores (<strong>R1, R2</strong>) que aceleran el colapso y los bucles balanceadores (<strong>B1, B2</strong>) de mitigación institucional.</p>
          <svg viewBox="0 0 640 360" style="width:100%;height:auto;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
            <defs>
              <marker id="arrBlue" markerWidth="8" markerHeight="8" refX="7" refY="3" orient="auto"><path d="M0,0 L8,3 L0,6 Z" fill="#2563eb"/></marker>
              <marker id="arrRed" markerWidth="8" markerHeight="8" refX="7" refY="3" orient="auto"><path d="M0,0 L8,3 L0,6 Z" fill="#dc2626"/></marker>
              <marker id="arrTeal" markerWidth="8" markerHeight="8" refX="7" refY="3" orient="auto"><path d="M0,0 L8,3 L0,6 Z" fill="#0d9488"/></marker>
            </defs>
            <!-- Nodos -->
            <g font-family="Segoe UI,sans-serif" font-size="11.5" font-weight="700" text-anchor="middle">
              <rect x="20" y="145" width="128" height="38" rx="8" fill="#fee2e2" stroke="#dc2626" stroke-width="1.5"/>
              <text x="84" y="168" fill="#991b1b">Demanda Médica</text>

              <rect x="215" y="45" width="118" height="36" rx="8" fill="#ffedd5" stroke="#ea580c" stroke-width="1.5"/>
              <text x="274" y="67" fill="#9a3412">Carga Laboral</text>

              <rect x="405" y="45" width="125" height="36" rx="8" fill="#fef3c7" stroke="#d97706" stroke-width="1.5"/>
              <text x="467" y="67" fill="#92400e">Estrés / Burnout</text>

              <rect x="405" y="145" width="125" height="36" rx="8" fill="#dbeafe" stroke="#2563eb" stroke-width="1.5"/>
              <text x="467" y="167" fill="#1e40af">Personal Médico</text>

              <rect x="215" y="145" width="128" height="36" rx="8" fill="#ccfbf1" stroke="#0d9488" stroke-width="1.5"/>
              <text x="279" y="167" fill="#115e59">Calidad Atención</text>

              <rect x="215" y="255" width="134" height="36" rx="8" fill="#fce7f3" stroke="#db2777" stroke-width="1.5"/>
              <text x="282" y="277" fill="#9d174d">Complicaciones</text>

              <rect x="415" y="255" width="135" height="36" rx="8" fill="#f3e8ff" stroke="#7c3aed" stroke-width="1.5"/>
              <text x="482" y="277" fill="#5b21b6">Confianza Ciudadana</text>

              <rect x="20" y="255" width="134" height="36" rx="8" fill="#dcfce7" stroke="#16a34a" stroke-width="1.5"/>
              <text x="87" y="277" fill="#166534">Prevención / Camas</text>
            </g>

            <!-- Flechas -->
            <path d="M98,145 Q140,70 212,63" fill="none" stroke="#dc2626" stroke-width="2" marker-end="url(#arrRed)"/>
            <text x="142" y="88" fill="#dc2626" font-weight="800" font-size="13">+</text>

            <path d="M333,63 L402,63" fill="none" stroke="#dc2626" stroke-width="2" marker-end="url(#arrRed)"/>
            <text x="366" y="55" fill="#dc2626" font-weight="800" font-size="13">+</text>

            <path d="M467,81 L467,142" fill="none" stroke="#dc2626" stroke-width="2" marker-end="url(#arrRed)"/>
            <text x="476" y="116" fill="#dc2626" font-weight="800" font-size="13">−</text>

            <path d="M405,155 Q365,112 315,83" fill="none" stroke="#dc2626" stroke-width="2" marker-end="url(#arrRed)"/>
            <text x="368" y="125" fill="#dc2626" font-weight="800" font-size="13">−</text>

            <path d="M274,81 L274,142" fill="none" stroke="#2563eb" stroke-width="2" marker-end="url(#arrBlue)"/>
            <text x="283" y="116" fill="#2563eb" font-weight="800" font-size="13">−</text>

            <path d="M279,181 L279,252" fill="none" stroke="#2563eb" stroke-width="2" marker-end="url(#arrBlue)"/>
            <text x="288" y="222" fill="#2563eb" font-weight="800" font-size="13">−</text>

            <path d="M215,268 Q150,235 105,185" fill="none" stroke="#dc2626" stroke-width="2" marker-end="url(#arrRed)"/>
            <text x="148" y="236" fill="#dc2626" font-weight="800" font-size="13">+</text>

            <path d="M349,273 L412,273" fill="none" stroke="#2563eb" stroke-width="2" marker-end="url(#arrBlue)"/>
            <text x="380" y="266" fill="#2563eb" font-weight="800" font-size="13">−</text>

            <path d="M84,255 L84,186" fill="none" stroke="#0d9488" stroke-width="2" marker-end="url(#arrTeal)"/>
            <text x="72" y="224" fill="#0d9488" font-weight="800" font-size="13">−</text>

            <!-- Etiquetas de Bucles -->
            <g font-family="Segoe UI,sans-serif" font-size="10.5" font-weight="800" text-anchor="middle">
              <circle cx="385" cy="100" r="18" fill="#fee2e2" stroke="#dc2626" stroke-width="1.5"/>
              <text x="385" y="104" fill="#991b1b">R1</text>

              <circle cx="195" cy="212" r="18" fill="#fce7f3" stroke="#db2777" stroke-width="1.5"/>
              <text x="195" y="216" fill="#9d174d">R2</text>

              <circle cx="48" cy="218" r="16" fill="#dcfce7" stroke="#16a34a" stroke-width="1.5"/>
              <text x="48" y="222" fill="#166534">B1</text>
            </g>
          </svg>
          <ul style="font-size:0.83rem;color:#334155;margin-top:10px;padding-left:18px;">
            <li><strong>R1 (Reforzador — Espiral de Burnout):</strong> Más Demanda → más Carga Laboral → más Estrés → más Renuncias → menos Personal Médico → aún más Carga Laboral.</li>
            <li><strong>R2 (Reforzador — Reingresos):</strong> Más Carga → menor Tiempo de Consulta y Calidad → más Complicaciones → más Reingresos → mayor Demanda.</li>
            <li><strong>B1 / B2 (Balanceadores):</strong> Financiamiento Público impulsa Prevención Comunitaria (reduce Nuevos Pacientes) e Inversión en Camas (reduce Carga Laboral).</li>
          </ul>
        </div>

        <!-- Diagrama de Forrester -->
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <h3 style="margin:0;">Diagrama de Forrester (Vensim)</h3>
            <button type="button" class="btn btn-outline btn-sm" id="btnZoomForrester"><svg class="ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>Ampliar</button>
          </div>
          <p style="font-size:0.85rem;color:#475569;margin-bottom:10px;">Arquitectura completa implementada en Vensim PLE con los <strong>4 niveles</strong>, <strong>7 flujos</strong>, <strong>7 auxiliares</strong>, <strong>14 constantes</strong> y la función tabla <code>Enfermedades estacionales(Time)</code>.</p>
          <img src="assets/img/diagrama_forrester.png" alt="Diagrama de Forrester en Vensim" style="width:100%;border:1px solid #cbd5e1;border-radius:10px;cursor:zoom-in;" id="imgForresterThumb">
          <div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap;">
            <a href="assets/downloads/Colapso_Sistema_Salud.mdl" download class="btn btn-primary btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Descargar Modelo Vensim (.MDL)</a>
            <a href="ver_pdf.php" target="_blank" class="btn btn-outline btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Abrir Guía Técnica (PDF)</a>
          </div>
        </div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 4: ECUACIONES MATEMÁTICAS                                   -->
    <!-- =================================================================== -->
    <section id="sec-4" class="section-panel">
      <div class="card">
        <h3>Formulación Matemática y Ecuaciones Calibradas (Vensim)</h3>
        <p style="font-size:0.88rem;color:#475569;margin-bottom:14px;">Todas las ecuaciones fueron validadas dimensionalmente y estabilizadas para integración numérica <strong>Euler (TIME STEP = 0.25 Mes)</strong>, eliminando las explosiones numéricas y valores negativos de la guía genérica original.</p>
        <div id="equationsContainer"></div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 5: PARÁMETROS Y BASE DE DATOS HISTÓRICA SQL                 -->
    <!-- =================================================================== -->
    <section id="sec-5" class="section-panel">
      <div class="grid-2">
        <div class="card">
          <h3>Condiciones de Simulación (Model → Settings)</h3>
          <table class="data-table">
            <thead><tr><th>Parámetro</th><th>Valor 2020–2023</th><th>Valor 2021 (2.ª Ola)</th></tr></thead>
            <tbody>
              <tr><td><strong>INITIAL TIME</strong></td><td><code>1</code> (Ene 2020)</td><td><code>1</code> (Ene 2021)</td></tr>
              <tr><td><strong>FINAL TIME</strong></td><td><code>48</code> (Dic 2023)</td><td><code>12</code> (Dic 2021)</td></tr>
              <tr><td><strong>TIME STEP</strong></td><td><code>0.25</code> Mes</td><td><code>0.25</code> Mes</td></tr>
              <tr><td><strong>Units for Time</strong></td><td><code>Mes</code></td><td><code>Mes</code></td></tr>
              <tr><td><strong>Integration Type</strong></td><td><code>Euler</code></td><td><code>Euler</code></td></tr>
            </tbody>
          </table>
        </div>
        <div class="card">
          <h3>Curva Lookup <code>Enfermedades estacionales(Time)</code> desde MySQL</h3>
          <div class="chart-wrap" style="height:200px;"><canvas id="chartLookupSql"></canvas></div>
        </div>
      </div>

      <div class="card">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px;">
          <h3 style="margin:0;">Datos Históricos Limpios Consultados desde MySQL (<code>datos_covid_mensual</code>)</h3>
          <div style="display:flex;gap:8px;align-items:center;">
            <select id="filterAnioSql" class="form-control" style="width:auto;padding:6px 10px;font-size:0.84rem;">
              <option value="all">Todos los años (2020–2023 · 48 meses)</option>
              <option value="2020">Año 2020 (1.ª Ola)</option>
              <option value="2021">Año 2021 (Colapso 2.ª Ola)</option>
              <option value="2022">Año 2022 (Ómicron)</option>
              <option value="2023">Año 2023 (Estabilización)</option>
            </select>
            <a href="api/datos_covid.php?export=csv" class="btn btn-success btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Exportar CSV</a>
          </div>
        </div>
        <div class="table-wrap" style="max-height:380px;overflow-y:auto;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Time</th><th>Periodo</th><th>Positivos</th><th>Fallecidos</th><th>Letalidad</th>
                <th>Camas COVID Ocup.</th><th>UCI COVID Ocup.</th><th>% Ocup. UCI</th><th>Colapso UCI</th><th>Lookup</th>
              </tr>
            </thead>
            <tbody id="sqlCovidBody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 6: VIDEO DE EVIDENCIA EN VENSIM                             -->
    <!-- =================================================================== -->
    <section id="sec-6" class="section-panel">
      <div class="card">
        <h3>Video de Evidencia — Construcción y Ejecución del Modelo en Vensim</h3>
        <p style="font-size:0.88rem;color:#475569;margin-bottom:14px;">
          Demostración paso a paso del modelo calibrado en Vensim PLE: verificación <em>Check Model</em>, simulación 2020–2023 (48 meses) y análisis interactivo en modo <em>SyntheSim</em>.
        </p>

        <div id="videoContainer" style="background:#0f172a;border-radius:12px;overflow:hidden;aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;color:#cbd5e1;position:relative;border:1px solid #334155;">
          <div style="text-align:center;padding:28px;max-width:520px;">
            <div style="display:inline-grid;place-items:center;width:54px;height:54px;border-radius:14px;background:rgba(37,99,235,0.2);color:#60a5fa;margin-bottom:12px;">
              <svg style="width:28px;height:28px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
            </div>
            <h4 style="color:#fff;margin:0 0 8px 0;">Espacio listo para tu video de Vensim</h4>
            <p style="font-size:0.86rem;color:#94a3b8;margin-bottom:14px;">
              Sube tu grabación a <strong>YouTube (Oculto / No listado)</strong> o <strong>Google Drive</strong> y pega el enlace abajo, o coloca el archivo <code>simulacion_vensim.mp4</code> en <code>assets/video/</code>.
            </p>
            <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
              <input type="url" id="videoUrlInput" class="form-control" style="max-width:340px;background:#1e293b;color:#fff;border-color:#475569;" placeholder="https://www.youtube.com/watch?v=...">
              <button type="button" id="btnLoadVideo" class="btn btn-primary btn-sm">Cargar Video</button>
            </div>
          </div>
        </div>

        <div class="grid-2" style="margin-top:16px;">
          <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;">
            <strong style="font-size:0.88rem;color:#0f172a;">Guion sugerido para tu video (2–4 min):</strong>
            <ol style="font-size:0.83rem;color:#475569;margin:6px 0 0 18px;padding:0;">
              <li>Abrir <code>Colapso_Sistema_Salud.mdl</code> en Vensim PLE.</li>
              <li>Mostrar <code>Model → Check Model</code> (<em>"Model is OK"</em>) y <code>Settings</code> (Time 1–48, dt=0.25).</li>
              <li>Pulsar <strong>SyntheSim</strong> para ver todas las curvas en vivo.</li>
              <li>Mover el slider de <code>Contratación mensual</code> y <code>Gasto prevención</code> mostrando cómo se reduce el pico de colapso.</li>
            </ol>
          </div>
          <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;">
            <strong style="font-size:0.88rem;color:#0f172a;">Archivos de Verificación Directa:</strong>
            <p style="font-size:0.83rem;color:#475569;margin:6px 0 10px 0;">El docente puede descargar y abrir el modelo exacto en Vensim PLE para comprobar las ecuaciones:</p>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <a href="assets/downloads/Colapso_Sistema_Salud.mdl" download class="btn btn-primary btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Colapso_Sistema_Salud.mdl</a>
              <a href="ver_pdf.php" target="_blank" class="btn btn-outline btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Guía Ecuaciones PDF</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =================================================================== -->
    <!-- SECCIÓN 7: SIMULADOR INTERACTIVO, GRÁFICOS Y CONCLUSIONES           -->
    <!-- =================================================================== -->
    <section id="sec-7" class="section-panel">
      <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;">
        <div class="seg-toggle" id="horizonToggle">
          <button class="seg-btn active" data-horizon="48">Serie 2020–2023 (48 meses)</button>
          <button class="seg-btn" data-horizon="12">2.ª Ola 2021 (12 meses)</button>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <select id="compareSelect" class="form-control" style="width:auto;padding:6px 10px;font-size:0.82rem;">
            <option value="">Sin comparación superpuesta</option>
          </select>
          <button type="button" id="btnOpenSaveModal" class="btn btn-success btn-sm"><svg class="ico" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Guardar Escenario en MySQL</button>
        </div>
      </div>

      <div class="kpi-grid">
        <div class="kpi-card red">
          <div class="kpi-label">Demanda Pico Simulada</div>
          <div class="kpi-value" id="kpiDemanda">—</div>
          <div class="kpi-sub">Pacientes activos simultáneos</div>
        </div>
        <div class="kpi-card blue">
          <div class="kpi-label">Personal Médico Mínimo</div>
          <div class="kpi-value" id="kpiPersonal">—</div>
          <div class="kpi-sub">Base inicial: 50 profesionales</div>
        </div>
        <div class="kpi-card purple">
          <div class="kpi-label">Confianza Ciudadana Mín.</div>
          <div class="kpi-value" id="kpiConfianza">—</div>
          <div class="kpi-sub">Base inicial: 80.0%</div>
        </div>
        <div class="kpi-card teal">
          <div class="kpi-label">Calidad de Atención Mín.</div>
          <div class="kpi-value" id="kpiCalidad">—</div>
          <div class="kpi-sub">Durante el pico de saturación</div>
        </div>
      </div>

      <div class="sim-layout">
        <!-- Sliders -->
        <div class="card" style="margin-bottom:0;">
          <h3 style="margin-bottom:12px;">Parámetros (SyntheSim Web)</h3>

          <div class="slider-row">
            <div class="slider-head"><span>Contratación mensual</span><b id="valContratacion">2</b></div>
            <input type="range" id="slContratacion" min="0" max="10" step="0.5" value="2">
          </div>
          <div class="slider-row">
            <div class="slider-head"><span>Presupuesto estatal (S/)</span><b id="valPresupuesto">500,000</b></div>
            <input type="range" id="slPresupuesto" min="200000" max="1200000" step="50000" value="500000">
          </div>
          <div class="slider-row">
            <div class="slider-head"><span>Gasto prevención</span><b id="valGastoPrev">0.05</b></div>
            <input type="range" id="slGastoPrev" min="0.01" max="0.15" step="0.01" value="0.05">
          </div>
          <div class="slider-row">
            <div class="slider-head"><span>Porcentaje inversión</span><b id="valPorcInv">0.12</b></div>
            <input type="range" id="slPorcInv" min="0.05" max="0.25" step="0.01" value="0.12">
          </div>
          <div class="slider-row">
            <div class="slider-head"><span>Camas base (TB_CAMAS_F500)</span><b id="valCamas">210</b></div>
            <input type="range" id="slCamas" min="100" max="450" step="10" value="210">
          </div>
          <div class="slider-row">
            <div class="slider-head"><span>Factor de riesgo clínico</span><b id="valRiesgo">0.193</b></div>
            <input type="range" id="slRiesgo" min="0.08" max="0.30" step="0.005" value="0.193">
          </div>

          <button type="button" id="btnResetParams" class="btn btn-outline btn-block btn-sm"><svg class="ico" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>Restaurar Base Calibrada</button>
        </div>

        <!-- 4 Gráficos en vivo -->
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

      <div class="grid-2" style="margin-top:18px;">
        <div class="card">
          <h3>Interpretación de Resultados</h3>
          <ul style="font-size:0.86rem;color:#334155;padding-left:18px;">
            <li><strong>1.ª Ola (May–Ago 2020):</strong> La demanda salta a ~3,780 pacientes, elevando el estrés al 66% y desplomando la calidad de atención al 21%.</li>
            <li><strong>Colapso de la 2.ª Ola (Feb–Jun 2021):</strong> La presión epidemiológica alcanza su máximo (23,092 fallecidos en abril; 94.6% UCI). La demanda supera los <strong>5,650 pacientes</strong>, el personal médico cae de 50 a <strong>~42 profesionales</strong> por burnout y la confianza ciudadana desciende hasta <strong>~60.4%</strong>.</li>
            <li><strong>Estabilización (2022–2023):</strong> Pese al pico de contagios leves por Ómicron (ene-2022), la menor gravedad permite que las altas superen los ingresos, recuperándose la calidad (&gt;85%), el personal y la confianza.</li>
          </ul>
        </div>
        <div class="card">
          <h3>Conclusiones y Políticas de Mitigación</h3>
          <ul style="font-size:0.86rem;color:#334155;padding-left:18px;">
            <li><strong>Alta sensibilidad al bucle R1 (Burnout):</strong> Incrementar la contratación mensual de <code>2</code> a <code>5 personas/mes</code> evita la pérdida neta de personal y reduce el pico de demanda en más de un 25%.</li>
            <li><strong>Eficacia de la prevención (B1):</strong> Elevar el gasto en prevención del <code>5%</code> al <code>10%</code> amortigua directamente el flujo de <em>Nuevos pacientes</em>, resultando más costo-efectivo que solo añadir camas durante el pico.</li>
            <li><strong>Validez empírica:</strong> Usar la curva de fallecidos MINSA (<code>r = 0.855</code>) y los parámetros reales de <code>TB_CAMAS_F500</code> permitió reproducir fielmente el colapso de marzo–junio 2021.</li>
          </ul>
        </div>
      </div>
    </section>
  </main>
</div>

<!-- MODAL: GUARDAR ESCENARIO EN MYSQL -->
<div class="modal-backdrop" id="saveModal">
  <div class="modal-box">
    <h3 style="margin:0 0 8px 0;">Guardar Escenario en MySQL</h3>
    <p style="font-size:0.84rem;color:#475569;margin:0 0 14px 0;">Se guardarán los parámetros actuales de los sliders y los KPIs resultantes.</p>
    <div class="form-group">
      <label for="escNombre">Nombre del escenario</label>
      <input type="text" id="escNombre" class="form-control" placeholder="Ej. Política Preventiva 2021">
    </div>
    <div class="form-group">
      <label for="escDesc">Descripción breve</label>
      <input type="text" id="escDesc" class="form-control" placeholder="Ej. Contratación 5/mes y prevención al 10%">
    </div>
    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px;">
      <button type="button" class="btn btn-outline btn-sm" id="btnCloseSaveModal">Cancelar</button>
      <button type="button" class="btn btn-success btn-sm" id="btnConfirmSave">Guardar en BD</button>
    </div>
  </div>
</div>

<!-- MODAL: ZOOM DIAGRAMA DE FORRESTER -->
<div class="modal-backdrop" id="zoomModal">
  <div class="modal-box wide">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
      <h3 style="margin:0;">Diagrama de Forrester — Vensim (Vista Ampliada)</h3>
      <button type="button" class="btn btn-outline btn-sm" id="btnCloseZoom"><svg class="ico" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Cerrar</button>
    </div>
    <img src="assets/img/diagrama_forrester.png" alt="Diagrama de Forrester Ampliado" style="width:100%;border-radius:8px;border:1px solid #cbd5e1;">
  </div>
</div>

<script src="assets/js/simulator.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
