/**
 * Si una foto no carga (o todavía no la subes a assets/img),
 * el contenedor muestra su degradado de respaldo en lugar de un ícono roto.
 */
export function initPhotos() {
  document.querySelectorAll('[data-photo]').forEach((box) => {
    const img = box.querySelector('img');
    if (!img) return;

    const markMissing = () => box.classList.add('is-missing');

    // El error pudo ocurrir antes de que este módulo se ejecutara.
    if (img.complete && img.naturalWidth === 0) markMissing();
    img.addEventListener('error', markMissing);
    img.addEventListener('load', () => box.classList.remove('is-missing'));
  });
}
