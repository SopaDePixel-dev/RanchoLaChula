@extends('layouts.public', ['activePage' => 'disponibilidad'])

@section('title', 'Disponibilidad y precios | Rancho La Chula')

@section('content')
      <section class="max-w-7xl mx-auto px-6 lg:px-12 py-10 lg:py-14 flex flex-col gap-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-light-outline-variant pb-6">
          <div class="flex flex-col gap-2 max-w-2xl">
            <a href="/" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-light-primary hover:underline">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
              <span>Volver al inicio</span>
            </a>
            <h1 class="font-display text-[28px] leading-[34px] md:text-[36px] md:leading-[44px] font-semibold text-light-on-surface text-balance">Calendario de disponibilidad</h1>
            <p class="font-body text-[16px] leading-[26px] text-light-on-surface-variant text-pretty">Busca la fecha de tu evento, revisa si el salón campestre está libre y envíanos los detalles por WhatsApp.</p>
          </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-5 flex flex-col gap-6">
            <article class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/70 p-6 lg:p-7 flex flex-col gap-5">
              <input id="date-search-input" type="hidden" value="2026-12-19">

              <div class="flex items-center justify-between gap-3 pt-1">
                <span id="calendar-month-label" class="font-headline text-headline-md text-light-on-surface">Diciembre 2026</span>
                <div class="flex items-center gap-2">
                  <button id="prev-month-btn" type="button" aria-label="Mes anterior" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface transition-colors duration-150 hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                  </button>
                  <button id="next-month-btn" type="button" aria-label="Mes siguiente" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface transition-colors duration-150 hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-7 gap-1.5 text-center">
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Lun</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Mar</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Mié</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Jue</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Vie</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Sáb</span>
                <span class="font-label text-label-sm text-light-on-surface-variant py-1">Dom</span>
              </div>

              <div id="calendar-grid" class="grid grid-cols-7 gap-1.5"></div>

              <div class="flex flex-col gap-3 pt-3 border-t border-light-outline-variant/70">
                <div class="flex flex-wrap items-center justify-between gap-3">
                  <div id="availability-badge" class="inline-flex items-center gap-2 rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1.5">
                    <span id="availability-icon" class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                    <span id="availability-text" class="font-label text-label-sm">Disponible</span>
                  </div>
                  <div class="flex items-center gap-4 font-label text-label-sm text-light-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-light-secondary inline-block"></span>Disponible</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-light-outline inline-block"></span>Ocupada</span>
                  </div>
                </div>
                <p id="calendar-status-hint" class="hidden font-label text-label-sm text-light-on-surface-variant"></p>
              </div>
            </article>

            <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/70 p-5 flex flex-col gap-3">
              <span class="font-label text-label-sm text-light-on-surface">Tiempo incluido</span>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-light-outline-variant/70 bg-light-surface-container-low p-3.5 flex items-center justify-between gap-2">
                  <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-on-surface">Preparación</span>
                    <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">3 horas previas</span>
                  </div>
                  <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">inventory_2</span>
                </div>
                <div class="rounded-xl border border-light-outline-variant/70 bg-light-surface-container-low p-3.5 flex items-center justify-between gap-2">
                  <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-on-surface">Evento</span>
                    <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">8 horas</span>
                  </div>
                  <span class="material-symbols-outlined text-title-md text-light-secondary" aria-hidden="true">schedule</span>
                </div>
              </div>
            </div>
          </div>

          <article class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 lg:p-8 shadow-sm flex flex-col gap-6">
            <header class="flex items-start justify-between gap-4 border-b border-light-outline-variant pb-4">
              <div class="flex flex-col gap-1">
                <h2 class="font-headline text-title-lg text-light-on-surface">Datos para tu cotización</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Completa tus datos y las opciones del evento. Con eso preparamos tu cotización.</p>
              </div>
              <span class="material-symbols-outlined text-[26px] text-light-primary" aria-hidden="true">event_available</span>
            </header>

            <div class="flex flex-col gap-3">
              <span class="font-label text-[14px] leading-[20px] font-semibold text-light-on-surface">Datos del cliente</span>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2 flex flex-col gap-1.5">
                  <label for="client-name" class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant">Nombre completo *</label>
                  <input id="client-name" type="text" required placeholder="Ej. Mariana López Hernández" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-body text-[14px] leading-[22px] text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-light-primary">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label for="client-email" class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant">Correo electrónico *</label>
                  <input id="client-email" type="email" required placeholder="ejemplo@correo.com" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-body text-[14px] leading-[22px] text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-light-primary">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label for="client-phone" class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant">Número telefónico *</label>
                  <input id="client-phone" type="tel" required placeholder="Ej. 228 123 4567" class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-mono text-[14px] leading-[20px] text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-light-primary">
                </div>
              </div>
            </div>

            <div class="flex flex-col gap-2.5">
              <div class="flex items-center justify-between gap-2">
                <label class="font-label text-[14px] leading-[20px] font-semibold text-light-on-surface">Número de invitados</label>
                
              </div>
              <div id="guest-chips" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                <button type="button" data-guests="50" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">50</button>
                <button type="button" data-guests="100" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">100</button>
                <button type="button" data-guests="150" aria-pressed="true" class="guest-chip rounded-full bg-light-primary text-light-on-primary px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150">150</button>
                <button type="button" data-guests="200" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">200</button>
                <button type="button" data-guests="250" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">250</button>
                <button type="button" data-guests="300" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">300</button>
                <button type="button" data-guests="350" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">350</button>
                <button type="button" data-guests="400" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">400</button>
                <button type="button" data-guests="450" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">450</button>
                <button type="button" data-guests="500" aria-pressed="false" class="guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">500</button>
                <button type="button" data-guests="+500" aria-pressed="false" class="guest-chip sm:col-span-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">+500 invitados</button>
              </div>
            </div>

            <div class="flex flex-col gap-2.5">
              <label class="font-label text-[14px] leading-[20px] font-semibold text-light-on-surface">¿Requiere tiempo extra?</label>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                <div class="grid grid-cols-2 gap-2">
                  <button type="button" id="extra-time-no" aria-pressed="true" class="extra-time-toggle rounded-full bg-light-primary text-light-on-primary px-4 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150">No, 8 hrs</button>
                  <button type="button" id="extra-time-yes" aria-pressed="false" class="extra-time-toggle rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">Sí, tiempo extra</button>
                </div>
                <div id="extra-hours-wrapper" class="hidden flex items-center gap-2">
                  <label for="extra-hours-select" class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant whitespace-nowrap">¿Cuánto?</label>
                  <select id="extra-hours-select" class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-mono text-[14px] leading-[20px] text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <option value>Selecciona horas</option>
                    <option value="1 hora extra">1 hora extra</option>
                    <option value="2 horas extra">2 horas extra</option>
                    <option value="3 horas extra">3 horas extra</option>
                    <option value="4 horas extra">4 horas extra</option>
                    <option value="5+ horas extra">5+ horas extra</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="flex flex-col gap-2.5">
              <div class="flex items-center justify-between gap-2">
                <label class="font-label text-[14px] leading-[20px] font-semibold text-light-on-surface">Extras adicionales</label>
                <span class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant">Opcional</span>
              </div>
              <div id="extras-chips" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <button type="button" data-extra="Meseros" aria-pressed="false" class="extra-chip rounded-xl border border-light-outline-variant bg-light-surface-container-low text-light-on-surface p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">
                  <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">room_service</span>
                  <span>Meseros</span>
                </button>
                <button type="button" data-extra="Comida" aria-pressed="false" class="extra-chip rounded-xl border border-light-outline-variant bg-light-surface-container-low text-light-on-surface p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">
                  <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">restaurant</span>
                  <span>Comida</span>
                </button>
                <button type="button" data-extra="Inflables" aria-pressed="false" class="extra-chip rounded-xl border border-light-outline-variant bg-light-surface-container-low text-light-on-surface p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">
                  <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">toys</span>
                  <span>Inflables</span>
                </button>
                <button type="button" data-extra="Música / Sonido" aria-pressed="false" class="extra-chip rounded-xl border border-light-outline-variant bg-light-surface-container-low text-light-on-surface p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary">
                  <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">music_note</span>
                  <span>Música / Sonido</span>
                </button>
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="event-notes" class="font-label text-[14px] leading-[20px] font-semibold text-light-on-surface">Notas sobre el evento</label>
              <textarea id="event-notes" rows="3" placeholder="Cuéntanos qué tipo de evento planeas, horario aproximado o cualquier detalle especial..." class="w-full rounded-xl border border-light-outline-variant bg-light-surface-container-low px-4 py-2.5 font-body text-[14px] leading-[22px] text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:bg-light-surface-container-lowest focus:ring-light-primary"></textarea>
            </div>

            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-4 flex flex-col gap-2.5">
              <div class="flex items-center justify-between text-[14px] font-body text-light-on-surface-variant">
                <span>Fecha seleccionada</span>
                <span id="summary-date-label" class="font-mono text-[14px] leading-[20px] font-semibold text-light-on-surface tabular-nums">—</span>
              </div>
              <div class="flex items-center justify-between text-[14px] font-body text-light-on-surface-variant">
                <span>Capacidad estimada</span>
                <span id="summary-guests-label" class="font-mono text-[14px] leading-[20px] font-normal text-light-on-surface tabular-nums">150 invitados</span>
              </div>
              <div class="flex items-center justify-between text-[14px] font-body text-light-on-surface-variant">
                <span>Tiempo extra</span>
                <span id="summary-extra-time-label" class="font-mono text-[14px] leading-[20px] font-normal text-light-on-surface tabular-nums">Sin tiempo extra</span>
              </div>
              <div class="flex items-center justify-between gap-4 text-[14px] font-body text-light-on-surface-variant">
                <span>Extras</span>
                <span id="summary-extras-label" class="font-body text-[12px] leading-[16px] font-normal text-light-on-surface text-right">Ninguno seleccionado</span>
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <p id="form-validation-hint" class="font-label text-[12px] leading-[16px] font-medium text-light-on-surface-variant flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-light-primary" aria-hidden="true">info</span>
                <span>Completa nombre, correo y teléfono para habilitar el envío por WhatsApp.</span>
              </p>
              <a id="whatsapp-cta" href="#whatsapp-cta" aria-disabled="true" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-light-secondary text-light-on-secondary px-6 py-3.5 font-label text-[14px] leading-[20px] font-semibold shadow-sm transition-all duration-150 opacity-50 pointer-events-none">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chat</span>
                <span id="whatsapp-cta-label">Enviar cotización por WhatsApp</span>
              </a>
            </div>
          </article>
        </div>
      </section>
