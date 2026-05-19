<?php
require_once 'config/conexion.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    $id_prod = $_POST['id_producto'];

    if ($accion == 'agregar') {
        // Verificar si ya está en favoritos
        $stmt_check = $pdo->prepare("SELECT id_favorito FROM favoritos WHERE id_usuario = ? AND id_producto = ?");
        $stmt_check->execute([$id_usuario, $id_prod]);
        if (!$stmt_check->fetch()) {
            $pdo->prepare("INSERT INTO favoritos (id_usuario, id_producto) VALUES (?, ?)")->execute([$id_usuario, $id_prod]);
            $mensaje = "<div class='alert alert-success'>Peluche añadido a tu lista de deseos.</div>";
        } else {
            $mensaje = "<div class='alert alert-warning'>Este peluche ya está en tus favoritos.</div>";
        }
    }

    if ($accion == 'eliminar') {
        $pdo->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_producto = ?")->execute([$id_usuario, $id_prod]);
        $mensaje = "<div class='alert alert-info'>Peluche removido de favoritos.</div>";
    }
}

// Obtener la lista de favoritos del usuario
$sql = "SELECT f.id_favorito, p.* FROM favoritos f JOIN productos p ON f.id_producto = p.id_producto WHERE f.id_usuario = ? ORDER BY f.fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_usuario]);
$favoritos = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<h2 style="color: var(--neon-pink);" class="mb-4"><i class="bi bi-heart-fill"></i> MI LISTA DE DESEOS</h2>
<?php echo $mensaje; ?>

<div class="row">
    <?php if(count($favoritos) > 0): ?>
        <?php foreach($favoritos as $f): ?>
            <div class="col-md-3 mb-4">
                <div class="card p-3 text-center border-danger h-100">
                    <?php $img = $f['imagen'] ? $f['imagen'] : 'default.png'; ?>
                    <img src="uploads/<?php echo $img; ?>" class="img-fluid rounded mb-2" style="height: 150px; object-fit: cover;">
                    <h5 class="text-light"><?php echo $f['nombre']; ?></h5>
                    <p style="color: var(--neon-cyan); font-weight: bold;">$<?php echo number_format($f['precio'], 2); ?></p>
                    
                    <div class="mt-auto">
                        <form action="favoritos.php" method="POST" class="mb-2">
                            <input type="hidden" name="id_producto" value="<?php echo $f['id_producto']; ?>">
                            <input type="hidden" name="accion" value="eliminar">
                            <button type="submit" class="btn btn-outline-danger w-100 btn-sm">ELIMINAR</button>
                        </form>
                        <form action="carrito.php" method="POST">
                            <input type="hidden" name="id_producto" value="<?php echo $f['id_producto']; ?>">
                            <input type="hidden" name="accion" value="agregar">
                            <button type="submit" class="btn btn-neon-cyan w-100 btn-sm">AL CARRITO</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12"><div class="alert bg-dark text-light border-pink">Aún no tienes peluches favoritos.</div></div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>