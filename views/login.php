<?php
// Si ya inició sesión, lo redirigimos dependiendo de su rol
if (isset($_SESSION['usuario_id'])) {
    if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
        echo "<script>window.location.href='index.php?page=admin';</script>";
    } else {
        echo "<script>window.location.href='index.php';</script>";
    }
    exit;
}

// Procesar el formulario cuando se hace clic en "Entrar"
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['entrar'])) {
    require_once "config/database.php"; 
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Buscamos al usuario y su rol
    $sql = "SELECT id, password, rol FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Comprobamos la contraseña
        if (password_verify($password, $row['password']) || $password === $row['password']) {
            
            // Guardamos los datos en la sesión
            $_SESSION['usuario_id'] = $row['id'];
            $_SESSION['rol'] = $row['rol'] ?? 'usuario'; // Por defecto será usuario normal

            // Redirección inteligente según el rol
            if ($_SESSION['rol'] === 'admin') {
                echo "<script>window.location.href='index.php?page=admin';</script>";
            } else {
                echo "<script>window.location.href='index.php';</script>";
            }
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No existe una cuenta con ese correo.";
    }
}
?>

<div class="container mt-5" style="max-width:400px">
    <h2>Iniciar Sesión</h2>
    
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" action="index.php?page=login">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <button type="submit" name="entrar" class="btn btn-dark w-100">Entrar</button>
        </div>
        <div class="mb-3">
            <a href="index.php?page=registro" class="btn btn-dark w-100">Crear cuenta</a>
        </div>
    </form>
</div>