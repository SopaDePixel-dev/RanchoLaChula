import { CONFIG } from './config.js';
import { getAvailability } from './availability.js';
import { DATE_SELECTED, emitDateSelected } from './events.js';
import { pad, todayISO, fromISO, capitalize, formatLongDate } from './utils.js';

const monthFormat = new Intl.DateTimeFormat('es-MX', { month: 'long', year: 'numeric' });
const weekdayFormat = new Intl.DateTimeFormat('es-MX', { weekday: 'short' });

const STATUS_TEXT = {
  demo: 'Vista de demostración: las fechas ocupadas son de ejemplo.',
  error: 'No pudimos cargar la disponibilidad. Escríbenos por WhatsApp para confirmar tu fecha.',
  api: '',
};

export async function initCalendar(root) {
  if (!root) return;

  const els = {
    title: root.querySelector('[data-cal-title]'),
    grid: root.querySelector('[data-cal-grid]'),
    weekdays: root.querySelector('[data-cal-weekdays]'),
    prev: root.querySelector('[data-cal-prev]'),
    next: root.querySelector('[data-cal-next]'),
    status: root.querySelector('[data-cal-status]'),
    summary: document.querySelector('[data-cal-summary]'),
    request: document.querySelector('[data-cal-request]'),
  };

  const today = todayISO();
  const current = fromISO(today);
  const firstMonth = new Date(current.getFullYear(), current.getMonth(), 1, 12);
  const lastMonthIndex = CONFIG.calendar.monthsAhead;

  let view = new Date(firstMonth);
  let selected = null;
  let busy = new Set();

  renderWeekdays();

  // Los días solo se dibujan cuando ya sabemos qué fechas están ocupadas.
  const availability = await getAvailability();
  busy = availability.busy;
  els.grid.removeAttribute('aria-busy');
  setStatus(availability.source);
  render();

  /* ---------- Eventos ---------- */
  els.prev.addEventListener('click', () => changeMonth(-1));
  els.next.addEventListener('click', () => changeMonth(1));

  els.grid.addEventListener('click', (event) => {
    const button = event.target.closest('[data-date]');
    if (!button || button.dataset.state !== 'available') return;
    select(button.dataset.date, { emit: true });
  });

  // Si la persona escribe la fecha en el formulario, el calendario la sigue.
  document.addEventListener(DATE_SELECTED, (event) => {
    const { iso, source } = event.detail;
    if (source === 'calendar') return;
    if (!iso || iso < today || busy.has(iso)) {
      select(null, { emit: false });
      return;
    }
    const date = fromISO(iso);
    view = new Date(date.getFullYear(), date.getMonth(), 1, 12);
    select(iso, { emit: false });
  });

  /* ---------- Lógica ---------- */
  function changeMonth(step) {
    const next = new Date(view.getFullYear(), view.getMonth() + step, 1, 12);
    if (monthsBetween(firstMonth, next) < 0 || monthsBetween(firstMonth, next) > lastMonthIndex) return;
    view = next;
    render();
  }

  function select(iso, { emit }) {
    selected = iso;
    render();
    updateSummary();
    if (emit && iso) emitDateSelected(iso, 'calendar');
  }

  function updateSummary() {
    if (!els.summary) return;
    if (selected) {
      els.summary.textContent = capitalize(formatLongDate(selected));
      if (els.request) els.request.hidden = false;
    } else {
      els.summary.textContent = 'Elige un día disponible en el calendario.';
      if (els.request) els.request.hidden = true;
    }
  }

  function setStatus(source) {
    els.status.textContent = STATUS_TEXT[source] ?? '';
    els.status.dataset.tone = source === 'error' ? 'warn' : 'info';
  }

  /* ---------- Dibujo ---------- */
  function renderWeekdays() {
    // 2023-01-01 fue domingo: sirve de base para sacar los nombres de los días.
    const labels = Array.from({ length: 7 }, (_, i) => {
      const day = new Date(2023, 0, 1 + ((i + CONFIG.calendar.weekStartsOn) % 7), 12);
      return capitalize(weekdayFormat.format(day).replace('.', ''));
    });
    els.weekdays.replaceChildren(
      ...labels.map((label) => {
        const span = document.createElement('span');
        span.textContent = label;
        return span;
      })
    );
  }

  function render() {
    const year = view.getFullYear();
    const month = view.getMonth();
    const offset = (new Date(year, month, 1, 12).getDay() - CONFIG.calendar.weekStartsOn + 7) % 7;
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const nodes = [];

    els.title.textContent = capitalize(monthFormat.format(view));

    for (let i = 0; i < offset; i++) nodes.push(document.createElement('span'));

    for (let day = 1; day <= daysInMonth; day++) {
      const iso = `${year}-${pad(month + 1)}-${pad(day)}`;
      const state = iso < today ? 'past' : busy.has(iso) ? 'busy' : 'available';
      nodes.push(buildDay(iso, day, state));
    }

    els.grid.replaceChildren(...nodes);

    const index = monthsBetween(firstMonth, view);
    els.prev.disabled = index <= 0;
    els.next.disabled = index >= lastMonthIndex;
  }

  function buildDay(iso, day, state) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'cal__day';
    button.textContent = String(day);
    button.dataset.date = iso;
    button.dataset.state = state;

    const label = capitalize(formatLongDate(iso));
    const stateLabel = { available: 'disponible', busy: 'ocupada', past: 'fecha pasada' }[state];
    button.setAttribute('aria-label', `${label}, ${stateLabel}`);

    if (iso === today) button.dataset.today = 'true';
    if (state === 'past') button.disabled = true;
    if (state === 'busy') button.setAttribute('aria-disabled', 'true');
    if (state === 'available') button.setAttribute('aria-pressed', String(iso === selected));

    return button;
  }
}

function monthsBetween(a, b) {
  return (b.getFullYear() - a.getFullYear()) * 12 + (b.getMonth() - a.getMonth());
}
