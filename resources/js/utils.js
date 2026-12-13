import { CONFIG } from './config.js';

export const pad = (n) => String(n).padStart(2, '0');

/** Date -> "YYYY-MM-DD" en hora local (evita el desfase de toISOString). */
export function toISO(date) {
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
}

/** "YYYY-MM-DD" -> Date local (a mediodía para esquivar cambios de horario). */
export function fromISO(iso) {
  const [y, m, d] = iso.split('-').map(Number);
  return new Date(y, m - 1, d, 12);
}

export const todayISO = () => toISO(new Date());

export const capitalize = (text) => text.charAt(0).toUpperCase() + text.slice(1);

const longDateFormat = new Intl.DateTimeFormat('es-MX', {
  weekday: 'long',
  day: 'numeric',
  month: 'long',
  year: 'numeric',
});

export const formatLongDate = (iso) => longDateFormat.format(fromISO(iso));

/**
 * Normaliza un teléfono mexicano a 10 dígitos.
 * Acepta espacios, guiones, paréntesis y prefijos +52 / 521.
 * Devuelve null si no es válido.
 */
export function normalizePhone(raw) {
  let digits = String(raw).replace(/\D/g, '');
  if (digits.length === 13 && digits.startsWith('521')) digits = digits.slice(3);
  if (digits.length === 12 && digits.startsWith('52')) digits = digits.slice(2);
  return digits.length === 10 ? digits : null;
}

/** Enlace wa.me con mensaje opcional ya codificado. */
export function whatsappURL(message = '') {
  const base = `https://wa.me/${CONFIG.whatsapp.number}`;
  return message ? `${base}?text=${encodeURIComponent(message)}` : base;
}
