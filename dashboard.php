<?php
require_once 'config/conexion.php';

// Verificar que sea Administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

$mensaje_dashboard = '';

// ==========================================
// 1. PROCESAR ACCIONES (Crear/Eliminar Cupones)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['crear_cupon'])) {
        $codigo = strtoupper(trim($_POST['codigo']));
        $descuento = (int)$_POST['descuento'];
        try {
            $stmt = $pdo->prepare("INSERT INTO cupones (codigo, descuento_porcentaje) VALUES (?, ?)");
            $stmt->execute([$codigo, $descuento]);
            $mensaje_dashboard = "<div class='alert alert-success text-center fw-bold'>Cupón $codigo creado exitosamente.</div>";
        } catch (Exception $e) {
            $mensaje_dashboard = "<div class='alert alert-danger text-center'>Error: El código ya existe o es inválido.</div>";
        }
    }
    
    if (isset($_POST['eliminar_cupon'])) {
        $id_cupon = $_POST['id_cupon'];
        $pdo->prepare("UPDATE cupones SET estado = 'inactivo' WHERE id_cupon = ?")->execute([$id_cupon]);
        $mensaje_dashboard = "<div class='alert alert-warning text-center fw-bold'>Cupón desactivado.</div>";
    }
}

// ==========================================
// 2. BUSCADOR DE VENTAS INTELIGENTE
// ==========================================
$search = $_GET['q'] ?? '';
$where_sql = "";
$params = [];

