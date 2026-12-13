import { CONFIG } from './config.js';
import { getAvailability } from './availability.js';
import { DATE_SELECTED, emitDateSelected } from './events.js';
import { todayISO, normalizePhone, formatLongDate, whatsappURL } from './utils.js';

/* ---------- Reglas de validación (devuelven '' si el valor es válido) ---------- */
const RULES = {
  name: (v) => (v.trim().length >= 3 ? '' : 'Escribe tu nombre completo.'),

  phone: (v) => (normalizePhone(v) ? '' : 'Escribe un número de WhatsApp de 10 dígitos.'),

  email: (v) => {
    if (!v.trim()) return '';
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? '' : 'Revisa que el correo esté bien escrito.';
  },

  guests: (v) => {
    const n = Number(v);
    const max = CONFIG.event.maxGuests;
    return Number.isInteger(n) && n >= 1 && n <= max ? '' : `Indica una cantidad entre 1 y ${max} personas.`;
  },

  comments: (v) => (v.length <= 600 ? '' : 'Los comentarios pueden tener hasta 600 caracteres.'),

  // Asíncrona: consulta las fechas ocupadas.
  date: async (v) => {
    if (!v) return 'Elige la fecha que te interesa.';
    if (v < todayISO()) return 'Elige una fecha a partir de hoy.';
    const { busy } = await getAvailability();
    return busy.has(v) ? 'Esa fecha ya está ocupada. Elige una disponible en el calendario.' : '';
  },
};

export function initRequestForm(form) {
  if (!form) return;

  const card = form.closest('.request__card');
  const result = card.querySelector('[data-form-result]');
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('[data-submit]');
  const dateInput = form.elements.date;
  const guestsInput = form.elements.guests;
  const guestsHint = form.querySelector('[data-guests-hint]');

  dateInput.min = todayISO();

  /* ---------- Errores por campo ---------- */
  const errorEl = (name) => form.querySelector(`[data-error-for="${name}"]`);

  function showError(name, message) {
    const field = form.elements[name];
    errorEl(name).textContent = message;
    if (message) field.setAttribute('aria-invalid', 'true');
    else field.removeAttribute('aria-invalid');
    return !message;
  }

  async function validateField(name) {
    const message = await RULES[name](form.elements[name].value);
    return showError(name, message);
  }

  // Validamos al salir del campo y, una vez marcado un error, mientras se corrige.
  Object.keys(RULES).forEach((name) => {
    const field = form.elements[name];
    field.addEventListener('blur', () => field.value !== '' && validateField(name));
    field.addEventListener('input', () => field.hasAttribute('aria-invalid') && validateField(name));
  });

  /* ---------- Sincronía con el calendario ---------- */
  dateInput.addEventListener('change', async () => {
    await validateField('date');
    emitDateSelected(dateInput.value, 'form');
  });

  document.addEventListener(DATE_SELECTED, (event) => {
    if (event.detail.source !== 'calendar') return;
    dateInput.value = event.detail.iso;
    showError('date', '');
  });

  /* ---------- Sugerencia según número de invitados ---------- */
  guestsInput.addEventListener('input', () => {
    const n = Number(guestsInput.value);
    const { palapaMaxGuests, maxGuests } = CONFIG.event;
    guestsHint.textContent = n > palapaMaxGuests && n <= maxGuests
      ? `Para más de ${palapaMaxGuests} personas, tu evento se realiza en el jardín.`
      : '';
  });

  /* ---------- Envío ---------- */
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    status.textContent = '';

    // Campo trampa: si un bot lo llenó, simulamos éxito sin enviar nada.
    if (form.elements.website.value) return showResult('skipped', null);

    const checks = await Promise.all(Object.keys(RULES).map(validateField));
    if (checks.includes(false)) {
      const firstInvalid = form.querySelector('[aria-invalid="true"]');
      firstInvalid?.focus();
      status.textContent = 'Revisa los campos marcados para poder enviar tu solicitud.';
      return;
    }

    const data = collect();
    setLoading(true);

    let outcome = 'skipped'; // 'sent' | 'skipped' (sin backend) | 'failed'
    if (CONFIG.api.requests) {
      try {
        await postJSON(CONFIG.api.requests, data);
        outcome = 'sent';
      } catch (error) {
        console.error('[solicitud] No se pudo enviar al servidor:', error);
        outcome = 'failed';
      }
    }

    setLoading(false);
    showResult(outcome, data);
  });

  card.querySelector('[data-result-reset]').addEventListener('click', () => {
    form.reset();
    guestsHint.textContent = '';
    form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
    result.hidden = true;
    form.hidden = false;
    form.elements.name.focus();
  });

  /* ---------- Helpers ---------- */
  function collect() {
    const value = (name) => form.elements[name].value.trim();
    return {
      name: value('name'),
      phone: normalizePhone(value('phone')),
      email: value('email') || null,
      date: value('date'),
      guests: Number(value('guests')),
      comments: value('comments') || null,
      source: 'web',
      createdAt: new Date().toISOString(),
    };
  }

  function setLoading(isLoading) {
    submit.disabled = isLoading;
    submit.textContent = isLoading ? 'Enviando…' : 'Enviar solicitud';
  }

  function showResult(outcome, data) {
    const copy = {
      sent: {
        title: 'Recibimos tu solicitud',
        text: 'Para recibir tu cotización más rápido, continúa la conversación por WhatsApp.',
      },
      skipped: {
        title: 'Tu solicitud está lista',
        text: 'Envíala por WhatsApp y te atendemos ahí con la disponibilidad y tu cotización.',
      },
      failed: {
        title: 'No pudimos registrar tu solicitud en línea',
        text: 'No te preocupes: envíala por WhatsApp y te atendemos directamente ahí.',
      },
    }[outcome];

    result.querySelector('[data-result-title]').textContent = copy.title;
    result.querySelector('[data-result-text]').textContent = copy.text;
    result.querySelector('[data-result-wa]').href = whatsappURL(buildMessage(data));

    form.hidden = true;
    result.hidden = false;
    result.focus();
  }
}

function buildMessage(data) {
  if (!data) return CONFIG.messages.generic;

  const lines = [
    'Hola, quiero consultar disponibilidad en Rancho La Chula.',
    '',
    `Nombre: ${data.name}`,
    `Teléfono: ${data.phone}`,
    data.email ? `Correo: ${data.email}` : null,
    `Fecha deseada: ${formatLongDate(data.date)}`,
    `Personas aproximadas: ${data.guests}`,
    data.comments ? `Comentarios: ${data.comments}` : null,
  ];
  return lines.filter((line) => line !== null).join('\n');
}

async function postJSON(url, payload) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), CONFIG.api.timeoutMs);
  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(payload),
      signal: controller.signal,
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
  } finally {
    clearTimeout(timer);
  }
}
