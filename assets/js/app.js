// assets/js/app.js — Lógica de navegación, catálogo de variables/ecuaciones y conexión con APIs PHP/MySQL

const SECTION_META = {
  'sec-1': ['1. Descripción del Caso y Problemática', 'Contexto real de la pandemia COVID-19 en el Perú (2020–2023) y fuentes oficiales MINSA/SUSALUD/INEI.'],
  'sec-2': ['2. Identificación de Variables y Relaciones', 'Catálogo interactivo de las 33 variables del modelo dinámico en Vensim.'],
  'sec-3': ['3. Diagrama Causal y Diagrama de Forrester', 'Bucles de realimentación (R1, R2, B1, B2) y arquitectura completa de niveles y flujos.'],
  'sec-4': ['4. Formulación Matemática y Ecuaciones', 'Ecuaciones diferenciales/algebraicas calibradas y listas para copiar en Vensim.'],
  'sec-5': ['5. Parámetros, Condiciones y Base de Datos SQL', 'Consulta en tiempo real a MySQL (48 meses limpios MINSA/SUSALUD/INEI) y curva Lookup.'],
  'sec-6': ['6. Video de Evidencia en Vensim', 'Demostración de construcción, Check Model, Simulate y SyntheSim.'],
  'sec-7': ['7. Simulador Interactivo, Resultados y Conclusiones', 'Motor Euler (TIME STEP = 0.25) con sliders en vivo y comparación contra escenarios MySQL.'],
  'sec-escenarios': ['Escenarios Guardados en MySQL', 'Gestión CRUD de políticas simuladas (tabla escenarios_simulacion).'],
  'sec-rubrica': ['Revisión Docente — Rúbrica de los 7 Puntos', 'Checklist interactivo y observaciones guardadas en MySQL (tabla observaciones_docente).']
};

