<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

$sql = "SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC";
$productos = $pdo->query($sql)->fetchAll();
require_once 'includes/header.php';
?>

<div class="card p-4 border-0 mb-4" style="background: rgba(0, 243, 255, 0.05); border-left: 5px solid var(--neon-cyan) !important;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h3 class="mb-0 text-uppercase" style="color: var(--neon-cyan);"><i class="bi bi-box-seam"></i> GESTIÓN DE PELUCHES</h3>
        
        <div class="input-group" style="max-width: 350px;">
            <span class="input-group-text bg-transparent border-info text-info"><i class="bi bi-search"></i></span>
            <input type="text" id="bus" class="form-control border-info text-light" placeholder="Buscar producto..." onkeyup="filtrarTabla()">
        </div>

        <a href="crear_producto.php" class="btn btn-neon-cyan shadow-lg fw-bold">➕ AGREGAR PELUCHE</a>
    </div>
</div>

<div class="table-responsive rounded shadow-lg" style="border: 1px solid rgba(0,243,255,0.2);">
    <table class="table table-dark table-hover align-middle text-center mb-0" id="tablaProd">
        <thead style="background: rgba(0,0,0,0.8); border-bottom: 2px solid var(--neon-cyan);">
            <tr><th>IMG</th><th>NOMBRE</th><th>CATEGORÍA</th><th>PRECIO</th><th>STOCK</th><th>ESTADO</th><th>ACCIONES</th></tr>
        </thead>
        <tbody>
            <?php foreach($productos as $p): ?>
                <tr class="fila-prod">
                    <td><img src="uploads/<?php echo $p['imagen'] ? $p['imagen'] : 'default.png'; ?>" width="50" class="rounded border border-info"></td>
                    <td class="text-uppercase fw-bold"><?php echo $p['nombre']; ?> <br><small class="text-muted"><?php echo $p['marca']; ?></small></td>
                    <td style="color: var(--neon-pink);"><?php echo $p['nombre_categoria']; ?></td>
                    <td class="text-success fw-bold">$<?php echo number_format($p['precio'], 2); ?></td>
                    <td><span class="badge bg-<?php echo ($p['stock']>0)?'info':'danger'; ?>"><?php echo $p['stock']; ?></span></td>
                    <td><span class="badge bg-<?php echo ($p['estado']=='activo')?'success':'secondary'; ?> text-uppercase"><?php echo $p['estado']; ?></span></td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="eliminar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Destruir el registro de <?php echo $p['nombre']; ?>?');"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function filtrarTabla() {
    let input = document.getElementById("bus").value.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    let filas = document.getElementById("tablaProd").getElementsByClassName("fila-prod");
    for (let f of filas) {
        let texto = f.innerText.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
        f.style.display = texto.includes(input) ? "" : "none";
    }
}
</script>
<?php require_once 'includes/footer.php'; ?>