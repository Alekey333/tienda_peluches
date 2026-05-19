<?php
require_once 'config/conexion.php';
if (!isset($_SESSION['temp_id'])) { header("Location: login.php"); exit(); }

$id_user = $_SESSION['temp_id'];
// Extraer código de la BD
$stmt = $pdo->prepare("SELECT codigo_2fa FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_user]);
$codigo_real = $stmt->fetchColumn();

$correo_oculto = substr($_SESSION['temp_correo'], 0, 3) . '***@' . explode('@', $_SESSION['temp_correo'])[1];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_ingresado = trim($_POST['codigo']);
    
    if ($codigo_ingresado === $codigo_real) {
        $pdo->prepare("UPDATE usuarios SET estado_2fa = 'verificado', codigo_2fa = NULL WHERE id_usuario = ?")->execute([$id_user]);
        
        $stmt_datos = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt_datos->execute([$id_user]);
        $datos = $stmt_datos->fetch();
        
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $datos['id_usuario'];
        $_SESSION['nombre'] = $datos['nombre'];
        $_SESSION['rol'] = $datos['rol'];
        
        unset($_SESSION['temp_id']); 
        unset($_SESSION['temp_correo']);
        unset($_SESSION['modo_simulacion']);
        header("Location: index.php"); exit();
    } else {
        $mensaje = "<div class='alert alert-danger fw-bold'>Código 2FA incorrecto. Revisa e intenta de nuevo.</div>";
    }
}
require_once 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 card p-4 text-center shadow-lg" style="border-color: var(--neon-cyan);">
        <h3 class="mb-3" style="color: var(--neon-cyan);"><i class="bi bi-shield-lock"></i> VERIFICACIÓN 2FA</h3>
        <p class="text-muted mb-3">Hemos enviado un código de acceso a: <br> <b class="text-light"><?php echo $correo_oculto; ?></b></p>
        
        <?php if(isset($_SESSION['modo_simulacion']) && $_SESSION['modo_simulacion'] == true): ?>
            <div class="alert bg-dark border-warning text-warning fw-bold p-3 mb-4">
                <i class="bi bi-info-circle"></i> MODO SIMULACIÓN ACTIVO (SMTP Bloqueado)<br>
                Tu código temporal es: <span class="fs-3 text-white"><?php echo $codigo_real; ?></span>
            </div>
        <?php endif; ?>

        <?php echo $mensaje; ?>
        
        <form method="POST">
            <input type="text" name="codigo" class="form-control text-center fs-3 mb-4 fw-bold" style="color: var(--neon-pink) !important; letter-spacing: 5px;" maxlength="6" placeholder="000000" required autocomplete="off">
            <button type="submit" class="btn btn-neon-cyan w-100 py-2 fs-5 fw-bold">VERIFICAR IDENTIDAD</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>