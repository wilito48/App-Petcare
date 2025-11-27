(function ($) {
  "use strict";

  // Crea el backdrop para mobile
  const createBackdrop = () => {
    if ($('.sidebar-backdrop').length === 0) {
      $('body').append('<div class="sidebar-backdrop"></div>');
    }
  };

  // Toggle del sidebar (botón lateral y botón topbar)
  $("#sidebarToggle, #sidebarToggleTop").on('click', function (e) {
    e.preventDefault();
    $("body").toggleClass("sidebar-toggled");
    $(".sidebar").toggleClass("toggled");

    // Backdrop solo en móvil
    if ($(window).width() < 768) {
      $('.sidebar-backdrop').toggleClass('show');
    }

    // Si está en modo mini, cerrar cualquier colapso
    if ($(".sidebar").hasClass("toggled")) {
      $('.sidebar .collapse').collapse('hide');
    }
  });

  // Cerrar sidebar al hacer click en el backdrop
  $(document).on('click', '.sidebar-backdrop', function () {
    $("body").addClass("sidebar-toggled");
    $(".sidebar").addClass("toggled");
    $(this).removeClass('show');
  });

  // Cerrar sidebar cuando se hace click en un link normal (no colapsable) en móvil
  $(document).on('click', '.sidebar .nav-link', function () {
    if ($(window).width() < 768) {
      // Si el link abre un submenu (colapsable), no cerrar sidebar
      if ($(this).data('toggle') === 'collapse') {
        return;
      }

      // Enlaces normales: cerrar sidebar como offcanvas
      setTimeout(() => {
        $("body").addClass("sidebar-toggled");
        $(".sidebar").addClass("toggled");
        $('.sidebar-backdrop').removeClass('show');
      }, 150);
    }
  });

  // Cerrar menús abiertos y manejar estados al cambiar tamaño
  $(window).resize(function () {
    const width = $(window).width();

    if (width < 768) {
      // En móvil ocultamos cualquier colapso y el backdrop
      $('.sidebar .collapse').collapse('hide');
      $('.sidebar-backdrop').removeClass('show');

      // Auto-ocultar sidebar (estado inicial: cerrado)
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
    }

    // En pantallas muy pequeñas, aseguramos que el sidebar comience oculto
    if (width < 480 && !$(".sidebar").hasClass("toggled")) {
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
      $('.sidebar .collapse').collapse('hide');
    }

    // En desktop quitamos el backdrop (no se necesita offcanvas)
    if (width >= 768) {
      $('.sidebar-backdrop').removeClass('show');
      // No tocamos aquí .toggled, porque en desktop se usa para modo mini
    }
  });

  // Evitar que el content wrapper haga scroll cuando el mouse está sobre el sidebar (fixed-nav)
  $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function (e) {
    if ($(window).width() > 768) {
      var e0 = e.originalEvent,
        delta = e0.wheelDelta || -e0.detail;
      this.scrollTop += (delta < 0 ? 1 : -1) * 30;
      e.preventDefault();
    }
  });

  // Botón scroll-to-top aparece/desaparece
  $(document).on('scroll', function () {
    var scrollDistance = $(this).scrollTop();
    if (scrollDistance > 100) {
      $('.scroll-to-top').fadeIn();
    } else {
      $('.scroll-to-top').fadeOut();
    }
  });

  // Scroll suave al top usando jQuery easing
  $(document).on('click', 'a.scroll-to-top', function (e) {
    var $anchor = $(this);
    $('html, body').stop().animate({
      scrollTop: ($($anchor.attr('href')).offset().top)
    }, 1000, 'easeInOutExpo');
    e.preventDefault();
  });

  // Inicialización
  $(document).ready(function () {
    createBackdrop();

    // Estado inicial en móvil: sidebar cerrado (offcanvas a la izquierda)
    if ($(window).width() < 768) {
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
    }
  });

})(jQuery);
