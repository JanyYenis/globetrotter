<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turismo Premium - Descubre el mundo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('build/img/logo_mini.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Custom CSS -->
    @vite(['resources/css/styles.css', 'resources/js/main.js'])
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="{{ asset('build/img/logo_blanco_mini.png') }}" width="20%">
                Turismo Premium
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#destinos">Destinos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#ofertas">Ofertas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonios">Testimonios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin') }}">
                            <i class="fas fa-user me-1"></i>Admin
                        </a>
                        {{-- <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-user me-1"></i>Iniciar Sesión
                        </a> --}}
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section">
        <div class="hero-carousel">
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="hero-slide" style="background: linear-gradient(rgba(26,188,156,0.3), rgba(10,61,98,0.7)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover">
                            <div class="container h-100">
                                <div class="row h-100 align-items-center">
                                    <div class="col-lg-8" data-aos="fade-up">
                                        <h1 class="display-3 fw-bold text-white mb-4">
                                            Descubre Destinos <span class="text-turquoise">Extraordinarios</span>
                                        </h1>
                                        <p class="lead text-white mb-5">
                                            Vive experiencias únicas con nuestros paquetes turísticos premium diseñados especialmente para ti.
                                        </p>
                                        <a href="#ofertas" class="btn btn-gradient btn-lg me-3">
                                            <i class="fas fa-search me-2"></i>Explorar Ofertas
                                        </a>
                                        <a href="#destinos" class="btn btn-outline-light btn-lg">
                                            <i class="fas fa-play me-2"></i>Ver Destinos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="hero-slide" style="background: linear-gradient(rgba(26,188,156,0.3), rgba(10,61,98,0.7)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80') center/cover">
                            <div class="container h-100">
                                <div class="row h-100 align-items-center">
                                    <div class="col-lg-8" data-aos="fade-up">
                                        <h1 class="display-3 fw-bold text-white mb-4">
                                            Experiencias <span class="text-turquoise">Premium</span>
                                        </h1>
                                        <p class="lead text-white mb-5">
                                            Hoteles 5 estrellas, tours exclusivos y servicios VIP te esperan en cada aventura.
                                        </p>
                                        <a href="#ofertas" class="btn btn-gradient btn-lg me-3">
                                            <i class="fas fa-star me-2"></i>Ver Ofertas VIP
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="hero-slide" style="background: linear-gradient(rgba(26,188,156,0.3), rgba(10,61,98,0.7)), url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover">
                            <div class="container h-100">
                                <div class="row h-100 align-items-center">
                                    <div class="col-lg-8" data-aos="fade-up">
                                        <h1 class="display-3 fw-bold text-white mb-4">
                                            Aventuras <span class="text-turquoise">Inolvidables</span>
                                        </h1>
                                        <p class="lead text-white mb-5">
                                            Desde playas paradisíacas hasta montañas majestuosas, cada destino es una nueva historia.
                                        </p>
                                        <a href="#destinos" class="btn btn-gradient btn-lg me-3">
                                            <i class="fas fa-compass me-2"></i>Planear Viaje
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ofertas Destacadas Section -->
    <section id="ofertas" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-dark-blue mb-3">
                    <i class="fas fa-fire text-turquoise me-3"></i>Ofertas Destacadas
                </h2>
                <p class="lead text-muted">Descubre nuestras mejores ofertas con descuentos especiales</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="offer-card">
                        <div class="offer-image">
                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Santorini Grecia">
                            <div class="offer-overlay">
                                <div class="offer-price">
                                    <span class="price-label">Desde</span>
                                    <span class="price-value">$1,299</span>
                                    <span class="price-period">por persona</span>
                                </div>
                            </div>
                        </div>
                        <div class="offer-content">
                            <div class="offer-header">
                                <h4 class="fw-bold text-dark-blue">Santorini Mágico</h4>
                                <div class="offer-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="ms-2">4.9</span>
                                </div>
                            </div>
                            <p class="text-muted mb-3">7 días en la isla más romántica de Grecia con hoteles 5 estrellas y tours privados.</p>
                            <div class="offer-features mb-4">
                                <span class="feature-tag"><i class="fas fa-plane me-1"></i>Vuelos incluidos</span>
                                <span class="feature-tag"><i class="fas fa-hotel me-1"></i>Hotel 5★</span>
                                <span class="feature-tag"><i class="fas fa-utensils me-1"></i>Media pensión</span>
                            </div>
                            <a href="{{ route('detalle', ['id' => 'santorini']) }}" class="btn btn-gradient w-100">
                                <i class="fas fa-eye me-2"></i>Ver Más
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="offer-card">
                        <div class="offer-image">
                            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Maldivas">
                            <div class="offer-overlay">
                                <div class="offer-price">
                                    <span class="price-label">Desde</span>
                                    <span class="price-value">$2,199</span>
                                    <span class="price-period">por persona</span>
                                </div>
                            </div>
                        </div>
                        <div class="offer-content">
                            <div class="offer-header">
                                <h4 class="fw-bold text-dark-blue">Maldivas Paradisíacas</h4>
                                <div class="offer-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="ms-2">5.0</span>
                                </div>
                            </div>
                            <p class="text-muted mb-3">10 días en villa sobre el agua con spa privado, snorkeling y cenas románticas.</p>
                            <div class="offer-features mb-4">
                                <span class="feature-tag"><i class="fas fa-water me-1"></i>Villa sobre agua</span>
                                <span class="feature-tag"><i class="fas fa-spa me-1"></i>Spa incluido</span>
                                <span class="feature-tag"><i class="fas fa-cocktail me-1"></i>Todo incluido</span>
                            </div>
                            <a href="{{ route('detalle', ['id' => 'maldivas']) }}" class="btn btn-gradient w-100">
                                <i class="fas fa-eye me-2"></i>Ver Más
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="offer-card">
                        <div class="offer-image">
                            <img src="https://images.unsplash.com/photo-1549144511-f099e773c147?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tokio Japón">
                            <div class="offer-overlay">
                                <div class="offer-price">
                                    <span class="price-label">Desde</span>
                                    <span class="price-value">$1,799</span>
                                    <span class="price-period">por persona</span>
                                </div>
                            </div>
                        </div>
                        <div class="offer-content">
                            <div class="offer-header">
                                <h4 class="fw-bold text-dark-blue">Tokio Moderno</h4>
                                <div class="offer-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="ms-2">4.8</span>
                                </div>
                            </div>
                            <p class="text-muted mb-3">8 días explorando la cultura japonesa con guía experto y experiencias gastronómicas.</p>
                            <div class="offer-features mb-4">
                                <span class="feature-tag"><i class="fas fa-user-tie me-1"></i>Guía experto</span>
                                <span class="feature-tag"><i class="fas fa-subway me-1"></i>JR Pass incluido</span>
                                <span class="feature-tag"><i class="fas fa-camera me-1"></i>Tours fotográficos</span>
                            </div>
                            <a href="{{ route('detalle', ['id' => 'tokio']) }}" class="btn btn-gradient w-100">
                                <i class="fas fa-eye me-2"></i>Ver Más
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinos Populares Section -->
    <section id="destinos" class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-dark-blue mb-3">
                    <i class="fas fa-globe-americas text-turquoise me-3"></i>Destinos Populares
                </h2>
                <p class="lead text-muted">Los lugares más visitados por nuestros clientes</p>
            </div>

            <div class="destinations-grid" data-aos="fade-up" data-aos-delay="100">
                <div class="destination-item large">
                    <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="París">
                    <div class="destination-overlay">
                        <h3>París</h3>
                        <p>La ciudad del amor</p>
                    </div>
                </div>
                <div class="destination-item">
                    <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Londres">
                    <div class="destination-overlay">
                        <h4>Londres</h4>
                        <p>Historia y modernidad</p>
                    </div>
                </div>
                <div class="destination-item">
                    <img src="https://images.unsplash.com/photo-1529260830199-42c24126f198?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Bali">
                    <div class="destination-overlay">
                        <h4>Bali</h4>
                        <p>Paraíso tropical</p>
                    </div>
                </div>
                <div class="destination-item">
                    <img src="https://es.spotblue.com/app/uploads/2023/08/why-is-Dubai-famous-for-tourism-1.jpg" alt="Dubai">
                    <div class="destination-overlay">
                        <h4>Dubái</h4>
                        <p>Lujo y aventura</p>
                    </div>
                </div>
                <div class="destination-item">
                    <img src="https://images.unsplash.com/photo-1540979388789-6cee28a1cdc9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Nueva York">
                    <div class="destination-overlay">
                        <h4>Nueva York</h4>
                        <p>La gran manzana</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios Section -->
    <section id="testimonios" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-dark-blue mb-3">
                    <i class="fas fa-heart text-turquoise me-3"></i>Lo que dicen nuestros clientes
                </h2>
                <p class="lead text-muted">Experiencias reales de viajeros felices</p>
            </div>

            <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-up" data-aos-delay="100">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="testimonial-card">
                                    <div class="testimonial-content">
                                        <div class="stars mb-3">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                        <p class="testimonial-text">"Increíble experiencia en Santorini. Todo fue perfecto desde el momento de la llegada hasta la despedida. Los hoteles, tours y atención al cliente superaron nuestras expectativas."</p>
                                        <div class="testimonial-author">
                                            <img src="https://municipiodequeretaro.gob.mx/wp-content/uploads/2024/10/univer-mujeres.png" alt="María González" class="author-image">
                                            <div class="author-info">
                                                <h5>María González</h5>
                                                <small class="text-muted">Viajó a Santorini en Diciembre 2023</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="testimonial-card">
                                    <div class="testimonial-content">
                                        <div class="stars mb-3">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                        <p class="testimonial-text">"Maldivas fue un sueño hecho realidad. La villa sobre el agua era espectacular y el servicio de lujo. Definitivamente volveríamos a reservar con Turismo Premium."</p>
                                        <div class="testimonial-author">
                                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80" alt="Carlos Ruiz" class="author-image">
                                            <div class="author-info">
                                                <h5>Carlos Ruiz</h5>
                                                <small class="text-muted">Viajó a Maldivas en Enero 2024</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="testimonial-card">
                                    <div class="testimonial-content">
                                        <div class="stars mb-3">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                        <p class="testimonial-text">"Tokio fue una aventura cultural increíble. El guía experto nos mostró lugares únicos que jamás habríamos encontrado solos. Una experiencia que recordaremos siempre."</p>
                                        <div class="testimonial-author">
                                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80" alt="Ana López" class="author-image">
                                            <div class="author-info">
                                                <h5>Ana López</h5>
                                                <small class="text-muted">Viajó a Tokio en Marzo 2024</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="2"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5 newsletter-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="fade-up">
                    <h2 class="display-6 fw-bold text-white mb-3">
                        <i class="fas fa-envelope text-white me-3"></i>¡No te pierdas nuestras ofertas!
                    </h2>
                    <p class="lead text-white mb-4">Suscríbete a nuestro newsletter y recibe las mejores ofertas y destinos exclusivos</p>
                    <form class="newsletter-form">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control newsletter-input" placeholder="Tu correo electrónico" required>
                            <button class="btn btn-gradient" type="submit">
                                <i class="fas fa-paper-plane me-2"></i>Suscribirse
                            </button>
                        </div>
                        <small class="text-white-50">
                            <i class="fas fa-lock me-1"></i>Tu información está segura con nosotros
                        </small>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row py-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold text-white mb-4">
                        <i class="fas fa-map-marked-alt text-turquoise me-2"></i>
                        Turismo Premium
                    </h5>
                    <p class="text-white-50 mb-4">
                        Tu agencia de viajes de confianza para experiencias premium alrededor del mundo.
                        Creamos recuerdos inolvidables desde 2020.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold text-white mb-3">Enlaces</h6>
                    <ul class="footer-links">
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#destinos">Destinos</a></li>
                        <li><a href="#ofertas">Ofertas</a></li>
                        <li><a href="#testimonios">Testimonios</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold text-white mb-3">Servicios</h6>
                    <ul class="footer-links">
                        <li><a href="#">Paquetes Turísticos</a></li>
                        <li><a href="#">Hoteles Premium</a></li>
                        <li><a href="#">Tours Privados</a></li>
                        <li><a href="#">Asesoría Personalizada</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold text-white mb-3">Contacto</h6>
                    <div class="contact-info">
                        <p class="text-white-50">
                            <i class="fas fa-map-marker-alt text-turquoise me-2"></i>
                            Av. Principal 123, Ciudad
                        </p>
                        <p class="text-white-50">
                            <i class="fas fa-phone text-turquoise me-2"></i>
                            +1 (555) 123-4567
                        </p>
                        <p class="text-white-50">
                            <i class="fas fa-envelope text-turquoise me-2"></i>
                            info@turismopremium.com
                        </p>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row py-4">
                <div class="col-md-6">
                    <p class="text-white-50 mb-0">&copy; 2024 Turismo Premium. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 me-3">Política de Privacidad</a>
                    <a href="#" class="text-white-50">Términos de Servicio</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="loginModalLabel">
                        <i class="fas fa-user-circle text-turquoise me-2"></i>Iniciar Sesión
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Recordarme
                            </label>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </button>
                        <div class="text-center">
                            <p class="mb-2">¿No tienes cuenta?
                                <a href="#" class="text-turquoise" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Regístrate aquí</a>
                            </p>
                            <a href="#" class="text-muted">¿Olvidaste tu contraseña?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="registerModalLabel">
                        <i class="fas fa-user-plus text-turquoise me-2"></i>Crear Cuenta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="firstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="lastName" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="registerEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="registerPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="acceptTerms" required>
                            <label class="form-check-label" for="acceptTerms">
                                Acepto los <a href="#" class="text-turquoise">términos y condiciones</a>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100 mb-3">
                            <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                        </button>
                        <div class="text-center">
                            <p class="mb-0">¿Ya tienes cuenta?
                                <a href="#" class="text-turquoise" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Inicia sesión aquí</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

</body>
</html>
