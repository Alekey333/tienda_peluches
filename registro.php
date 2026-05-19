<?php
require_once 'config/conexion.php';
if (isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nombre = trim($_POST['nombre']); $correo = trim($_POST['correo']);
        $password = $_POST['password']; $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) throw new Exception("Las contraseñas no coinciden.");
        
        // REGEX MODIFICADO: Acepta el guion bajo (_)
        if (!preg_match('/(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>_]).{8,}/', $password)) {
            throw new Exception("La clave debe tener 8 caracteres, 1 mayúscula y 1 símbolo (!@#$%_).");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, 'cliente')")->execute([$nombre, $correo, $hash]);
        header("Location: login.php?msg=creado"); exit();
    } catch (PDOException $e) {
        $mensaje = ($e->getCode() == 23000) ? "El correo ya está registrado." : "Error: " . $e->getMessage();
    } catch (Exception $e) { $mensaje = $e->getMessage(); }
}
require_once 'includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 card p-4 shadow-lg border-info">
        <h3 class="text-center mb-4 text-info">REGISTRO DE USUARIO</h3>
        <?php if($mensaje): echo "<div class='alert alert-danger text-center fw-bold'>$mensaje</div>"; endif; ?>
        <form method="POST" onsubmit="return validarPassword()">
            <div class="mb-3"><label>NOMBRE COMPLETO</label><input type="text" name="nombre" class="form-control" required></div>
            <div class="mb-3"><label>CORREO ELECTRÓNICO</label><input type="email" name="correo" class="form-control" required></div>
            
            <div class="mb-3">
                <label>CONTRASEÑA SEGURA</label>
                <div class="input-group">
                    <input type="password" id="passReg" name="password" class="form-control" placeholder="Min. 8 chars, 1 Mayúscula, 1 Símbolo" required>
                    <button class="btn btn-outline-info" type="button" onclick="togglePass('passReg', 'iconReg1')"><i class="bi bi-eye" id="iconReg1"></i></button>
                </div>
                <small class="text-muted d-block mt-1">Símbolos válidos incluyen guion bajo (_).</small>
            </div>
            
            <div class="mb-4">
                <label>CONFIRMAR CONTRASEÑA</label>
                <div class="input-group">
                    <input type="password" id="confReg" name="confirm_password" class="form-control" required>
                    <button class="btn btn-outline-info" type="button" onclick="togglePass('confReg', 'iconReg2')"><i class="bi bi-eye" id="iconReg2"></i></button>
                </div>
                <div id="errorMsg" class="text-danger mt-2 fw-bold d-none"></div>
            </div>
            <button type="submit" class="btn btn-neon-cyan w-100 py-2 fs-5">CREAR CUENTA</button>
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

function validarPassword() {
    const pass = document.getElementById('passReg').value;
    const conf = document.getElementById('confReg').value;
    const error = document.getElementById('errorMsg');
    // REGEX MODIFICADO JS
    const regex = /(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>_]).{8,}/;
    
    error.classList.add('d-none');
    
    if (!regex.test(pass)) {
        error.innerText = "Error: Mínimo 8 caracteres, 1 mayúscula y 1 símbolo (!@#$%_).";
        error.classList.remove('d-none'); return false;
    }
    if (pass !== conf) {
        error.innerText = "Error: Las contraseñas no coinciden.";
        error.classList.remove('d-none'); return false;
    }
    return true;
}
</script>
<?php require_once 'includes/footer.php'; ?>