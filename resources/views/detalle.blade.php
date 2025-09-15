<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Oferta - Turismo Premium</title>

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
    @vite(['resources/css/styles.css', 'resources/js/offer-detail.js'])
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-blue fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <img src="{{ asset('build/img/logo_blanco_mini.png') }}" width="10%">
                Turismo Premium
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#destinos">Destinos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#ofertas">Ofertas</a>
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

    <!-- Offer Hero Section -->
    <section class="offer-hero" id="offerHero" style="margin-top: 5rem;">
        <div class="offer-hero-content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center" data-aos="fade-up">
                        <h1 class="display-4 fw-bold text-white mb-3" id="offerTitle">Santorini Mágico</h1>
                        <p class="lead text-white mb-4" id="offerSubtitle">7 días en la isla más romántica de Grecia</p>
                        <div class="offer-hero-price" style="color: white;">
                            <span class="hero-price-label">Desde</span>
                            <span class="hero-price-value" id="offerPrice">$1,299</span>
                            <span class="hero-price-period">por persona</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Offer Details Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="offer-details-card" data-aos="fade-up">
                        <h2 class="h3 fw-bold text-dark-blue mb-4">
                            <i class="fas fa-info-circle text-turquoise me-2"></i>Detalles del Viaje
                        </h2>
                        <div class="row g-4 mb-5">
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="detail-content">
                                        <h6>Duración</h6>
                                        <p id="offerDuration">7 días / 6 noches</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="detail-content">
                                        <h6>Destino</h6>
                                        <p id="offerLocation">Santorini, Grecia</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="detail-content">
                                        <h6>Capacidad</h6>
                                        <p>2-6 personas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="detail-content">
                                        <h6>Disponibilidad</h6>
                                        <p class="text-success">Disponible</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="offer-description" id="offerDescription">
                            <h3 class="h4 fw-bold text-dark-blue mb-3">Descripción</h3>
                            <p>Descubre la magia de Santorini en este increíble viaje de 7 días. Disfruta de los atardeceres más espectaculares del mundo, explora pueblos pintorescos con casas blancas y cúpulas azules, y relájate en playas únicas de arena volcánica.</p>
                            <p>Este paquete incluye alojamiento en hoteles 5 estrellas con vistas al mar Egeo, tours privados por los pueblos más emblemáticos como Oia y Fira, cenas románticas con vista al volcán, y actividades exclusivas como catas de vino en bodegas tradicionales.</p>
                        </div>

                        <div class="offer-includes mt-4">
                            <h3 class="h4 fw-bold text-dark-blue mb-3">¿Qué incluye?</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="include-list">
                                        <li><i class="fas fa-check text-success me-2"></i>Vuelos ida y vuelta</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Hotel 5 estrellas con vista al mar</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Desayuno y cena incluidos</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Traslados aeropuerto-hotel</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="include-list">
                                        <li><i class="fas fa-check text-success me-2"></i>Tour privado por Oia y Fira</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Cata de vinos tradicionales</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Seguro de viaje premium</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Guía turístico experto</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Itinerary Section -->
                    <div class="itinerary-section mt-5" data-aos="fade-up">
                        <h2 class="h3 fw-bold text-dark-blue mb-4">
                            <i class="fas fa-route text-turquoise me-2"></i>Itinerario Detallado
                        </h2>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">1</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Llegada a Santorini</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>Todo el día</p>
                                    <p>Recepción en el aeropuerto, traslado al hotel y check-in. Tarde libre para explorar los alrededores. Cena de bienvenida con vista al atardecer.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">2</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Tour por Oia y Fira</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>9:00 AM - 6:00 PM</p>
                                    <p>Visita guiada por los pueblos más emblemáticos de la isla. Paseo por las calles empedradas, compras en boutiques locales y almuerzo tradicional griego.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">3</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Excursión al Volcán</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>10:00 AM - 4:00 PM</p>
                                    <p>Aventura en barco al volcán activo de Santorini. Senderismo, baño en aguas termales y almuerzo a bordo con especialidades del mar Egeo.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">4</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Día de Playa y Relajación</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>Día libre</p>
                                    <p>Día libre para disfrutar de las playas únicas de Santorini. Red Beach, Black Beach o Kamari Beach. Spa opcional en el hotel.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">5</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Cata de Vinos</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>3:00 PM - 8:00 PM</p>
                                    <p>Tour por las bodegas más prestigiosas de la isla. Degustación de vinos volcánicos únicos y cena maridaje con vista panorámica.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">6</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Compras y Cultura</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>Día libre</p>
                                    <p>Día libre para compras de recuerdos, visita a museos locales y exploración personal de la isla. Cena de despedida.</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="timeline-day">7</span>
                                </div>
                                <div class="timeline-content">
                                    <h5 class="fw-bold">Despedida</h5>
                                    <p class="text-muted mb-2"><i class="fas fa-clock me-1"></i>Check-out</p>
                                    <p>Desayuno final, check-out del hotel y traslado al aeropuerto para el vuelo de regreso.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Sidebar -->
                <div class="col-lg-4">
                    <div class="booking-card sticky-top" data-aos="fade-up" data-aos-delay="200">
                        <div class="booking-header">
                            <div class="price-display">
                                <span class="current-price" id="bookingPrice">$1,299</span>
                                <span class="price-period">por persona</span>
                            </div>
                            <div class="rating-display">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-text">4.9/5 (127 reseñas)</span>
                            </div>
                        </div>

                        <div class="booking-form">
                            <div class="form-group mb-3">
                                <label class="form-label">Fecha de viaje</label>
                                <input type="date" class="form-control" id="travelDate" min="2024-04-01">
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Adultos</label>
                                    <select class="form-select" id="adults">
                                        <option value="1">1 Adulto</option>
                                        <option value="2" selected>2 Adultos</option>
                                        <option value="3">3 Adultos</option>
                                        <option value="4">4 Adultos</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Niños</label>
                                    <select class="form-select" id="children">
                                        <option value="0" selected>0 Niños</option>
                                        <option value="1">1 Niño</option>
                                        <option value="2">2 Niños</option>
                                    </select>
                                </div>
                            </div>

                            <div class="price-summary mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span id="subtotal">$2,598</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Impuestos:</span>
                                    <span id="taxes">$259</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total:</span>
                                    <span id="total" class="text-turquoise">$2,857</span>
                                </div>
                            </div>

                            <button type="button" class="btn btn-gradient w-100 mb-3" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                <i class="fas fa-credit-card me-2"></i>Reservar Ahora
                            </button>

                            <div class="booking-features">
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    <small>Cancelación gratuita hasta 48h antes</small>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-medal text-warning me-2"></i>
                                    <small>Mejor precio garantizado</small>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-headset text-info me-2"></i>
                                    <small>Soporte 24/7 durante tu viaje</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="contact-card mt-4" data-aos="fade-up" data-aos-delay="300">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-phone-alt text-turquoise me-2"></i>¿Necesitas ayuda?
                        </h5>
                        <p class="mb-3">Nuestros expertos en viajes están listos para ayudarte</p>
                        <div class="contact-methods">
                            <a href="tel:+15551234567" class="contact-method">
                                <i class="fas fa-phone me-2"></i>
                                +1 (555) 123-4567
                            </a>
                            <a href="mailto:info@turismopremium.com" class="contact-method">
                                <i class="fas fa-envelope me-2"></i>
                                info@turismopremium.com
                            </a>
                            <div class="contact-hours">
                                <i class="fas fa-clock me-2"></i>
                                <small class="text-muted">Lun-Vie: 9:00-18:00</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="bookingModalLabel">
                        <i class="fas fa-credit-card text-turquoise me-2"></i>Completar Reserva
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="bookingForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bookingFirstName" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="bookingFirstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bookingLastName" class="form-label">Apellido *</label>
                                <input type="text" class="form-control" id="bookingLastName" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bookingEmail" class="form-label">Correo electrónico *</label>
                                <input type="email" class="form-control" id="bookingEmail" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bookingPhone" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="bookingPhone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="bookingComments" class="form-label">Comentarios especiales</label>
                            <textarea class="form-control" id="bookingComments" rows="3" placeholder="Ej: Celebración de aniversario, dieta especial, solicitudes especiales..."></textarea>
                        </div>

                        <div class="booking-summary p-4 bg-light rounded mb-4">
                            <h6 class="fw-bold mb-3">Resumen de tu reserva</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Destino:</span>
                                <span id="summaryDestination">Santorini, Grecia</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Fecha:</span>
                                <span id="summaryDate">Por seleccionar</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Pasajeros:</span>
                                <span id="summaryPassengers">2 adultos, 0 niños</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Duración:</span>
                                <span>7 días / 6 noches</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold text-turquoise">
                                <span>Total:</span>
                                <span id="summaryTotal">$2,857</span>
                            </div>
                        </div>

                        <div class="payment-section">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-credit-card me-2"></i>Método de pago
                            </h6>
                            <div class="payment-methods mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" value="card" checked>
                                    <label class="form-check-label" for="creditCard">
                                        <i class="fas fa-credit-card me-2"></i>Tarjeta de crédito/débito
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypal" value="paypal">
                                    <label class="form-check-label" for="paypal">
                                        <i class="fab fa-paypal me-2"></i>PayPal
                                    </label>
                                </div>
                            </div>

                            <div id="cardFields">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="cardNumber" class="form-label">Número de tarjeta</label>
                                        <input type="text" class="form-control" id="cardNumber" placeholder="1234 5678 9012 3456">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="cardCVC" class="form-label">CVC</label>
                                        <input type="text" class="form-control" id="cardCVC" placeholder="123">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="cardExpiry" class="form-label">Vencimiento</label>
                                        <input type="text" class="form-control" id="cardExpiry" placeholder="MM/AA">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cardName" class="form-label">Nombre en la tarjeta</label>
                                        <input type="text" class="form-control" id="cardName">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="acceptBookingTerms" required>
                            <label class="form-check-label" for="acceptBookingTerms">
                                Acepto los <a href="#" class="text-turquoise">términos y condiciones</a> y la <a href="#" class="text-turquoise">política de cancelación</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gradient w-100">
                            <i class="fas fa-lock me-2"></i>Confirmar Reserva Segura
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row py-4">
                <div class="col-md-6">
                    <p class="text-white-50 mb-0">&copy; 2024 Turismo Premium. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="index.html" class="text-white-50 me-3">Volver al inicio</a>
                    <a href="#" class="text-white-50">Contacto</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>
</html>