// Catálogo completo de las 33 variables exactas del modelo Vensim
const MODEL_VARS = [
  ['Demanda de atención médica', 'Nivel', 'Pacientes', 'Acumula los pacientes activos en el hospital (inicial: 500). Recibe Nuevos pacientes y Reingresos; egresa por Tasa de recuperación.'],
  ['Personal médico', 'Nivel', 'Personas', 'Dotación activa de médicos y enfermeras (inicial: 50). Aumenta con Contratación mensual y cae con Renuncias y asuentismo.'],
  ['Financiamiento público', 'Nivel', 'Soles', 'Presupuesto disponible del hospital (inicial: S/ 5,000,000). Ingresa Presupuesto estatal y egresa Inversión institucional.'],
  ['Confianza ciudadana', 'Nivel', 'Porcentaje', 'Prestigio y confianza percibida (inicial: 80%). Sube con Incremento de confianza y cae con Quejas y denuncias.'],
  ['Nuevos pacientes', 'Flujo', 'Pacientes/Mes', 'Entrada neta a Demanda = MAX(0, Población base × Enfermedades estacionales − Prevención comunitaria).'],
  ['Reingresos hospitalarios', 'Flujo', 'Pacientes/Mes', 'Pacientes que reingresan tras el alta debido a Complicaciones médicas.'],
  ['Tasa de recuperación', 'Flujo', 'Pacientes/Mes', 'Salida de pacientes de Demanda en función de Calidad atención y Tiempo promedio de alta.'],
  ['Contratación mensual', 'Flujo', 'Personas/Mes', 'Ingreso regular mensual de profesionales de la salud (base: 2 personas/mes).'],
  ['Renuncias y asuentismo', 'Flujo', 'Personas/Mes', 'Salida mensual de personal proporcional a Estres y agotamiento y Sensibilidad al burnout.'],
  ['Presupuesto estatal', 'Flujo', 'Soles/Mes', 'Transferencia mensual ordinaria del Estado (base: S/ 500,000/mes).'],
  ['Inversión institucional', 'Flujo', 'Soles/Mes', 'Desembolso mensual en infraestructura y camas (Financiamiento × Porcentaje de inversión).'],
  ['Incremento de confianza', 'Flujo', 'Porcentaje/Mes', 'Recuperación base de confianza por gestión y comunicación institucional (2 %/mes).'],
  ['Quejas y denuncias', 'Flujo', 'Porcentaje/Mes', 'Erosión mensual de la confianza derivada de Complicaciones médicas × 100 × Tasa de reclamos.'],
  ['Prevención comunitaria', 'Auxiliar', 'Pacientes/Mes', 'Casos evitados mensualmente mediante gasto preventivo y Eficacia preventiva.'],
  ['Capacidad de atención', 'Auxiliar', 'Camas', 'Camas operativas totales = Camas base + (Inversión institucional / Costo por cama).'],
  ['Carga laboral', 'Auxiliar', 'Pacientes/Unidad', 'Presión sobre el personal = Demanda / MAX(1, Personal médico + Capacidad × 0.1).'],
  ['Estres y agotamiento', 'Auxiliar', 'Adimensional (0–1)', 'Índice acotado de burnout = Carga laboral / (Carga laboral + 25).'],
  ['Tiempo consulta', 'Auxiliar', 'Minutos', 'Duración efectiva de consulta = Tiempo ideal / (1 + Carga laboral / Carga óptima).'],
  ['Calidad atención', 'Auxiliar', 'Adimensional (0–1)', 'Índice de calidad = (Tiempo consulta / Tiempo ideal) × (1 − Estres × 0.4).'],
  ['Complicaciones médicas', 'Auxiliar', 'Adimensional', 'Proporción de complicaciones clínicas = (1 − Calidad atención) × Factor de riesgo clínico.'],
  ['Enfermedades estacionales', 'Lookup', '1/Mes', 'Curva real MINSA 2020–2023 (48 meses, 0.010–0.045) basada en fallecidos COVID-19 (r = 0.855 con camas).'],
  ['Población base', 'Constante', 'Personas', 'Población de influencia del hospital regional (100,000 habitantes).'],
  ['Tiempo promedio de alta', 'Constante', 'Mes', 'Estancia/resolución promedio hospitalaria calibrada (0.25 Mes ≈ 7.5 días).'],
  ['Sensibilidad al burnout', 'Constante', '1/Mes', 'Tasa máxima de renuncia mensual bajo estrés extremo (0.10).'],
  ['Porcentaje de inversión', 'Constante', '1/Mes', 'Fracción mensual del financiamiento ejecutada en emergencia (0.12).'],
  ['Gasto prevención', 'Constante', '1/Mes', 'Fracción del fondo destinada a prevención comunitaria (0.05).'],
  ['Eficacia preventiva', 'Constante', 'Pacientes/Sol', 'Casos evitados por cada Sol invertido en prevención (0.0015).'],
  ['Camas base', 'Constante', 'Camas', 'Mediana real de 101 hospitales públicos II-2/III-1/III-2/III-E en TB_CAMAS_F500 (210 camas).'],
  ['Costo por cama', 'Constante', 'Soles/Cama', 'Costo de habilitación y equipamiento por cama (S/ 15,000).'],
  ['Tiempo ideal', 'Constante', 'Minutos', 'Duración estándar recomendada por consulta médica (20 min).'],
  ['Carga óptima', 'Constante', 'Pac./Unidad', 'Nivel óptimo de carga laboral antes de degradar la atención (20).'],
  ['Factor de riesgo clínico', 'Constante', 'Adimensional', 'Proxy real TB_CAMAS_F500: proporción UCI COVID / Camas COVID ocupadas (0.193).'],
  ['Tasa de reclamos', 'Constante', 'Adimensional', 'Puntos de confianza perdidos por cada 1% de complicaciones (0.25).']
];