if (!empty($search)) {
    // Busca por ID Venta, ID Usuario o Nombre del Usuario
    $where_sql = "WHERE v.id_venta LIKE ? OR u.id_usuario LIKE ? OR u.nombre LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$sql_ventas = "SELECT v.*, u.nombre, u.id_usuario 
               FROM ventas v 
               JOIN usuarios u ON v.id_usuario = u.id_usuario 
               $where_sql 
               ORDER BY v.fecha DESC";

$stmt_ventas = $pdo->prepare($sql_ventas);
$stmt_ventas->execute($params);
$ventas = $stmt_ventas->fetchAll();

// ==========================================
// 3. CONSULTAS PARA LOS PANELES EXTRA
// ==========================================
// Obtener Cupones Activos
$cupones = $pdo->query("SELECT * FROM cupones WHERE estado = 'activo' ORDER BY id_cupon DESC")->fetchAll();

// Obtener Mensajes Recientes
$mensajes = $pdo->query("SELECT * FROM mensajes_contacto ORDER BY fecha DESC LIMIT 5")->fetchAll();

// Estadísticas Rápidas
$total_ingresos = $pdo->query("SELECT SUM(total) FROM ventas WHERE estado_venta = 'completada'")->fetchColumn();
$total_pedidos = $pdo->query("SELECT COUNT(id_venta) FROM ventas")->fetchColumn();
$total_clientes = $pdo->query("SELECT COUNT(id_usuario) FROM usuarios WHERE rol = 'cliente'")->fetchColumn();

require_once 'includes/header.php';
$modales_detalles = ''; // Variable para guardar los modales y que no rompan la tabla
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2" style="border-color: var(--pastel-pink) !important;">
    <h2 class="section-title mb-0" style="font-size: 2.8rem;">Panel de Administración</h2>
    <a href="admin_productos.php" class="btn btn-pastel-primary"><i class="bi bi-box-seam"></i> GESTIONAR PELUCHES</a>
</div>

<?php echo $mensaje_dashboard; ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center border-0" style="background: linear-gradient(135deg, #fff7fa, #ffe0eb);">
            <h5 class="text-muted mb-1">Ingresos Totales</h5>
            <h3 class="fw-bold" style="color: var(--accent-rose);"><?php echo number_format($total_ingresos ?? 0, 2); ?> Bs</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center border-0" style="background: linear-gradient(135deg, #fffafb, #f8c8dc);">
            <h5 class="text-muted mb-1">Pedidos Realizados</h5>
            <h3 class="fw-bold text-dark"><?php echo $total_pedidos; ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center border-0" style="background: linear-gradient(135deg, #fff7fa, #ffdce8);">
            <h5 class="text-muted mb-1">Clientes Registrados</h5>
            <h3 class="fw-bold text-dark"><?php echo $total_clientes; ?></h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0" style="color: var(--text-dark);"><i class="bi bi-receipt"></i> Órdenes Recientes</h4>
                
                <form method="GET" class="d-flex w-50">
                    <input type="text" name="q" class="form-control me-2" placeholder="ID Venta, ID Cliente o Nombre..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-pastel-primary"><i class="bi bi-search"></i></button>
                    <?php if($search): ?>
                        <a href="dashboard.php" class="btn btn-outline-secondary ms-2"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead>
                        <tr><th>Nº Venta</th><th>Cliente (ID)</th><th>Fecha</th><th>Total</th><th>Detalle</th></tr>
                    </thead>
                    <tbody>
                        <?php if(count($ventas) > 0): ?>
                            <?php foreach($ventas as $v): ?>
                                <tr>
                                    <td class="fw-bold" style="color: var(--accent-rose);">#<?php echo $v['id_venta']; ?></td>
                                    <td>
                                        <span class="fw-bold"><?php echo $v['nombre']; ?></span><br>
                                        <small class="text-muted">ID: <?php echo $v['id_usuario']; ?></small>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($v['fecha'])); ?></td>
                                    <td class="fw-bold"><?php echo number_format($v['total'], 2); ?> Bs</td>
                                    <td>
                                        <button class="btn btn-sm btn-pastel-secondary" data-bs-toggle="modal" data-bs-target="#modalDetalle<?php echo $v['id_venta']; ?>"><i class="bi bi-eye"></i> Ver</button>
                                    </td>
                                </tr>

                                <?php
                                // Preparamos el Modal para cada venta (Fuera de la tabla)
                                $s_det = $pdo->prepare("SELECT dv.*, p.nombre, p.imagen FROM detalle_venta dv JOIN productos p ON dv.id_producto = p.id_producto WHERE dv.id_venta = ?");
                                $s_det->execute([$v['id_venta']]);
                                $detalles = $s_det->fetchAll();
                                
                                $modal_actual = "
                                <div class='modal fade' id='modalDetalle{$v['id_venta']}' tabindex='-1' aria-hidden='true'>
                                    <div class='modal-dialog modal-dialog-centered'>
                                        <div class='modal-content'>
                                            <div class='modal-header' style='background: var(--soft-pink);'>
                                                <h5 class='modal-title fw-bold text-dark'>Detalle Venta #{$v['id_venta']}</h5>
                                                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                            </div>
                                            <div class='modal-body text-start'>
                                                <p class='mb-2'><strong>Cliente:</strong> {$v['nombre']} (ID: {$v['id_usuario']})</p>
                                                <p class='mb-3'><strong>Fecha:</strong> {$v['fecha']}</p>
                                                <ul class='list-group list-group-flush'>";
                                                    foreach($detalles as $d){
                                                        $precio_u = $d['subtotal'] / $d['cantidad'];
                                                        $img = $d['imagen'] ? $d['imagen'] : 'default.png';
                                                        $modal_actual .= "
                                                        <li class='list-group-item d-flex justify-content-between align-items-center px-0'>
                                                            <div class='d-flex align-items-center'>
                                                                <img src='uploads/{$img}' width='40' class='rounded me-2 border'>
                                                                <div>
                                                                    <span class='fw-bold'>{$d['nombre']}</span><br>
                                                                    <small class='text-muted'>{$d['cantidad']} x " . number_format($precio_u, 2) . " Bs</small>
                                                                </div>
                                                            </div>
                                                            <span class='fw-bold' style='color: var(--accent-rose);'>" . number_format($d['subtotal'], 2) . " Bs</span>
                                                        </li>";
                                                    }
                                $modal_actual .= "
                                                </ul>
                                                <div class='text-end mt-3 border-top pt-2'>
                                                    <h4 class='fw-bold' style='color: var(--accent-rose);'>TOTAL: " . number_format($v['total'], 2) . " Bs</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>";
                                $modales_detalles .= $modal_actual;
                                ?>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="py-4 text-muted">No se encontraron ventas con esa búsqueda.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        
        <div class="card p-3 mb-4" style="border: 2px dashed var(--pastel-pink);">
            <h5 class="mb-3 text-center" style="color: var(--accent-rose);"><i class="bi bi-ticket-perforated"></i> Gestión de Cupones</h5>
            
            <form method="POST" class="mb-3">
                <input type="hidden" name="crear_cupon" value="1">
                <div class="input-group input-group-sm">
                    <input type="text" name="codigo" class="form-control" placeholder="Ej: VERANO20" required style="text-transform: uppercase;">
                    <input type="number" name="descuento" class="form-control w-25" placeholder="%" min="1" max="99" required>
                    <button class="btn btn-pastel-primary" type="submit">Crear</button>
                </div>
            </form>

            <div style="max-height: 150px; overflow-y: auto;">
                <ul class="list-group list-group-flush">
                    <?php if(count($cupones) > 0): ?>
                        <?php foreach($cupones as $c): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-1">
                                <span class="fw-bold text-dark"><?php echo $c['codigo']; ?> <span class="badge bg-success">-<?php echo $c['descuento_porcentaje']; ?>%</span></span>
                                <form method="POST" onsubmit="return confirm('¿Desactivar este cupón?');">
                                    <input type="hidden" name="eliminar_cupon" value="1">
                                    <input type="hidden" name="id_cupon" value="<?php echo $c['id_cupon']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="bi bi-x"></i></button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center small mb-0">No hay cupones activos.</p>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="card p-3">
            <h5 class="mb-3 text-center" style="color: var(--accent-rose);"><i class="bi bi-envelope-paper"></i> Últimos Mensajes</h5>
            <div style="max-height: 250px; overflow-y: auto;">
                <?php if(count($mensajes) > 0): ?>
                    <?php foreach($mensajes as $m): ?>
                        <div class="border-bottom mb-2 pb-2">
                            <div class="d-flex justify-content-between">
                                <strong style="font-size: 0.9rem;"><?php echo $m['nombre']; ?></strong>
                                <small class="text-muted" style="font-size: 0.75rem;"><?php echo date('d/m', strtotime($m['fecha'])); ?></small>
                            </div>
                            <small class="text-muted d-block" style="font-size: 0.8rem;"><?php echo $m['correo']; ?></small>
                            <p class="mb-0 mt-1" style="font-size: 0.85rem; color: var(--text-dark); background: var(--white-soft); padding: 5px; border-radius: 5px;"><?php echo $m['mensaje']; ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center small mb-0">La bandeja está vacía.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php 
// Imprimir los modales al final de la página
echo $modales_detalles; 
require_once 'includes/footer.php'; 
?>