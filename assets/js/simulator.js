// assets/js/simulator.js — Motor de Simulación Dinámica (Euler dt=0.25, réplica exacta de Vensim)

const LOOKUP_48 = [
  0.0100, 0.0100, 0.0103, 0.0178, 0.0348, 0.0365, 0.0380, 0.0368, 0.0228, 0.0168, 0.0149, 0.0159,
  0.0269, 0.0383, 0.0413, 0.0450, 0.0353, 0.0217, 0.0153, 0.0128, 0.0117, 0.0116, 0.0117, 0.0119,
  0.0154, 0.0153, 0.0120, 0.0111, 0.0109, 0.0108, 0.0116, 0.0122, 0.0114, 0.0107, 0.0104, 0.0106,
  0.0106, 0.0104, 0.0104, 0.0105, 0.0105, 0.0104, 0.0104, 0.0104, 0.0101, 0.0100, 0.0101, 0.0101
];

const LOOKUP_12_2021 = LOOKUP_48.slice(12, 24);

const DEFAULT_PARAMS = {
  horizonte: 48,
  contratacion: 2.0,
  presupuesto: 500000.0,
  gastoPrev: 0.05,
  porcInv: 0.12,
  camasBase: 210,
  factorRiesgo: 0.193
};

function interpLookup(t, arr) {
  const idx = t - 1.0;
  if (idx <= 0) return arr[0];
  if (idx >= arr.length - 1) return arr[arr.length - 1];
  const i0 = Math.floor(idx);
  const frac = idx - i0;
  return arr[i0] + frac * (arr[i0 + 1] - arr[i0]);
}

function runVensimSimulation(params) {
  const dt = 0.25;
  const tEnd = params.horizonte === 12 ? 12 : 48;
  const lkp = tEnd === 12 ? LOOKUP_12_2021 : LOOKUP_48;

  let D = 500.0;
  let P = 50.0;
  let F = 5000000.0;
  let C = 80.0;

  const pobBase = 100000.0;
  const tAlta = 0.25;
  const sensBurnout = 0.10;
  const eficPrev = 0.0015;
  const costoCama = 15000.0;
  const tIdeal = 20.0;
  const cargaOpt = 20.0;
  const tasaReclamos = 0.25;
  const incConfianza = 2.0;

  const res = {
    labels: [], D: [], P: [], F: [], C: [],
    calidad: [], estres: [], comp: [], tCons: [],
    kpis: { demandaPico: 0, personalMin: Infinity, confianzaMin: Infinity, calidadMin: Infinity }
  };

  const monthNames = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

  for (let step = 0; step <= (tEnd - 1) / dt; step++) {
    const t = 1.0 + step * dt;
    const enf = interpLookup(t, lkp);
    const inv = F * params.porcInv;
    const prev = (F * params.gastoPrev) * eficPrev;
    const nuevos = Math.max(0.0, (pobBase * enf) - prev);
    const cap = params.camasBase + (inv / costoCama);
    const carga = D / Math.max(1.0, P + (cap * 0.1));
    const estres = carga / (carga + 25.0);
    const tCons = tIdeal / (1.0 + (carga / cargaOpt));
    const calidad = (tCons / tIdeal) * (1.0 - (estres * 0.4));
    const comp = (1.0 - calidad) * params.factorRiesgo;
    const recup = D * (calidad / tAlta);
    const reing = recup * comp;
    const renun = P * estres * sensBurnout;
    const quejas = (comp * 100.0) * tasaReclamos;

    // Guardar solo puntos enteros o cada 0.5 mes para gráficas limpias y ágiles
    if (step % 2 === 0) {
      const mIdx = Math.min(tEnd - 1, Math.round(t) - 1);
      if (tEnd === 12) {
        res.labels.push(Number.isInteger(t) ? `${monthNames[mIdx]} 21` : '');
      } else {
        const yr = 2020 + Math.floor(mIdx / 12);
        const mo = mIdx % 12;
        res.labels.push(Number.isInteger(t) && (mo === 0 || mo === 6) ? `${monthNames[mo]} ${yr}` : '');
      }
      res.D.push(+D.toFixed(1));
      res.P.push(+P.toFixed(2));
      res.F.push(+(F / 1e6).toFixed(3));
      res.C.push(+C.toFixed(2));
      res.calidad.push(+(calidad * 100).toFixed(1));
      res.estres.push(+(estres * 100).toFixed(1));
      res.comp.push(+(comp * 100).toFixed(2));
      res.tCons.push(+tCons.toFixed(2));
    }

    if (D > res.kpis.demandaPico) res.kpis.demandaPico = D;
    if (P < res.kpis.personalMin) res.kpis.personalMin = P;
    if (C < res.kpis.confianzaMin) res.kpis.confianzaMin = C;
    if (calidad * 100 < res.kpis.calidadMin) res.kpis.calidadMin = calidad * 100;

    // Paso Euler idéntico a Vensim INTEG
    D = D + (nuevos + reing - recup) * dt;
    P = P + (params.contratacion - renun) * dt;
    F = F + (params.presupuesto - inv) * dt;
    C = C + (incConfianza - quejas) * dt;
  }

  return res;
}

