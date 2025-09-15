// ===== ADMIN DASHBOARD JAVASCRIPT =====

// Initialize admin dashboard
document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    initializeCharts();
    setupNavigation();
    setupTableInteractions();
    setupModals();
    
    console.log('🏢 Admin Dashboard - Sistema iniciado correctamente');
});

// ===== SIDEBAR FUNCTIONALITY =====
function initializeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    const mainContent = document.getElementById('main-content');
    
    // Desktop sidebar toggle
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
    }
    
    // Mobile sidebar toggle
    if (mobileSidebarToggle) {
        mobileSidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }
    
    // Close sidebar on mobile when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 992) {
            if (!sidebar.contains(e.target) && !mobileSidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
}

// ===== NAVIGATION SYSTEM =====
function setupNavigation() {
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    const contentSections = document.querySelectorAll('.content-section');
    const pageTitle = document.getElementById('pageTitle');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetSection = this.getAttribute('data-section');
            
            // Update active nav link
            navLinks.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            // Show target section
            contentSections.forEach(section => section.classList.remove('active'));
            const targetElement = document.getElementById(targetSection + '-section');
            if (targetElement) {
                targetElement.classList.add('active');
            }
            
            // Update page title
            const navText = this.querySelector('.nav-text').textContent;
            pageTitle.textContent = navText;
            
            // Close mobile sidebar
            if (window.innerWidth <= 992) {
                document.getElementById('sidebar').classList.remove('show');
            }
        });
    });
}

// ===== CHARTS INITIALIZATION =====
function initializeCharts() {
    initializeSalesChart();
    initializeOffersChart();
    initializeDestinationsChart();
}

