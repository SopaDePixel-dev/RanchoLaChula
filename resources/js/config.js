/**
 * Configuración central de Rancho La Chula.
 * Todo lo que cambie entre desarrollo y producción vive aquí.
 */
export const CONFIG = {
  whatsapp: {
    // Formato internacional sin "+" ni espacios: 52 + 10 dígitos.
    number: '522281276797',
    // Cómo se muestra el número en pantalla.
    display: '228 127 6797',
  },

  api: {
    // GET  -> { "busyDates": ["2026-12-20", "2026-12-27"] }
    // Déjalo en null para usar fechas de ejemplo (se avisa en pantalla).
    availability: null, // p. ej. '/api/disponibilidad'

    // POST -> recibe el JSON de la solicitud (ver README). Responde 2xx si se guardó.
    // Déjalo en null para saltarse el backend y solo abrir WhatsApp.
    requests: null, // p. ej. '/api/solicitudes'

    timeoutMs: 10000,
  },

  calendar: {
    monthsAhead: 18,   // cuántos meses hacia adelante se puede navegar
    weekStartsOn: 1,   // 0 = domingo, 1 = lunes
  },

  event: {
    maxGuests: 400,
    palapaMaxGuests: 150,
  },

  messages: {
    generic: 'Hola, me gustaría consultar disponibilidad y cotización para un evento en Rancho La Chula.',
  },

  // Fotos del hero (se muestran como fondo en carrusel).
  // Sube tus imágenes a: public/images/hero/
  // y agrega aquí sus rutas (relativas a public/).
  heroImages: [
    '/images/hero/1.jpg',
    '/images/hero/2.jpg',
    '/images/hero/3.jpg',
    '/images/hero/4.jpg',
  ],
};
