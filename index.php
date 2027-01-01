<?php
// Evitar cacheo agresivo durante el desarrollo
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
?>
<!DOCTYPE html>
<html lang="es" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plan M'Cheyne</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23065f46'/%3E%3Cpath d='M32 18c-5-4-12-5-18-4v28c6-1 13 0 18 4 5-4 12-5 18-4V14c-6-1-13 0-18 4zm0 4v22m-14-26v24m28-24v24' fill='none' stroke='%23ecfdf5' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E" />
  <link rel="manifest" href="./manifest.json" />
  <meta name="theme-color" content="#065f46" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: {
              dark: '#0f172a',
              card: '#1e293b',
              accent: '#10b981'
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 min-h-screen antialiased selection:bg-emerald-500 selection:text-slate-950 transition-colors">

  <!-- Navbar Superior -->
  <header class="sticky top-0 z-30 bg-white/90 dark:bg-slate-900/90 backdrop-blur border-b border-slate-200 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2.5">
          <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
          <h1 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white">
            Plan Bíblico Robert Murray M'Cheyne
          </h1>
        </div>
        <p id="metaCiclo" class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Cargando ciclo activo...</p>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">v1.0.1</p>
      </div>

      <div class="flex flex-wrap items-center gap-2 sm:gap-3">
        <!-- Versión YouVersion -->
        <label class="flex items-center gap-1.5 text-xs bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5">
          <span class="text-slate-600 dark:text-slate-400"></span>
          <select id="selectVersion" class="bg-transparent text-emerald-700 dark:text-emerald-400 font-semibold focus:outline-none cursor-pointer">
            <option value="149|RVR1960" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">RVR1960</option>
            <option value="128|NVI" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">NVI</option>
            <option value="89|LBLA" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">LBLA</option>
            <option value="127|NTV" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">NTV</option>
            <option value="103|NBLA" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">NBLA</option>
          </select>
        </label>

        <!-- Botón Reiniciar Plan -->
        <button id="btnAbrirReset"
          class="text-xs font-medium px-3 py-2 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-rose-500/30 transition cursor-pointer">
          Reiniciar Plan
        </button>

        <!-- Botón Claro / Oscuro -->
        <button id="btnTema" type="button"
          class="text-xs font-medium px-3 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 transition cursor-pointer">
          ☀️ Claro
        </button>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-8">

    <!-- Progreso Global + Leyenda Semáforo -->
    <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 sm:p-6 shadow-sm dark:shadow-lg transition-colors">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-4">
        <div>
          <span class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold">Progreso Global de la Biblia</span>
          <div class="flex items-baseline gap-3 mt-1">
            <span id="porcentajeGlobal" class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">0%</span>
            <span id="conteoGlobal" class="text-sm text-slate-500 dark:text-slate-400">0 / 1,189 capítulos</span>
          </div>
        </div>

        <!-- Semáforo Leyenda -->
        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600 dark:text-slate-300">
          <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Sin leer (0%)
          </span>
          <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span> En curso (1–99%)
          </span>
          <span class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Completado (100%)
          </span>
        </div>
      </div>

      <div class="w-full h-3.5 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden p-0.5">
        <div id="barraGlobal" class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all duration-300" style="width: 0%"></div>
      </div>
    </section>

    <!-- Lectura Diaria M'Cheyne -->
    <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 sm:p-6 shadow-sm dark:shadow-lg transition-colors">
      <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
          <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Lectura Diaria del Plan M'Cheyne</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Cuatro porciones diarias: 2 en familia y 2 en lectura personal.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <input id="inputFecha" type="date"
            class="bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 focus:border-emerald-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none cursor-pointer" />

          <button id="btnDiaAnterior" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs border border-slate-300 dark:border-slate-700 cursor-pointer">← Día ant.</button>
          <div class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg px-3 py-1.5">
            <span class="text-xs text-slate-500 dark:text-slate-400">Día</span>
            <input id="inputDia" type="number" min="1" max="365" value="1"
              class="w-12 bg-transparent text-center text-sm font-bold text-emerald-700 dark:text-emerald-400 focus:outline-none" />
            <span class="text-xs text-slate-400 dark:text-slate-500">/ 365</span>
          </div>
          <button id="btnDiaSiguiente" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs border border-slate-300 dark:border-slate-700 cursor-pointer">Día sig. →</button>
        </div>
      </div>

      <div id="contenedorLecturasDia" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <!-- Se llena vía JS -->
      </div>
    </section>

    <!-- Pestañas AT / NT / Todos -->
    <section class="space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2 bg-white dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-800">
          <button data-filtro="TODOS" class="tab-filtro px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-700 hover:bg-emerald-600 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-slate-950 cursor-pointer">
            Todos (66)
          </button>
          <button data-filtro="AT" class="tab-filtro px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer">
            Antiguo Testamento (39)
          </button>
          <button data-filtro="NT" class="tab-filtro px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer">
            Nuevo Testamento (27)
          </button>
        </div>

        <input id="inputBuscarLibro" type="text" placeholder="Buscar libro (ej. Salmos, Romanos)..."
          class="w-full sm:w-64 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 focus:border-emerald-500 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none" />
      </div>

      <!-- Grid de los 66 Libros -->
      <div id="gridLibros" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <!-- Se llena vía JS -->
      </div>
    </section>

  </main>

  <!-- Modal / Panel de Capítulos del Libro -->
  <div id="modalLibro" class="fixed inset-0 z-40 hidden bg-slate-950/60 dark:bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl max-w-2xl w-full max-h-[85vh] flex flex-col shadow-2xl">
      <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <div>
          <span id="modalTestamento" class="text-[11px] uppercase tracking-wider font-semibold text-emerald-700 dark:text-emerald-400"></span>
          <h3 id="modalTituloLibro" class="text-xl font-bold text-slate-900 dark:text-white"></h3>
          <p id="modalSubtitulo" class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"></p>
        </div>
        <button id="btnCerrarModal" class="text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white text-xl px-2 py-1 cursor-pointer">✕</button>
      </div>

      <div class="p-5 overflow-y-auto space-y-4">
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Toca un número para marcar/desmarcar capítulo como leído, o usa el enlace para abrirlo en YouVersion.
        </p>
        <div id="gridCapitulosModal" class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2">
          <!-- Botones de capítulos -->
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Reiniciar Plan -->
  <div id="modalReset" class="fixed inset-0 z-50 hidden bg-slate-950/60 dark:bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">¿Reiniciar el plan de lectura?</h3>
      <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
        Se borrará todo el progreso del ciclo actual y volverá a <strong class="text-emerald-700 dark:text-emerald-400">0%</strong>.
      </p>
      <div class="flex justify-end gap-2 pt-2">
        <button id="btnCancelarReset" class="px-4 py-2 rounded-xl text-xs bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-300 cursor-pointer">Cancelar</button>
        <button id="btnConfirmarReset" class="px-4 py-2 rounded-xl text-xs font-semibold bg-rose-600 hover:bg-rose-500 text-white cursor-pointer">Sí, reiniciar a 0%</button>
      </div>
    </div>
  </div>

  <script>
    const API_BASE = './api';

    function fechaADiaPlan(fechaInput) {
      let d;
      if (typeof fechaInput === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(fechaInput)) {
        const [y, m, day] = fechaInput.split('-').map(Number);
        d = new Date(2026, m - 1, day);
      } else {
        const hoy = fechaInput instanceof Date ? fechaInput : new Date();
        const mes = hoy.getMonth();
        const diaMes = (mes === 1 && hoy.getDate() === 29) ? 28 : hoy.getDate();
        d = new Date(2026, mes, diaMes);
      }
      const inicioAnio = new Date(2026, 0, 0);
      const diff = d - inicioAnio;
      const unDia = 1000 * 60 * 60 * 24;
      return Math.min(365, Math.max(1, Math.floor(diff / unDia)));
    }

    function diaPlanAFecha(dia) {
      const diaClamp = Math.min(365, Math.max(1, parseInt(dia, 10) || 1));
      const fechaActualInput = document.getElementById('inputFecha')?.value;
      const anio = fechaActualInput
        ? parseInt(fechaActualInput.split('-')[0], 10)
        : new Date().getFullYear();

      const base = new Date(anio, 0, 1);
      base.setDate(base.getDate() + (diaClamp - 1));
      const yyyy = base.getFullYear();
      const mm = String(base.getMonth() + 1).padStart(2, '0');
      const dd = String(base.getDate()).padStart(2, '0');
      return `${yyyy}-${mm}-${dd}`;
    }

    function obtenerDiaDelAnio() {
      return fechaADiaPlan(new Date());
    }

    let estadoApp = {
      libros: [],
      plan_dia: null,
      dia_actual: obtenerDiaDelAnio(),
      filtro: 'TODOS',
      busqueda: '',
      libroAbiertoId: null
    };

    function getVersionYouVersion() {
      const [id, abbr] = document.getElementById('selectVersion').value.split('|');
      return { id, abbr };
    }

    function urlYouVersion(codigoUsfm, capitulo = 1) {
      const { id, abbr } = getVersionYouVersion();
      const usfmLimpio = (codigoUsfm || 'GEN').toUpperCase();
      return `https://www.bible.com/es/bible/${id}/${usfmLimpio}.${capitulo}.${abbr}`;
    }

    function estilosSemaforo(semaforo) {
      if (semaforo === 'verde') {
        return {
          badge: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30',
          bar: 'bg-emerald-500',
          dot: 'bg-emerald-500',
          textoEstado: 'Completado'
        };
      }
      if (semaforo === 'amarillo') {
        return {
          badge: 'bg-amber-400/20 text-amber-800 dark:text-amber-300 border-amber-400/40',
          bar: 'bg-amber-400',
          dot: 'bg-amber-400',
          textoEstado: 'En curso'
        };
      }
      return {
        badge: 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-500/30',
        bar: 'bg-rose-500',
        dot: 'bg-rose-500',
        textoEstado: 'Sin leer'
      };
    }

    async function cargarEstado(dia = estadoApp.dia_actual) {
      try {
        const res = await fetch(`${API_BASE}/get_estado.php?dia=${encodeURIComponent(dia)}`, {
          cache: 'no-store'
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.error || 'Error al cargar estado');

        estadoApp.libros = data.libros;
        estadoApp.plan_dia = data.plan_dia;
        estadoApp.dia_actual = data.dia_actual;
        document.getElementById('inputDia').value = data.dia_actual;

        const inputFechaEl = document.getElementById('inputFecha');
        if (inputFechaEl) {
          inputFechaEl.value = diaPlanAFecha(data.dia_actual);
        }

        document.getElementById('metaCiclo').textContent =
          `Ciclo activo: ${data.ciclo.nombre} (Inicio: ${data.ciclo.fecha_inicio})`;

        document.getElementById('porcentajeGlobal').textContent = `${data.global.porcentaje}%`;
        document.getElementById('conteoGlobal').textContent =
          `${data.global.caps_leidos} / ${data.global.total_caps} capítulos`;
        document.getElementById('barraGlobal').style.width = `${data.global.porcentaje}%`;

        renderLecturasDia();
        renderLibros();

        if (estadoApp.libroAbiertoId) {
          renderModalCapitulos(estadoApp.libroAbiertoId);
        }
      } catch (err) {
        console.error(err);
      }
    }

    const MAPA_ABBR_USFM = {
      'Gn.': 'GEN', 'Éx.': 'EXO', 'Ex.': 'EXO', 'Lv.': 'LEV', 'Nm.': 'NUM', 'Dt.': 'DEU',
      'Jos.': 'JOS', 'Jue.': 'JDG', 'Rut': 'RUT', '1S.': '1SA', '2S.': '2SA',
      '1R.': '1KI', '2R.': '2KI', '1Cr.': '1CH', '2Cr.': '2CH', 'Esd.': 'EZR',
      'Neh.': 'NEH', 'Est.': 'EST', 'Job': 'JOB', 'Sal.': 'PSA', 'Pr.': 'PRO',
      'Ec.': 'ECC', 'Cnt.': 'SNG', 'Is.': 'ISA', 'Jer.': 'JER', 'Lm.': 'LAM',
      'Ez.': 'EZK', 'Dn.': 'DAN', 'Os.': 'HOS', 'Jl.': 'JOL', 'Am.': 'AMO',
      'Abd.': 'OBA', 'Jon.': 'JON', 'Miq.': 'MIC', 'Nah.': 'NAM', 'Hab.': 'HAB',
      'Sof.': 'ZEP', 'Hag.': 'HAG', 'Zac.': 'ZEC', 'Mal.': 'MAL',
      'Mt.': 'MAT', 'Mr.': 'MRK', 'Lc.': 'LUK', 'Jn.': 'JHN', 'Hch.': 'ACT',
      'Rom.': 'ROM', '1Co.': '1CO', '2Co.': '2CO', 'Gá.': 'GAL', 'Ga.': 'GAL',
      'Ef.': 'EPH', 'Fil.': 'PHP', 'Col.': 'COL', '1Ts.': '1TH', '2Ts.': '2TH',
      '1Ti.': '1TI', '2Ti.': '2TI', 'Tit.': 'TIT', 'Flm.': 'PHM', 'Heb.': 'HEB',
      'Stg.': 'JAS', '1P.': '1PE', '2P.': '2PE', '1Jn.': '1JN', '2Jn.': '2JN',
      '3Jn.': '3JN', 'Jud.': 'JUD', 'Ap.': 'REV'
    };

    function parsearPasaje(pasajeStr) {
      if (!pasajeStr) return [];
      const limpio = pasajeStr.trim();

      const matchLibro = limpio.match(/^([1-3]?\s?[A-Za-zÁÉÍÓÚáéíóú]+\.?)\s+(.+)$/);
      if (!matchLibro) return [];

      const abbr = matchLibro[1].replace(/\s+/g, '');
      const resto = matchLibro[2];
      const usfm = MAPA_ABBR_USFM[abbr];
      if (!usfm) return [];

      const libroObj = estadoApp.libros.find(l => l.codigo_usfm === usfm);
      if (!libroObj) return [];

      const capsSet = new Set();
      const partes = resto.split(',');
      partes.forEach(parte => {
        const p = parte.trim();
        if (p.includes(':')) {
          const cap = parseInt(p.split(':')[0], 10);
          if (!isNaN(cap)) capsSet.add(cap);
        } else if (p.includes('-')) {
          const [ini, fin] = p.split('-').map(n => parseInt(n.trim(), 10));
          if (!isNaN(ini) && !isNaN(fin)) {
            for (let c = ini; c <= fin; c++) capsSet.add(c);
          }
        } else {
          const cap = parseInt(p, 10);
          if (!isNaN(cap)) capsSet.add(cap);
        }
      });

      return Array.from(capsSet).map(cap => ({
        libro_id: libroObj.id,
        capitulo: cap,
        usfm: libroObj.codigo_usfm
      }));
    }

    function pasajeYaLeido(items) {
      if (!items.length) return false;
      return items.every(it => {
        const lib = estadoApp.libros.find(l => l.id === it.libro_id);
        return lib && Array.isArray(lib.caps_marcados) && lib.caps_marcados.includes(it.capitulo);
      });
    }

    async function togglePasajeDia(pasajeStr, marcar) {
      const items = parsearPasaje(pasajeStr);
      if (!items.length) return;

      try {
        const res = await fetch(`${API_BASE}/toggle_cap.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          cache: 'no-store',
          body: JSON.stringify({ items, marcar })
        });
        const data = await res.json();
        if (data.ok) {
          await cargarEstado(estadoApp.dia_actual);
        }
      } catch (err) {
        console.error(err);
      }
    }

    function renderLecturasDia() {
      const cont = document.getElementById('contenedorLecturasDia');
      const p = estadoApp.plan_dia;

      if (!p) {
        cont.innerHTML = `
          <div class="col-span-full bg-slate-100 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 rounded-xl p-4 text-xs text-slate-600 dark:text-slate-300">
            No se encontró lectura para este día en <code class="text-emerald-700 dark:text-emerald-400">plan_mcheyne</code>.
          </div>`;
        return;
      }

      const slots = [
        { label: 'Familia · AT', pasaje: p.lectura_1 },
        { label: 'Familia · NT / Salmos', pasaje: p.lectura_2 },
        { label: 'Personal · AT', pasaje: p.lectura_3 },
        { label: 'Personal · NT / Salmos', pasaje: p.lectura_4 }
      ];

      cont.innerHTML = slots.map(s => {
        const items = parsearPasaje(s.pasaje);
        const leido = pasajeYaLeido(items);
        const linkYV = items.length
          ? urlYouVersion(items[0].usfm, items[0].capitulo)
          : `https://www.bible.com/es/search/bible?q=${encodeURIComponent(s.pasaje)}`;
        const pasajeEsc = s.pasaje.replace(/'/g, "\\'");

        return `
          <div class="rounded-xl p-4 flex flex-col justify-between gap-3 border transition ${
            leido
              ? 'bg-emerald-500/10 border-emerald-500/40'
              : 'bg-slate-50 dark:bg-slate-800/70 border-slate-200 dark:border-slate-700/80'
          }">
            <div>
              <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold">${s.label}</span>
                ${leido ? '<span class="text-[10px] font-bold text-emerald-700 dark:text-emerald-400">✓ Leído</span>' : ''}
              </div>
              <p class="text-base font-bold text-slate-900 dark:text-white mt-1">${s.pasaje}</p>
            </div>

            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200 dark:border-slate-700/50">
              <a href="${linkYV}" target="_blank" rel="noopener"
                class="text-xs text-slate-600 hover:text-emerald-700 dark:text-slate-300 dark:hover:text-emerald-400 underline">
                YouVersion ↗
              </a>

              <button onclick="togglePasajeDia('${pasajeEsc}', ${!leido})"
                class="text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer ${
                  leido
                    ? 'bg-emerald-700 hover:bg-emerald-600 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-slate-950'
                    : 'bg-slate-200 hover:bg-emerald-700 hover:text-white dark:bg-slate-700 dark:hover:bg-emerald-500 dark:hover:text-slate-950 text-slate-800 dark:text-slate-100'
                }">
                ${leido ? '✓ Completado' : 'Marcar leído'}
              </button>
            </div>
          </div>`;
      }).join('');
    }

    function renderLibros() {
      const grid = document.getElementById('gridLibros');
      const q = estadoApp.busqueda.trim().toLowerCase();

      const filtrados = estadoApp.libros.filter(lib => {
        const pasaTestamento = estadoApp.filtro === 'TODOS' || lib.testamento === estadoApp.filtro;
        const pasaBusqueda = !q || lib.nombre.toLowerCase().includes(q);
        return pasaTestamento && pasaBusqueda;
      });

      grid.innerHTML = filtrados.map(lib => {
        const st = estilosSemaforo(lib.semaforo);
        return `
          <button onclick="abrirModalLibro(${lib.id})"
            class="text-left bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800/90 border border-slate-200 hover:border-slate-300 dark:border-slate-800 dark:hover:border-slate-700 rounded-2xl p-4 transition flex flex-col justify-between gap-3 cursor-pointer group shadow-xs dark:shadow-none">
            <div class="flex items-start justify-between gap-2">
              <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">${lib.testamento}</span>
                <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-emerald-300 transition">${lib.nombre}</h3>
              </div>
              <span class="text-xs font-bold px-2.5 py-1 rounded-full border ${st.badge}">
                ${lib.porcentaje}%
              </span>
            </div>

            <div class="space-y-1.5">
              <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span class="flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full ${st.dot}"></span> ${st.textoEstado}
                </span>
                <span>${lib.caps_leidos} / ${lib.total_capitulos} caps</span>
              </div>
              <div class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                <div class="h-full ${st.bar} transition-all duration-300" style="width: ${lib.porcentaje}%"></div>
              </div>
            </div>
          </button>`;
      }).join('');
    }

    function abrirModalLibro(libroId) {
      estadoApp.libroAbiertoId = libroId;
      renderModalCapitulos(libroId);
      document.getElementById('modalLibro').classList.remove('hidden');
    }

    function renderModalCapitulos(libroId) {
      const lib = estadoApp.libros.find(l => l.id === libroId);
      if (!lib) return;

      document.getElementById('modalTestamento').textContent =
        lib.testamento === 'AT' ? 'Antiguo Testamento' : 'Nuevo Testamento';
      document.getElementById('modalTituloLibro').textContent = lib.nombre;
      document.getElementById('modalSubtitulo').textContent =
        `${lib.caps_leidos} de ${lib.total_capitulos} capítulos leídos (${lib.porcentaje}%)`;

      const marcadosSet = new Set(lib.caps_marcados || []);
      let html = '';

      for (let cap = 1; cap <= lib.total_capitulos; cap++) {
        const leido = marcadosSet.has(cap);
        const linkYV = urlYouVersion(lib.codigo_usfm, cap);
        html += `
          <div class="flex flex-col rounded-xl border ${leido ? 'bg-emerald-500/15 border-emerald-500/40' : 'bg-slate-100 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700'} overflow-hidden">
            <button onclick="toggleCapitulo(${lib.id}, ${cap})"
              class="py-2.5 px-2 text-xs font-bold ${leido ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-800 hover:bg-slate-200 dark:text-slate-200 dark:hover:bg-slate-700/70'} transition cursor-pointer">
              ${leido ? '✓ ' : ''}Cap. ${cap}
            </button>
            <a href="${linkYV}" target="_blank" rel="noopener" title="Abrir capítulo ${cap} en YouVersion"
              class="text-[10px] text-center py-1 bg-slate-200/70 dark:bg-slate-950/50 text-slate-600 hover:text-emerald-700 dark:text-slate-400 dark:hover:text-emerald-400 border-t border-slate-200 dark:border-slate-700/60">
              YouVersion ↗
            </a>
          </div>`;
      }

      document.getElementById('gridCapitulosModal').innerHTML = html;
    }

    async function toggleCapitulo(libroId, capitulo) {
      try {
        const res = await fetch(`${API_BASE}/toggle_cap.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          cache: 'no-store',
          body: JSON.stringify({ libro_id: libroId, capitulo })
        });
        const data = await res.json();
        if (data.ok) {
          await cargarEstado(estadoApp.dia_actual);
        }
      } catch (err) {
        console.error(err);
      }
    }

    // Eventos UI
    document.getElementById('btnCerrarModal').addEventListener('click', () => {
      estadoApp.libroAbiertoId = null;
      document.getElementById('modalLibro').classList.add('hidden');
    });

    document.getElementById('selectVersion').addEventListener('change', () => {
      renderLecturasDia();
      if (estadoApp.libroAbiertoId) renderModalCapitulos(estadoApp.libroAbiertoId);
    });

    document.querySelectorAll('.tab-filtro').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-filtro').forEach(b => {
          b.className = 'tab-filtro px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white cursor-pointer';
        });
        btn.className = 'tab-filtro px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-700 hover:bg-emerald-600 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-slate-950 cursor-pointer';
        estadoApp.filtro = btn.dataset.filtro;
        renderLibros();
      });
    });

    document.getElementById('inputBuscarLibro').addEventListener('input', (e) => {
      estadoApp.busqueda = e.target.value;
      renderLibros();
    });

    document.getElementById('inputDia').addEventListener('change', (e) => {
      let val = parseInt(e.target.value, 10) || 1;
      val = Math.max(1, Math.min(365, val));
      cargarEstado(val);
    });

    document.getElementById('inputFecha').addEventListener('change', (e) => {
      if (!e.target.value) return;
      const diaCorrespondiente = fechaADiaPlan(e.target.value);
      cargarEstado(diaCorrespondiente);
    });

    document.getElementById('btnDiaAnterior').addEventListener('click', () => {
      cargarEstado(Math.max(1, estadoApp.dia_actual - 1));
    });

    document.getElementById('btnDiaSiguiente').addEventListener('click', () => {
      cargarEstado(Math.min(365, estadoApp.dia_actual + 1));
    });

    // Reiniciar plan
    document.getElementById('btnAbrirReset').addEventListener('click', () => {
      document.getElementById('modalReset').classList.remove('hidden');
    });

    document.getElementById('btnCancelarReset').addEventListener('click', () => {
      document.getElementById('modalReset').classList.add('hidden');
    });

    document.getElementById('btnConfirmarReset').addEventListener('click', async () => {
      const btn = document.getElementById('btnConfirmarReset');
      const textoOriginal = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Reiniciando...';

      try {
        const res = await fetch(`${API_BASE}/reset_plan.php`, {
          method: 'POST',
          cache: 'no-store'
        });
        const raw = await res.text();
        let data;
        try {
          data = JSON.parse(raw);
        } catch {
          throw new Error(raw || `HTTP ${res.status}`);
        }
        if (!res.ok || !data.ok) {
          throw new Error(data.error || `HTTP ${res.status}`);
        }
        document.getElementById('modalReset').classList.add('hidden');
        await cargarEstado(estadoApp.dia_actual);
      } catch (err) {
        console.error(err);
        alert(`No se pudo reiniciar: ${err.message}`);
      } finally {
        btn.disabled = false;
        btn.textContent = textoOriginal;
      }
    });

    function aplicarTema(tema) {
      const htmlEl = document.documentElement;
      const btnTema = document.getElementById('btnTema');
      if (tema === 'light') {
        htmlEl.classList.remove('dark');
        if (btnTema) btnTema.textContent = '🌙 Oscuro';
      } else {
        htmlEl.classList.add('dark');
        if (btnTema) btnTema.textContent = '☀️ Claro';
      }
      localStorage.setItem('mcheyne_tema', tema);
    }

    document.getElementById('btnTema').addEventListener('click', () => {
      const actual = localStorage.getItem('mcheyne_tema') || 'dark';
      aplicarTema(actual === 'dark' ? 'light' : 'dark');
    });

    aplicarTema(localStorage.getItem('mcheyne_tema') || 'dark');

    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('./sw.js').catch((err) => {
          console.error('Error registrando Service Worker:', err);
        });
      });
    }

    // Inicio
    cargarEstado();
  </script>
</body>
</html>