<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id_cat = $_POST['id_categoria']; $nombre = $_POST['nombre']; $marca = $_POST['marca'];
        $desc = $_POST['descripcion']; $precio = $_POST['precio']; $stock = $_POST['stock']; $estado = $_POST['estado'];
        
        $nombre_img = 'default.png';
        if (!empty($_FILES['imagen']['name'])) {
            $nombre_img = time() . '_' . basename($_FILES['imagen']['name']);
            move_uploaded_file($_FILES['imagen']['tmp_name'], 'uploads/' . $nombre_img);
        }

        $sql = "INSERT INTO productos (id_categoria, nombre, marca, descripcion, precio, stock, imagen, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$id_cat, $nombre, $marca, $desc, $precio, $stock, $nombre_img, $estado]);
        header("Location: admin_productos.php"); exit();
    } catch (Exception $e) { $mensaje = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>"; }
}

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
require_once 'includes/header.php';
?>

<div class="card p-4 mx-auto shadow-lg" style="max-width: 700px; border-color: var(--neon-cyan);">
    <h3 class="text-center mb-4" style="color: var(--neon-cyan);">AÑADIR NUEVO PELUCHE</h3>
    <?php echo $mensaje; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3"><label>NOMBRE</label><input type="text" name="nombre" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label>MARCA</label><input type="text" name="marca" class="form-control" required></div>
            <div class="col-md-6 mb-3">
                <label>CATEGORÍA</label>
                <select name="id_categoria" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <?php foreach($categorias as $c): ?><option value="<?php echo $c['id_categoria']; ?>"><?php echo $c['nombre_categoria']; ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3"><label>PRECIO</label><input type="number" step="0.01" name="precio" class="form-control" required></div>
            <div class="col-md-3 mb-3"><label>STOCK</label><input type="number" name="stock" class="form-control" required></div>
            <div class="col-md-12 mb-3"><label>DESCRIPCIÓN</label><textarea name="descripcion" class="form-control" rows="2"></textarea></div>
            <div class="col-md-8 mb-4"><label>IMAGEN DEL PELUCHE</label><input type="file" name="imagen" class="form-control" accept="image/*" required></div>
            <div class="col-md-4 mb-4">
                <label>ESTADO</label>
                <select name="estado" class="form-control"><option value="activo">Activo</option><option value="inactivo">Inactivo</option></select>
            </div>
        </div>
        <div class="d-flex gap-3"><a href="admin_productos.php" class="btn btn-outline-secondary w-50">CANCELAR</a><button type="submit" class="btn btn-neon-cyan w-50">GUARDAR</button></div>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>