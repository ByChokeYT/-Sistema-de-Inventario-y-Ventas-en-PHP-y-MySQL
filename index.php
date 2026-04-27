<?php
session_start();
require_once("backend/database.php");

// Verificación de sesión
if(!isset($_SESSION["user_id"]) && (!isset($_GET["view"]) || $_GET["view"] != "login")){
    header("Location: ./login.php");
    exit;
}

$vistas_permitidas = array(
    "dashboard", "categorias", "productos", "clientes", 
    "proveedores", "ventas", "compras", "reporteventas", 
    "reportescompras", "inventario", "historial", "usuarios",
    "nuevaventa", "nuevacompra", "detallecompra", "detalleventa"
);

if(isset($_GET["view"]) && in_array($_GET["view"], $vistas_permitidas)){
    $view = $_GET["view"];
} else {
    $view = "dashboard";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS STOCK - Sistema de Gestión</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom Elite Styles -->
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header px-3 mb-4">
        <a class="text-decoration-none d-flex align-items-center" href="./">
            <div class="bg-primary p-2 rounded-3 me-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                <i class="bi bi-intersect text-white fs-4"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="fw-bold text-white lh-1 fs-5">NEXUS STOCK</span>
                <small class="text-white-50 fw-semibold" style="font-size: 0.6rem; letter-spacing: 1px;">SISTEMA CONTABLE</small>
            </div>
        </a>
    </div>

    <div class="sidebar-section-title">Principal</div>
    <a href="./" class="sidebar-link <?php echo ($view=='dashboard')?'active':''; ?>">
        <i class="bi bi-grid-1x2-fill"></i>Dashboard
    </a>
    <a href="./?view=productos&opt=all" class="sidebar-link <?php echo ($view=='productos')?'active':''; ?>">
        <i class="bi bi-box-fill"></i>Productos
    </a>
    <a href="./?view=inventario" class="sidebar-link <?php echo ($view=='inventario')?'active':''; ?>">
        <i class="bi bi-database-fill"></i>Inventario
    </a>

    <div class="sidebar-section-title">Catálogos</div>
    <a href="./?view=categorias&opt=all" class="sidebar-link <?php echo ($view=='categorias')?'active':''; ?>">
        <i class="bi bi-tags-fill"></i>Categorías
    </a>
    <a href="./?view=clientes&opt=all" class="sidebar-link <?php echo ($view=='clientes')?'active':''; ?>">
        <i class="bi bi-people-fill"></i>Clientes
    </a>
    <a href="./?view=proveedores&opt=all" class="sidebar-link <?php echo ($view=='proveedores')?'active':''; ?>">
        <i class="bi bi-truck-flatbed"></i>Proveedores
    </a>

    <div class="sidebar-section-title">Operaciones</div>
    <a href="./?view=nuevaventa" class="sidebar-link <?php echo ($view=='nuevaventa')?'active':''; ?>">
        <i class="bi bi-cart-plus-fill"></i>Nueva Venta
    </a>
    <a href="./?view=nuevacompra" class="sidebar-link <?php echo ($view=='nuevacompra')?'active':''; ?>">
        <i class="bi bi-bag-plus-fill"></i>Nueva Compra
    </a>

    <div class="sidebar-section-title">Sistema</div>
    <a href="./?view=usuarios&opt=all" class="sidebar-link <?php echo ($view=='usuarios')?'active':''; ?>">
        <i class="bi bi-person-gear"></i>Usuarios
    </a>
    
    <div style="position: absolute; bottom: 2rem; width: calc(100% - 3rem);">
        <a href="backend/logout.php" class="sidebar-link text-danger">
            <i class="bi bi-power"></i>Cerrar Sesión
        </a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar d-flex justify-content-between align-items-center mb-5">
        <div class="search-box">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-light border-0" placeholder="Buscar en inventario...">
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end d-none d-md-block">
                <div class="fw-bold text-dark small">Administrador</div>
                <div class="text-success fw-bold" style="font-size: 0.7rem;">SISTEMA ACTIVO</div>
            </div>
            <div class="bg-sidebar rounded-circle p-1" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-person-fill text-white fs-5"></i>
            </div>
        </div>
    </div>
    <?php 
    if(file_exists("views/".$view.".php")){
        include("views/".$view.".php");
    } else {
        // Dashboard con estadísticas reales
        $db = Database::getCon();
        $total_productos = $db->query("SELECT count(*) as total FROM product")->fetch(PDO::FETCH_ASSOC)["total"];
        $total_ventas = $db->query("SELECT count(*) as total FROM sell WHERE operation_type_id=2")->fetch(PDO::FETCH_ASSOC)["total"];
        $total_compras = $db->query("SELECT count(*) as total FROM sell WHERE operation_type_id=1")->fetch(PDO::FETCH_ASSOC)["total"];
        $total_clientes = $db->query("SELECT count(*) as total FROM person WHERE kind=1")->fetch(PDO::FETCH_ASSOC)["total"];
        
        // Consultar últimas 5 operaciones
        $recientes = $db->query("SELECT s.*, ot.name as type_name FROM sell s INNER JOIN operation_type ot ON s.operation_type_id = ot.id ORDER BY s.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="row g-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <div>
                        <h1 class="fw-bold text-dark mb-1">Panel de Control</h1>
                        <p class="text-muted">Gestión administrativa y contable.</p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="col-md-3">
                <div class="card stat-card bg-primary border-0">
                    <h6 class="text-uppercase mb-1 opacity-75">Ventas</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_ventas; ?></h2>
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-success border-0">
                    <h6 class="text-uppercase mb-1 opacity-75">Compras</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_compras; ?></h2>
                    <i class="bi bi-bag-check"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-info border-0">
                    <h6 class="text-uppercase mb-1 opacity-75">Productos</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_productos; ?></h2>
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-warning border-0">
                    <h6 class="text-uppercase mb-1 opacity-75">Clientes</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_clientes; ?></h2>
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-white border-bottom p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-dark">Actividad Reciente</h5>
                            <a href="./?view=ventas&opt=all" class="btn btn-outline-primary btn-sm">Ver Historial</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 shadow-none border-0 rounded-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>TIPO</th>
                                        <th>TOTAL</th>
                                        <th>ESTADO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($recientes) > 0): ?>
                                        <?php foreach($recientes as $r): ?>
                                        <tr>
                                            <td class="fw-bold text-dark font-numeric">#<?php echo $r["id"]; ?></td>
                                            <td>
                                                <span class="badge <?php echo ($r['operation_type_id']==1) ? 'bg-success' : 'bg-primary'; ?> px-3">
                                                    <?php echo strtoupper($r["type_name"]); ?>
                                                </span>
                                            </td>
                                            <td class="fw-bold font-numeric text-dark">$<?php echo number_format($r["total"], 2); ?></td>
                                            <td><span class="text-success small fw-bold">PROCESADO</span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center py-5 text-muted">No hay actividad.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 p-4 mb-4 bg-white shadow-sm">
                    <h6 class="fw-bold mb-3 text-dark text-uppercase small">Acciones de Inventario</h6>
                    <div class="d-grid gap-2">
                        <a href="./?view=nuevaventa" class="btn btn-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-cart-plus me-2"></i>Nueva Venta</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <a href="./?view=nuevacompra" class="btn btn-outline-dark text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-bag-plus me-2"></i>Nueva Compra</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                    </div>
                </div>
                
                <div class="card border-0 p-4 bg-light shadow-sm">
                    <div class="d-flex align-items-center">
                        <div class="bg-white p-2 rounded-circle me-3 shadow-sm">
                            <i class="bi bi-server text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">Servidor Nexo</h6>
                            <small class="text-muted">SQL Online • v8.4</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
</div>

<footer class="text-center py-4 mt-5 text-muted border-top">
    <div class="container">
        <p class="mb-0">Sistema de Inventario &copy; 2026 - <a href="https://evilnapsis.com" target="_blank" class="text-decoration-none">Evilnapsis</a></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
