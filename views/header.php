<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="Sistema de Gestión de Inventario - INVERSIONES FRIGOCHIN HERMANOS S.A.C">
    <meta name="theme-color" content="#4a4a4a">
    <title>Sistema de Gestión</title>
    
    <!-- Favicon para navegadores -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="shortcut icon" type="image/png" href="assets/img/logo.png">
    
    <!-- Iconos para iOS (Apple Touch Icons) -->
    <link rel="apple-touch-icon" href="assets/img/logo.png">
    <link rel="apple-touch-icon" sizes="72x72" href="assets/img/logo.png">
    <link rel="apple-touch-icon" sizes="114x114" href="assets/img/logo.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    
    <!-- Iconos para Android y otros dispositivos móviles -->
    <link rel="icon" sizes="192x192" href="assets/img/logo.png">
    <link rel="icon" sizes="512x512" href="assets/img/logo.png">
    
    <!-- Configuración PWA para móviles -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Sistema Gestión">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php?controller=notaSalida&action=index">
                <i class="bi bi-box-seam me-2"></i>
                <span class="d-none d-sm-inline">Sistema de Gestión</span>
                <span class="d-inline d-sm-none">SGI</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=producto&action=index">
                            <i class="bi bi-box"></i> <span class="d-lg-inline">Productos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=proveedor&action=index">
                            <i class="bi bi-shop"></i> <span class="d-lg-inline">Proveedores</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=cliente&action=index">
                            <i class="bi bi-people"></i> <span class="d-lg-inline">Clientes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=notaSalida&action=index">
                            <i class="bi bi-truck"></i> <span class="d-lg-inline">Notas de Salida</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=ordenCompra&action=index">
                            <i class="bi bi-cart3"></i> <span class="d-lg-inline">Órdenes de Compra</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['username'])): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Administrador'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?controller=User&action=index">
                                    <i class="bi bi-person-gear"></i> <span class="d-lg-inline">Usuarios</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> <span class="d-lg-inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><span class="dropdown-item-text"><small class="text-muted">Rol: <?php echo htmlspecialchars($_SESSION['role'] ?? 'Usuario'); ?></small></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="index.php?controller=Auth&action=logout"><i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-fill">