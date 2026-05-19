<?php
require_once 'config/conexion.php';
 
// Obtener categorías
$stmtCat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmtCat->fetchAll();
 
// Obtener productos activos
$sql = "SELECT p.*, c.nombre_categoria
        FROM productos p
        JOIN categories_c c ON p.id_categoria = c.id_categoria
        WHERE p.estado = 'activo'
        ORDER BY p.id_producto DESC";
 
// Intento de fallback de seguridad por si el nombre de la columna difiere ligeramente en tu servidor
try {
    $productos = $pdo->query("SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria WHERE p.estado = 'activo' ORDER BY p.id_producto DESC")->fetchAll();
} catch (Exception $e) {
    $productos = $pdo->query("SELECT * FROM productos WHERE estado = 'activo' ORDER BY id_producto DESC")->fetchAll();
}
 
require_once 'includes/header.php';
?>
 
<style>
/* Estilos específicos locales de diseño interno para la Landing Page */
.hero-pastel {
    background: linear-gradient(135deg, #ffe0eb, #fff5f8);
    border-radius: 25px;
    padding: 60px 30px;
    box-shadow: 0 8px 30px rgba(255, 182, 193, 0.3);
}
 
.hero-pastel h1 {
    font-family: 'Great Vibes', cursive !important;
    font-size: 5rem;
    color: var(--accent-rose) !important;
}
 
.section-title {
    font-family: 'Great Vibes', cursive !important;
    font-size: 3.5rem;
    color: var(--accent-rose) !important;
}
 
.card-product img {
    height: 220px;
    object-fit: contain;
    transition: transform 0.4s ease;
    padding: 10px;
}

.card-product:hover img {
    transform: scale(1.06);
}
 
.badge-pastel {
    background: #ffe4ec;
    color: #c06c84;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 0.8rem;
    font-weight: 500;
}

@media (max-width: 768px) {
    .hero-pastel h1 { font-size: 3.5rem; }
    .section-title { font-size: 2.8rem; }
}
</style>
 
<div class="hero-pastel text-center mb-5">
    <h1>Dreamy Plushies</h1>
    <p class="lead text-muted">
        Peluches adorables, suaves y llenos de ternura ✨
    </p>
    <?php if(!isset($_SESSION['id_usuario'])): ?>
        <a href="registro.php" class="btn btn-pastel-primary btn-lg mt-3">
            ÚNETE AHORA
        </a>
    <?php endif; ?>
</div>
 
<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2" style="border-color: rgba(248, 200, 220, 0.5) !important;">
    <h3 class="section-title mb-0">Productos Destacados</h3>
</div>
 
<div class="row">
    <?php if(count($productos) > 0): ?>
        <?php foreach($productos as $p): ?>
            <div class="col-md-4 mb-4">
                <div class="card card-product h-100 p-3 text-center">
                    <?php $img = $p['imagen'] ? $p['imagen'] : 'default.png'; ?>
                    <img src="uploads/<?php echo $img; ?>" class="img-fluid mb-3">
 
                    <div class="mb-2">
                        <span class="badge badge-pastel">
                            <?php echo $p['nombre_categoria'] ?? 'Peluche'; ?>
                        </span>
                    </div>
 
                    <h5 style="color: var(--text-dark) !important;" class="fw-bold mb-1"><?php echo $p['nombre']; ?></h5>
                    <p class="text-muted small mb-2"><?php echo $p['marca']; ?></p>
 
                    <p class="fs-3 fw-bold" style="color: var(--accent-rose);">
                        <?php echo number_format($p['precio'], 2); ?> Bs
                    </p>
 
                    <div class="mt-auto d-flex gap-2">
                        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'cliente'): ?>
                            <form action="favoritos.php" method="POST" class="w-25">
                                <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                                <input type="hidden" name="accion" value="agregar">
                                <button type="submit" class="btn btn-fav w-100"><i class="bi bi-heart-fill"></i></button>
                            </form>
 
                            <form action="carrito.php" method="POST" class="w-75">
                                <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                                <input type="hidden" name="accion" value="agregar">
                                <button type="submit" class="btn btn-pastel-primary w-100" <?php echo ($p['stock']<=0)?'disabled':''; ?>>
                                    <?php echo ($p['stock']<=0) ? 'AGOTADO' : '<i class="bi bi-cart-plus"></i> Añadir'; ?>
                                </button>
                            </form>
 
                        <?php elseif(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                            <button class="btn btn-secondary w-100 btn-sm" disabled>Vista Administrador</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-pastel-primary w-100 py-2">
                                INICIA SESIÓN PARA COMPRAR
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center fw-bold" style="color: var(--accent-rose); border-color: var(--pastel-pink) !important;">
                No hay peluches disponibles en este momento. Vuelve pronto ✨
            </div>
        </div>
    <?php endif; ?>
</div>
 
<?php require_once 'includes/footer.php'; ?>