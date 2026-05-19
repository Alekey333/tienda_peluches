<?php
// 1. LAS DECLARACIONES 'USE' DEBEN IR SIEMPRE HASTA ARRIBA (Fuera de cualquier if)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'config/conexion.php';

// 2. Verificamos si la carpeta PHPMailer existe
$usar_phpmailer = file_exists('PHPMailer/PHPMailer.php');

// 3. Los 'require' sí pueden ir dentro del condicional
if ($usar_phpmailer) {
    require_once 'PHPMailer/Exception.php';
    require_once 'PHPMailer/PHPMailer.php';
    require_once 'PHPMailer/SMTP.php';
}

if (isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

$mensaje = '';
if (isset($_GET['msg'])) $mensaje = "<div class='alert alert-success fw-bold text-center'>Cuenta creada. Inicie sesión.</div>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $correo = trim($_POST['correo']); 
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            // 1. GENERAR CÓDIGO 2FA
            $codigo_2fa = sprintf("%06d", mt_rand(1, 999999));
            $pdo->prepare("UPDATE usuarios SET codigo_2fa = ?, estado_2fa = 'pendiente' WHERE id_usuario = ?")->execute([$codigo_2fa, $user['id_usuario']]);
            
            $_SESSION['modo_simulacion'] = true; 
            
            // 2. ENVIAR POR PHPMAILER CON TUS CREDENCIALES
            if ($usar_phpmailer) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    
                    // TUS CREDENCIALES DE GMAIL INTEGRADAS
                    $mail->Username   = 'alejandroterceros05@gmail.com'; 
                    $mail->Password   = 'nnzlqzlzpcrfljyd'; 
                    
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port       = 465;

                    $mail->setFrom('alejandroterceros05@gmail.com', 'Neon Plushies Security');
                    $mail->addAddress($user['correo'], $user['nombre']);

                    $htmlContent = "
                    <div style='background:#1a0510; color:#ffe6f2; padding:30px; text-align:center;'>
                        <h2 style='color:#00f3ff;'>NEON PLUSHIES - 2FA</h2>
                        <p>Tu código de acceso temporal es:</p>
                        <h1 style='color:#ff007f; font-size:40px; letter-spacing:8px;'>{$codigo_2fa}</h1>
                    </div>";

                    $mail->isHTML(true);
                    $mail->Subject = 'Codigo de Acceso 2FA - Neon Plushies';
                    $mail->Body    = $htmlContent;

                    $mail->send();
                    
                    // Si se envió con éxito, apagamos la simulación para que solo lo veas en el correo
                    $_SESSION['modo_simulacion'] = false; 
                } catch (Exception $e) {
                    // Si algo falla (bloqueo de red), la simulación se queda activa
                    $_SESSION['modo_simulacion'] = true; 
                }
            }

            // 3. REDIRECCIÓN A LA PANTALLA 2FA
            $_SESSION['temp_id'] = $user['id_usuario'];
            $_SESSION['temp_correo'] = $user['correo'];
            header("Location: 2fa.php"); 
            exit();
            
        } else {
            throw new Exception("Credenciales incorrectas.");
        }
    } catch (Exception $e) { 
        $mensaje = "<div class='alert alert-danger text-center fw-bold'>" . $e->getMessage() . "</div>"; 
    }
}
require_once 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 card p-4 shadow-lg" style="border-color: var(--neon-purple);">
        <h3 class="text-center mb-4" style="color: var(--neon-purple);">INICIAR SESIÓN</h3>
        <?php echo $mensaje; ?>
        <form method="POST">
            <div class="mb-4">
                <label>CORREO ELECTRÓNICO</label>
                <input type="email" name="correo" class="form-control" required autocomplete="off">
            </div>
            <div class="mb-4">
                <label>CONTRASEÑA</label>
                <div class="input-group">
                    <input type="password" id="passLogin" name="password" class="form-control" required>
                    <button class="btn btn-outline-info" type="button" onclick="togglePass('passLogin', 'iconLogin')">
                        <i class="bi bi-eye" id="iconLogin"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-neon-purple w-100 py-2 fs-5 fw-bold">ACCEDER AL SISTEMA</button>
        </form>
    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    let input = document.getElementById(inputId);
    let icon = document.getElementById(iconId);
    if(input.type === "password"){ input.type="text"; icon.classList.replace("bi-eye", "bi-eye-slash"); }
    else { input.type="password"; icon.classList.replace("bi-eye-slash", "bi-eye"); }
}
</script>

<?php require_once 'includes/footer.php'; ?>