<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] == 'admin') { header("Location: index.php"); exit(); }
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }

$mensaje = '';
$compra_exitosa = false; 
$descuento_porcentaje = 0;

// Verificar si hay un cupón activo en la sesión
if(isset($_SESSION['cupon_activo'])) {
    $descuento_porcentaje = $_SESSION['cupon_activo'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    // LÓGICA DEL CUPÓN (NUEVA TABLA 8)
    if ($accion == 'aplicar_cupon') {
        $codigo = trim($_POST['codigo_cupon']);
        $stmt = $pdo->prepare("SELECT descuento_porcentaje FROM cupones WHERE codigo = ? AND estado = 'activo'");
        $stmt->execute([$codigo]);
        $cupon = $stmt->fetch();
        
        if($cupon) {
            $_SESSION['cupon_activo'] = $cupon['descuento_porcentaje'];
            $descuento_porcentaje = $cupon['descuento_porcentaje'];
            $mensaje = "<div class='alert alert-success text-center'>¡Cupón aplicado! Tienes un {$descuento_porcentaje}% de descuento.</div>";
        } else {
            $mensaje = "<div class='alert alert-danger text-center'>Cupón inválido o expirado.</div>";
        }
    }

    if ($accion == 'quitar_cupon') {
        unset($_SESSION['cupon_activo']);
        $descuento_porcentaje = 0;
    }

    if ($accion == 'agregar') {
        $id_prod = $_POST['id_producto'];
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?"); $stmt->execute([$id_prod]);
        $prod = $stmt->fetch();
        if ($prod) {
            if (isset($_SESSION['carrito'][$id_prod])) {
                if ($_SESSION['carrito'][$id_prod]['cantidad'] < $prod['stock']) { $_SESSION['carrito'][$id_prod]['cantidad']++; } 
                else { $mensaje = "<div class='alert alert-warning text-center'>Stock máximo alcanzado.</div>"; }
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
    if ($accion == 'vaciar') { $_SESSION['carrito'] = []; unset($_SESSION['cupon_activo']); }

    // PROCESAR COMPRA 
    if ($accion == 'comprar' && count($_SESSION['carrito']) > 0) {
        try {
            $subtotal_compra = 0; 
            foreach ($_SESSION['carrito'] as $item) $subtotal_compra += ($item['precio'] * $item['cantidad']);
            
            // Aplicar descuento final antes de guardar en la BD
            $descuento_dinero = ($subtotal_compra * $descuento_porcentaje) / 100;
            $total_final = $subtotal_compra - $descuento_dinero;

            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO ventas (id_usuario, total, estado_venta) VALUES (?, ?, 'completada')")->execute([$_SESSION['id_usuario'], $total_final]);
            $id_venta = $pdo->lastInsertId();
            
            foreach ($_SESSION['carrito'] as $id_prod => $item) {
                $sub_item = $item['precio'] * $item['cantidad'];
                $pdo->prepare("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, subtotal) VALUES (?, ?, ?, ?)")->execute([$id_venta, $id_prod, $item['cantidad'], $sub_item]);
                $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?")->execute([$item['cantidad'], $id_prod]);
            }
            $pdo->commit();
            $_SESSION['carrito'] = [];
            unset($_SESSION['cupon_activo']);
            $compra_exitosa = true; 
        } catch (Exception $e) { $pdo->rollBack(); $mensaje = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>"; }
    }
}

require_once 'includes/header.php';
$subtotal_general = 0;
?>

<div class="d-flex justify-content-between mb-4 border-bottom pb-3" style="border-color: var(--pastel-pink) !important;">
    <h2 style="color: var(--accent-rose);"><i class="bi bi-cart3"></i> Mi Carrito de Compras</h2>
</div>
<?php echo $mensaje; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card p-0">
            <div class="table-responsive">
                <table class="table align-middle text-center mb-0">
                    <thead>
                        <tr><th>IMAGEN</th><th>PELUCHE</th><th>CANTIDAD</th><th>PRECIO</th><th>SUBTOTAL</th><th>ACCIÓN</th></tr>
                    </thead>
                    <tbody>
                        <?php if(empty($_SESSION['carrito']) && !$compra_exitosa): ?>
                            <tr><td colspan="6" class="py-5 text-muted fw-bold">Tu carrito está vacío y triste. ¡Llénalo de peluches!</td></tr>
                        <?php else: ?>
                            <?php foreach($_SESSION['carrito'] as $id => $item): ?>
                                <?php $subtotal = $item['precio'] * $item['cantidad']; $subtotal_general += $subtotal; ?>
                                <tr>
                                    <td><img src="uploads/<?php echo $item['imagen']; ?>" width="60" class="rounded" style="border: 2px solid var(--soft-pink);"></td>
                                    <td class="fw-bold" style="color: var(--text-dark);"><?php echo $item['nombre']; ?></td>
                                    <td style="width: 150px;">
                                        <form action="carrito.php" method="POST" class="d-flex justify-content-center">
                                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                                            <input type="hidden" name="accion" value="actualizar">
                                            <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" class="form-control form-control-sm text-center mx-1" style="width: 60px;">
                                            <button type="submit" class="btn btn-sm btn-pastel-primary"><i class="bi bi-arrow-repeat"></i></button>
                                        </form>
                                    </td>
                                    <td><?php echo number_format($item['precio'], 2); ?> Bs</td>
                                    <td style="color: var(--accent-rose); font-weight: bold;"><?php echo number_format($subtotal, 2); ?> Bs</td>
                                    <td>
                                        <form action="carrito.php" method="POST" onsubmit="return confirm('¿Quitar este peluche de tu carrito?');">
                                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 10px;"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php if(!empty($_SESSION['carrito'])): ?>
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card p-4">
            <h4 class="mb-3 text-center" style="border-bottom: 2px dashed var(--pastel-pink); padding-bottom: 10px;">Resumen del Pedido</h4>
            
            <form action="carrito.php" method="POST" class="mb-4">
                <input type="hidden" name="accion" value="aplicar_cupon">
                <div class="input-group">
                    <input type="text" name="codigo_cupon" class="form-control" placeholder="Código de descuento" required>
                    <button class="btn btn-pastel-secondary" type="submit">Aplicar</button>
                </div>
            </form>

            <?php 
                $descuento_dinero = ($subtotal_general * $descuento_porcentaje) / 100;
                $total_final = $subtotal_general - $descuento_dinero;
            ?>

            <div class="d-flex justify-content-between mb-2">
                <span class="fw-bold">Subtotal:</span>
                <span><?php echo number_format($subtotal_general, 2); ?> Bs</span>
            </div>

            <?php if($descuento_porcentaje > 0): ?>
            <div class="d-flex justify-content-between mb-2 text-success fw-bold">
                <span>Descuento (<?php echo $descuento_porcentaje; ?>%):</span>
                <span>- <?php echo number_format($descuento_dinero, 2); ?> Bs</span>
            </div>
            <form action="carrito.php" method="POST" class="text-end mb-3">
                <input type="hidden" name="accion" value="quitar_cupon">
                <button type="submit" class="btn btn-link text-danger p-0" style="font-size: 0.8rem;">Quitar cupón</button>
            </form>
            <?php endif; ?>

            <div class="d-flex justify-content-between mb-4 fs-4" style="border-top: 2px solid var(--soft-pink); padding-top: 10px;">
                <span class="fw-bold" style="color: var(--accent-rose);">Total:</span>
                <span class="fw-bold" style="color: var(--accent-rose);"><?php echo number_format($total_final, 2); ?> Bs</span>
            </div>

            <form action="carrito.php" method="POST" onsubmit="return confirm('¿Confirmar y procesar el pago final?');">
                <input type="hidden" name="accion" value="comprar">
                <button type="submit" class="btn btn-pastel-primary w-100 py-3 fs-5 mb-2">PROCESAR PAGO <i class="bi bi-credit-card"></i></button>
            </form>
            
            <form action="carrito.php" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres vaciar todo el carrito?');">
                <input type="hidden" name="accion" value="vaciar">
                <button type="submit" class="btn btn-outline-danger w-100 fw-bold" style="border-radius: 20px;">VACIAR CARRITO</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if($compra_exitosa): ?>
<style>
@keyframes fadeInOverlay { from { opacity: 0; } to { opacity: 1; } }
@keyframes zoomVideo { 0% { transform: scale(0); opacity: 0; } 80% { transform: scale(1.1); } 100% { transform: scale(1); opacity: 1; } }
@keyframes textUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
<div id="videoModalSuccess" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(255, 240, 245, 0.95); z-index: 9999; display: flex; justify-content: center; align-items: center; flex-direction: column; animation: fadeInOverlay 0.5s forwards;">
    
    <button onclick="cerrarVideo()" class="btn btn-outline-danger position-absolute" style="top: 30px; right: 40px; font-size: 1.5rem; border-radius: 50%; width: 50px; height: 50px; z-index: 10000;"><i class="bi bi-x-lg"></i></button>
    
    <div style="position: relative; width: 350px; height: 350px; border-radius: 50%; overflow: hidden; border: 8px solid var(--pastel-pink); box-shadow: 0 0 40px rgba(255, 182, 193, 0.6); animation: zoomVideo 0.8s ease-out forwards; display: flex; justify-content: center; align-items: center; background: #fff;">
        <video id="videoExito" autoplay loop style="width: 100%; height: 100%; object-fit: cover; pointer-events: none;">
            <source src="media/video_compra.mp4" type="video/mp4">
        </video>
    </div>
    
    <h1 class="mt-5 fw-bold text-center" style="font-family: 'Great Vibes', cursive; font-size: 4rem; color: var(--accent-rose); animation: textUp 1s ease-out forwards; animation-delay: 0.5s; opacity: 0;">¡Compra Mágica Exitosa!</h1>
    
    <a href="mis_compras.php" class="btn btn-pastel-primary mt-4 fs-5 px-5" style="animation: textUp 1s ease-out forwards; animation-delay: 0.8s; opacity: 0;">VER MI RECIBO</a>
</div>

<script>
function cerrarVideo() {
    let modal = document.getElementById('videoModalSuccess');
    let video = document.getElementById('videoExito');
    if (video) { video.pause(); video.currentTime = 0; }
    modal.style.display = 'none';
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>