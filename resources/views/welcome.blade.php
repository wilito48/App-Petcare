<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Petcare</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}" type="image/jpeg">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

        <!-- Vendor CSS -->
        <link href="{{ asset('landing/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <link href="{{ asset('landing/aos/aos.css') }}" rel="stylesheet">
        <link href="{{ asset('landing/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

        <!-- Main CSS -->
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    </head>

    <body>
<!-- ======= Header ======= -->
<header id="header" class="header fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
        <a href="#hero" class="logo d-flex align-items-center">
            <img src="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}"
                 alt="Logo empresa"
                 style="max-height:50px;">
        </a>

        <nav id="navbar" class="navbar">

            <!-- SIDEBAR LATERAL -->
            <div class="sidebar-menu">
                <ul>
                    <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
                    <li><a class="nav-link scrollto" href="#about">Quienes Somos</a></li>
                    <li><a class="nav-link scrollto" href="#services">Servicios</a></li>
                    <li><a class="nav-link scrollto" href="#contact">Contáctanos</a></li>

                    @if (Route::has('login'))
                        @auth
                            <li><a class="getstarted scrollto" href="{{ url('/dashboard') }}">Inicio</a></li>
                        @else
                            <li><a class="getstarted scrollto" href="{{ route('login') }}">Log in</a></li>
                        @endauth
                    @endif
                </ul>
            </div><!-- end sidebar-menu -->

            <!-- ICONO HAMBURGUESA (FUERA del sidebar) -->
            <i class="bi bi-list mobile-nav-toggle"></i>

        </nav><!-- .navbar -->

    </div>
