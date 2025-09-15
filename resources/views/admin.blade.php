<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Turismo Premium</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="shortcut icon" href="{{ asset('build/img/logo_mini.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Custom CSS -->
    @vite(['resources/css/styles.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <img src="{{ asset('build/img/logo_blanco_mini.png') }}" width="20%">
                <span class="brand-text">Turismo Admin</span>
            </div>
            <button class="btn btn-sm btn-outline-light sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#dashboard" data-section="dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#ofertas" data-section="ofertas">
                        <i class="fas fa-tags"></i>
                        <span class="nav-text">Gestión de Ofertas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#clientes" data-section="clientes">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">Gestión de Clientes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#ventas" data-section="ventas">
                        <i class="fas fa-chart-line"></i>
                        <span class="nav-text">Gestión de Ventas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#reportes" data-section="reportes">
                        <i class="fas fa-file-alt"></i>
                        <span class="nav-text">Reportes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#configuracion" data-section="configuracion">
                        <i class="fas fa-cog"></i>
                        <span class="nav-text">Configuración</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-profile">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Admin" class="profile-img">
                <div class="profile-info">
                    <span class="profile-name">Admin</span>
                    <small class="profile-role">Administrador</small>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="main-content" class="main-content">
        <!-- Top Navbar -->
        <nav class="admin-navbar">
            <div class="navbar-content">
                <div class="navbar-left">
                    <button class="btn btn-sm btn-outline-primary mobile-sidebar-toggle" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="page-title mb-0" id="pageTitle">Dashboard</h5>
                </div>
                <div class="navbar-right">
                    <div class="search-box">
                        <input type="text" class="form-control form-control-sm" placeholder="Buscar...">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Perfil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../public/index.html"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Dashboard Section -->
            <div id="dashboard-section" class="content-section active">
                <div class="container-fluid">
                    <!-- KPI Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="kpi-card kpi-sales">
                                <div class="kpi-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div class="kpi-content">
                                    <div class="kpi-title">Ventas Totales</div>
                                    <div class="kpi-value">$847,250</div>
                                    <div class="kpi-change positive">
                                        <i class="fas fa-arrow-up"></i> +12.5%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="kpi-card kpi-clients">
                                <div class="kpi-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="kpi-content">
                                    <div class="kpi-title">Clientes Activos</div>
                                    <div class="kpi-value">1,247</div>
                                    <div class="kpi-change positive">
                                        <i class="fas fa-arrow-up"></i> +8.3%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="kpi-card kpi-bookings">
                                <div class="kpi-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="kpi-content">
                                    <div class="kpi-title">Reservas del Mes</div>
                                    <div class="kpi-value">156</div>
                                    <div class="kpi-change positive">
                                        <i class="fas fa-arrow-up"></i> +15.7%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="kpi-card kpi-revenue">
                                <div class="kpi-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="kpi-content">
                                    <div class="kpi-title">Ingresos Promedio</div>
                                    <div class="kpi-value">$5,430</div>
                                    <div class="kpi-change positive">
                                        <i class="fas fa-arrow-up"></i> +9.2%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row mb-4">
                        <div class="col-xl-8 col-lg-7">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h6 class="chart-title">
                                        <i class="fas fa-chart-line text-turquoise me-2"></i>
                                        Ventas Mensuales
                                    </h6>
                                    <div class="chart-actions">
                                        <button class="btn btn-sm btn-outline-secondary">Este Año</button>
                                    </div>
                                </div>
                                <div class="chart-body">
                                    <canvas id="salesChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h6 class="chart-title">
                                        <i class="fas fa-chart-pie text-turquoise me-2"></i>
                                        Ofertas Más Vistas
                                    </h6>
                                </div>
                                <div class="chart-body">
                                    <canvas id="offersChart" height="180"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Destinations -->
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h6 class="chart-title">
                                        <i class="fas fa-globe text-turquoise me-2"></i>
                                        Destinos Más Vendidos
                                    </h6>
                                </div>
                                <div class="chart-body">
                                    <canvas id="destinationsChart" height="150"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="activity-card">
                                <div class="activity-header">
                                    <h6 class="activity-title">
                                        <i class="fas fa-clock text-turquoise me-2"></i>
                                        Actividad Reciente
                                    </h6>
                                </div>
                                <div class="activity-body">
                                    <div class="activity-item">
                                        <div class="activity-icon bg-success">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-text">Nueva reserva confirmada - Santorini</div>
                                            <div class="activity-time">Hace 2 minutos</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-info">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-text">Nuevo cliente registrado - María González</div>
                                            <div class="activity-time">Hace 15 minutos</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-warning">
                                            <i class="fas fa-edit"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-text">Oferta actualizada - Maldivas Paradisíacas</div>
                                            <div class="activity-time">Hace 1 hora</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-danger">
                                            <i class="fas fa-times"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-text">Reserva cancelada - Tokio Moderno</div>
                                            <div class="activity-time">Hace 3 horas</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ofertas Section -->
            <div id="ofertas-section" class="content-section">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-dark-blue">
                            <i class="fas fa-tags text-turquoise me-2"></i>Gestión de Ofertas
                        </h4>
                        <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#newOfferModal">
                            <i class="fas fa-plus me-2"></i>Nueva Oferta
                        </button>
                    </div>

                    <div class="table-card">
                        <div class="table-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="table-filters">
                                        <select class="form-select form-select-sm me-2">
                                            <option>Todas las ofertas</option>
                                            <option>Activas</option>
                                            <option>Inactivas</option>
                                            <option>Agotadas</option>
                                        </select>
                                        <input type="text" class="form-control form-control-sm" placeholder="Buscar ofertas...">
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">Mostrando 15 de 47 ofertas</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Oferta</th>
                                        <th>Destino</th>
                                        <th>Precio</th>
                                        <th>Estado</th>
                                        <th>Reservas</th>
                                        <th>Fecha Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=60&q=80" alt="Santorini" class="offer-thumb me-3">
                                                <div>
                                                    <div class="fw-bold">Santorini Mágico</div>
                                                    <small class="text-muted">7 días / 6 noches</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Santorini, Grecia</td>
                                        <td class="fw-bold text-success">$1,299</td>
                                        <td><span class="badge bg-success">Activa</span></td>
                                        <td>23</td>
                                        <td>15 Mar 2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=60&q=80" alt="Maldivas" class="offer-thumb me-3">
                                                <div>
                                                    <div class="fw-bold">Maldivas Paradisíacas</div>
                                                    <small class="text-muted">10 días / 9 noches</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Maldivas</td>
                                        <td class="fw-bold text-success">$2,199</td>
                                        <td><span class="badge bg-success">Activa</span></td>
                                        <td>18</td>
                                        <td>10 Mar 2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1549144511-f099e773c147?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=60&q=80" alt="Tokio" class="offer-thumb me-3">
                                                <div>
                                                    <div class="fw-bold">Tokio Moderno</div>
                                                    <small class="text-muted">8 días / 7 noches</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Tokio, Japón</td>
                                        <td class="fw-bold text-success">$1,799</td>
                                        <td><span class="badge bg-warning">Agotada</span></td>
                                        <td>35</td>
                                        <td>8 Mar 2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clientes Section -->
            <div id="clientes-section" class="content-section">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-dark-blue">
                            <i class="fas fa-users text-turquoise me-2"></i>Gestión de Clientes
                        </h4>
                        <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#newClientModal">
                            <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
                        </button>
                    </div>

                    <div class="table-card">
                        <div class="table-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="table-filters">
                                        <input type="text" class="form-control form-control-sm" placeholder="Buscar clientes...">
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">Mostrando 10 de 1,247 clientes</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Reservas</th>
                                        <th>Total Gastado</th>
                                        <th>Última Actividad</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://municipiodequeretaro.gob.mx/wp-content/uploads/2024/10/univer-mujeres.png" alt="Cliente" class="client-avatar me-3">
                                                <div>
                                                    <div class="fw-bold">María González</div>
                                                    <small class="text-muted">Cliente VIP</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>maria@email.com</td>
                                        <td>+34 666 123 456</td>
                                        <td>3</td>
                                        <td class="fw-bold text-success">$4,297</td>
                                        <td>Hace 2 días</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-envelope"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=60&q=80" alt="Cliente" class="client-avatar me-3">
                                                <div>
                                                    <div class="fw-bold">Carlos Ruiz</div>
                                                    <small class="text-muted">Cliente Premium</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>carlos@email.com</td>
                                        <td>+34 777 987 654</td>
                                        <td>5</td>
                                        <td class="fw-bold text-success">$8,450</td>
                                        <td>Hace 1 día</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-envelope"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ventas Section -->
            <div id="ventas-section" class="content-section">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-dark-blue">
                            <i class="fas fa-chart-line text-turquoise me-2"></i>Gestión de Ventas
                        </h4>
                        <div class="btn-group">
                            <button class="btn btn-outline-secondary">Exportar</button>
                            <button class="btn btn-gradient">Nueva Venta</button>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="table-filters">
                                        <select class="form-select form-select-sm me-2" style="width: auto;">
                                            <option>Todos los estados</option>
                                            <option>Pagado</option>
                                            <option>Pendiente</option>
                                            <option>Cancelado</option>
                                        </select>
                                        <select class="form-select form-select-sm me-2" style="width: auto;">
                                            <option>Último mes</option>
                                            <option>Últimos 3 meses</option>
                                            <option>Último año</option>
                                        </select>
                                        <input type="text" class="form-control form-control-sm" placeholder="Buscar ventas..." style="width: 200px;">
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <small class="text-muted">156 ventas este mes</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Venta</th>
                                        <th>Cliente</th>
                                        <th>Oferta</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">#VT-2024-001</td>
                                        <td>María González</td>
                                        <td>Santorini Mágico</td>
                                        <td>15 Mar 2024</td>
                                        <td class="fw-bold text-success">$2,857</td>
                                        <td><span class="badge bg-success">Pagado</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">#VT-2024-002</td>
                                        <td>Carlos Ruiz</td>
                                        <td>Maldivas Paradisíacas</td>
                                        <td>14 Mar 2024</td>
                                        <td class="fw-bold text-warning">$4,398</td>
                                        <td><span class="badge bg-warning">Pendiente</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">#VT-2024-003</td>
                                        <td>Ana López</td>
                                        <td>Tokio Moderno</td>
                                        <td>12 Mar 2024</td>
                                        <td class="fw-bold text-danger">$3,598</td>
                                        <td><span class="badge bg-danger">Cancelado</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other sections placeholders -->
            <div id="reportes-section" class="content-section">
                <div class="container-fluid">
                    <h4 class="fw-bold text-dark-blue mb-4">
                        <i class="fas fa-file-alt text-turquoise me-2"></i>Reportes
                    </h4>
                    <p class="text-muted">Sección de reportes en desarrollo...</p>
                </div>
            </div>

            <div id="configuracion-section" class="content-section">
                <div class="container-fluid">
                    <h4 class="fw-bold text-dark-blue mb-4">
                        <i class="fas fa-cog text-turquoise me-2"></i>Configuración
                    </h4>
                    <p class="text-muted">Sección de configuración en desarrollo...</p>
                </div>
            </div>
        </div>
    </main>

    <!-- New Offer Modal -->
    <div class="modal fade" id="newOfferModal" tabindex="-1" aria-labelledby="newOfferModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newOfferModalLabel">
                        <i class="fas fa-plus text-turquoise me-2"></i>Nueva Oferta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="newOfferForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="offerTitle" class="form-label">Título de la Oferta *</label>
                                <input type="text" class="form-control" id="offerTitle" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="offerDestination" class="form-label">Destino *</label>
                                <input type="text" class="form-control" id="offerDestination" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="offerPrice" class="form-label">Precio *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="offerPrice" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="offerDuration" class="form-label">Duración *</label>
                                <input type="text" class="form-control" id="offerDuration" placeholder="Ej: 7 días / 6 noches" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="offerDescription" class="form-label">Descripción *</label>
                            <textarea class="form-control" id="offerDescription" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="offerImage" class="form-label">Imagen URL *</label>
                            <input type="url" class="form-control" id="offerImage" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="offerStatus" class="form-label">Estado</label>
                                <select class="form-select" id="offerStatus">
                                    <option value="active">Activa</option>
                                    <option value="inactive">Inactiva</option>
                                    <option value="sold_out">Agotada</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="offerCapacity" class="form-label">Capacidad</label>
                                <input type="number" class="form-control" id="offerCapacity" placeholder="Número máximo de personas">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100">
                            <i class="fas fa-save me-2"></i>Crear Oferta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
