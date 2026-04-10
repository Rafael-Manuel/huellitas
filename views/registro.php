<?php
// Si ya inició sesión, no tiene sentido que se registre de nuevo
if (isset($_SESSION['usuario_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Variables para los mensajes
$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    require_once "config/database.php"; 
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Comprobamos que las contraseñas coincidan
    if ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // 2. Comprobamos si el correo ya está registrado en la base de datos
        $sql_check = "SELECT id FROM usuarios WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error = "Este correo electrónico ya está registrado.";
        } else {
            // 3. Si todo está bien, encriptamos la contraseña y guardamos el usuario
            $password_encriptada = password_hash($password, PASSWORD_DEFAULT);
            $rol_por_defecto = 'usuario'; 

            $sql_insert = "INSERT INTO usuarios (email, password, rol) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("sss", $email, $password_encriptada, $rol_por_defecto);

            if ($stmt_insert->execute()) {
                $exito = "¡Cuenta creada con éxito! Ahora puedes iniciar sesión.";
            } else {
                $error = "Hubo un error al crear la cuenta. Inténtalo de nuevo.";
            }
        }
    }
}
?>

<div class="container mt-5" style="max-width:400px">
    <h2>Crear una cuenta</h2>
    <p class="text-muted">Únete para adoptar o colaborar con Huellitas.</p>
    
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(!empty($exito)) echo "<div class='alert alert-success'>$exito</div>"; ?>

    <?php if(empty($exito)): ?>
    <form method="POST" action="index.php?page=registro">
        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" placeholder="tu@email.com" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <div class="input-group">
                <input type="password" id="pass1" name="password" class="form-control" placeholder="Crea una contraseña" required minlength="6">
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="pass1">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar Contraseña</label>
            <div class="input-group">
                <input type="password" id="pass2" name="confirm_password" class="form-control" placeholder="Repite la contraseña" required minlength="6">
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="pass2">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="mb-3 mt-4">
            <button type="submit" name="registrar" class="btn btn-success btn-dark w-100">Registrarme</button>
        </div>
    </form>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="index.php?page=login" class="text-decoration-none">¿Ya tienes cuenta? Inicia sesión aquí</a>
    </div>
</div>