const EQUATIONS_LIST = [
  { name: 'Demanda de atención médica', cat: 'Nivel', tex: 'D(t) = \\int_{1}^{t} \\big(\\text{Nuevos} + \\text{Reingresos} - \\text{Recuperación}\\big)\\,dt + 500', vensim: 'INTEG (Nuevos pacientes + Reingresos hospitalarios - Tasa de recuperación, 500)' },
  { name: 'Personal médico', cat: 'Nivel', tex: 'P(t) = \\int_{1}^{t} \\big(\\text{Contratación} - \\text{Renuncias}\\big)\\,dt + 50', vensim: 'INTEG (Contratación mensual - Renuncias y asuentismo, 50)' },
  { name: 'Financiamiento público', cat: 'Nivel', tex: 'F(t) = \\int_{1}^{t} \\big(\\text{Presupuesto} - \\text{Inversión}\\big)\\,dt + 5\\times 10^6', vensim: 'INTEG (Presupuesto estatal - Inversión institucional, 5e+06)' },
  { name: 'Confianza ciudadana', cat: 'Nivel', tex: 'C(t) = \\int_{1}^{t} \\big(\\text{Inc. Confianza} - \\text{Quejas}\\big)\\,dt + 80', vensim: 'INTEG (Incremento de confianza - Quejas y denuncias, 80)' },
  { name: 'Nuevos pacientes', cat: 'Flujo', tex: '\\text{Nuevos} = \\max\\big(0,\\; \\text{PobBase}\\cdot \\text{EnfEst}(t) - \\text{Prevención}\\big)', vensim: 'MAX(0, (Población base * Enfermedades estacionales) - Prevención comunitaria)' },
  { name: 'Tasa de recuperación', cat: 'Flujo', tex: '\\text{Recup} = D(t) \\cdot \\frac{\\text{Calidad}}{\\text{TiempoAlta}}', vensim: 'Demanda de atención médica * (Calidad atención / Tiempo promedio de alta)' },
  { name: 'Reingresos hospitalarios', cat: 'Flujo', tex: '\\text{Reingresos} = \\max(0,\\; \\text{Recup} \\cdot \\text{Complicaciones})', vensim: 'MAX(0, Tasa de recuperación * Complicaciones médicas)' },
  { name: 'Renuncias y asuentismo', cat: 'Flujo', tex: '\\text{Renuncias} = P(t) \\cdot \\text{Estrés} \\cdot \\text{SensBurnout}', vensim: 'Personal médico * Estres y agotamiento * Sensibilidad al burnout' },
  { name: 'Quejas y denuncias', cat: 'Flujo', tex: '\\text{Quejas} = (\\text{Complicaciones} \\times 100) \\cdot \\text{TasaReclamos}', vensim: '(Complicaciones médicas * 100) * Tasa de reclamos' },
  { name: 'Carga laboral', cat: 'Auxiliar', tex: '\\text{Carga} = \\frac{D(t)}{\\max\\big(1,\\; P(t) + 0.1\\cdot \\text{Capacidad}\\big)}', vensim: 'Demanda de atención médica / MAX(1, Personal médico + (Capacidad de atención * 0.1))' },
  { name: 'Estres y agotamiento', cat: 'Auxiliar', tex: '\\text{Estrés} = \\frac{\\text{Carga}}{\\text{Carga} + 25} \\in [0, 1)', vensim: 'Carga laboral / (Carga laboral + 25)' },
  { name: 'Tiempo consulta', cat: 'Auxiliar', tex: 'T_{\\text{cons}} = \\frac{T_{\\text{ideal}}}{1 + \\text{Carga} / \\text{CargaÓptima}}', vensim: 'Tiempo ideal / (1 + (Carga laboral / Carga óptima))' },
  { name: 'Calidad atención', cat: 'Auxiliar', tex: '\\text{Calidad} = \\left(\\frac{T_{\\text{cons}}}{T_{\\text{ideal}}}\\right)\\cdot\\big(1 - 0.4\\cdot\\text{Estrés}\\big)', vensim: '(Tiempo consulta / Tiempo ideal) * (1 - (Estres y agotamiento * 0.4))' },
  { name: 'Complicaciones médicas', cat: 'Auxiliar', tex: '\\text{Complicaciones} = (1 - \\text{Calidad}) \\cdot \\text{FactorRiesgo}', vensim: '(1 - Calidad atención) * Factor de riesgo clínico' }
];