</header><!-- End Header -->


        <!-- ======= Hero Section ======= -->
        <section id="hero" class="hero d-flex align-items-center position-relative">
            <!-- Background Shapes -->
            <div class="hero-shape">
                <div class="shape-1"></div>
                <div class="shape-2"></div>
                <div class="shape-3"></div>
            </div>

            <!-- Hero Slider -->
            <div class="hero-slider swiper">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide" style="background-image: url('{{ asset('img/hero-bg-1.jpeg') }}');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6" data-aos="fade-up">
                                    <h1 class="display-4 fw-bold mb-4">Cuidado profesional para tus mascotas</h1>
                                    <p class="lead mb-4">
                                        En Petcare ofrecemos los mejores servicios veterinarios con el mayor amor y dedicación.
                                        Tu mascota merece lo mejor.
                                    </p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="#contact" class="btn btn-primary btn-lg px-4">
                                            <i class="bi bi-calendar-check me-2"></i>Agendar Cita
                                        </a>
                                        <a href="#services" class="btn btn-outline-light btn-lg px-4">
                                            Nuestros Servicios <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide" style="background-image: url('{{ asset('img/hero-bg-2.jpg') }}');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                                    <h1 class="display-4 fw-bold mb-4">Adopta un amigo fiel</h1>
                                    <p class="lead mb-4">Conoce a nuestros peludos en adopción y dales un hogar lleno de amor.</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="#adoption" class="btn btn-primary btn-lg px-4">
                                            <i class="bi bi-heart-fill me-2"></i>Ver Mascotas
                                        </a>
                                        <a href="#contact" class="btn btn-outline-light btn-lg px-4">
                                            Contáctanos <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slider Controls -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>

            <!-- Floating Elements -->
            <div class="floating-elements">
                <div class="element element-1" data-aos="fade-up" data-aos-delay="300">
                    <i class="bi bi-heart-pulse"></i>
                    <span>Cuidado<br>Especializado</span>
                </div>
                <div class="element element-2" data-aos="fade-up" data-aos-delay="500">
                    <i class="bi bi-shield-check"></i>
                    <span>Profesionales<br>Certificados</span>
                </div>
            </div>

            <!-- Scroll Down Button -->
            <a href="#about" class="scroll-down" data-aos="fade-up" data-aos-delay="700">
                <i class="bi bi-chevron-double-down"></i>
            </a>
        </section><!-- End Hero -->

        <main id="main">
            <!-- ======= About Section ======= -->
            <section id="about" class="about">
                <div class="container" data-aos="fade-up">
                    <div class="row gx-0">
                        <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                            <div class="content">
                                <h3 class="section-subtitle">Quiénes Somos</h3>
                                <h2 class="section-title">Somos una clínica veterinaria donde atendemos todo tipo de animales.</h2>
                                <p class="about-text">
                                    En <span class="highlight">Petcare</span> puede atender a sus animales con toda la confianza de que recibirá la mejor atención.
                                    Nuestro equipo de profesionales certificados está comprometido con el bienestar de sus mascotas.
                                </p>
                                <p class="about-text">
                                    Además, ofrecemos un programa de adopción responsable donde podrá encontrar a su compañero ideal entre nuestras mascotas rescatadas.
                                </p>
                                <div class="about-features">
                                    <div class="feature-item">
                                        <i class="bi bi-heart-pulse"></i>
                                        <span>Atención 24/7</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-shield-check"></i>
                                        <span>Profesionales certificados</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-house-heart"></i>
                                        <span>Adopciones responsables</span>
                                    </div>
                                </div>
                                <div class="text-center text-lg-start mt-4">
                                    <a href="#contact" class="btn-visit-us">
                                        <span>Visítanos</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
                            <div class="about-image-container">
                                <img src="{{ asset('img/about-vet.jpg') }}" class="img-fluid about-main-img" alt="Veterinario con mascota">
                                <div class="about-experience">
                                    <span class="experience-years">10+</span>
                                    <span class="experience-text">Años de<br>Experiencia</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section><!-- End About Section -->

            <!-- ======= Services Section ======= -->
            <section id="services" class="services">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h3 class="section-subtitle">Nuestros Servicios</h3>
                        <h2 class="section-title">Excelencia en el cuidado de tus mascotas</h2>
                        <p class="section-description">
                            Ofrecemos los mejores servicios veterinarios con un trato cálido y profesional para el bienestar de tus mascotas.
                        </p>
                    </header>

                    <div class="row gy-4">
                        <!-- Service 1 -->
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-card">
                                <div class="service-icon">
                                    <i class="bi bi-heart-pulse"></i>
                                </div>
                                <h3>Adopción Responsable</h3>
                                <p>Encuentra a tu compañero ideal entre nuestros animales rescatados. Cada adopción incluye:</p>
                                <ul class="service-features">
                                    <li><i class="bi bi-check-circle"></i> Desparasitación</li>
                                    <li><i class="bi bi-check-circle"></i> Vacunas al día</li>
                                    <li><i class="bi bi-check-circle"></i> Esterilización</li>
                                </ul>
                                <a href="#contact" class="service-btn">
                                    <span>Conocer más</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Service 2 -->
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-card featured">
                                <div class="service-badge">Popular</div>
                                <div class="service-icon">
                                    <i class="bi bi-cart-plus"></i>
                                </div>
                                <h3>Tienda en Línea</h3>
                                <p>Todo lo que necesitas para el cuidado de tu mascota en un solo lugar:</p>
                                <ul class="service-features">
                                    <li><i class="bi bi-check-circle"></i> Alimento premium</li>
                                    <li><i class="bi bi-check-circle"></i> Juguetes y accesorios</li>
                                    <li><i class="bi bi-check-circle"></i> Medicamentos</li>
                                </ul>
                                <a href="#contact" class="service-btn">
                                    <span>Ver productos</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Service 3 -->
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="service-card">
                                <div class="service-icon">
                                    <i class="bi bi-clipboard2-pulse"></i>
                                </div>
                                <h3>Historial Clínico</h3>
                                <p>Mantén un control completo de la salud de tu mascota:</p>
                                <ul class="service-features">
                                    <li><i class="bi bi-check-circle"></i> Vacunas y desparasitaciones</li>
                                    <li><i class="bi bi-check-circle"></i> Tratamientos médicos</li>
                                    <li><i class="bi bi-check-circle"></i> Recordatorios automáticos</li>
                                </ul>
                                <a href="#contact" class="service-btn">
                                    <span>Iniciar registro</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
                        <a href="#contact" class="btn-primary">
                            <span>Agendar cita</span>
                            <i class="bi bi-calendar-check"></i>
                        </a>
                    </div>
                </div>
            </section><!-- End Services Section -->

            <!-- ======= Contact Section ======= -->
            <section id="contact" class="contact">
                <div class="container" data-aos="fade-up">
                    <header class="section-header">
                        <h3 class="section-subtitle">Contáctanos</h3>
                        <h2 class="section-title">¿En qué podemos ayudarte hoy?</h2>
                        <p class="section-description">
                            Estamos aquí para responder todas tus preguntas y brindarte la mejor atención para tu mascota.
                        </p>
                    </header>

                    <div class="row gy-4">
                        <!-- Contact Info -->
                        <div class="col-lg-5">
                            <div class="contact-info">
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div class="info-content">
                                        <h4>Dirección</h4>
                                        <p>Av. Javier Prado Este 999,<br>San Isidro, Lima.</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <div class="info-content">
                                        <h4>Llámanos</h4>
                                        <p>+51 955541002</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <div class="info-content">
                                        <h4>Email</h4>
                                        <p>Petcare@contacto.com</p>
                                        <p>contacto@petcare.com</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <div class="info-content">
                                        <h4>Horario de Atención</h4>
                                        <p>Lunes a Viernes: 9:00 AM - 5:00 PM</p>
                                        <p>Sábados: 9:00 AM - 2:00 PM</p>
                                    </div>
                                </div>

                                <div class="social-links mt-4">
                                    <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                                    <a href="#" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="col-lg-7">
                            <form action="forms/contact.php" method="post" class="contact-form">
                                <div class="row gy-4">
                                    <div class="col-md-6">
                                        <input type="text" name="name" class="form-control" placeholder="Tu Nombre" required>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="email" class="form-control" name="email" placeholder="Tu Email" required>
                                    </div>

                                    <div class="col-md-12">
                                        <input type="text" class="form-control" name="subject" placeholder="Asunto" required>
                                    </div>

                                    <div class="col-md-12">
                                        <select class="form-select" name="service" required>
                                            <option value="">Selecciona un servicio</option>
                                            <option value="Adopción">Adopción</option>
                                            <option value="Tienda">Tienda en Línea</option>
                                            <option value="Consulta">Consulta Veterinaria</option>
                                            <option value="Estética">Estética Canina</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <textarea class="form-control" name="message" rows="6" placeholder="Mensaje" required></textarea>
                                    </div>

                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn-send-message">
                                            <span>Enviar Mensaje</span>
                                            <i class="bi bi-send"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="map-container mt-5" data-aos="fade-up" data-aos-delay="100">
                        <div class="map-header">
                            <h4>Nuestra Ubicación</h4>
                            <p>Visítanos en nuestra clínica</p>
                        </div>
                        <div class="map-iframe">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3901.272585010136!2d-77.0334469241703!3d-12.092365941649103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105c5f7b1a1e8d5%3A0x1b8e4f1c1b6b9b0a!2sAv.%20Javier%20Prado%20Este%20999%2C%20San%20Isidro%2015076!5e0!3m2!1ses-419!2spe!4v1633024000000!5m2!1ses-419!2spe" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </section><!-- End Contact Section -->
        </main><!-- End #main -->

        <!-- ======= Footer ======= -->
        <footer id="footer" class="footer">
            <div class="footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <a href="#hero" class="footer-logo">
                                <img src="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}" alt="Dr. Pet" class="img-fluid">
                            </a>
                            <p class="footer-description">Cuidando a tus mascotas con amor y profesionalismo</p>

                            <div class="footer-social mt-4">
                                <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                                <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
                            </div>

                            <div class="footer-links mt-4">
                                <a href="#hero" class="footer-link">Inicio</a>
                                <span class="mx-3 text-muted">|</span>
                                <a href="#about" class="footer-link">Nosotros</a>
                                <span class="mx-3 text-muted">|</span>
                                <a href="#services" class="footer-link">Servicios</a>
                                <span class="mx-3 text-muted">|</span>
                                <a href="#contact" class="footer-link">Contacto</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <p class="mb-0">&copy; {{ date('Y') }} Dr. Pet. Todos los derechos reservados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer><!-- End Footer -->

        <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
            <i class="bi bi-arrow-up"></i>
        </a>

        <!-- Vendor JS -->
        <script src="{{ asset('landing/bootstrap/js/bootstrap.bundle.js') }}"></script>
        <script src="{{ asset('landing/aos/aos.js') }}"></script>
        <script src="{{ asset('landing/php-email-form/validate.js') }}"></script>
        <script src="{{ asset('landing/swiper/swiper-bundle.min.js') }}"></script>
        <script src="{{ asset('landing/purecounter/purecounter.js') }}"></script>
        <script src="{{ asset('landing/isotope-layout/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('landing/glightbox/js/glightbox.min.js') }}"></script>

        <!-- Template Main JS -->
        <script src="{{ asset('js/main.js') }}"></script>
    </body>
</html>
