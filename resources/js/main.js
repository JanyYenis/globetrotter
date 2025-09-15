// ===== MAIN JAVASCRIPT FOR TURISMO PREMIUM =====

// Initialize AOS (Animate on Scroll)
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true,
        mirror: false
    });
});

// ===== NAVBAR SCROLL EFFECT =====
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ===== SMOOTH SCROLLING =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        
        // Skip empty href, just "#", or links with Bootstrap attributes
        if (!href || href === '#' || href.length <= 1 || this.hasAttribute('data-bs-toggle') || this.hasAttribute('data-bs-target')) {
            return;
        }
        
        // Only prevent default for valid internal links
        try {
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        } catch (error) {
            // Ignore invalid selectors silently
            console.warn('Invalid selector for smooth scrolling:', href);
        }
    });
});

// ===== NEWSLETTER FORM =====
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        if (email) {
            // Simulate subscription
            showNotification('¡Gracias por suscribirte! Recibirás nuestras mejores ofertas.', 'success');
            this.reset();
        } else {
            showNotification('Por favor ingresa un email válido.', 'error');
        }
    });
}

// ===== LOGIN FORM =====
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        if (email && password) {
            // Simulate login
            showNotification('Sesión iniciada correctamente. Bienvenido!', 'success');
            
            // Update navbar to show user logged in
            setTimeout(() => {
                updateNavbarForLoggedUser('Usuario');
                bootstrap.Modal.getInstance(document.getElementById('loginModal')).hide();
            }, 1500);
        }
    });
}

// ===== REGISTER FORM =====
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const firstName = document.getElementById('firstName').value;
        const lastName = document.getElementById('lastName').value;
        const email = document.getElementById('registerEmail').value;
        const password = document.getElementById('registerPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        if (password !== confirmPassword) {
            showNotification('Las contraseñas no coinciden.', 'error');
            return;
        }
        
        if (firstName && lastName && email && password) {
            // Simulate registration
            showNotification('Cuenta creada exitosamente. ¡Bienvenido!', 'success');
            
            // Update navbar to show user logged in
            setTimeout(() => {
                updateNavbarForLoggedUser(firstName + ' ' + lastName);
                bootstrap.Modal.getInstance(document.getElementById('registerModal')).hide();
            }, 1500);
        }
    });
}

// ===== HELPER FUNCTIONS =====

// Show notification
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

// Update navbar for logged user
function updateNavbarForLoggedUser(userName) {
    const loginLink = document.querySelector('a[data-bs-target="#loginModal"]');
    if (loginLink) {
        loginLink.innerHTML = `<i class="fas fa-user-circle me-1"></i>${userName}`;
        loginLink.removeAttribute('data-bs-toggle');
        loginLink.removeAttribute('data-bs-target');
        loginLink.setAttribute('href', 'profile.html');
    }
}

// ===== OFFER CARDS INTERACTIONS =====
document.querySelectorAll('.offer-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// ===== DESTINATION GRID INTERACTIONS =====
document.querySelectorAll('.destination-item').forEach(item => {
    item.addEventListener('click', function() {
        const destinationName = this.querySelector('h3, h4').textContent;
        showNotification(`Explorando ofertas para ${destinationName}...`, 'info');
        
        // Simulate loading offers for destination
        setTimeout(() => {
            window.location.href = '#ofertas';
        }, 1000);
    });
});

// ===== TESTIMONIAL CAROUSEL AUTO PLAY =====
const testimonialsCarousel = document.getElementById('testimonialsCarousel');
if (testimonialsCarousel) {
    const carousel = new bootstrap.Carousel(testimonialsCarousel, {
        interval: 6000,
        ride: 'carousel'
    });
}

// ===== HERO CAROUSEL ENHANCED =====
const heroCarousel = document.getElementById('heroCarousel');
if (heroCarousel) {
    heroCarousel.addEventListener('slid.bs.carousel', function (e) {
        // Add animation classes to the active slide content
        const activeSlide = e.relatedTarget;
        const content = activeSlide.querySelector('.container .row .col-lg-8');
        if (content) {
            content.style.animation = 'none';
            setTimeout(() => {
                content.style.animation = 'fadeInUp 1s ease-out';
            }, 10);
        }
    });
}

// ===== LAZY LOADING FOR IMAGES =====
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// ===== PERFORMANCE OPTIMIZATIONS =====

// Debounce scroll events
let scrollTimeout;
window.addEventListener('scroll', function() {
    if (scrollTimeout) {
        clearTimeout(scrollTimeout);
    }
    scrollTimeout = setTimeout(handleScroll, 10);
});

function handleScroll() {
    // Navbar scroll effect
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Show/hide scroll to top button
    const scrollToTop = document.querySelector('.scroll-to-top');
    if (scrollToTop) {
        if (window.scrollY > 300) {
            scrollToTop.style.display = 'block';
        } else {
            scrollToTop.style.display = 'none';
        }
    }
}

// ===== ACCESSIBILITY IMPROVEMENTS =====

// Skip to main content
document.addEventListener('keydown', function(e) {
    if (e.key === 'Tab' && !e.shiftKey) {
        const skipLink = document.querySelector('.skip-link');
        if (skipLink && document.activeElement === document.body) {
            skipLink.focus();
        }
    }
});

// High contrast mode detection
if (window.matchMedia('(prefers-contrast: high)').matches) {
    document.body.classList.add('high-contrast');
}

// Reduced motion support
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    // Disable AOS animations
    AOS.init({
        duration: 0,
        once: true
    });
}

// ===== FORM VALIDATION ENHANCEMENTS =====

// Real-time email validation
document.querySelectorAll('input[type="email"]').forEach(input => {
    input.addEventListener('blur', function() {
        const email = this.value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            this.classList.add('is-invalid');
            showValidationMessage(this, 'Por favor ingresa un email válido.');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            hideValidationMessage(this);
        }
    });
});

// Password strength indicator
document.querySelectorAll('input[type="password"]').forEach(input => {
    input.addEventListener('input', function() {
        const password = this.value;
        const strength = calculatePasswordStrength(password);
        updatePasswordStrengthIndicator(this, strength);
    });
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    return Math.min(strength, 4);
}

function updatePasswordStrengthIndicator(input, strength) {
    let indicator = input.parentNode.querySelector('.password-strength');
    if (!indicator) {
        indicator = document.createElement('div');
        indicator.className = 'password-strength mt-1';
        input.parentNode.appendChild(indicator);
    }
    
    const strengthLevels = ['Muy débil', 'Débil', 'Regular', 'Fuerte', 'Muy fuerte'];
    const strengthColors = ['#dc3545', '#fd7e14', '#ffc107', '#28a745', '#20c997'];
    
    indicator.innerHTML = `
        <div class="progress" style="height: 4px;">
            <div class="progress-bar" style="width: ${(strength / 4) * 100}%; background-color: ${strengthColors[strength]}"></div>
        </div>
        <small class="text-muted">${strengthLevels[strength] || 'Ingresa una contraseña'}</small>
    `;
}

function showValidationMessage(input, message) {
    hideValidationMessage(input);
    const feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    feedback.textContent = message;
    input.parentNode.appendChild(feedback);
}

function hideValidationMessage(input) {
    const feedback = input.parentNode.querySelector('.invalid-feedback');
    if (feedback) {
        feedback.remove();
    }
}

// ===== INITIALIZE ALL FEATURES =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('🌟 Turismo Premium - Sistema iniciado correctamente');
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Log successful initialization
    showNotification('¡Bienvenido a Turismo Premium! 🌟', 'success');
});