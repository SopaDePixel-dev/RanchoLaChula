export function initNav() {
  const header = document.querySelector('[data-header]');
  const nav = document.querySelector('[data-nav]');
  const toggle = document.querySelector('[data-nav-toggle]');
  if (!header || !nav || !toggle) return;

  const label = toggle.querySelector('[data-nav-toggle-label]');
  const icon = toggle.querySelector('[data-nav-toggle-icon]');

  /* ---------- Menú móvil ---------- */
  function setOpen(open) {
    nav.dataset.open = String(open);
    toggle.setAttribute('aria-expanded', String(open));
    label.textContent = open ? 'Cerrar menú' : 'Abrir menú';
    icon.setAttribute('href', open ? '#i-close' : '#i-menu');
  }

  toggle.addEventListener('click', () => setOpen(nav.dataset.open !== 'true'));
  nav.addEventListener('click', (event) => {
    if (event.target.closest('a')) setOpen(false);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && nav.dataset.open === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (nav.dataset.open === 'true' && !header.contains(event.target)) setOpen(false);
  });

  /* ---------- Borde del header al desplazarse ---------- */
  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- Enlace activo según la sección visible ---------- */
  const links = [...nav.querySelectorAll('.site-nav__link')];
  const bySection = new Map(
    links
      .map((link) => [document.querySelector(link.getAttribute('href')), link])
      .filter(([section]) => section)
  );

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        links.forEach((link) => link.removeAttribute('aria-current'));
        bySection.get(entry.target).setAttribute('aria-current', 'true');
      });
    },
    { rootMargin: '-40% 0px -55% 0px' }
  );

  bySection.forEach((_, section) => observer.observe(section));
}
