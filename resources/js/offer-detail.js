// ===== OFFER DETAIL PAGE JAVASCRIPT =====

// Offer data simulation
const offerData = {
    santorini: {
        title: 'Santorini Mágico',
        subtitle: '7 días en la isla más romántica de Grecia',
        price: 1299,
        duration: '7 días / 6 noches',
        location: 'Santorini, Grecia',
        description: 'Descubre la magia de Santorini en este increíble viaje de 7 días. Disfruta de los atardeceres más espectaculares del mundo, explora pueblos pintorescos con casas blancas y cúpulas azules, y relájate en playas únicas de arena volcánica.',
        backgroundImage: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'
    },
    maldivas: {
        title: 'Maldivas Paradisíacas',
        subtitle: '10 días en villa sobre el agua',
        price: 2199,
        duration: '10 días / 9 noches',
        location: 'Maldivas',
        description: 'Experimenta el lujo absoluto en las Maldivas. Villa privada sobre el agua cristalina con spa, snorkeling en arrecifes de coral y cenas románticas bajo las estrellas.',
        backgroundImage: 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'
    },
    tokio: {
        title: 'Tokio Moderno',
        subtitle: '8 días explorando la cultura japonesa',
        price: 1799,
        duration: '8 días / 7 noches',
        location: 'Tokio, Japón',
        description: 'Sumérgete en la fascinante cultura japonesa. Tours guiados por templos históricos, experiencias gastronómicas auténticas y exploración de la tecnología más avanzada del mundo.',
        backgroundImage: 'https://images.unsplash.com/photo-1549144511-f099e773c147?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'
    }
};

// Initialize page on load
document.addEventListener('DOMContentLoaded', function() {
    initializeOfferDetail();
    setupBookingForm();
    setupPriceCalculator();
    setupDateValidation();
    
    // Initialize AOS
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
    });
});

// ===== INITIALIZE OFFER DETAILS =====
function initializeOfferDetail() {
    // Get offer ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const offerId = urlParams.get('id') || 'santorini';
    
    const offer = offerData[offerId];
    if (!offer) return;
    
    // Update page content
    updateOfferContent(offer);
    updateHeroBackground(offer.backgroundImage);
}

function updateOfferContent(offer) {
    // Validate offer object
    if (!offer) {
        console.error('Offer data is not available');
        return;
    }
    
    // Update title and subtitle
    const titleElement = document.getElementById('offerTitle');
    const subtitleElement = document.getElementById('offerSubtitle');
    const priceElement = document.getElementById('offerPrice');
    const durationElement = document.getElementById('offerDuration');
    const locationElement = document.getElementById('offerLocation');
    const descriptionElement = document.getElementById('offerDescription');
    const bookingPriceElement = document.getElementById('bookingPrice');
    
    if (titleElement && offer.title) titleElement.textContent = offer.title;
    if (subtitleElement && offer.subtitle) subtitleElement.textContent = offer.subtitle;
    if (priceElement && offer.price) priceElement.textContent = `$${offer.price.toLocaleString()}`;
    if (durationElement && offer.duration) durationElement.textContent = offer.duration;
    if (locationElement && offer.location) locationElement.textContent = offer.location;
    if (bookingPriceElement && offer.price) bookingPriceElement.textContent = `$${offer.price.toLocaleString()}`;
    
    // Update description with more detail
    if (descriptionElement && offer.description) {
        const descriptionCard = descriptionElement.closest('.offer-description');
        if (descriptionCard) {
            const descriptionParagraph = descriptionCard.querySelector('p');
            if (descriptionParagraph) {
                descriptionParagraph.textContent = offer.description;
            }
        }
    }
    
    // Update document title
    const offerTitle = offer.title || 'Oferta Especial';
    document.title = `${offerTitle} - Turismo Premium`;
}

function updateHeroBackground(imageUrl) {
    const heroSection = document.getElementById('offerHero');
    if (heroSection) {
        heroSection.style.background = `linear-gradient(rgba(26,188,156,0.3), rgba(10,61,98,0.7)), url('${imageUrl}') center/cover`;
    }
}

// ===== BOOKING FORM FUNCTIONALITY =====
function setupBookingForm() {
    const bookingForm = document.getElementById('bookingForm');
    if (!bookingForm) return;
    
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        processBooking();
    });
}

function processBooking() {
    const formData = {
        firstName: document.getElementById('bookingFirstName').value,
        lastName: document.getElementById('bookingLastName').value,
        email: document.getElementById('bookingEmail').value,
        phone: document.getElementById('bookingPhone').value,
        comments: document.getElementById('bookingComments').value,
        travelDate: document.getElementById('travelDate').value,
        adults: document.getElementById('adults').value,
        children: document.getElementById('children').value,
        paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value
    };
    
    // Validate required fields
    if (!formData.firstName || !formData.lastName || !formData.email || !formData.phone || !formData.travelDate) {
        showNotification('Por favor completa todos los campos requeridos.', 'error');
        return;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.email)) {
        showNotification('Por favor ingresa un email válido.', 'error');
        return;
    }
    
    // Process payment simulation
    showLoadingState();
    
    setTimeout(() => {
        hideLoadingState();
        showNotification('¡Reserva confirmada! Te enviaremos un email con los detalles.', 'success');
        
        // Hide modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('bookingModal'));
        modal.hide();
        
        // Reset form
        document.getElementById('bookingForm').reset();
        
        // Update booking summary
        updateBookingSummary();
    }, 3000);
}