let savedScenarios = [];
let currentParams = { ...DEFAULT_PARAMS };
let lastSimResult = null;
let lookupSqlChart = null;

function closeMobileDrawer() {
  document.getElementById('appSidebar')?.classList.remove('open');
  document.getElementById('sidebarOverlay')?.classList.remove('open');
}

function switchSection(secId) {
  document.querySelectorAll('.section-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
  const target = document.getElementById(secId);
  if (target) target.classList.add('active');
  const btn = document.querySelector(`.nav-item[data-section="${secId}"]`);
  if (btn) btn.classList.add('active');
  if (SECTION_META[secId]) {
    document.getElementById('pageTitle').textContent = SECTION_META[secId][0];
    document.getElementById('pageSub').textContent = SECTION_META[secId][1];
  }
  closeMobileDrawer();
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (secId === 'sec-7') updateSimulation();
}

// Render tabla de variables
function renderVariablesTable(typeFilter = 'all', query = '') {
  const tbody = document.getElementById('varsTableBody');
  const q = query.trim().toLowerCase();
  const badgeMap = { Nivel: 'badge-nivel', Flujo: 'badge-flujo', Auxiliar: 'badge-aux', Constante: 'badge-const', Lookup: 'badge-lookup' };
  const rows = MODEL_VARS.filter(v => (typeFilter === 'all' || v[1] === typeFilter) && (!q || v[0].toLowerCase().includes(q) || v[3].toLowerCase().includes(q)));
  tbody.innerHTML = rows.map(v => `
    <tr>
      <td><strong>${v[0]}</strong></td>
      <td><span class="badge ${badgeMap[v[1]] || ''}">${v[1]}</span></td>
      <td><code>${v[2]}</code></td>
      <td>${v[3]}</td>
    </tr>
  `).join('');
}

// Render ecuaciones con KaTeX
function renderEquations() {
  const container = document.getElementById('equationsContainer');
  const badgeMap = { Nivel: 'badge-nivel', Flujo: 'badge-flujo', Auxiliar: 'badge-aux' };
  container.innerHTML = EQUATIONS_LIST.map((eq, idx) => `
    <div class="eq-item">
      <div class="eq-item-head">
        <div><strong>${eq.name}</strong> <span class="badge ${badgeMap[eq.cat] || ''}">${eq.cat}</span></div>
        <button type="button" class="btn btn-outline btn-sm" onclick="copyEq(${idx}, this)"><svg class="ico" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>Copiar Vensim</button>
      </div>
      <div style="margin:6px 0;font-size:1rem;">$$${eq.tex}$$</div>
      <div class="eq-code">${eq.vensim}</div>
    </div>
  `).join('');
  if (window.renderMathInElement) {
    renderMathInElement(container, { delimiters: [{ left: '$$', right: '$$', display: true }] });
  }
}

function showToast(title, icon = 'success') {
  if (!window.Swal) return;
  Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 1800,
    timerProgressBar: true
  }).fire({ icon, title });
}

window.copyEq = function(idx, btn) {
  navigator.clipboard.writeText(EQUATIONS_LIST[idx].vensim).then(() => {
    const old = btn.innerHTML;
    btn.textContent = 'Copiado';
    showToast('Ecuación copiada para Vensim', 'success');
    setTimeout(() => btn.innerHTML = old, 1400);
  });
};

