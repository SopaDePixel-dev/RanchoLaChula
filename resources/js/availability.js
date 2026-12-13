import { CONFIG } from './config.js';
import { toISO } from './utils.js';

let cache = null;

/**
 * Devuelve { busy: Set<string>, source: 'api' | 'demo' | 'error' }.
 * Se consulta una sola vez y se comparte entre calendario y formulario.
 */
export function getAvailability() {
  if (!cache) cache = load();
  return cache;
}

async function load() {
  const url = CONFIG.api.availability;

  // Sin backend configurado: fechas de ejemplo (la interfaz lo avisa).
  if (!url) return { busy: new Set(buildDemoBusyDates()), source: 'demo' };

  try {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), CONFIG.api.timeoutMs);
    const res = await fetch(url, { headers: { Accept: 'application/json' }, signal: controller.signal });
    clearTimeout(timer);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);

    const data = await res.json();
    return { busy: new Set(data.busyDates ?? []), source: 'api' };
  } catch (error) {
    // Nunca inventamos disponibilidad si el servidor falla.
    console.error('[disponibilidad] No se pudo cargar:', error);
    return { busy: new Set(), source: 'error' };
  }
}

/** Fines de semana de ejemplo para ver el calendario con datos mientras no hay backend. */
function buildDemoBusyDates() {
  const dates = [];
  const start = new Date();
  start.setHours(12, 0, 0, 0);

  for (let i = 1; i <= 540; i++) {
    const day = new Date(start);
    day.setDate(start.getDate() + i);
    const dow = day.getDay();
    const isWeekend = dow === 6 || dow === 0;
    if (isWeekend && (Math.floor(i / 7) * 3 + dow) % 4 !== 0) dates.push(toISO(day));
  }
  return dates;
}