// ===== PRICE CALCULATOR =====
function setupPriceCalculator() {
    const adultsSelect = document.getElementById('adults');
    const childrenSelect = document.getElementById('children');
    
    if (adultsSelect) adultsSelect.addEventListener('change', calculatePrice);
    if (childrenSelect) childrenSelect.addEventListener('change', calculatePrice);
    
    // Initial calculation
    calculatePrice();
}

function calculatePrice() {
    const basePrice = getCurrentOfferPrice();
    const adults = parseInt(document.getElementById('adults')?.value || 2);
    const children = parseInt(document.getElementById('children')?.value || 0);
    
    // Calculate subtotal (children 50% discount)
    const subtotal = (adults * basePrice) + (children * basePrice * 0.5);
    const taxes = subtotal * 0.1; // 10% taxes
    const total = subtotal + taxes;
    
    // Update price display
    updatePriceDisplay(subtotal, taxes, total);
    updateBookingSummary();
}

function getCurrentOfferPrice() {
    const urlParams = new URLSearchParams(window.location.search);
    const offerId = urlParams.get('id') || 'santorini';
    const offer = offerData[offerId];
    return offer ? offer.price : 1299;
}

function updatePriceDisplay(subtotal, taxes, total) {
    const subtotalElement = document.getElementById('subtotal');
    const taxesElement = document.getElementById('taxes');
    const totalElement = document.getElementById('total');
    
    if (subtotalElement) subtotalElement.textContent = `$${Math.round(subtotal).toLocaleString()}`;
    if (taxesElement) taxesElement.textContent = `$${Math.round(taxes).toLocaleString()}`;
    if (totalElement) totalElement.textContent = `$${Math.round(total).toLocaleString()}`;
}

// ===== DATE VALIDATION =====
function setupDateValidation() {
    const travelDateInput = document.getElementById('travelDate');
    if (!travelDateInput) return;
    
    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().split('T')[0];
    travelDateInput.setAttribute('min', minDate);
    
    // Set maximum date to 1 year from now
    const maxDate = new Date();
    maxDate.setFullYear(maxDate.getFullYear() + 1);
    travelDateInput.setAttribute('max', maxDate.toISOString().split('T')[0]);
    
    travelDateInput.addEventListener('change', function() {
        updateBookingSummary();
    });
}

// ===== BOOKING SUMMARY UPDATES =====
function updateBookingSummary() {
    const travelDate = document.getElementById('travelDate')?.value;
    const adults = parseInt(document.getElementById('adults')?.value || 2);
    const children = parseInt(document.getElementById('children')?.value || 0);
    
    // Update summary in modal
    const summaryDate = document.getElementById('summaryDate');
    const summaryPassengers = document.getElementById('summaryPassengers');
    const summaryTotal = document.getElementById('summaryTotal');
    
    if (summaryDate) {
        if (travelDate) {
            const date = new Date(travelDate);
            summaryDate.textContent = date.toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        } else {
            summaryDate.textContent = 'Por seleccionar';
        }
    }
    
    if (summaryPassengers) {
        const passengersText = `${adults} adulto${adults !== 1 ? 's' : ''}${children > 0 ? `, ${children} niño${children !== 1 ? 's' : ''}` : ''}`;
        summaryPassengers.textContent = passengersText;
    }
    
    if (summaryTotal) {
        const basePrice = getCurrentOfferPrice();
        const subtotal = (adults * basePrice) + (children * basePrice * 0.5);
        const taxes = subtotal * 0.1;
        const total = subtotal + taxes;
        summaryTotal.textContent = `$${Math.round(total).toLocaleString()}`;
    }
}

// ===== PAYMENT METHOD SWITCHING =====
document.addEventListener('change', function(e) {
    if (e.target.name === 'paymentMethod') {
        const cardFields = document.getElementById('cardFields');
        if (cardFields) {
            if (e.target.value === 'card') {
                cardFields.style.display = 'block';
            } else {
                cardFields.style.display = 'none';
            }
        }
    }
});

// ===== LOADING STATES =====
function showLoadingState() {
    const submitButton = document.querySelector('#bookingForm button[type="submit"]');
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';
    }
}

function hideLoadingState() {
    const submitButton = document.querySelector('#bookingForm button[type="submit"]');
    if (submitButton) {
        submitButton.disabled = false;
        submitButton.innerHTML = '<i class="fas fa-lock me-2"></i>Confirmar Reserva Segura';
    }
}

// ===== UTILITY FUNCTIONS =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// ===== STICKY BOOKING CARD =====
window.addEventListener('scroll', function() {
    const bookingCard = document.querySelector('.booking-card');
    const footer = document.querySelector('.footer-section');
    
    if (bookingCard && footer) {
        const footerRect = footer.getBoundingClientRect();
        const bookingCardHeight = bookingCard.offsetHeight;
        
        if (footerRect.top < window.innerHeight - bookingCardHeight + 50) {
            bookingCard.style.position = 'absolute';
            bookingCard.style.top = 'auto';
            bookingCard.style.bottom = '20px';
        } else {
            bookingCard.style.position = 'sticky';
            bookingCard.style.top = '100px';
            bookingCard.style.bottom = 'auto';
        }
    }
});

// ===== CONTACT METHODS =====
document.querySelectorAll('.contact-method').forEach(method => {
    method.addEventListener('click', function(e) {
        if (this.href.startsWith('tel:') || this.href.startsWith('mailto:')) {
            showNotification('Abriendo aplicación...', 'info');
        }
    });
});

// ===== TIMELINE ANIMATIONS =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const timelineObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.timeline-item').forEach((item, index) => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(30px)';
    item.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
    timelineObserver.observe(item);
});

console.log('🏖️ Offer Detail - Sistema iniciado correctamente');