// Cargar datos históricos reales desde MySQL
async function loadSqlCovid(anio = 'all') {
  const res = await fetch(`api/datos_covid.php?anio=${encodeURIComponent(anio)}`);
  const json = await res.json();
  if (!json.ok) return;
  const rows = json.data;
  const tbody = document.getElementById('sqlCovidBody');
  tbody.innerHTML = rows.map(r => `
    <tr>
      <td><strong>${r.mes_time}</strong></td>
      <td>${r.periodo}</td>
      <td>${Number(r.positivos).toLocaleString('es-PE')}</td>
      <td><strong>${Number(r.fallecidos).toLocaleString('es-PE')}</strong></td>
      <td>${r.letalidad !== null ? (r.letalidad * 100).toFixed(2) + '%' : '—'}</td>
      <td>${r.camas_covid_ocup !== null ? Number(r.camas_covid_ocup).toLocaleString('es-PE') : '—'}</td>
      <td>${r.uci_covid_ocup !== null ? Number(r.uci_covid_ocup).toLocaleString('es-PE') : '—'}</td>
      <td>${r.ocupacion_uci_covid !== null ? (r.ocupacion_uci_covid * 100).toFixed(1) + '%' : '—'}</td>
      <td>${r.colapso_uci === 'SÍ' ? '<span class="badge badge-lookup">SÍ (≥90%)</span>' : (r.colapso_uci || '—')}</td>
      <td><code>${Number(r.lookup_estacional).toFixed(4)}</code></td>
    </tr>
  `).join('');

  // Gráfico Lookup alimentado desde MySQL
  const ctx = document.getElementById('chartLookupSql');
  if (ctx) {
    const cfg = {
      type: 'line',
      data: {
        labels: rows.map(r => r.periodo),
        datasets: [{
          label: 'Lookup Enfermedades estacionales (desde MySQL)',
          data: rows.map(r => Number(r.lookup_estacional)),
          borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.12)',
          fill: true, borderWidth: 2, pointRadius: 1.5, tension: 0.25
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { ticks: { maxTicksLimit: 8, font: { size: 10 } } }, y: { min: 0, max: 0.05, ticks: { font: { size: 10 } } } }
      }
    };
    if (lookupSqlChart) { lookupSqlChart.data = cfg.data; lookupSqlChart.update(); }
    else lookupSqlChart = new Chart(ctx, cfg);
  }
}

// Simulador interactivo + comparación
function readSliders() {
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
}

function updateSimulation() {
  readSliders();
  lastSimResult = runVensimSimulation(currentParams);

  document.getElementById('kpiDemanda').textContent = Math.round(lastSimResult.kpis.demandaPico).toLocaleString('es-PE') + ' pac.';
  document.getElementById('kpiPersonal').textContent = lastSimResult.kpis.personalMin.toFixed(1) + ' pers.';
  document.getElementById('kpiConfianza').textContent = lastSimResult.kpis.confianzaMin.toFixed(1) + '%';
  document.getElementById('kpiCalidad').textContent = lastSimResult.kpis.calidadMin.toFixed(1) + '%';

  const compId = document.getElementById('compareSelect').value;
  let compSim = null, compName = '';
  if (compId) {
    const found = savedScenarios.find(s => String(s.id) === String(compId));
    if (found) {
      compName = found.nombre_escenario;
      compSim = runVensimSimulation({
        horizonte: currentParams.horizonte,
        contratacion: parseFloat(found.contratacion_mensual),
        presupuesto: parseFloat(found.presupuesto_estatal),
        gastoPrev: parseFloat(found.gasto_prevencion),
        porcInv: parseFloat(found.porcentaje_inversion),
        camasBase: parseInt(found.camas_base, 10),
        factorRiesgo: parseFloat(found.factor_riesgo)
      });
    }
  }
  renderSimCharts(lastSimResult, compSim, compName);
}

