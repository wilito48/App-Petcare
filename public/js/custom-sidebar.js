(function ($) {
    "use strict";

    // Crea el backdrop para mobile si no existe
    const createBackdrop = () => {
        if ($('.sidebar-backdrop').length === 0) {
            $('body').append('<div class="sidebar-backdrop"></div>');
        }
    };

    const initSidebar = () => {
        // 🔴 Muy importante:
        // Quitar los handlers que agregó SB Admin 2 a estos botones
        $("#sidebarToggle, #sidebarToggleTop").off('click');

        // Ahora sí, añadimos NUESTRA lógica de toggle
        $("#sidebarToggle, #sidebarToggleTop").on('click', function (e) {
            e.preventDefault();

            $("body").toggleClass("sidebar-toggled");
            $(".sidebar").toggleClass("toggled");

            // Backdrop solo en móvil
            if ($(window).width() < 768) {
                $('.sidebar-backdrop').toggleClass('show');
            }

            // Si está en modo mini/toggled, cerramos colapsables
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

        // Cerrar sidebar cuando se hace click en un link NORMAL en móvil
        $(document).on('click', '.sidebar .nav-link', function () {
            if ($(window).width() < 768) {
                // Si el link abre un submenu (colapsable), no cerramos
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

        // Manejo en resize
        $(window).on('resize.sidebar', function () {
            const width = $(window).width();

            if (width < 768) {
                // En móvil ocultamos colapsables y el backdrop, y dejamos sidebar cerrado
                $('.sidebar .collapse').collapse('hide');
                $('.sidebar-backdrop').removeClass('show');
                $("body").addClass("sidebar-toggled");
                $(".sidebar").addClass("toggled");
            }

            if (width >= 768) {
                // En desktop no usamos backdrop tipo overlay
                $('.sidebar-backdrop').removeClass('show');
                // En desktop .toggled = modo mini, así que no lo tocamos aquí
            }
        });
    };

    // Scroll en sidebar con fixed-nav (igual que SB Admin)
    const initFixedNavScroll = () => {
        $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function (e) {
            if ($(window).width() > 768) {
                var e0 = e.originalEvent,
                    delta = e0.wheelDelta || -e0.detail;
                this.scrollTop += (delta < 0 ? 1 : -1) * 30;
                e.preventDefault();
            }
        });
    };

    // Botón scroll-to-top
    const initScrollToTop = () => {
        $(document).on('scroll', function () {
            var scrollDistance = $(this).scrollTop();
            if (scrollDistance > 100) {
                $('.scroll-to-top').fadeIn();
            } else {
                $('.scroll-to-top').fadeOut();
            }
        });

        $(document).on('click', 'a.scroll-to-top', function (e) {
            var $anchor = $(this);
            $('html, body').stop().animate({
                scrollTop: ($($anchor.attr('href')).offset().top)
            }, 1000, 'easeInOutExpo');
            e.preventDefault();
        });
    };

    // Inicialización general
    $(document).ready(function () {
        createBackdrop();
        initSidebar();
        initFixedNavScroll();
        initScrollToTop();

        // Estado inicial en móvil: sidebar cerrado (offcanvas a la izquierda)
        if ($(window).width() < 768) {
            $("body").addClass("sidebar-toggled");
            $(".sidebar").addClass("toggled");
        }
    });

})(jQuery);
