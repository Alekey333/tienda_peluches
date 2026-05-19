<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] == 'admin') { header("Location: index.php"); exit(); }
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }

$mensaje = '';
$compra_exitosa = false; // Variable para activar el video

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    if ($accion == 'agregar') {
        $id_prod = $_POST['id_producto'];
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?"); $stmt->execute([$id_prod]);
        $prod = $stmt->fetch();
        if ($prod) {
            if (isset($_SESSION['carrito'][$id_prod])) {
                if ($_SESSION['carrito'][$id_prod]['cantidad'] < $prod['stock']) { $_SESSION['carrito'][$id_prod]['cantidad']++; } 
                else { $mensaje = "<div class='alert alert-warning'>Stock máximo alcanzado.</div>"; }
            } else {
                $_SESSION['carrito'][$id_prod] = [ 'nombre' => $prod['nombre'], 'precio' => $prod['precio'], 'imagen' => ($prod['imagen'] ?: 'default.png'), 'cantidad' => 1 ];
            }
        }
    }
    if ($accion == 'actualizar') {
        $id_prod = $_POST['id_producto']; $nueva_cant = (int)$_POST['cantidad'];
        if ($nueva_cant <= 0) { unset($_SESSION['carrito'][$id_prod]); } 
        else {
            $stmt_stock = $pdo->prepare("SELECT stock FROM productos WHERE id_producto = ?"); $stmt_stock->execute([$id_prod]);
            $stock_real = $stmt_stock->fetchColumn();
            $_SESSION['carrito'][$id_prod]['cantidad'] = ($nueva_cant <= $stock_real) ? $nueva_cant : $stock_real;
        }
    }
    if ($accion == 'eliminar') { unset($_SESSION['carrito'][$_POST['id_producto']]); }
    if ($accion == 'vaciar') { $_SESSION['carrito'] = []; }

    // PROCESAR COMPRA Y ACTIVAR VIDEO
    if ($accion == 'comprar' && count($_SESSION['carrito']) > 0) {
        try {
            $total = 0; foreach ($_SESSION['carrito'] as $item) $total += ($item['precio'] * $item['cantidad']);
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO ventas (id_usuario, total, estado_venta) VALUES (?, ?, 'completada')")->execute([$_SESSION['id_usuario'], $total]);
            $id_venta = $pdo->lastInsertId();
            
            foreach ($_SESSION['carrito'] as $id_prod => $item) {
                $subtotal = $item['precio'] * $item['cantidad'];
                $pdo->prepare("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, subtotal) VALUES (?, ?, ?, ?)")->execute([$id_venta, $id_prod, $item['cantidad'], $subtotal]);
                $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?")->execute([$item['cantidad'], $id_prod]);
            }
            $pdo->commit();
            $_SESSION['carrito'] = [];
            $compra_exitosa = true; // ACTIVAMOS EL VIDEO
        } catch (Exception $e) { $pdo->rollBack(); $mensaje = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>"; }
    }
}

require_once 'includes/header.php';
$total_general = 0;
?>

<style>
@keyframes fadeInOverlay { from { opacity: 0; } to { opacity: 1; } }
@keyframes zoomVideo { 0% { transform: scale(0); opacity: 0; } 80% { transform: scale(1.1); } 100% { transform: scale(1); opacity: 1; } }
@keyframes textUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<div class="d-flex justify-content-between mb-4 border-bottom pb-3" style="border-color: var(--neon-cyan) !important;">
    <h2 style="color: var(--neon-cyan);"><i class="bi bi-cart3"></i> CARRITO DE COMPRAS</h2>
</div>
<?php echo $mensaje; ?>

