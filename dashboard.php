<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

// Consultas para las tarjetas de resumen
$total_usuarios = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'")->fetchColumn();
$total_productos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$total_ventas = $pdo->query("SELECT SUM(total) FROM ventas WHERE estado_venta = 'completada'")->fetchColumn();

require_once 'includes/header.php';
?>

<h2 class="mb-4 text-center text-uppercase" style="color: var(--neon-cyan);">DASHBOARD ADMINISTRATIVO</h2>

<div class="row text-center mb-5">
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-info">
            <h1 style="color: var(--neon-cyan);"><i class="bi bi-people-fill"></i></h1>
            <h4 class="text-light">CLIENTES</h4>
            <h2 class="fw-bold text-info"><?php echo $total_usuarios; ?></h2>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-warning">
            <h1 style="color: #ffc107;"><i class="bi bi-box-seam"></i></h1>
            <h4 class="text-light">PRODUCTOS</h4>
            <h2 class="fw-bold text-warning"><?php echo $total_productos; ?></h2>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-danger">
            <h1 style="color: var(--neon-pink);"><i class="bi bi-cash-stack"></i></h1>
            <h4 class="text-light">INGRESOS</h4>
            <h2 class="fw-bold" style="color: var(--neon-pink);">$<?php echo number_format($total_ventas, 2); ?></h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 d-grid gap-3 mb-3">
        <a href="admin_productos.php" class="btn btn-neon-cyan py-3 fs-5">GESTIONAR PELUCHES</a>
    </div>
    <div class="col-md-4 d-grid gap-3 mb-3">
        <a href="admin_categorias.php" class="btn btn-neon-purple py-3 fs-5">GESTIONAR CATEGORÍAS</a>
    </div>
    <div class="col-md-4 d-grid gap-3 mb-3">
        <a href="historial_ventas.php" class="btn btn-neon-pink py-3 fs-5">HISTORIAL DE VENTAS</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>