// CRUD Escenarios MySQL
async function loadEscenarios() {
  const res = await fetch('api/escenarios.php');
  const json = await res.json();
  if (!json.ok) return;
  savedScenarios = json.data;

  // Poblar selector de comparación
  const sel = document.getElementById('compareSelect');
  const prevVal = sel.value;
  sel.innerHTML = '<option value="">Sin comparación superpuesta</option>' +
    savedScenarios.map(s => `<option value="${s.id}">Comparar: ${s.nombre_escenario}</option>`).join('');
  sel.value = prevVal;

  // Poblar tabla (si existe)
  const tbody = document.getElementById('escenariosTableBody');
  if (!tbody) return;
  tbody.innerHTML = savedScenarios.map(s => `
    <tr>
      <td><strong>${s.nombre_escenario}</strong><div style="font-size:0.76rem;color:#64748b;">${s.descripcion || ''}</div></td>
      <td>${s.horizonte_meses} meses</td>
      <td style="font-size:0.78rem;">Contr: <b>${s.contratacion_mensual}</b> · Presup: <b>S/${Number(s.presupuesto_estatal).toLocaleString('es-PE')}</b> · Prev: <b>${s.gasto_prevencion}</b> · Camas: <b>${s.camas_base}</b></td>
      <td><strong style="color:#dc2626;">${Math.round(s.demanda_pico).toLocaleString('es-PE')}</strong></td>
      <td><strong style="color:#2563eb;">${Number(s.personal_minimo).toFixed(1)}</strong></td>
      <td><strong style="color:#7c3aed;">${Number(s.confianza_minima).toFixed(1)}%</strong></td>
      <td style="font-size:0.78rem;">${s.autor_nombre}</td>
      <td style="white-space:nowrap;">
        <button class="btn btn-primary btn-sm" onclick="applyScenario(${s.id})">Cargar</button>
        ${s.id > 1 ? `<button class="btn btn-danger btn-sm" onclick="deleteScenario(${s.id})">✕</button>` : ''}
      </td>
    </tr>
  `).join('');
}

window.applyScenario = function(id) {
  const s = savedScenarios.find(x => Number(x.id) === Number(id));
  if (!s) return;
  document.getElementById('slContratacion').value = s.contratacion_mensual;
  document.getElementById('slPresupuesto').value = s.presupuesto_estatal;
  document.getElementById('slGastoPrev').value = s.gasto_prevencion;
  document.getElementById('slPorcInv').value = s.porcentaje_inversion;
  document.getElementById('slCamas').value = s.camas_base;
  document.getElementById('slRiesgo').value = s.factor_riesgo;
  currentParams.horizonte = Number(s.horizonte_meses);
  document.querySelectorAll('#horizonToggle .seg-btn').forEach(b => b.classList.toggle('active', Number(b.dataset.horizon) === currentParams.horizonte));
  switchSection('sec-7');
};

window.deleteScenario = async function(id) {
  const r = await Swal.fire({
    title: '¿Eliminar escenario?',
    text: 'Se eliminará permanentemente de la base de datos MySQL.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#dc2626'
  });
  if (!r.isConfirmed) return;
  const res = await fetch(`api/escenarios.php?id=${id}`, { method: 'DELETE' });
  const json = await res.json();
  if (json.ok) {
    await loadEscenarios();
    updateSimulation();
    showToast('Escenario eliminado', 'success');
  } else {
    Swal.fire({ title: 'Error', text: json.error || 'No se pudo eliminar.', icon: 'error', confirmButtonColor: '#2563eb' });
  }
};

