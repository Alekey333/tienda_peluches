<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

$sql = "SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC";
$productos = $pdo->query($sql)->fetchAll();
require_once 'includes/header.php';
$modales_prod = ''; // Para los modales de VER
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 text-uppercase" style="color: var(--neon-cyan);"><i class="bi bi-box-seam"></i> GESTIÓN DE PELUCHES</h3>
    <a href="crear_producto.php" class="btn btn-neon-cyan shadow-lg fw-bold">➕ AGREGAR PELUCHE</a>
</div>

<div class="table-responsive rounded shadow-lg">
    <table class="table table-dark table-hover align-middle text-center mb-0">
        <thead style="border-bottom: 2px solid var(--neon-cyan);">
            <tr><th>IMG</th><th>NOMBRE</th><th>CATEGORÍA</th><th>PRECIO</th><th>STOCK</th><th>ESTADO</th><th>ACCIONES</th></tr>
        </thead>
        <tbody>
            <?php foreach($productos as $p): ?>
                <tr>
                    <td><img src="uploads/<?php echo $p['imagen'] ? $p['imagen'] : 'default.png'; ?>" width="50" class="rounded"></td>
                    <td class="text-uppercase fw-bold"><?php echo $p['nombre']; ?></td>
                    <td style="color: var(--neon-pink);"><?php echo $p['nombre_categoria']; ?></td>
                    <td class="text-success fw-bold"><?php echo number_format($p['precio'], 2); ?> Bs</td>
                    <td><span class="badge bg-<?php echo ($p['stock']>0)?'info':'danger'; ?>"><?php echo $p['stock']; ?></span></td>
                    <td><span class="badge bg-<?php echo ($p['estado']=='activo')?'success':'secondary'; ?> text-uppercase"><?php echo $p['estado']; ?></span></td>
                    <td>
                        <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalVerP<?php echo $p['id_producto']; ?>" title="Ver"><i class="bi bi-eye"></i></button>
                        <a href="editar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-outline-warning btn-sm" title="Editar"><i class="bi bi-pencil"></i></a>
                        <a href="eliminar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar permanentemente a <?php echo $p['nombre']; ?>?');" title="Eliminar"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php
                $img = $p['imagen'] ? $p['imagen'] : 'default.png';
                $modales_prod .= "
                <div class='modal fade' id='modalVerP{$p['id_producto']}' tabindex='-1' aria-hidden='true'>
                    <div class='modal-dialog modal-dialog-centered'>
                        <div class='modal-content' style='background: var(--dark-bg); border: 1px solid var(--neon-cyan);'>
                            <div class='modal-header border-bottom-0'>
                                <h5 class='modal-title text-info'>{$p['nombre']}</h5>
                                <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal'></button>
                            </div>
                            <div class='modal-body text-center'>
                                <img src='uploads/{$img}' class='img-fluid rounded mb-3' style='max-height:300px;'>
                                <h4 class='text-success fw-bold'>" . number_format($p['precio'], 2) . " Bs</h4>
                                <p class='text-light'>{$p['descripcion']}</p>
                            </div>
                        </div>
                    </div>
                </div>";
                ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php echo $modales_prod; require_once 'includes/footer.php'; ?>