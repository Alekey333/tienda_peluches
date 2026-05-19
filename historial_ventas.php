<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

// Filtro de fechas en PHP
$where = "";
$params = [];
if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
    $where = "WHERE DATE(v.fecha) BETWEEN ? AND ?";
    $params = [$_GET['fecha_inicio'], $_GET['fecha_fin']];
}

$sql = "SELECT v.*, u.nombre, u.correo FROM ventas v JOIN usuarios u ON v.id_usuario = u.id_usuario $where ORDER BY v.fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ventas = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="card p-4 border-warning shadow-lg" style="background: rgba(0,0,0,0.4);">
    <h3 class="text-warning mb-4"><i class="bi bi-receipt"></i> HISTORIAL GLOBAL DE VENTAS</h3>
    
    <form method="GET" class="row mb-4 align-items-end" style="background: rgba(255,193,7,0.1); padding: 15px; border-radius: 10px;">
        <div class="col-md-4">
            <label class="text-warning fw-bold">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="<?php echo $_GET['fecha_inicio'] ?? ''; ?>" required>
        </div>
        <div class="col-md-4">
            <label class="text-warning fw-bold">Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" value="<?php echo $_GET['fecha_fin'] ?? ''; ?>" required>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-bold w-50">FILTRAR</button>
            <a href="historial_ventas.php" class="btn btn-outline-light w-50">LIMPIAR</a>
        </div>
    </form>
    
    <div class="table-responsive">
        <table class="table table-dark table-hover text-center align-middle" id="tablaV">
            <thead style="border-bottom: 2px solid #ffc107;">
                <tr class="text-info"><th>ID VENTA</th><th>CLIENTE</th><th>FECHA Y HORA</th><th>TOTAL</th><th>ESTADO</th></tr>
            </thead>
            <tbody>
                <?php if(count($ventas) > 0): ?>
                    <?php foreach($ventas as $v): ?>
                        <tr>
                            <td class="fw-bold text-light">#<?php echo $v['id_venta']; ?></td>
                            <td class="text-uppercase" style="color: var(--neon-pink);"><?php echo $v['nombre']; ?><br><small class="text-muted"><?php echo $v['correo']; ?></small></td>
                            <td><?php echo $v['fecha']; ?></td>
                            <td class="text-success fw-bold fs-5"><?php echo number_format($v['total'], 2); ?> Bs</td>
                            <td><span class="badge bg-success text-uppercase"><?php echo $v['estado_venta']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="py-4 text-muted">No se encontraron ventas en ese rango.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>