<div class="card p-0 shadow-lg border-info">
    <div class="table-responsive">
        <table class="table table-dark align-middle text-center mb-0">
            <thead>
                <tr style="border-bottom: 2px solid var(--neon-cyan);">
                    <th>IMAGEN</th><th>PELUCHE</th><th>CANTIDAD</th><th>PRECIO</th><th>SUBTOTAL</th><th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($_SESSION['carrito']) && !$compra_exitosa): ?>
                    <tr><td colspan="6" class="py-5 text-muted">CARRITO VACÍO</td></tr>
                <?php else: ?>
                    <?php foreach($_SESSION['carrito'] as $id => $item): ?>
                        <?php $subtotal = $item['precio'] * $item['cantidad']; $total_general += $subtotal; ?>
                        <tr>
                            <td><img src="uploads/<?php echo $item['imagen']; ?>" width="60" class="rounded"></td>
                            <td class="text-uppercase fw-bold"><?php echo $item['nombre']; ?></td>
                            <td style="width: 150px;">
                                <form action="carrito.php" method="POST" class="d-flex justify-content-center">
                                    <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" class="form-control form-control-sm text-center mx-1" style="width: 60px;">
                                    <button type="submit" class="btn btn-sm btn-outline-info"><i class="bi bi-arrow-repeat"></i></button>
                                </form>
                            </td>
                            <td><?php echo number_format($item['precio'], 2); ?> Bs</td>
                            <td style="color: var(--neon-pink); font-weight: bold;"><?php echo number_format($subtotal, 2); ?> Bs</td>
                            <td>
                                <form action="carrito.php" method="POST" onsubmit="return confirm('¿Quitar este peluche de tu carrito?');">
                                    <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if(!empty($_SESSION['carrito'])): ?>
    <div class="card-footer d-flex justify-content-between align-items-center p-4">
        <form action="carrito.php" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres vaciar todo el carrito?');">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn btn-outline-danger fw-bold">VACIAR CARRITO</button>
        </form>
        <div class="text-end">
            <h3 class="mb-3">TOTAL: <span style="color: var(--neon-pink);"><?php echo number_format($total_general, 2); ?> Bs</span></h3>
            <form action="carrito.php" method="POST" onsubmit="return confirm('¿Confirmar y procesar el pago final?');">
                <input type="hidden" name="accion" value="comprar">
                <button type="submit" class="btn btn-neon-cyan px-5 py-2 fs-5 fw-bold">PROCESAR PAGO</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if($compra_exitosa): ?>
<div id="videoModalSuccess" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.85); z-index: 9999; display: flex; justify-content: center; align-items: center; flex-direction: column; animation: fadeInOverlay 0.5s forwards;">
    
    <button onclick="cerrarVideo()" class="btn btn-outline-light position-absolute border-0" style="top: 30px; right: 40px; font-size: 2.5rem; z-index: 10000;"><i class="bi bi-x-circle-fill"></i></button>
    
    <div style="position: relative; width: 350px; height: 350px; border-radius: 50%; overflow: hidden; border: 8px solid var(--neon-cyan); box-shadow: 0 0 40px var(--neon-cyan); animation: zoomVideo 0.8s ease-out forwards; display: flex; justify-content: center; align-items: center; background: #000;">
        
        <video id="videoExito" autoplay loop style="width: 100%; height: 100%; object-fit: cover; pointer-events: none;">
            <source src="media/video_compra.mp4" type="video/mp4">
            Tu navegador no soporta videos HTML5.
        </video>
        
    </div>
    
    <h1 class="mt-5 fw-bold text-center" style="color: var(--neon-pink); text-shadow: 0 0 20px var(--neon-pink); animation: textUp 1s ease-out forwards; animation-delay: 0.5s; opacity: 0;">¡Su compra fue realizada con éxito!</h1>
    
    <a href="mis_compras.php" class="btn btn-neon-cyan mt-4 fs-5" style="animation: textUp 1s ease-out forwards; animation-delay: 0.8s; opacity: 0;">VER MI RECIBO</a>
</div>

<script>
function cerrarVideo() {
    let modal = document.getElementById('videoModalSuccess');
    let video = document.getElementById('videoExito');
    
    // 1. Pausar el video y silenciarlo
    if (video) {
        video.pause();
        video.currentTime = 0; // Lo regresa al segundo 0 por si se vuelve a abrir
    }
    
    // 2. Ocultar la ventana flotante
    modal.style.display = 'none';
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>