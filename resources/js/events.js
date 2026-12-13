/**
 * Comunicación entre módulos sin acoplarlos:
 * el calendario y el formulario solo se hablan a través de este evento.
 */
export const DATE_SELECTED = 'rancho:date-selected';

/**
 * @param {string} iso     Fecha "YYYY-MM-DD"
 * @param {'calendar'|'form'} source  Quién la eligió (evita bucles)
 */
export function emitDateSelected(iso, source) {
  document.dispatchEvent(new CustomEvent(DATE_SELECTED, { detail: { iso, source } }));
}
