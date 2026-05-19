<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') { header("Location: index.php"); exit(); }

$id_user = $_SESSION['id_usuario'];
// Obtener las ventas solo del cliente logueado
$sql = "SELECT * FROM ventas WHERE id_usuario = ? ORDER BY fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_user]);
$compras = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="card p-4 border-success shadow-lg" style="background: rgba(0,0,0,0.4);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-success mb-0"><i class="bi bi-bag-check-fill"></i> MI HISTORIAL DE COMPRAS</h3>
    </div>
    
    <div class="table-responsive">
        <table class="table table-dark table-hover text-center align-middle">
            <thead style="border-bottom: 2px solid #198754;">
                <tr class="text-light"><th>ID COMPRA</th><th>FECHA Y HORA</th><th>TOTAL</th><th>ESTADO</th><th>DETALLES</th></tr>
            </thead>
            <tbody>
                <?php if(count($compras) > 0): ?>
                    <?php foreach($compras as $c): ?>
                        <tr>
                            <td class="fw-bold text-info">#<?php echo $c['id_venta']; ?></td>
                            <td><?php echo $c['fecha']; ?></td>
                            <td class="text-success fw-bold fs-5">$<?php echo number_format($c['total'], 2); ?></td>
                            <td><span class="badge bg-success text-uppercase"><?php echo $c['estado_venta']; ?></span></td>
                            <td>
                                <button class="btn btn-outline-info btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalDetalle<?php echo $c['id_venta']; ?>">VER RECIBO</button>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalDetalle<?php echo $c['id_venta']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="background: var(--dark-bg); border: 1px solid #198754; box-shadow: 0 0 20px rgba(25, 135, 84, 0.4);">
                                    <div class="modal-header border-bottom-0">
                                        <h5 class="modal-title text-success fw-bold">RECIBO DE COMPRA #<?php echo $c['id_venta']; ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-start">
                                        <?php
                                        // Obtener los productos dentro de esta compra específica
                                        $s_det = $pdo->prepare("SELECT dv.*, p.nombre FROM detalle_venta dv JOIN productos p ON dv.id_producto = p.id_producto WHERE dv.id_venta = ?");
                                        $s_det->execute([$c['id_venta']]);
                                        $detalles = $s_det->fetchAll();
                                        ?>
                                        <ul class="list-group list-group-flush" style="font-family: 'Courier New', monospace;">
                                            <?php foreach($detalles as $d): ?>
                                                <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                                                    <span><?php echo $d['cantidad']; ?>x <?php echo $d['nombre']; ?></span>
                                                    <span class="text-success">$<?php echo number_format($d['subtotal'], 2); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                            <li class="list-group-item bg-transparent text-light border-success d-flex justify-content-between mt-2">
                                                <strong class="fs-5">TOTAL PAGADO:</strong>
                                                <strong class="fs-5 text-success">$<?php echo number_format($c['total'], 2); ?></strong>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="py-4 text-muted">Aún no has realizado ninguna compra.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>