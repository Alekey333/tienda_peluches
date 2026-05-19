<?php
require_once 'config/conexion.php';
// Nota: La landing page puede ser vista sin iniciar sesión, pero restringiremos compras/favoritos.

// Obtener categorías
$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll();

// Obtener productos activos
$sql = "SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria WHERE p.estado = 'activo' ORDER BY p.id_producto DESC";
$productos = $pdo->query($sql)->fetchAll();

require_once 'includes/header.php';
?>

<div class="p-5 mb-5 rounded shadow-lg text-center" style="background: linear-gradient(45deg, rgba(255,0,127,0.2), rgba(176,38,255,0.2)); border: 2px solid var(--neon-pink);">
    <h1 class="display-4 fw-bold" style="text-shadow: 0 0 20px var(--neon-pink);">Bienvenido a Neon Plushies</h1>
    <p class="lead" style="color: var(--neon-cyan);">Los peluches más suaves y mágicos de la red.</p>
    <?php if(!isset($_SESSION['id_usuario'])): ?>
        <a href="registro.php" class="btn btn-neon-pink btn-lg mt-3">ÚNETE AHORA</a>
    <?php endif; ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2" style="border-color: var(--neon-purple) !important;">
    <h3 style="color: var(--neon-cyan);">✨ PRODUCTOS DESTACADOS</h3>
</div>

<div class="row">
    <?php if(count($productos) > 0): ?>
        <?php foreach($productos as $p): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 p-3 text-center flotar">
                    <?php $img = $p['imagen'] ? $p['imagen'] : 'default.png'; ?>
                    <img src="uploads/<?php echo $img; ?>" class="img-fluid mb-3 rounded shadow-sm" style="height: 200px; object-fit: cover;">
                    
                    <span class="badge bg-dark border border-info mb-2" style="color: var(--neon-cyan);"><?php echo $p['nombre_categoria']; ?></span>
                    <h5 class="text-uppercase" style="color: #fff;"><?php echo $p['nombre']; ?></h5>
                    <p class="text-muted small mb-2"><?php echo $p['marca']; ?></p>
                    <p class="fs-3 fw-bold" style="color: var(--neon-pink);">$<?php echo number_format($p['precio'], 2); ?></p>
                    
                    <div class="mt-auto d-flex gap-2">
                        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'cliente'): ?>
                            <form action="favoritos.php" method="POST" class="w-25">
                                <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                                <input type="hidden" name="accion" value="agregar">
                                <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-heart-fill"></i></button>
                            </form>
                            <form action="carrito.php" method="POST" class="w-75">
                                <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                                <input type="hidden" name="accion" value="agregar">
                                <button type="submit" class="btn btn-neon-cyan w-100 fw-bold" <?php echo ($p['stock']<=0)?'disabled':''; ?>>
                                    <?php echo ($p['stock']<=0)?'AGOTADO':'<i class="bi bi-cart-plus"></i> AÑADIR'; ?>
                                </button>
                            </form>
                        <?php elseif(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                            <button class="btn btn-secondary w-100" disabled>VISTA ADMIN</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-neon-purple w-100">INICIA SESIÓN PARA COMPRAR</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12"><div class="alert alert-info text-center">No hay peluches disponibles en este momento.</div></div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>