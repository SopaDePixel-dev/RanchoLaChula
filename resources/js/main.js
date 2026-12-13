import { CONFIG } from './config.js';
import { whatsappURL } from './utils.js';
import { initNav } from './nav.js';
import { initHero } from './hero.js';
import { initPhotos } from './images.js';
import { initGallery } from './lightbox.js';
import { initCalendar } from './calendar.js';
import { initRequestForm } from './form.js';

/** El número de WhatsApp vive solo en config.js: aquí se propaga a todos los enlaces. */
function bindWhatsApp() {
  document.querySelectorAll('[data-wa-link]').forEach((link) => {
    link.href = whatsappURL(link.dataset.waMessage || CONFIG.messages.generic);
    link.target = '_blank';
    link.rel = 'noopener';
  });
  document.querySelectorAll('[data-wa-display]').forEach((el) => {
    el.textContent = CONFIG.whatsapp.display;
  });
}

function setCurrentYear() {
  document.querySelectorAll('[data-year]').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
  });
}

// Los módulos se ejecutan con el DOM ya listo (type="module" es diferido).
bindWhatsApp();
setCurrentYear();
initNav();
initHero();
initPhotos();
initGallery();
initCalendar(document.querySelector('[data-calendar]'));
initRequestForm(document.querySelector('[data-request-form]'));
