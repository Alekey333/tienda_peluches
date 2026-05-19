<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

$id = $_GET['id'];
$p = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?"); $p->execute([$id]); $prod = $p->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cat = $_POST['id_categoria']; $nombre = $_POST['nombre']; $marca = $_POST['marca'];
    $desc = $_POST['descripcion']; $precio = $_POST['precio']; $stock = $_POST['stock']; $estado = $_POST['estado'];
    
    $nombre_img = $prod['imagen']; // Conserva la imagen actual por defecto
    if (!empty($_FILES['imagen']['name'])) {
        if ($nombre_img != 'default.png' && file_exists('uploads/'.$nombre_img)) { unlink('uploads/'.$nombre_img); }
        $nombre_img = time() . '_' . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], 'uploads/' . $nombre_img);
    }

    $sql = "UPDATE productos SET id_categoria=?, nombre=?, marca=?, descripcion=?, precio=?, stock=?, imagen=?, estado=? WHERE id_producto=?";
    $pdo->prepare($sql)->execute([$id_cat, $nombre, $marca, $desc, $precio, $stock, $nombre_img, $estado, $id]);
    header("Location: admin_productos.php"); exit();
}
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
require_once 'includes/header.php';
?>
<div class="card p-4 mx-auto shadow-lg" style="max-width: 700px; border-color: var(--neon-purple);">
    <h3 class="text-center mb-4 text-warning">EDITAR PELUCHE</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3"><label>NOMBRE</label><input type="text" name="nombre" class="form-control" value="<?php echo $prod['nombre']; ?>" required></div>
            <div class="col-md-6 mb-3"><label>MARCA</label><input type="text" name="marca" class="form-control" value="<?php echo $prod['marca']; ?>" required></div>
            <div class="col-md-6 mb-3">
                <label>CATEGORÍA</label>
                <select name="id_categoria" class="form-control" required>
                    <?php foreach($categorias as $c): ?>
                        <option value="<?php echo $c['id_categoria']; ?>" <?php echo ($c['id_categoria']==$prod['id_categoria'])?'selected':''; ?>><?php echo $c['nombre_categoria']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3"><label>PRECIO</label><input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $prod['precio']; ?>" required></div>
            <div class="col-md-3 mb-3"><label>STOCK</label><input type="number" name="stock" class="form-control" value="<?php echo $prod['stock']; ?>" required></div>
            <div class="col-md-12 mb-3"><label>DESCRIPCIÓN</label><textarea name="descripcion" class="form-control" rows="2"><?php echo $prod['descripcion']; ?></textarea></div>
            <div class="col-md-8 mb-4">
                <label>CAMBIAR IMAGEN (Opcional)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            <div class="col-md-4 mb-4">
                <label>ESTADO</label>
                <select name="estado" class="form-control">
                    <option value="activo" <?php echo ($prod['estado']=='activo')?'selected':''; ?>>Activo</option>
                    <option value="inactivo" <?php echo ($prod['estado']=='inactivo')?'selected':''; ?>>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="d-flex gap-3"><a href="admin_productos.php" class="btn btn-outline-secondary w-50">CANCELAR</a><button type="submit" class="btn btn-warning w-50 fw-bold">ACTUALIZAR</button></div>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>