<?php
require_once 'config/conexion.php';
$mensaje_estado = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $mensaje = trim($_POST['mensaje']);

    try {
        $stmt = $pdo->prepare("INSERT INTO mensajes_contacto (nombre, correo, mensaje) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $correo, $mensaje]);
        $mensaje_estado = "<div class='alert alert-success text-center fw-bold' style='border-radius: 20px; background-color: var(--light-rose); color: var(--accent-rose); border: 1px solid var(--pastel-pink);'>¡Gracias por escribirnos! Hemos recibido tu mensaje de ternura. ✨</div>";
    } catch (Exception $e) {
        $mensaje_estado = "<div class='alert alert-danger text-center'>" . $e->getMessage() . "</div>";
    }
}
require_once 'includes/header.php';
?>

<div class="row justify-content-center mt-4 mb-5">
    <div class="col-md-6">
        <div class="card p-5">
            <h2 class="text-center mb-2" style="font-family: 'Great Vibes', cursive; font-size: 3.5rem;">Contáctanos</h2>
            <p class="text-center text-muted mb-4">¿Tienes dudas sobre nuestros peluches? ¡Escríbenos!</p>
            
            <?php echo $mensaje_estado; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold mb-1" style="color: var(--text-dark);">Tu Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold mb-1" style="color: var(--text-dark);">Correo Electrónico</label>
                    <input type="email" name="correo" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold mb-1" style="color: var(--text-dark);">Mensaje</label>
                    <textarea name="mensaje" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-pastel-primary w-100 fs-5">ENVIAR MENSAJE <i class="bi bi-send-heart"></i></button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>