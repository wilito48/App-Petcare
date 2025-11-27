(function () {
  "use strict";

  /*------------------------------
   * Helpers
   *------------------------------*/
  const select = (el, all = false) => {
    el = el.trim();
    return all ? [...document.querySelectorAll(el)] : document.querySelector(el);
  };

  const on = (type, el, listener, all = false) => {
    const elements = select(el, all);
    if (!elements) return;

    if (all) {
      elements.forEach(e => e.addEventListener(type, listener));
    } else {
      elements.addEventListener(type, listener);
    }
  };

  /*------------------------------
   * Navbar links active on scroll
   *------------------------------*/
  const navbarlinks = select('#navbar .scrollto', true);

  const navbarlinksActive = () => {
    let position = window.scrollY + 200;

    navbarlinks.forEach(navbarlink => {
      if (!navbarlink.hash) return;
      let section = select(navbarlink.hash);
      if (!section) return;

      if (
        position >= section.offsetTop &&
        position <= (section.offsetTop + section.offsetHeight)
      ) {
        navbarlink.classList.add('active');
      } else {
        navbarlink.classList.remove('active');
      }
    });
  };

  /*------------------------------
   * Scroll con offset del header
   *------------------------------*/
  const scrollto = (el) => {
    let header = select('#header');
    if (!header) return;

    let offset = header.offsetHeight;

    if (!header.classList.contains('header-scrolled')) {
      offset -= 10;
    }

    let target = select(el);
    if (!target) return;

    let elementPos = target.offsetTop;
    window.scrollTo({
      top: elementPos - offset,
      behavior: 'smooth'
    });
  };

  /*------------------------------
   * Header scrolled
   *------------------------------*/
  const selectHeader = select('#header');
  const headerScrolled = () => {
    if (!selectHeader) return;
    if (window.scrollY > 100) {
      selectHeader.classList.add('header-scrolled');
    } else {
      selectHeader.classList.remove('header-scrolled');
    }
  };

  /*------------------------------
   * Back to top button
   *------------------------------*/
  const backtotop = select('.back-to-top');
  const toggleBacktotop = () => {
    if (!backtotop) return;
    if (window.scrollY > 100) {
      backtotop.classList.add('active');
    } else {
      backtotop.classList.remove('active');
    }
  };

  /*------------------------------
   * Mobile nav toggle (ÚNICO handler)
   *------------------------------*/
  on('click', '.mobile-nav-toggle', function () {
    const navbar = select('#navbar');
    const sidebar = select('#navbar .sidebar-menu');
    if (!navbar) return;

    navbar.classList.toggle('navbar-mobile');
    this.classList.toggle('bi-list');
    this.classList.toggle('bi-x');

    if (sidebar) {
      sidebar.classList.toggle('show');
    }
  });

  /*------------------------------
   * Scrollto links (.scrollto)
   *------------------------------*/
  on('click', '.scrollto', function (e) {
    if (!this.hash) return;

    const target = select(this.hash);
    if (!target) return;

    e.preventDefault();

    // Si el menú móvil está abierto, cerrarlo
    const navbar = select('#navbar');
    const sidebar = select('#navbar .sidebar-menu');
    const navbarToggle = select('.mobile-nav-toggle');

    if (navbar && navbar.classList.contains('navbar-mobile')) {
      navbar.classList.remove('navbar-mobile');
      if (sidebar) sidebar.classList.remove('show');
      if (navbarToggle) {
        navbarToggle.classList.add('bi-list');
        navbarToggle.classList.remove('bi-x');
      }
    }

    scrollto(this.hash);
  }, true);

  /*------------------------------
   * Scroll con hash al cargar
   *------------------------------*/
  window.addEventListener('load', () => {
    if (window.location.hash && select(window.location.hash)) {
      scrollto(window.location.hash);
    }

    // Ejecutar estado inicial
    navbarlinksActive();
    headerScrolled();
    toggleBacktotop();
  });

  /*------------------------------
   * Un solo listener de scroll
   *------------------------------*/
  window.addEventListener('scroll', () => {
    navbarlinksActive();
    headerScrolled();
    toggleBacktotop();
  });

  /*------------------------------
   * Hero Slider (Swiper)
   *------------------------------*/
  const heroSliderEl = select('.hero-slider');
  if (heroSliderEl && typeof Swiper !== 'undefined') {
    new Swiper('.hero-slider', {
      speed: 600,
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false
      },
      pagination: {
        el: '.hero-slider .swiper-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.hero-slider .swiper-button-next',
        prevEl: '.hero-slider .swiper-button-prev'
      }
    });
  }

  /*------------------------------
   * AOS (Animate On Scroll)
   *------------------------------*/
  if (typeof AOS !== 'undefined') {
    window.addEventListener('load', () => {
      AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true,
        mirror: false
      });
    });
  }

})();