// Checklist y Observaciones Docente (MySQL)
async function loadRubrica() {
  const res = await fetch('api/observaciones.php');
  const json = await res.json();
  if (!json.ok) return;
  const container = document.getElementById('rubricaContainer');
  container.innerHTML = json.data.map(item => `
    <div class="eq-item" style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:start;">
      <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
          <span class="badge ${item.verificado ? 'badge-flujo' : 'badge-const'}">Punto ${item.numero_seccion} · ${item.verificado ? 'VERIFICADO' : 'PENDIENTE'}</span>
          <strong>${item.titulo_seccion}</strong>
        </div>
        <textarea id="obs-txt-${item.numero_seccion}" class="form-control" rows="2" style="font-size:0.84rem;">${item.comentario || ''}</textarea>
        <div style="font-size:0.74rem;color:#64748b;margin-top:4px;">
          ${item.revisor_nombre ? `Última actualización: ${item.revisor_nombre} (${item.updated_at})` : 'Sin revisión registrada aún.'}
        </div>
      </div>
      <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end;">
        <label style="font-size:0.82rem;font-weight:600;display:flex;align-items:center;gap:6px;cursor:pointer;">
          <input type="checkbox" id="obs-chk-${item.numero_seccion}" ${item.verificado ? 'checked' : ''}> Verificado
        </label>
        <button type="button" class="btn btn-primary btn-sm" onclick="saveRubrica(${item.numero_seccion}, this)">Guardar</button>
      </div>
    </div>
  `).join('');
}

window.saveRubrica = async function(num, btn) {
  const comentario = document.getElementById(`obs-txt-${num}`).value;
  const verificado = document.getElementById(`obs-chk-${num}`).checked;
  const res = await fetch('api/observaciones.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ numero_seccion: num, comentario, verificado })
  });
  const json = await res.json();
  if (json.ok) {
    btn.textContent = '✓ Guardado';
    setTimeout(() => loadRubrica(), 700);
  }
};

