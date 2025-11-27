/*! petList.js — robusto contra re-init de DataTables + draw hooks */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  function setPageTitle() {
    try { document.title = 'Mascotas | Petcare'; } catch { }
  }

  function initTooltips(ctx = document) {
    const sel = '[data-toggle="tooltip"], [data-tooltip-modal]';
    // Bootstrap 5
    if (window.bootstrap && bootstrap.Tooltip) {
      $$(sel, ctx).forEach(el => { try { new bootstrap.Tooltip(el); } catch { } });
      return;
    }
    // Bootstrap 4
    if (window.jQuery && typeof jQuery.fn.tooltip === 'function') {
      try { jQuery(sel, ctx).tooltip(); } catch { }
    }
  }

  function autoDismissAlerts() {
    const al = $('.alert.alert-success[role="alert"]');
    if (!al) return;
    const close = () => {
      if (window.bootstrap && bootstrap.Alert) {
        try { bootstrap.Alert.getOrCreateInstance(al).close(); return; } catch { }
      }
      if (window.jQuery && typeof jQuery.fn.alert === 'function') {
        try { jQuery(al).alert('close'); return; } catch { }
      }
      al.style.transition = 'opacity .25s ease';
      al.style.opacity = '0';
      setTimeout(() => al.remove(), 250);
    };
    setTimeout(close, 4000);
  }

  function imageFallback(ctx = document) {
    const def = (window.assetDefaultPet || '/img/PetAvatarDefault.png');
    $$('.pet-avatar', ctx).forEach(img => {
      img.addEventListener('error', () => {
        img.onerror = null;
        img.src = def;
      });
    });
  }

  /** Inicializa DataTable evitando re-init y rehidrata en cada draw */
  function initDataTable() {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    const $table = jQuery('#table');
    if (!$table.length) return;

    // Si ya existe, destruye para evitar el warning de re-init
    if (jQuery.fn.DataTable.isDataTable('#table')) {
      $table.DataTable().destroy();
      // Limpieza ligera
      $table.find('thead th, tfoot th').removeAttr('style aria-sort');
      $table.removeClass('dataTable');
    }

    const dt = $table.DataTable({
      processing: false,
      serverSide: false,
      stateSave: true,
      pageLength: 10,
      lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
      // Con ID como primera columna, "Nombre" ahora es índice 2
      order: [[2, 'asc']],
      columnDefs: [
        { targets: 1, orderable: false, searchable: false },  // Foto
        { targets: 15, orderable: false, searchable: false },  // Acciones
        { targets: [1, 12, 15], className: 'text-center' }      // Foto, Sexo, Acciones
      ],
      language: {
        decimal: ",", thousands: ".",
        processing: "Procesando...", search: "Buscar:",
        lengthMenu: "Mostrar _MENU_ registros",
        info: "Mostrando _START_ a _END_ de _TOTAL_",
        infoEmpty: "Mostrando 0 a 0 de 0",
        infoFiltered: "(filtrado de _MAX_ totales)",
        loadingRecords: "Cargando...", zeroRecords: "No se encontraron resultados",
        emptyTable: "Sin datos disponibles",
        paginate: { first: "Primero", previous: "Anterior", next: "Siguiente", last: "Último" },
        aria: { sortAscending: ": activar para ordenar ascendente", sortDescending: ": activar para ordenar descendente" }
      },
      initComplete: function () {
        const $filter = jQuery('#table_filter input[type=search]');
        if ($filter.length) $filter.attr('placeholder', 'Buscar mascota, raza, dueño...');
        jQuery('.dataTables_length select').addClass('form-select form-select-sm');
        jQuery('.dataTables_filter input').addClass('form-control form-control-sm');
      }
    });

    // Filtros personalizados
    jQuery('#filterEspecie').on('change', function () {
      dt.column(5).search(this.value).draw(); // Columna 5: Especie
    });

    jQuery('#filterSexo').on('change', function () {
      dt.column(12).search(this.value).draw(); // Columna 12: Sexo
    });

    jQuery('#filterVacunas').on('change', function () {
      dt.column(9).search(this.value).draw(); // Columna 9: Vacunas
    });

    jQuery('#filterEsterilizado').on('change', function () {
      dt.column(10).search(this.value).draw(); // Columna 10: Info ML (esterilizado)
    });

    jQuery('#filterEstado').on('change', function () {
      dt.column(14).search(this.value).draw(); // Columna 14: Estado
    });

    // Reaplicar tooltips y fallback de imágenes en cada redibujo (paginación, orden, etc.)
    $table.on('draw.dt', function () {
      initTooltips($table[0]);
      imageFallback($table[0]);
    });
  }

  // Si hubo errores de validación dentro de un modal de borrar, abrirlo
  function openDeleteModalIfErrors(ctx = document) {
    const errorInModal = $('.modal .text-danger', ctx);
    if (!errorInModal) return;
    const modal = errorInModal.closest('.modal');
    if (!modal) return;

    if (window.bootstrap && bootstrap.Modal) {
      try { new bootstrap.Modal(modal).show(); return; } catch { }
    }
    if (window.jQuery && typeof jQuery.fn.modal === 'function') {
      try { jQuery(modal).modal('show'); return; } catch { }
    }
    // Fallback visual
    modal.style.display = 'block';
    modal.classList.add('show');
  }

  // Autofocus en el campo de contraseña al abrir cualquier modal (BS5 seguro; BS4 inofensivo)
  document.addEventListener('shown.bs.modal', (e) => {
    const input = e.target.querySelector('input[type="password"]');
    if (input) setTimeout(() => input.focus(), 80);
  });

  /** Hook común para carga normal y SPA */
  function hydrate(context = document) {
    setPageTitle();
    initTooltips(context);
    autoDismissAlerts();
    imageFallback(context);
    initDataTable();
    openDeleteModalIfErrors(context);
  }

  // Carga normal
  document.addEventListener('DOMContentLoaded', () => hydrate());

  // Turbo (Hotwire/Turbolinks)
  document.addEventListener('turbo:load', () => hydrate());
  document.addEventListener('turbolinks:load', () => hydrate());

  // Livewire v3 (navegación)
  document.addEventListener('livewire:navigated', () => hydrate());

  // Alpine morph / inercia de contenido (si lo usas)
  document.addEventListener('alpine:init', () => hydrate());
})();
