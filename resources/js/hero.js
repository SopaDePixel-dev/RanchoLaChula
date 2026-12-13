import { CONFIG } from './config.js';

/**
 * Carrusel de fondo del hero.
 * Las imágenes se configuran en CONFIG.heroImages.
 * Sube los archivos a public/images/hero/ (ver config.js).
 */
export function initHero() {
  const hero = document.querySelector('[data-hero]');
  const slidesWrap = document.querySelector('[data-hero-slides]');
  const dotsWrap = document.querySelector('[data-hero-dots]');
  if (!hero || !slidesWrap) return;

  const urls = (CONFIG.heroImages || []).filter(Boolean);
  if (urls.length === 0) return;

  let current = 0;
  let timer = null;
  const slides = [];

  function goTo(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
    if (dotsWrap) {
      dotsWrap.querySelectorAll('.hero__dot').forEach((d, i) => {
        d.classList.toggle('is-active', i === current);
        d.setAttribute('aria-current', i === current ? 'true' : 'false');
      });
    }
  }

  function start() {
    stop();
    if (slides.length > 1) timer = setInterval(() => goTo(current + 1), 4500);
  }
  function stop() {
    if (timer) { clearInterval(timer); timer = null; }
  }

  urls.forEach((url, i) => {
    const slide = document.createElement('div');
    slide.className = 'hero__slide';
    slide.style.backgroundImage = `url("${url}")`;
    slidesWrap.appendChild(slide);
    slides.push(slide);

    // Precargar para evitar parpadeos; solo activamos la primera cuando carga.
    const img = new Image();
    img.onload = () => { if (i === 0) goTo(0); };
    img.src = url;
  });

  // Mostrar la primera aunque tarde en cargar (el fallback de fondo se ve mientras).
  goTo(0);

  if (dotsWrap && slides.length > 1) {
    slides.forEach((_, i) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'hero__dot' + (i === 0 ? ' is-active' : '');
      btn.setAttribute('aria-label', `Ver foto ${i + 1}`);
      btn.addEventListener('click', () => { goTo(i); start(); });
      dotsWrap.appendChild(btn);
    });
  }

  // Pausar al pasar el mouse (escritorio) para que se aprecie la foto.
  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);

  start();
}