// Cargar Video de YouTube / Drive
function embedVideoFromUrl(url) {
  let embed = '';
  const ytMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{11})/);
  if (ytMatch) {
    embed = `https://www.youtube.com/embed/${ytMatch[1]}`;
  } else if (url.includes('drive.google.com/file/d/')) {
    const id = url.split('/d/')[1].split('/')[0];
    embed = `https://drive.google.com/file/d/${id}/preview`;
  }
  if (!embed) {
    Swal.fire({ title: 'Enlace no válido', text: 'Pega un enlace válido de YouTube o Google Drive.', icon: 'warning', confirmButtonColor: '#2563eb' });
    return;
  }
  document.getElementById('videoContainer').innerHTML =
    `<iframe src="${embed}" style="width:100%;height:100%;border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
  showToast('Video cargado correctamente', 'success');
}

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
  // Menú hamburguesa móvil
  document.getElementById('btnOpenDrawer')?.addEventListener('click', () => {
    document.getElementById('appSidebar')?.classList.add('open');
    document.getElementById('sidebarOverlay')?.classList.add('open');
  });
  document.getElementById('btnCloseDrawer')?.addEventListener('click', closeMobileDrawer);
  document.getElementById('sidebarOverlay')?.addEventListener('click', closeMobileDrawer);

  // Navegación sidebar
  document.querySelectorAll('.nav-item').forEach(btn => {
    btn.addEventListener('click', () => switchSection(btn.dataset.section));
  });

  // Filtros variables
  let activeVarType = 'all';
  document.querySelectorAll('#varFilterGroup .seg-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('#varFilterGroup .seg-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeVarType = btn.dataset.type;
      renderVariablesTable(activeVarType, document.getElementById('varSearch').value);
    });
  });
  document.getElementById('varSearch').addEventListener('input', (e) => {
    renderVariablesTable(activeVarType, e.target.value);
  });

  // Sliders simulador
  ['slContratacion','slPresupuesto','slGastoPrev','slPorcInv','slCamas','slRiesgo'].forEach(id => {
    document.getElementById(id).addEventListener('input', updateSimulation);
  });
  document.getElementById('compareSelect').addEventListener('change', updateSimulation);

  // Horizonte 48m vs 12m
  document.querySelectorAll('#horizonToggle .seg-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('#horizonToggle .seg-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentParams.horizonte = Number(btn.dataset.horizon);
      updateSimulation();
    });
  });

  // Restaurar base
  document.getElementById('btnResetParams').addEventListener('click', () => {
    document.getElementById('slContratacion').value = DEFAULT_PARAMS.contratacion;
    document.getElementById('slPresupuesto').value = DEFAULT_PARAMS.presupuesto;
    document.getElementById('slGastoPrev').value = DEFAULT_PARAMS.gastoPrev;
    document.getElementById('slPorcInv').value = DEFAULT_PARAMS.porcInv;
    document.getElementById('slCamas').value = DEFAULT_PARAMS.camasBase;
    document.getElementById('slRiesgo').value = DEFAULT_PARAMS.factorRiesgo;
    updateSimulation();
    showToast('Parámetros restaurados a la base calibrada', 'info');
  });

  // Confirmación SweetAlert2 al cerrar sesión
  document.querySelectorAll('a[href="logout.php"]').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Saldrás del sistema de Dinámica de Sistemas.',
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

  // Modal guardar escenario
  const saveModal = document.getElementById('saveModal');
  document.getElementById('btnOpenSaveModal').addEventListener('click', () => saveModal.classList.add('open'));
  document.getElementById('btnCloseSaveModal').addEventListener('click', () => saveModal.classList.remove('open'));
  document.getElementById('btnConfirmSave').addEventListener('click', async () => {
    const nombre = document.getElementById('escNombre').value.trim();
    const desc = document.getElementById('escDesc').value.trim();
    if (!nombre) {
      Swal.fire({ title: 'Nombre requerido', text: 'Escribe un nombre para identificar tu escenario.', icon: 'warning', confirmButtonColor: '#2563eb' });
      return;
    }
    const res = await fetch('api/escenarios.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nombre_escenario: nombre,
        descripcion: desc,
        horizonte_meses: currentParams.horizonte,
        contratacion_mensual: currentParams.contratacion,
        presupuesto_estatal: currentParams.presupuesto,
        gasto_prevencion: currentParams.gastoPrev,
        porcentaje_inversion: currentParams.porcInv,
        camas_base: currentParams.camasBase,
        factor_riesgo: currentParams.factorRiesgo,
        demanda_pico: lastSimResult.kpis.demandaPico,
        personal_minimo: lastSimResult.kpis.personalMin,
        confianza_minima: lastSimResult.kpis.confianzaMin
      })
    });
    const json = await res.json();
    if (json.ok) {
      saveModal.classList.remove('open');
      document.getElementById('escNombre').value = '';
      document.getElementById('escDesc').value = '';
      await loadEscenarios();
      if (window.Swal) {
        Swal.fire({ title: '¡Escenario guardado!', text: 'Se registró correctamente en la base de datos MySQL.', icon: 'success', confirmButtonColor: '#2563eb' });
      }
    } else {
      if (window.Swal) Swal.fire({ title: 'Error', text: json.error || 'No se pudo guardar.', icon: 'error' });
    }
  });

  // Modal zoom Forrester
  const zoomModal = document.getElementById('zoomModal');
  document.getElementById('btnZoomForrester').addEventListener('click', () => zoomModal.classList.add('open'));
  document.getElementById('imgForresterThumb').addEventListener('click', () => zoomModal.classList.add('open'));
  document.getElementById('btnCloseZoom').addEventListener('click', () => zoomModal.classList.remove('open'));

  // Filtro SQL por año
  document.getElementById('filterAnioSql').addEventListener('change', (e) => loadSqlCovid(e.target.value));

  // Video URL loader
  document.getElementById('btnLoadVideo').addEventListener('click', () => {
    embedVideoFromUrl(document.getElementById('videoUrlInput').value.trim());
  });

  // Render inicial
  renderVariablesTable();
  setTimeout(renderEquations, 250);
  loadSqlCovid('all');
  loadEscenarios();
});
