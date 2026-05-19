<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

// Lógica para Crear Categoría
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'crear') {
    $nombre = $_POST['nombre_categoria'];
    $desc = $_POST['descripcion'];
    $pdo->prepare("INSERT INTO categorias (nombre_categoria, descripcion) VALUES (?, ?)")->execute([$nombre, $desc]);
    header("Location: admin_categorias.php"); exit();
}

// Lógica para Eliminar Categoría
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?")->execute([$_GET['del']]);
    header("Location: admin_categorias.php"); exit();
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id_categoria DESC")->fetchAll();
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--neon-purple);"><i class="bi bi-tags"></i> GESTIÓN DE CATEGORÍAS</h2>
    <button class="btn btn-neon-pink shadow-lg fw-bold" data-bs-toggle="modal" data-bs-target="#modalCrear">➕ NUEVA CATEGORÍA</button>
</div>

<div class="table-responsive rounded shadow-lg border border-purple" style="border-color: var(--neon-purple) !important;">
    <table class="table table-dark table-hover align-middle text-center mb-0">
        <thead style="border-bottom: 2px solid var(--neon-purple);">
            <tr><th>ID</th><th>NOMBRE</th><th>DESCRIPCIÓN</th><th>ACCIÓN</th></tr>
        </thead>
        <tbody>
            <?php foreach($categorias as $c): ?>
                <tr>
                    <td class="text-info fw-bold">#<?php echo $c['id_categoria']; ?></td>
                    <td class="text-uppercase fw-bold" style="color: var(--neon-pink);"><?php echo $c['nombre_categoria']; ?></td>
                    <td class="text-muted"><?php echo $c['descripcion']; ?></td>
                    <td>
                        <a href="admin_categorias.php?del=<?php echo $c['id_categoria']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría? Se borrarán los productos asociados.');"><i class="bi bi-trash"></i> ELIMINAR</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: var(--dark-bg); border: 1px solid var(--neon-pink); box-shadow: 0 0 20px rgba(255,0,127,0.4);">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" style="color: var(--neon-cyan);">AGREGAR CATEGORÍA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="admin_categorias.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="crear">
                    <div class="mb-3"><label>NOMBRE DE CATEGORÍA</label><input type="text" name="nombre_categoria" class="form-control" required></div>
                    <div class="mb-3"><label>DESCRIPCIÓN</label><textarea name="descripcion" class="form-control" rows="3" required></textarea></div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="submit" class="btn btn-neon-pink w-100">GUARDAR CATEGORÍA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>