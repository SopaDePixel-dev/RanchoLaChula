export function initGallery() {
  const dialog = document.querySelector('[data-lightbox]');
  const items = [...document.querySelectorAll('[data-lightbox-item]')];
  if (!dialog || !items.length) return;

  const img = dialog.querySelector('[data-lightbox-img]');
  const caption = dialog.querySelector('[data-lightbox-caption]');

  let index = 0;

  // Solo se pueden abrir las fotos que sí cargaron.
  const available = () => items.filter((item) => !item.classList.contains('is-missing'));

  function show(i) {
    const list = available();
    index = (i + list.length) % list.length;
    const item = list[index];
    const source = item.querySelector('img');

    img.src = source.currentSrc || source.src;
    img.alt = source.alt;
    caption.textContent = item.dataset.caption || '';
  }

  items.forEach((item) => {
    item.addEventListener('click', () => {
      if (item.classList.contains('is-missing')) return;
      show(available().indexOf(item));
      dialog.showModal();
    });
  });

  dialog.querySelector('[data-lightbox-close]').addEventListener('click', () => dialog.close());
  dialog.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
  dialog.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));

  // Clic en el fondo oscuro cierra el visor.
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });

  dialog.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') show(index - 1);
    if (event.key === 'ArrowRight') show(index + 1);
  });

  dialog.addEventListener('close', () => {
    img.removeAttribute('src');
  });
}