function initializeSalesChart() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            datasets: [{
                label: 'Ventas ($)',
                data: [45000, 52000, 48000, 61000, 58000, 67000, 73000, 69000, 78000, 82000, 85000, 91000],
                borderColor: '#1abc9c',
                backgroundColor: 'rgba(26, 188, 156, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function initializeOffersChart() {
    const ctx = document.getElementById('offersChart');
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Santorini', 'Maldivas', 'Tokio', 'París', 'Bali'],
            datasets: [{
                data: [30, 25, 20, 15, 10],
                backgroundColor: [
                    '#1abc9c',
                    '#3498db',
                    '#9b59b6',
                    '#e74c3c',
                    '#f39c12'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
}

function initializeDestinationsChart() {
    const ctx = document.getElementById('destinationsChart');
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Santorini', 'Maldivas', 'Tokio', 'París', 'Dubai', 'Bali'],
            datasets: [{
                label: 'Ventas',
                data: [23, 18, 35, 28, 15, 22],
                backgroundColor: 'rgba(26, 188, 156, 0.8)',
                borderColor: '#1abc9c',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// ===== TABLE INTERACTIONS =====
function setupTableInteractions() {
    // Search functionality
    document.querySelectorAll('input[placeholder*="Buscar"]').forEach(searchInput => {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const table = this.closest('.table-card').querySelector('table tbody');
            const rows = table.querySelectorAll('tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    });
    
    // Row hover effects
    document.querySelectorAll('.table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fc';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // Action buttons
    setupActionButtons();
}

function setupActionButtons() {
    // Edit buttons
    document.querySelectorAll('.btn-outline-primary').forEach(button => {
        if (button.querySelector('.fa-edit')) {
            button.addEventListener('click', function() {
                showNotification('Función de edición en desarrollo', 'info');
            });
        }
        if (button.querySelector('.fa-eye')) {
            button.addEventListener('click', function() {
                showNotification('Abriendo detalles...', 'info');
            });
        }
    });
    
    // Delete buttons
    document.querySelectorAll('.btn-outline-danger').forEach(button => {
        if (button.querySelector('.fa-trash')) {
            button.addEventListener('click', function() {
                if (confirm('¿Estás seguro de que quieres eliminar este elemento?')) {
                    showNotification('Elemento eliminado correctamente', 'success');
                }
            });
        }
    });
    
    // Action buttons for sales
    document.querySelectorAll('.btn-outline-success').forEach(button => {
        if (button.querySelector('.fa-check')) {
            button.addEventListener('click', function() {
                showNotification('Venta confirmada', 'success');
                // Update status badge
                const statusBadge = this.closest('tr').querySelector('.badge');
                if (statusBadge) {
                    statusBadge.className = 'badge bg-success';
                    statusBadge.textContent = 'Pagado';
                }
            });
        }
    });
}

// ===== MODAL FUNCTIONALITY =====
function setupModals() {
    // New Offer Modal
    const newOfferForm = document.getElementById('newOfferForm');
    if (newOfferForm) {
        newOfferForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const offerData = {
                title: formData.get('offerTitle'),
                destination: formData.get('offerDestination'),
                price: formData.get('offerPrice'),
                duration: formData.get('offerDuration'),
                description: formData.get('offerDescription'),
                image: formData.get('offerImage'),
                status: formData.get('offerStatus'),
                capacity: formData.get('offerCapacity')
            };
            
            // Validate required fields
            if (!offerData.title || !offerData.destination || !offerData.price) {
                showNotification('Por favor completa todos los campos requeridos', 'error');
                return;
            }
            
            // Simulate adding offer
            showLoadingState('newOfferForm');
            
            setTimeout(() => {
                hideLoadingState('newOfferForm');
                showNotification('Oferta creada exitosamente', 'success');
                
                // Hide modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('newOfferModal'));
                modal.hide();
                
                // Reset form
                this.reset();
                
                // Add to table (simulation)
                addOfferToTable(offerData);
            }, 2000);
        });
    }
}

function addOfferToTable(offerData) {
    const tableBody = document.querySelector('#ofertas-section table tbody');
    if (!tableBody) return;
    
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <div class="d-flex align-items-center">
                <img src="${offerData.image}" alt="${offerData.title}" class="offer-thumb me-3">
                <div>
                    <div class="fw-bold">${offerData.title}</div>
                    <small class="text-muted">${offerData.duration}</small>
                </div>
            </div>
        </td>
        <td>${offerData.destination}</td>
        <td class="fw-bold text-success">$${parseInt(offerData.price).toLocaleString()}</td>
        <td><span class="badge bg-success">${getStatusText(offerData.status)}</span></td>
        <td>0</td>
        <td>${new Date().toLocaleDateString('es-ES')}</td>
        <td>
            <button class="btn btn-sm btn-outline-primary me-1">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    
    tableBody.appendChild(row);
    setupActionButtons(); // Re-setup buttons for new row
}

function getStatusText(status) {
    const statusMap = {
        'active': 'Activa',
        'inactive': 'Inactiva',
        'sold_out': 'Agotada'
    };
    return statusMap[status] || 'Activa';
}

// ===== LOADING STATES =====
function showLoadingState(formId) {
    const form = document.getElementById(formId);
    const submitButton = form.querySelector('button[type="submit"]');
    
    if (submitButton) {
        submitButton.disabled = true;
        const originalText = submitButton.innerHTML;
        submitButton.setAttribute('data-original-text', originalText);
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';
    }
}

function hideLoadingState(formId) {
    const form = document.getElementById(formId);
    const submitButton = form.querySelector('button[type="submit"]');
    
    if (submitButton) {
        submitButton.disabled = false;
        const originalText = submitButton.getAttribute('data-original-text');
        submitButton.innerHTML = originalText;
    }
}

// ===== KPI ANIMATIONS =====
function animateKPIs() {
    document.querySelectorAll('.kpi-value').forEach(kpiValue => {
        const finalValue = kpiValue.textContent;
        const numericValue = parseFloat(finalValue.replace(/[$,]/g, ''));
        
        if (!isNaN(numericValue)) {
            kpiValue.textContent = '0';
            animateNumber(kpiValue, 0, numericValue, finalValue.includes('$'));
        }
    });
}

function animateNumber(element, start, end, isDollar = false) {
    const duration = 2000;
    const startTime = performance.now();
    
    function updateNumber(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        const current = Math.floor(start + (end - start) * progress);
        element.textContent = isDollar ? `$${current.toLocaleString()}` : current.toLocaleString();
        
        if (progress < 1) {
            requestAnimationFrame(updateNumber);
        }
    }
    
    requestAnimationFrame(updateNumber);
}

// ===== NOTIFICATIONS =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 4000);
}

// ===== REAL-TIME UPDATES SIMULATION =====
function simulateRealTimeUpdates() {
    setInterval(() => {
        // Update random KPI values
        const kpis = document.querySelectorAll('.kpi-value');
        const randomKpi = kpis[Math.floor(Math.random() * kpis.length)];
        
        if (randomKpi && Math.random() > 0.8) { // 20% chance
            const currentValue = parseFloat(randomKpi.textContent.replace(/[$,]/g, ''));
            const change = Math.floor(Math.random() * 100) - 50;
            const newValue = Math.max(0, currentValue + change);
            
            randomKpi.textContent = randomKpi.textContent.includes('$') 
                ? `$${newValue.toLocaleString()}` 
                : newValue.toLocaleString();
                
            // Update change indicator
            const changeElement = randomKpi.parentNode.querySelector('.kpi-change');
            if (changeElement && change !== 0) {
                const percentage = ((change / currentValue) * 100).toFixed(1);
                const isPositive = change > 0;
                
                changeElement.className = `kpi-change ${isPositive ? 'positive' : 'negative'}`;
                changeElement.innerHTML = `<i class="fas fa-arrow-${isPositive ? 'up' : 'down'}"></i> ${isPositive ? '+' : ''}${percentage}%`;
            }
        }
    }, 30000); // Update every 30 seconds
}

// ===== RESPONSIVE BEHAVIOR =====
function handleResponsiveChanges() {
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            document.getElementById('sidebar').classList.remove('show');
        }
    });
}

// ===== INITIALIZE EVERYTHING =====
document.addEventListener('DOMContentLoaded', function() {
    // Small delay to ensure DOM is fully loaded
    setTimeout(() => {
        animateKPIs();
        simulateRealTimeUpdates();
        handleResponsiveChanges();
    }, 1000);
});

// ===== EXPORT FUNCTIONALITY =====
function exportData(format = 'csv') {
    showNotification(`Exportando datos en formato ${format.toUpperCase()}...`, 'info');
    
    setTimeout(() => {
        showNotification('Datos exportados exitosamente', 'success');
    }, 2000);
}

// Add export button listeners
document.querySelectorAll('button').forEach(button => {
    if (button.textContent.trim() === 'Exportar') {
        button.addEventListener('click', () => exportData());
    }
});

console.log('🎯 Admin JavaScript - Todas las funcionalidades cargadas correctamente');