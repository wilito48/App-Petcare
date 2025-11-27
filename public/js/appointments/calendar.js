document.addEventListener('DOMContentLoaded', function () {
  var calendarEl = document.getElementById('calendar');
  if (!calendarEl) return;

  // ===== Origen de datos: incrustado (data-events) o remoto (data-endpoint) =====
  var embeddedJson = calendarEl.dataset.events || '[]';
  var endpoint = calendarEl.dataset.endpoint || null;

  // ===== Normalizador de estado: BD/ES/EN -> UI =====
  function normalizeStatus(input) {
    var raw =
      (input && input.extendedProps && (input.extendedProps.status || input.extendedProps.estado)) ||
      input?.status || input?.estado || '';
    if (typeof raw !== 'string') return '';
    var s = raw.trim().toUpperCase();

    switch (s) {
      // Español BD
      case 'PENDIENTE': return 'pending';
      case 'CONFIRMADA': return 'confirmed';
      case 'EN_CONSULTA': return 'in_consultation';
      case 'COMPLETADA': return 'completed';
      case 'CANCELADA':
      case 'CANCELADA_ADMIN':
      case 'CANCELADA_VET':
      case 'CANCELADA_CLIENTE': return 'cancelled';
      case 'NO_SHOW': return 'no_show';
      // Inglés
      case 'PENDING': return 'pending';
      case 'CONFIRMED': return 'confirmed';
      case 'IN_CONSULTATION': return 'in_consultation';
      case 'COMPLETED': return 'completed';
      case 'CANCELLED': return 'cancelled';
      default: return '';
    }
  }

  // ===== Parse seguro de eventos incrustados =====
  function parseEmbedded(jsonStr) {
    try {
      var arr = JSON.parse(jsonStr || '[]');
      if (!Array.isArray(arr)) return [];
      return arr.map(function (e) {
        var st = normalizeStatus(e);
        e.extendedProps = Object.assign({}, e.extendedProps || {}, { status: st });
        return e;
      });
    } catch (e) {
      console.error('Error al parsear los eventos incrustados:', e);
      return [];
    }
  }

  // ===== Config base FullCalendar =====
  var baseOptions = {
    initialView: 'dayGridMonth',
    locale: 'es',
    timeZone: 'local',
    stickyHeaderDates: true,
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día', list: 'Lista' },
    nowIndicator: true,
    eventDisplay: 'block',
    height: 'auto',
    expandRows: true,
    dayMaxEvents: true,
    eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: false },

    // Click navega al show
    eventClick: function (info) {
      if (info.event.url) {
        window.location.href = info.event.url;
        info.jsEvent.preventDefault();
      }
    },

    // Clase CSS por estado (coincide con tu CSS .evt-*)
    eventClassNames: function (arg) {
      var st = normalizeStatus(arg.event);
      switch (st) {
        case 'confirmed':        return ['evt-confirmed'];
        case 'pending':          return ['evt-pending'];
        case 'cancelled':        return ['evt-cancelled'];
        case 'completed':        return ['evt-completed'];
        case 'in_consultation':  return ['evt-in-consultation'];
        case 'no_show':          return ['evt-no-show'];
        default:                 return [];
      }
    },

    // Tooltip nativo simple
    eventDidMount: function (info) {
      var tt = info.event.title || '';
      if (info.timeText) tt += (tt ? ' • ' : '') + info.timeText;
      if (tt) info.el.setAttribute('title', tt);
    }
  };

  // ===== Instanciación con la fuente de datos =====
  var calendar;

  if (endpoint) {
    // Carga remota vía endpoint (por si mañana usas data-endpoint en el div)
    calendar = new FullCalendar.Calendar(calendarEl, Object.assign({}, baseOptions, {
      events: function (fetchInfo, success, failure) {
        fetch(endpoint)
          .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
          .then(function (arr) {
            if (!Array.isArray(arr)) return success([]);
            var norm = arr.map(function (e) {
              var st = normalizeStatus(e);
              e.extendedProps = Object.assign({}, e.extendedProps || {}, { status: st });
              return e;
            });
            success(norm);
          })
          .catch(function (err) {
            console.error('Error cargando eventos desde endpoint:', err);
            failure(err);
          });
      }
    }));
  } else {
    // Carga embebida desde data-events del Blade
    var events = parseEmbedded(embeddedJson);
    calendar = new FullCalendar.Calendar(calendarEl, Object.assign({}, baseOptions, { events: events }));
  }

  calendar.render();
});
