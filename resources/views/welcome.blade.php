<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rancho La Chula | Salón campestre para eventos</title>
  <meta name="description" content="Salón campestre para eventos sociales con capacidad de hasta 400 personas. Palapa, jardín, cocina, estacionamiento privado y más. Consulta disponibilidad por WhatsApp.">
  <meta name="theme-color" content="#FAF5F2">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
  @vite(['resources/css/styles.css', 'resources/js/main.js'])
</head>
<body>

  <!-- Íconos (sprite SVG) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-arch" viewBox="0 0 24 24"><path d="M5 21V11a7 7 0 0 1 14 0v10M2 21h20M9 21v-6a3 3 0 0 1 6 0v6"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20.5l1.7-5.4A8.4 8.4 0 1 1 21 11.5z"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-right" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-car" viewBox="0 0 24 24"><path d="M19 17h2a1 1 0 0 0 1-1v-3a2 2 0 0 0-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3A3 3 0 0 0 12 7H5a1.4 1.4 0 0 0-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4a1 1 0 0 0 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></symbol>
    <symbol id="i-flame" viewBox="0 0 24 24"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.4-.5-2-1-3-1.1-2.1-.2-4 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.2.4-2.3 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></symbol>
    <symbol id="i-sparkles" viewBox="0 0 24 24"><path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="m19 15 .7 1.8 1.8.7-1.8.7L19 20l-.7-1.8-1.8-.7 1.8-.7z"/></symbol>
    <symbol id="i-ball" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20M2 12h20"/></symbol>
    <symbol id="i-snow" viewBox="0 0 24 24"><path d="M2 12h20M12 2v20M20 16l-4-4 4-4M4 8l4 4-4 4M16 4l-4 4-4-4M8 20l4-4 4 4"/></symbol>
    <symbol id="i-sofa" viewBox="0 0 24 24"><path d="M5 11V6a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v5"/><path d="M3 15a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3H3z"/><path d="M5 18v3M19 18v3"/></symbol>
  </svg>

  <a class="skip-link" href="#contenido">Saltar al contenido</a>

  <!-- ============ Navbar ============ -->
  <header class="site-header" data-header>
    <div class="container header__inner">
      <a class="brand" href="#inicio" aria-label="Rancho La Chula, ir al inicio">
        <span class="brand__mark" aria-hidden="true">
          <svg class="icon"><use href="#i-arch"/></svg>
        </span>
        <span class="brand__name">Rancho La Chula</span>
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
        <span class="sr-only" data-nav-toggle-label>Abrir menú</span>
        <svg class="icon" aria-hidden="true"><use href="#i-menu" data-nav-toggle-icon/></svg>
      </button>

      <nav class="site-nav" id="site-nav" aria-label="Principal" data-nav data-open="false">
        <ul class="site-nav__list">
          <li><a class="site-nav__link" href="#inicio">Inicio</a></li>
          <li><a class="site-nav__link" href="#disponibilidad">Disponibilidad</a></li>
          <li><a class="site-nav__link" href="#espacios">Espacios</a></li>
          <li><a class="site-nav__link" href="#que-incluye">Qué incluye</a></li>
        </ul>
        <a class="btn btn--whatsapp" href="https://wa.me/522281276797" data-wa-link>
          <svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg>
          Escribir por WhatsApp
        </a>
      </nav>
    </div>
  </header>

  <main id="contenido">

    <!-- ============ Hero ============ -->
    <section class="hero" id="inicio">
      <div class="container hero__grid">
        <div class="hero__copy">
          <p class="badge">Salón campestre para eventos · Hasta 400 personas</p>
          <h1>Tu evento en Salón Campestre Rancho La Chula</h1>
          <p class="lead">Bodas, XV años, bautizos y fiestas familiares rodeados de naturaleza, con espacio de sobra para tus invitados y tiempo para disfrutar sin prisas.</p>

          <div class="hero__actions">
            <a class="btn btn--primary" href="#disponibilidad">Consultar disponibilidad</a>
            <a class="btn btn--outline" href="#espacios">Conocer espacios</a>
          </div>

          <ul class="metrics" aria-label="Datos clave del salón">
            <li class="metric card">
              <span class="metric__value">400</span>
              <span class="metric__label">Capacidad máxima</span>
            </li>
            <li class="metric card">
              <span class="metric__value">8 hrs</span>
              <span class="metric__label">Duración del evento</span>
            </li>
            <li class="metric card">
              <span class="metric__value">3 hrs</span>
              <span class="metric__label">Preparación previa</span>
            </li>
          </ul>
        </div>

        <figure class="hero__figure">
          <div class="hero__frame arch">
            <div class="photo photo--hero arch" data-photo>
              <img src="assets/img/hero.jpg" alt="Andador, jardín y palapa de Rancho La Chula" width="920" height="1150" fetchpriority="high">
            </div>
          </div>
          <figcaption>Andador, jardín y palapa de Rancho La Chula</figcaption>
        </figure>
      </div>
    </section>

    <!-- ============ Disponibilidad ============ -->
    <section class="section section--sand" id="disponibilidad" aria-labelledby="disp-title">
      <div class="container">
        <div class="section-head">
          <div class="section-head__text">
            <h2 id="disp-title">Revisa qué fechas están libres</h2>
            <p class="section-intro">Elige un día disponible y te llevamos a la solicitud con la fecha ya capturada.</p>
          </div>
        </div>

        <div class="availability">
          <div class="card cal" data-calendar>
            <div class="cal__head">
              <button class="icon-btn" type="button" data-cal-prev aria-label="Mes anterior">
                <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg>
              </button>
              <h3 class="cal__title" data-cal-title aria-live="polite">Cargando…</h3>
              <button class="icon-btn" type="button" data-cal-next aria-label="Mes siguiente">
                <svg class="icon" aria-hidden="true"><use href="#i-right"/></svg>
              </button>
            </div>

            <div class="cal__weekdays" aria-hidden="true" data-cal-weekdays></div>
            <div class="cal__grid" role="group" aria-label="Días del mes" data-cal-grid aria-busy="true"></div>

            <p class="cal__status" data-cal-status role="status">Cargando disponibilidad…</p>
          </div>

          <aside class="card side-panel" aria-label="Resumen de fecha">
            <h3>Tu fecha</h3>
            <p class="side-panel__summary" data-cal-summary>Elige un día disponible en el calendario.</p>
            <a class="btn btn--primary btn--block" href="#solicitud" data-cal-request hidden>Solicitar esta fecha</a>

            <ul class="legend" aria-label="Significado de los colores">
              <li><span class="legend__swatch legend__swatch--available" aria-hidden="true"></span>Disponible</li>
              <li><span class="legend__swatch legend__swatch--busy" aria-hidden="true">12</span>Ocupada</li>
              <li><span class="legend__swatch legend__swatch--selected" aria-hidden="true"></span>Tu selección</li>
            </ul>

            <p class="side-panel__note">Elegir una fecha no la aparta todavía: la confirmamos contigo por WhatsApp.</p>
          </aside>
        </div>
      </div>
    </section>

    <!-- ============ Espacios ============ -->
    <section class="section" id="espacios" aria-labelledby="espacios-title">
      <div class="container">
        <div class="section-head">
          <div class="section-head__text">
            <h2 id="espacios-title">Espacios pensados para celebrar sin prisas</h2>
            <p class="section-intro">Dos ambientes para adaptar el salón al tamaño y al estilo de tu evento.</p>
          </div>
          <a class="btn btn--outline" href="#disponibilidad">Ver disponibilidad</a>
        </div>

        <div class="spaces">
          <article class="card space-card">
            <div class="photo photo--palapa space-card__photo" data-photo>
              <img src="assets/img/palapa.jpg" alt="Palapa de Rancho La Chula con mesas montadas" width="800" height="520" loading="lazy">
              <span class="badge badge--green">Hasta 150 personas</span>
            </div>
            <div class="space-card__body">
              <h3>Palapa</h3>
              <p>Un espacio techado con ambiente rústico, ideal para comidas, convivios y celebraciones de tamaño medio, con sol o con lluvia.</p>
            </div>
          </article>

          <article class="card space-card">
            <div class="photo photo--jardin space-card__photo" data-photo>
              <img src="assets/img/jardin.jpg" alt="Jardín de Rancho La Chula preparado para un evento" width="800" height="520" loading="lazy">
              <span class="badge badge--green">Hasta 400 personas</span>
            </div>
            <div class="space-card__body">
              <h3>Jardín</h3>
              <p>Un área abierta y amplia para montar tu evento a tu gusto: desde la ceremonia hasta la pista de baile, con espacio para todos tus invitados.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ============ Qué incluye ============ -->
    <section class="section section--sand" id="que-incluye" aria-labelledby="incluye-title">
      <div class="container">
        <div class="section-head">
          <div class="section-head__text">
            <h2 id="incluye-title">Qué incluye tu evento</h2>
            <p class="section-intro">Tiempo suficiente para montar, celebrar y recoger, y los servicios básicos resueltos.</p>
          </div>
        </div>

        <div class="include-grid">
          <article class="card hours">
            <h3>Horarios</h3>
            <div class="timeline" role="img" aria-label="3 horas de preparación previa y 8 horas de evento, 11 horas en total en el salón">
              <span class="timeline__seg timeline__seg--prep" style="--w:3"></span>
              <span class="timeline__seg timeline__seg--event" style="--w:8"></span>
            </div>
            <ul class="hours__list">
              <li>
                <span class="hours__value">3 hrs</span>
                <span class="hours__text"><strong>Previas de preparación</strong>Para montaje, decoración y acomodo.</span>
              </li>
              <li>
                <span class="hours__value">8 hrs</span>
                <span class="hours__text"><strong>Continuas de evento</strong>Tu celebración de principio a fin.</span>
              </li>
              <li>
                <span class="hours__value">11 hrs</span>
                <span class="hours__text"><strong>Totales en el salón</strong>Preparación y evento, todo en un mismo día.</span>
              </li>
            </ul>
          </article>

          <div class="amenities">
            <article class="card amenity">
              <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-car"/></svg></span>
              <div>
                <h3>Estacionamiento privado</h3>
                <p>Lugar para que tus invitados lleguen y estacionen sin complicaciones.</p>
              </div>
            </article>
            <article class="card amenity">
              <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-flame"/></svg></span>
              <div>
                <h3>Área de cocina y barra</h3>
                <p>Espacio dedicado para preparar y servir alimentos y bebidas.</p>
              </div>
            </article>
            <article class="card amenity">
              <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-sparkles"/></svg></span>
              <div>
                <h3>Baños y limpieza</h3>
                <p>Baños para tus invitados y un salón cuidado antes de tu evento.</p>
              </div>
            </article>
          </div>
        </div>

        <h3 class="subhead">Servicios adicionales incluidos</h3>
        <div class="service-grid">
          <article class="card service">
            <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-ball"/></svg></span>
            <h3>Canchas</h3>
            <p>Canchas para que tus invitados jueguen y se diviertan durante el evento.</p>
          </article>
          <article class="card service">
            <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-snow"/></svg></span>
            <h3>Cocina con enfriador, hielera y estufa</h3>
            <p>Para conservar bebidas frías y preparar tus alimentos en el lugar.</p>
          </article>
          <article class="card service">
            <span class="icon-chip"><svg class="icon" aria-hidden="true"><use href="#i-sofa"/></svg></span>
            <h3>Mobiliario base</h3>
            <p>Lo esencial para montar tu evento y acomodar a tus invitados.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ============ Galería ============ -->
    <section class="section" id="galeria" aria-labelledby="galeria-title">
      <div class="container">
        <div class="section-head">
          <div class="section-head__text">
            <h2 id="galeria-title">Conoce el rancho</h2>
            <p class="section-intro">Toca una foto para verla más grande.</p>
          </div>
        </div>

        <div class="gallery">
          <button class="gallery__item photo photo--jardin" type="button" data-photo data-lightbox-item data-caption="Jardín">
            <img src="assets/img/galeria-1.jpg" alt="Jardín de Rancho La Chula" loading="lazy">
            <span class="gallery__cap">Jardín</span>
          </button>
          <button class="gallery__item photo photo--palapa" type="button" data-photo data-lightbox-item data-caption="Palapa">
            <img src="assets/img/galeria-2.jpg" alt="Palapa de Rancho La Chula" loading="lazy">
            <span class="gallery__cap">Palapa</span>
          </button>
          <button class="gallery__item photo photo--andador" type="button" data-photo data-lightbox-item data-caption="Andador">
            <img src="assets/img/galeria-3.jpg" alt="Andador del rancho" loading="lazy">
            <span class="gallery__cap">Andador</span>
          </button>
          <button class="gallery__item photo photo--montaje" type="button" data-photo data-lightbox-item data-caption="Montaje de mesas">
            <img src="assets/img/galeria-4.jpg" alt="Mesas montadas para un evento" loading="lazy">
            <span class="gallery__cap">Montaje de mesas</span>
          </button>
          <button class="gallery__item photo photo--canchas" type="button" data-photo data-lightbox-item data-caption="Canchas">
            <img src="assets/img/galeria-5.jpg" alt="Canchas de Rancho La Chula" loading="lazy">
            <span class="gallery__cap">Canchas</span>
          </button>
          <button class="gallery__item photo photo--cocina" type="button" data-photo data-lightbox-item data-caption="Cocina y barra">
            <img src="assets/img/galeria-6.jpg" alt="Área de cocina y barra" loading="lazy">
            <span class="gallery__cap">Cocina y barra</span>
          </button>
        </div>
      </div>
    </section>

    <!-- ============ Solicitud ============ -->
    <section class="section section--sand" id="solicitud" aria-labelledby="solicitud-title">
      <div class="container request">
        <div class="request__intro">
          <h2 id="solicitud-title">Cuéntanos de tu evento</h2>
          <p class="section-intro">Déjanos tus datos y la fecha que te interesa. No mostramos precios en línea: tu cotización te llega directamente por WhatsApp.</p>

          <ol class="steps" aria-label="Qué pasa después de enviar tu solicitud">
            <li><span class="steps__n" aria-hidden="true">1</span>Envías tu solicitud con la fecha y el número de invitados.</li>
            <li><span class="steps__n" aria-hidden="true">2</span>Confirmamos contigo la disponibilidad por WhatsApp.</li>
            <li><span class="steps__n" aria-hidden="true">3</span>Te enviamos tu cotización y resolvemos tus dudas.</li>
          </ol>
        </div>

        <div class="card request__card">
          <form class="form" data-request-form novalidate>
            <div class="form__grid">
              <div class="field field--full">
                <label for="f-name">Nombre</label>
                <input class="field__input" id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name">
                <p class="field__error" id="e-name" data-error-for="name"></p>
              </div>

              <div class="field">
                <label for="f-phone">Teléfono o WhatsApp</label>
                <input class="field__input" id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="10 dígitos" required aria-describedby="e-phone">
                <p class="field__error" id="e-phone" data-error-for="phone"></p>
              </div>

              <div class="field">
                <label for="f-email">Correo <span class="optional">(opcional)</span></label>
                <input class="field__input" id="f-email" name="email" type="email" autocomplete="email" aria-describedby="e-email">
                <p class="field__error" id="e-email" data-error-for="email"></p>
              </div>

              <div class="field">
                <label for="f-date">Fecha deseada</label>
                <input class="field__input" id="f-date" name="date" type="date" required aria-describedby="e-date" data-date-input>
                <p class="field__error" id="e-date" data-error-for="date"></p>
              </div>

              <div class="field">
                <label for="f-guests">Cantidad aproximada de personas</label>
                <input class="field__input" id="f-guests" name="guests" type="number" inputmode="numeric" min="1" max="400" required aria-describedby="e-guests h-guests">
                <p class="field__hint" id="h-guests" data-guests-hint aria-live="polite"></p>
                <p class="field__error" id="e-guests" data-error-for="guests"></p>
              </div>

              <div class="field field--full">
                <label for="f-comments">Comentarios <span class="optional">(opcional)</span></label>
                <textarea class="field__input" id="f-comments" name="comments" rows="4" maxlength="600" aria-describedby="e-comments"></textarea>
                <p class="field__error" id="e-comments" data-error-for="comments"></p>
              </div>

              <!-- Campo trampa para bots: debe quedar vacío -->
              <div class="hp" aria-hidden="true">
                <label for="f-website">Sitio web</label>
                <input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
              </div>
            </div>

            <p class="form__status" data-form-status role="alert"></p>

            <button class="btn btn--primary btn--block" type="submit" data-submit>Enviar solicitud</button>
          </form>

          <div class="form-result" data-form-result hidden tabindex="-1">
            <span class="icon-chip icon-chip--green"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
            <h3 data-result-title>Tu solicitud está lista</h3>
            <p data-result-text></p>
            <a class="btn btn--whatsapp btn--block" href="https://wa.me/522281276797" target="_blank" rel="noopener" data-result-wa>
              <svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg>
              Continuar en WhatsApp
            </a>
            <button class="btn btn--ghost" type="button" data-result-reset>Enviar otra solicitud</button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ============ Footer ============ -->
  <footer class="site-footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <a class="brand" href="#inicio" aria-label="Rancho La Chula, ir al inicio">
          <span class="brand__mark" aria-hidden="true"><svg class="icon"><use href="#i-arch"/></svg></span>
          <span class="brand__name">Rancho La Chula</span>
        </a>
        <p>Salón campestre para eventos sociales. Hasta 400 personas.</p>
      </div>

      <nav aria-label="Enlaces rápidos">
        <ul class="footer__links">
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#disponibilidad">Disponibilidad</a></li>
          <li><a href="#espacios">Espacios</a></li>
          <li><a href="#que-incluye">Qué incluye</a></li>
          <li><a href="#galeria">Galería</a></li>
          <li><a href="#solicitud">Solicitar fecha</a></li>
        </ul>
      </nav>

      <div class="footer__contact">
        <a class="btn btn--whatsapp" href="https://wa.me/522281276797" data-wa-link>
          <svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg>
          Escribir por WhatsApp
        </a>
        <p class="footer__phone" data-wa-display>228 127 6797</p>
      </div>
    </div>
    <div class="container footer__legal">
      <p>© <span data-year>2026</span> Rancho La Chula. Todos los derechos reservados.</p>
    </div>
  </footer>

  <!-- ============ Visor de galería ============ -->
  <dialog class="lightbox" data-lightbox aria-label="Visor de fotos">
    <div class="lightbox__inner">
      <button class="lightbox__close icon-btn" type="button" data-lightbox-close aria-label="Cerrar visor">
        <svg class="icon" aria-hidden="true"><use href="#i-close"/></svg>
      </button>
      <button class="lightbox__nav lightbox__nav--prev icon-btn" type="button" data-lightbox-prev aria-label="Foto anterior">
        <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg>
      </button>
      <figure class="lightbox__figure">
        <img src="" alt="" data-lightbox-img>
        <figcaption data-lightbox-caption></figcaption>
      </figure>
      <button class="lightbox__nav lightbox__nav--next icon-btn" type="button" data-lightbox-next aria-label="Foto siguiente">
        <svg class="icon" aria-hidden="true"><use href="#i-right"/></svg>
      </button>
    </div>
  </dialog>

</body>
</html>
