<?php
// 1. LAS DECLARACIONES 'USE' DEBEN IR SIEMPRE HASTA ARRIBA
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'config/conexion.php';

$usar_phpmailer = file_exists('PHPMailer/PHPMailer.php');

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
            
            $codigo_2fa = sprintf("%06d", mt_rand(1, 999999));
            $pdo->prepare("UPDATE usuarios SET codigo_2fa = ?, estado_2fa = 'pendiente' WHERE id_usuario = ?")->execute([$codigo_2fa, $user['id_usuario']]);
            
            $_SESSION['modo_simulacion'] = true; 
            
            if ($usar_phpmailer) {
                $mail = new PHPMailer(true);
                try {
                    $mail->CharSet    = 'UTF-8';
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'alejandroterceros05@gmail.com'; 
                    $mail->Password   = 'fybnfewdrkugvzmi'; 
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port       = 465;

                    $mail->setFrom('alejandroterceros05@gmail.com', 'Dreamy Plushies Store');
                    $mail->addAddress($user['correo'], $user['nombre']);

                    // --- DISEÑO DE CORREO CURSIVO Y ELEGANTE ---
                    $anio = date("Y");
                    $htmlContent = "
                    <html>
                    <head>
                        <link href='https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400&display=swap' rel='stylesheet'>
                    </head>
                    <body style='margin: 0; padding: 0; background-color: #fff7fa; font-family: \"Poppins\", sans-serif;'>
                        <table width='100%' border='0' cellspacing='0' cellpadding='0' style='background-color: #fff7fa; padding: 40px 0;'>
                            <tr>
                                <td align='center'>
                                    <table width='550' border='0' cellspacing='0' cellpadding='0' style='background-color: #ffffff; border-radius: 40px; overflow: hidden; box-shadow: 0 15px 45px rgba(255, 182, 193, 0.35); border: 1px solid #ffdce8;'>
                                        
                                        <tr>
                                            <td align='center' style='background: linear-gradient(135deg, #f8c8dc, #ffdce8); padding: 40px 20px;'>
                                                <h1 style='font-family: \"Great Vibes\", cursive; color: #d87093; font-size: 55px; margin: 0; font-weight: normal; text-shadow: 2px 2px 0px rgba(255,255,255,0.5);'>
                                                    Dreamy Plushies
                                                </h1>
                                                <p style='color: #8d6b75; font-size: 16px; margin: 10px 0 0 0; letter-spacing: 2px; text-transform: uppercase; font-weight: bold;'>
                                                    ✨ Código de Seguridad ✨
                                                </p>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style='padding: 50px 40px; text-align: center;'>
                                                <h2 style='font-family: \"Great Vibes\", cursive; color: #5c4b51; font-size: 35px; font-weight: normal; margin-bottom: 20px;'>
                                                    ¡Hola, {$user['nombre']}!
                                                </h2>
                                                <p style='color: #9b7b86; font-size: 16px; line-height: 1.6; margin-bottom: 30px;'>
                                                    Para proteger tu mundo de ternura, por favor ingresa este código mágico para entrar a tu cuenta:
                                                </p>
                                                
                                                <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                                    <tr>
                                                        <td align='center'>
                                                            <div style='background-color: #fff0f5; border: 3px solid #f8c8dc; border-radius: 25px; padding: 25px; display: inline-block; min-width: 200px;'>
                                                                <span style='font-family: \"Poppins\", sans-serif; color: #c06c84; font-size: 55px; font-weight: 700; letter-spacing: 15px; text-shadow: 2px 2px 0px #fff;'>
                                                                    {$codigo_2fa}
                                                                </span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>

                                                <p style='color: #d87093; font-size: 14px; margin-top: 30px; font-style: italic;'>
                                                    * Este código es válido solo por 10 minutos.
                                                </p>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style='background-color: #fffafc; padding: 30px; text-align: center; border-top: 1px solid #ffeef5;'>
                                                <p style='color: #c06c84; font-size: 12px; margin: 0; line-height: 1.8;'>
                                                    ¿No solicitaste este código? No te preocupes, ignora este mensaje.<br>
                                                    © {$anio} Dreamy Plushies Store • Hecho con amor 🧸
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </body>
                    </html>";

                    $mail->isHTML(true);
                    $mail->Subject = '🌸 Tu Código Mágico de Acceso - Dreamy Plushies 🌸';
                    $mail->Body    = $htmlContent;

                    $mail->send();
                    $_SESSION['modo_simulacion'] = false; 
                } catch (Exception $e) {
                    $_SESSION['modo_simulacion'] = true; 
                }
            }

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
    <div class="col-md-5 card p-4 shadow-lg" style="border: 1px solid var(--soft-pink);">
        <h3 class="text-center mb-4" style="font-family: 'Great Vibes', cursive; font-size: 3rem; color: var(--accent-rose);">Iniciar Sesión</h3>
        <?php echo $mensaje; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="fw-bold mb-1" style="color: var(--text-dark);">Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" required autocomplete="off">
            </div>
            <div class="mb-4">
                <label class="fw-bold mb-1" style="color: var(--text-dark);">Contraseña</label>
                <div class="input-group">
                    <input type="password" id="passLogin" name="password" class="form-control" required>
                    <button class="btn btn-pastel-secondary" type="button" onclick="togglePass('passLogin', 'iconLogin')">
                        <i class="bi bi-eye" id="iconLogin"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-pastel-primary w-100 py-2 fs-5 fw-bold">Entrar al Mundo de Ternura ✨</button>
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