// Instancias globales de Chart.js
let simCharts = {};

function renderSimCharts(sim, compareSim = null, compareName = '') {
  const commonOpts = {
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: 180 },
    interaction: { mode: 'index', intersect: false },
    plugins: { legend: { labels: { boxWidth: 12, font: { size: 11 } } } },
    scales: {
      x: { ticks: { autoSkip: false, maxRotation: 0, font: { size: 10 } }, grid: { display: false } },
      y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } }
    }
  };

  function upsert(id, config) {
    if (simCharts[id]) {
      simCharts[id].data = config.data;
      simCharts[id].options = config.options;
      simCharts[id].update();
    } else {
      const ctx = document.getElementById(id);
      if (ctx) simCharts[id] = new Chart(ctx, config);
    }
  }

  // 1. Demanda
  const dsDemanda = [{
    label: 'Demanda actual (Pacientes)',
    data: sim.D, borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,0.12)',
    fill: true, borderWidth: 2.2, pointRadius: 0, tension: 0.25
  }];
  if (compareSim) {
    dsDemanda.push({
      label: `Comparación: ${compareName}`,
      data: compareSim.D, borderColor: '#64748b', borderDash: [5, 5],
      fill: false, borderWidth: 1.8, pointRadius: 0, tension: 0.25
    });
  }
  upsert('chartDemanda', { type: 'line', data: { labels: sim.labels, datasets: dsDemanda }, options: commonOpts });

  // 2. Personal médico
  const dsPersonal = [{
    label: 'Personal médico activo',
    data: sim.P, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.08)',
    fill: true, borderWidth: 2.2, pointRadius: 0, tension: 0.25
  }];
  if (compareSim) {
    dsPersonal.push({
      label: `Comparación: ${compareName}`,
      data: compareSim.P, borderColor: '#64748b', borderDash: [5, 5],
      fill: false, borderWidth: 1.8, pointRadius: 0, tension: 0.25
    });
  }
  upsert('chartPersonal', { type: 'line', data: { labels: sim.labels, datasets: dsPersonal }, options: commonOpts });

  // 3. Calidad vs Estrés
  upsert('chartCalidadEstres', {
    type: 'line',
    data: {
      labels: sim.labels,
      datasets: [
        { label: 'Calidad (%)', data: sim.calidad, borderColor: '#0d9488', borderWidth: 2.2, pointRadius: 0, tension: 0.25 },
        { label: 'Estrés / Burnout (%)', data: sim.estres, borderColor: '#ea580c', borderDash: [5, 4], borderWidth: 2.0, pointRadius: 0, tension: 0.25 }
      ]
    },
    options: {
      ...commonOpts,
      scales: { ...commonOpts.scales, y: { min: 0, max: 100, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } } }
    }
  });

  // 4. Confianza y Financiamiento
  const dsConf = [
    { label: 'Confianza (%)', data: sim.C, borderColor: '#7c3aed', borderWidth: 2.2, pointRadius: 0, tension: 0.25, yAxisID: 'y' },
    { label: 'Financiamiento (M S/)', data: sim.F, borderColor: '#059669', borderDash: [4, 4], borderWidth: 2.0, pointRadius: 0, tension: 0.25, yAxisID: 'y1' }
  ];
  if (compareSim) {
    dsConf.push({
      label: `Confianza (${compareName})`,
      data: compareSim.C, borderColor: '#94a3b8', borderDash: [2, 3], borderWidth: 1.6, pointRadius: 0, tension: 0.25, yAxisID: 'y'
    });
  }
  upsert('chartConfianzaFin', {
    type: 'line',
    data: { labels: sim.labels, datasets: dsConf },
    options: {
      ...commonOpts,
      scales: {
        x: commonOpts.scales.x,
        y: { type: 'linear', position: 'left', min: 0, max: 100, title: { display: true, text: '%', font: { size: 10 } }, grid: { color: '#f1f5f9' } },
        y1: { type: 'linear', position: 'right', title: { display: true, text: 'M S/', font: { size: 10 } }, grid: { drawOnChartArea: false } }
      }
    }
  });
}
