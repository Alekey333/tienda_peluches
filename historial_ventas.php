<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

// Obtiene TODAS las ventas del sistema, cruzando con la tabla usuarios
$sql = "SELECT v.*, u.nombre, u.correo FROM ventas v JOIN usuarios u ON v.id_usuario = u.id_usuario ORDER BY v.fecha DESC";
$ventas = $pdo->query($sql)->fetchAll();
require_once 'includes/header.php';
?>

<div class="card p-4 border-warning shadow-lg" style="background: rgba(0,0,0,0.4);">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h3 class="text-warning mb-0"><i class="bi bi-receipt"></i> HISTORIAL GLOBAL DE VENTAS</h3>
        <input type="text" id="busVenta" class="form-control border-warning" style="width: 300px;" placeholder="Buscar cliente o ID..." onkeyup="filtrarV()">
    </div>
    
    <div class="table-responsive">
        <table class="table table-dark table-hover text-center align-middle" id="tablaV">
            <thead style="border-bottom: 2px solid #ffc107;">
                <tr class="text-info"><th>ID VENTA</th><th>CLIENTE</th><th>CORREO</th><th>FECHA Y HORA</th><th>TOTAL</th><th>ESTADO</th></tr>
            </thead>
            <tbody>
                <?php if(count($ventas) > 0): ?>
                    <?php foreach($ventas as $v): ?>
                        <tr class="fila-v">
                            <td class="fw-bold text-light">#<?php echo $v['id_venta']; ?></td>
                            <td class="text-uppercase" style="color: var(--neon-pink);"><?php echo $v['nombre']; ?></td>
                            <td class="text-muted"><?php echo $v['correo']; ?></td>
                            <td><?php echo $v['fecha']; ?></td>
                            <td class="text-success fw-bold fs-5">$<?php echo number_format($v['total'], 2); ?></td>
                            <td><span class="badge bg-success text-uppercase"><?php echo $v['estado_venta']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="py-4 text-muted">Aún no se han registrado ventas en el sistema.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filtrarV() {
    let filtro = document.getElementById('busVenta').value.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    let filas = document.getElementById('tablaV').getElementsByClassName('fila-v');
    for(let f of filas) {
        let texto = f.innerText.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
        f.style.display = texto.includes(filtro) ? "" : "none";
    }
}
</script>
<?php require_once 'includes/footer.php'; ?>