@endsection

@push('scripts')
  <script>
    (function () {
      var fullMonths = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
      var shortMonths = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];
      var weekdayNames = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];

      var blockedDates = @json($blockedDates ?? []);
      var blockedSet = {};
      blockedDates.forEach(function(d){ blockedSet[d] = true; });

      function getBookedDays(year, monthIndex) {
        var daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
        var list = [];
        for (var d = 1; d <= daysInMonth; d++) {
          var iso = year + "-" + String(monthIndex + 1).padStart(2,'0') + "-" + String(d).padStart(2,'0');
          if (blockedSet[iso]) list.push(d);
        }
        return list;
      }

      var today = new Date();
      var todayStr = today.getFullYear() + "-" + String(today.getMonth()+1).padStart(2,'0') + "-" + String(today.getDate()).padStart(2,'0');

      var params = new URLSearchParams(window.location.search);
      var paramDate = params.get('fecha');
      var paramGuests = params.get('invitados');

      var initial = (paramDate && /^\d{4}-\d{2}-\d{2}$/.test(paramDate)) ? new Date(paramDate + 'T00:00:00') : today;
      if (initial < new Date(todayStr + 'T00:00:00')) initial = today;

      var currentYear = initial.getFullYear();
      var currentMonthIndex = initial.getMonth();
      var selectedDay = initial.getDate();
      var selectedGuests = paramGuests || "150";
      var needsExtraTime = false;
      var selectedExtras = [];

      var dateInputEl = document.getElementById("date-search-input");
      var monthLabelEl = document.getElementById("calendar-month-label");
      var gridEl = document.getElementById("calendar-grid");
      var badgeEl = document.getElementById("availability-badge");
      var iconEl = document.getElementById("availability-icon");
      var textEl = document.getElementById("availability-text");

      var clientNameEl = document.getElementById("client-name");
      var clientEmailEl = document.getElementById("client-email");
      var clientPhoneEl = document.getElementById("client-phone");
      var extraTimeNoBtn = document.getElementById("extra-time-no");
      var extraTimeYesBtn = document.getElementById("extra-time-yes");
      var extraHoursWrapper = document.getElementById("extra-hours-wrapper");
      var extraHoursSelect = document.getElementById("extra-hours-select");
      var eventNotesEl = document.getElementById("event-notes");

      var summaryDateEl = document.getElementById("summary-date-label");
      var guestsLabelEl = document.getElementById("summary-guests-label");
      var summaryExtraTimeEl = document.getElementById("summary-extra-time-label");
      var summaryExtrasEl = document.getElementById("summary-extras-label");
      var validationHintEl = document.getElementById("form-validation-hint");
      var calendarStatusEl = document.getElementById("calendar-status-hint");
      var whatsappCtaEl = document.getElementById("whatsapp-cta");
      var whatsappLabelEl = document.getElementById("whatsapp-cta-label");

      dateInputEl.min = todayStr;

      function pad2(n) { return n < 10 ? "0" + n : String(n); }
      function syncDateInput() { dateInputEl.value = currentYear + "-" + pad2(currentMonthIndex + 1) + "-" + pad2(selectedDay); }

      function renderCalendar() {
        var daysInMonth = new Date(currentYear, currentMonthIndex + 1, 0).getDate();
        var firstDow = new Date(currentYear, currentMonthIndex, 1).getDay();
        var startOffset = (firstDow + 6) % 7;
        var booked = getBookedDays(currentYear, currentMonthIndex);
        if (selectedDay > daysInMonth) selectedDay = daysInMonth;
        // si la fecha seleccionada quedó en pasado, mover a la siguiente disponible (las ocupadas sí se pueden seleccionar para mostrar mensaje)
        function isPastDate(y,m,d){
          var ds = y + "-" + pad2(m + 1) + "-" + pad2(d);
          return ds < todayStr;
        }
        if (isPastDate(currentYear, currentMonthIndex, selectedDay)) {
          var found = false;
          for (var i = 0; i < 120; i++) {
            var cand = new Date(currentYear, currentMonthIndex, selectedDay + i);
            var cy = cand.getFullYear(), cm = cand.getMonth(), cd = cand.getDate();
            if (isPastDate(cy,cm,cd)) continue;
            if (getBookedDays(cy,cm).indexOf(cd) === -1) { currentYear = cy; currentMonthIndex = cm; selectedDay = cd; found = true; break; }
          }
          if (!found) { var t = new Date(); currentYear = t.getFullYear(); currentMonthIndex = t.getMonth(); selectedDay = t.getDate(); }
        }
        var booked = getBookedDays(currentYear, currentMonthIndex);
        monthLabelEl.textContent = fullMonths[currentMonthIndex] + " " + currentYear;
        gridEl.innerHTML = "";
        for (var i = 0; i < startOffset; i++) { var emptyCell = document.createElement("div"); emptyCell.className = "h-10"; gridEl.appendChild(emptyCell); }
        for (var day = 1; day <= daysInMonth; day++) {
          var dateStr = currentYear + "-" + pad2(currentMonthIndex + 1) + "-" + pad2(day);
          var isPast = dateStr < todayStr;
          var isBooked = booked.indexOf(day) !== -1;
          var isSelected = day === selectedDay && !isPast;
          var btn = document.createElement("button");
          btn.type = "button";
          btn.textContent = String(day);
          btn.setAttribute("data-day", String(day));
          if (isPast) {
            btn.className = "h-10 rounded-full font-label text-[14px] leading-[20px] font-medium tabular-nums text-light-outline-variant/70 cursor-not-allowed";
            btn.disabled = true;
            btn.setAttribute("aria-disabled", "true");
          } else if (isSelected && isBooked) {
            btn.className = "h-10 rounded-full font-label text-[14px] leading-[20px] font-medium tabular-nums bg-light-surface-container-high text-light-on-surface-variant ring-1 ring-light-outline-variant line-through decoration-light-outline";
          } else if (isBooked) {
            btn.className = "h-10 rounded-full font-label text-[14px] leading-[20px] font-medium tabular-nums bg-light-surface-container-high/70 text-light-outline line-through decoration-light-outline/80 hover:bg-light-surface-container-high transition-colors duration-150";
            btn.title = "Fecha ocupada";
          } else if (isSelected) {
            btn.className = "h-10 rounded-full font-label text-[14px] leading-[20px] font-medium tabular-nums bg-light-primary text-light-on-primary transition-colors duration-150";
          } else {
            btn.className = "h-10 rounded-full font-label text-[14px] leading-[20px] font-medium tabular-nums text-light-on-surface hover:bg-light-surface-container-high transition-colors duration-150";
          }
          if (!isPast) {
            btn.addEventListener("click", (function (d, bookedDay) { return function () {
              selectedDay = d;
              syncDateInput();
              renderCalendar();
              updateSummary();
              if (bookedDay && calendarStatusEl) {
                calendarStatusEl.className = "font-label text-label-sm text-light-on-surface-variant";
                calendarStatusEl.textContent = "Esa fecha ya está ocupada. Elige otro día para continuar.";
                calendarStatusEl.classList.remove("hidden");
              }
            }; })(day, isBooked));
          }
          gridEl.appendChild(btn);
        }
        updateMonthNav();
      }

      function validateForm() {
        var nameVal = clientNameEl.value.trim();
        var emailVal = clientEmailEl.value.trim();
        var phoneDigits = clientPhoneEl.value.replace(/\D/g, "");
        var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);
        var extraValid = !needsExtraTime || extraHoursSelect.value !== "";
        return { isValid: nameVal.length >= 2 && emailValid && phoneDigits.length >= 7 && extraValid, nameVal: nameVal, emailVal: emailVal, phoneVal: clientPhoneEl.value.trim(), extraValid: extraValid };
      }

      function updateSummary() {
        var booked = getBookedDays(currentYear, currentMonthIndex);
        var isBooked = booked.indexOf(selectedDay) !== -1;
        var dateObj = new Date(currentYear, currentMonthIndex, selectedDay);
        var formattedDate = weekdayNames[dateObj.getDay()] + " " + selectedDay + " " + shortMonths[currentMonthIndex] + " " + currentYear;
        summaryDateEl.textContent = formattedDate;
        guestsLabelEl.textContent = selectedGuests === "+500" ? "+500 invitados" : selectedGuests + " invitados";
        var extraTimeText = needsExtraTime ? (extraHoursSelect.value ? extraHoursSelect.value : "Por definir") : "Sin tiempo extra";
        summaryExtraTimeEl.textContent = extraTimeText;
        summaryExtrasEl.textContent = selectedExtras.length > 0 ? selectedExtras.join(", ") : "Ninguno seleccionado";

        var check = validateForm();
        var notesVal = eventNotesEl.value.trim();
        var lines = [
          "Hola, quiero solicitar una cotización para Salón Campestre Rancho La Chula:",
          "- Fecha: " + formattedDate + (isBooked ? " (fecha ocupada)" : " (disponible)"),
          "- Nombre: " + (check.nameVal || ""),
          "- Correo: " + (check.emailVal || ""),
          "- Teléfono: " + (check.phoneVal || ""),
          "- Invitados: " + (selectedGuests === "+500" ? "+500" : selectedGuests),
          "- Duración base: 8 hrs de evento + 3 hrs de preparación",
          "- Tiempo extra: " + extraTimeText,
          "- Extras: " + (selectedExtras.length > 0 ? selectedExtras.join(", ") : "Ninguno")
        ];
        if (notesVal) lines.push("- Notas del evento: " + notesVal);
        whatsappCtaEl.href = "https://wa.me/522281276797?text=" + encodeURIComponent(lines.join("\n"));

        if (isBooked) {
          badgeEl.className = "inline-flex items-center gap-2 rounded-full bg-light-surface-container-high text-light-on-surface-variant px-3 py-1.5";
          iconEl.textContent = "event_busy";
          textEl.textContent = "Fecha ocupada";
          if (calendarStatusEl) {
            calendarStatusEl.className = "font-label text-label-sm text-light-on-surface-variant";
            calendarStatusEl.textContent = formattedDate + " no está disponible. Elige otra fecha.";
            calendarStatusEl.classList.remove("hidden");
          }
          whatsappCtaEl.setAttribute("aria-disabled", "true");
          whatsappCtaEl.classList.add("opacity-50", "pointer-events-none");
          whatsappLabelEl.textContent = "Fecha no disponible";
          validationHintEl.className = "font-label text-label-sm text-light-on-surface-variant flex items-center gap-1.5";
          validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">info</span><span>Selecciona una fecha disponible para continuar.</span>';
          return;
        }

        badgeEl.className = "inline-flex items-center gap-2 rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1.5";
        iconEl.textContent = "check_circle";
        textEl.textContent = "Disponible";
        if (calendarStatusEl) {
          calendarStatusEl.textContent = formattedDate;
          calendarStatusEl.className = "font-label text-label-sm text-light-on-surface-variant";
        }

        if (check.isValid) {
          whatsappCtaEl.setAttribute("target", "_blank");
          whatsappCtaEl.setAttribute("rel", "noopener noreferrer");
          whatsappCtaEl.setAttribute("aria-disabled", "false");
          whatsappCtaEl.classList.remove("opacity-50", "pointer-events-none");
          whatsappLabelEl.textContent = "Enviar cotización por WhatsApp";
          if (!quoteSent) {
            validationHintEl.className = "font-label text-label-sm text-light-secondary flex items-center gap-1.5";
            validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span><span>Datos completos. Ya puedes enviar tu cotización por WhatsApp.</span>';
          }
        } else {
          whatsappCtaEl.setAttribute("aria-disabled", "true");
          whatsappCtaEl.classList.add("opacity-50", "pointer-events-none");
          whatsappLabelEl.textContent = "Enviar cotización por WhatsApp";
          if (!quoteSent) {
            validationHintEl.className = "font-label text-label-sm text-light-on-surface-variant flex items-center gap-1.5";
            validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">info</span><span>Completa nombre, correo, teléfono y, si aplica, horas extra para habilitar el envío.</span>';
          }
        }
      }

      var sendingQuote = false;
      var quoteSent = false;
      whatsappCtaEl.addEventListener('click', function (e) {
        e.preventDefault();
        var check = validateForm();
        if (!check.isValid || sendingQuote || quoteSent) return;
        sendingQuote = true;
        whatsappCtaEl.classList.add('opacity-50', 'pointer-events-none');
        whatsappCtaEl.setAttribute('aria-disabled', 'true');
        whatsappLabelEl.textContent = 'Enviando solicitud...';

        var booked = getBookedDays(currentYear, currentMonthIndex);
        var isBooked = booked.indexOf(selectedDay) !== -1;
        var dateObj = new Date(currentYear, currentMonthIndex, selectedDay);
        var formattedDate = weekdayNames[dateObj.getDay()] + " " + selectedDay + " " + shortMonths[currentMonthIndex] + " " + currentYear;
        var extraTimeText = needsExtraTime ? (extraHoursSelect.value ? extraHoursSelect.value : "Por definir") : "Sin tiempo extra";
        var payload = {
          fecha: formattedDate,
          fecha_iso: dateInputEl.value || '',
          nombre: clientNameEl.value.trim(),
          correo: clientEmailEl.value.trim(),
          telefono: clientPhoneEl.value.trim(),
          invitados: selectedGuests === "+500" ? "+500" : String(selectedGuests),
          tiempo_extra: extraTimeText,
          extras: selectedExtras.length > 0 ? selectedExtras.join(', ') : '',
          notas: eventNotesEl.value.trim(),
          disponibilidad: isBooked ? 'Ocupada (solicita cercanas)' : 'Disponible'
        };
        var waUrl = whatsappCtaEl.href;
        var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/cotizacion', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
          body: JSON.stringify(payload)
        }).then(function(res){ return res.json().catch(function(){ return {}; }).then(function(data){ return { ok: res.ok, data: data }; }); })
          .then(function(result){
            if (!result.ok || !result.data.ok) {
              var msg = (result.data && result.data.message) ? result.data.message : 'No se pudo enviar. Revisa tu conexión e inténtalo de nuevo.';
              sendingQuote = false;
              whatsappCtaEl.classList.remove('opacity-50', 'pointer-events-none');
              whatsappCtaEl.setAttribute('aria-disabled', 'false');
              whatsappLabelEl.textContent = isBooked ? 'Consultar fechas cercanas y cotizar' : 'Enviar cotización por WhatsApp';
              validationHintEl.className = "font-label text-[12px] leading-[16px] font-medium text-light-error flex items-center gap-1.5";
              validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px] text-light-error" aria-hidden="true">error</span><span></span>';
              validationHintEl.querySelector('span:last-child').textContent = msg;
              return;
            }
            quoteSent = true;
            whatsappLabelEl.textContent = 'Solicitud enviada';
            validationHintEl.className = "font-label text-[12px] leading-[16px] font-medium text-light-secondary flex items-center gap-1.5";
            validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px] text-light-secondary" aria-hidden="true">check_circle</span><span>Tu solicitud fue enviada. Te mandamos una confirmación por correo y abrimos WhatsApp.</span>';
            if (waUrl && waUrl.indexOf('wa.me') !== -1) window.open(waUrl, '_blank');
          })
          .catch(function(){
            sendingQuote = false;
            whatsappCtaEl.classList.remove('opacity-50', 'pointer-events-none');
            whatsappCtaEl.setAttribute('aria-disabled', 'false');
            whatsappLabelEl.textContent = isBooked ? 'Consultar fechas cercanas y cotizar' : 'Enviar cotización por WhatsApp';
            validationHintEl.className = "font-label text-[12px] leading-[16px] font-medium text-light-error flex items-center gap-1.5";
            validationHintEl.innerHTML = '<span class="material-symbols-outlined text-[14px] text-light-error" aria-hidden="true">error</span><span>No se pudo enviar. Revisa tu conexión e inténtalo de nuevo.</span>';
          });
      });

      var guestButtons = Array.prototype.slice.call(document.querySelectorAll('[data-guests]'));
      var extraChips = Array.prototype.slice.call(document.querySelectorAll('.extra-chip'));

      function setGuestSelection(value) {
        selectedGuests = value;
        guestButtons.forEach(function (btn) {
          var active = btn.getAttribute('data-guests') === value;
          btn.setAttribute('aria-pressed', active ? 'true' : 'false');
          btn.className = active
            ? 'guest-chip rounded-full bg-light-primary text-light-on-primary px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150'
            : 'guest-chip rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium hover:border-light-primary hover:bg-light-surface-container-low transition-colors duration-150';
          if (btn.getAttribute('data-guests') === '+500') {
            btn.className = active
              ? 'guest-chip sm:col-span-2 rounded-full bg-light-primary text-light-on-primary px-3 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150'
              : 'guest-chip sm:col-span-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-3 py-2 font-label text-[12px] leading-[16px] font-medium hover:border-light-primary hover:bg-light-surface-container-low transition-colors duration-150';
          }
        });
        updateSummary();
      }

      guestButtons.forEach(function (btn) {
        btn.addEventListener('click', function () { setGuestSelection(btn.getAttribute('data-guests')); });
      });

      function setExtraTime(value) {
        needsExtraTime = value;
        extraTimeNoBtn.setAttribute('aria-pressed', value ? 'false' : 'true');
        extraTimeYesBtn.setAttribute('aria-pressed', value ? 'true' : 'false');
        extraTimeNoBtn.className = !value
          ? 'extra-time-toggle rounded-full bg-light-primary text-light-on-primary px-4 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150'
          : 'extra-time-toggle rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2 font-label text-[12px] leading-[16px] font-medium hover:border-light-primary hover:bg-light-surface-container-low transition-colors duration-150';
        extraTimeYesBtn.className = value
          ? 'extra-time-toggle rounded-full bg-light-primary text-light-on-primary px-4 py-2 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150'
          : 'extra-time-toggle rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-4 py-2 font-label text-[12px] leading-[16px] font-medium hover:border-light-primary hover:bg-light-surface-container-low transition-colors duration-150';
        extraHoursWrapper.classList.toggle('hidden', !value);
        if (!value) extraHoursSelect.value = '';
        updateSummary();
      }

      extraTimeNoBtn.addEventListener('click', function(){ setExtraTime(false); });
      extraTimeYesBtn.addEventListener('click', function(){ setExtraTime(true); });
      extraHoursSelect.addEventListener('change', updateSummary);

      extraChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          var val = chip.getAttribute('data-extra');
          var idx = selectedExtras.indexOf(val);
          if (idx === -1) selectedExtras.push(val); else selectedExtras.splice(idx, 1);
          var active = selectedExtras.indexOf(val) !== -1;
          chip.setAttribute('aria-pressed', active ? 'true' : 'false');
          chip.className = active
            ? 'extra-chip rounded-xl border border-light-primary bg-light-primary text-light-on-primary p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150'
            : 'extra-chip rounded-xl border border-light-outline-variant bg-light-surface-container-low text-light-on-surface p-3 flex flex-col items-center gap-1.5 font-label text-[12px] leading-[16px] font-medium transition-colors duration-150 hover:border-light-primary';
          var icon = chip.querySelector('.material-symbols-outlined');
          if (icon) icon.className = active ? 'material-symbols-outlined text-title-lg text-light-on-primary' : 'material-symbols-outlined text-title-lg text-light-primary';
          updateSummary();
        });
      });

      [clientNameEl, clientEmailEl, clientPhoneEl, eventNotesEl].forEach(function (el) { el.addEventListener('input', updateSummary); });

      var prevMonthBtn = document.getElementById('prev-month-btn');
      var nextMonthBtn = document.getElementById('next-month-btn');

      function updateMonthNav() {
        if (!prevMonthBtn) return;
        var atCurrentMonth = (currentYear === today.getFullYear() && currentMonthIndex === today.getMonth());
        prevMonthBtn.disabled = atCurrentMonth;
        prevMonthBtn.classList.toggle('opacity-40', atCurrentMonth);
        prevMonthBtn.classList.toggle('cursor-not-allowed', atCurrentMonth);
      }

      if (prevMonthBtn) prevMonthBtn.addEventListener('click', function () {
        if (currentYear === today.getFullYear() && currentMonthIndex === today.getMonth()) return;
        currentMonthIndex -= 1;
        if (currentMonthIndex < 0) { currentMonthIndex = 11; currentYear -= 1; }
        selectedDay = 1;
        // si el mes mostrado es el actual, asegurar que el día no quede en pasado
        if (currentYear === today.getFullYear() && currentMonthIndex === today.getMonth() && selectedDay < today.getDate()) {
          selectedDay = today.getDate();
        }
        renderCalendar();
        updateSummary();
      });

      if (nextMonthBtn) nextMonthBtn.addEventListener('click', function () {
        currentMonthIndex += 1;
        if (currentMonthIndex > 11) { currentMonthIndex = 0; currentYear += 1; }
        selectedDay = 1;
        renderCalendar();
        updateSummary();
      });

      dateInputEl.addEventListener('change', function () {
        var v = dateInputEl.value;
        if (!/^\d{4}-\d{2}-\d{2}$/.test(v)) return;
        if (v < todayStr) { syncDateInput(); return; }
        var p = v.split('-');
        currentYear = parseInt(p[0],10);
        currentMonthIndex = parseInt(p[1],10) - 1;
        selectedDay = parseInt(p[2],10);
        renderCalendar();
        updateSummary();
      });

      // Apply guest from query param
      if (paramGuests) {
        var match = Array.prototype.find.call(guestButtons, function(b){ return b.getAttribute('data-guests') === paramGuests; });
        if (match) match.click();
      }

      // Si la fecha inicial cae en ocupada, mover a la siguiente disponible
      (function(){
        var ds0 = currentYear + "-" + pad2(currentMonthIndex + 1) + "-" + pad2(selectedDay);
        if (ds0 >= todayStr && getBookedDays(currentYear,currentMonthIndex).indexOf(selectedDay) !== -1) {
          for (var i=1;i<120;i++){ var cand=new Date(currentYear,currentMonthIndex,selectedDay+i); var cy=cand.getFullYear(),cm=cand.getMonth(),cd=cand.getDate(); var ds=cy+"-"+pad2(cm+1)+"-"+pad2(cd); if(ds<todayStr) continue; if(getBookedDays(cy,cm).indexOf(cd)===-1){ currentYear=cy; currentMonthIndex=cm; selectedDay=cd; break; } }
        }
      })();
      syncDateInput();
      renderCalendar();
      updateSummary();
    })();
  </script>

  <script>
    (function(){
      var btn=document.getElementById('mobile-menu-btn');
      var menu=document.getElementById('mobile-menu');
      if(!btn||!menu) return;
      btn.addEventListener('click', function(){
        var open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      menu.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', function(){ menu.classList.add('hidden'); btn.setAttribute('aria-expanded','false'); }); });
    })();
  </script>
@endpush
