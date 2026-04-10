<?php
require_once "models/Usuario.php";

class UsuarioController {
    private $modelo;

    public function __construct($db_connection) {
        $this->modelo = new Usuario($db_connection);
    }

    public function gestionarUsuarios() {
        $action = $_GET['action'] ?? 'list';
        $mensaje = "";
        $error = "";

        // 1. PROCESAR FORMULARIOS (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            //Lógica para CREAR usuario desde el Admin ---
            if (isset($_POST['crear_usuario'])) {
                $email = trim($_POST['email']);
                $password = $_POST['password'];
                $rol = $_POST['rol'];

                // Encriptamos la contraseña por seguridad
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                if ($this->modelo->registrar($email, $password_hash, $rol)) {
                    $mensaje = "Usuario '$email' creado correctamente.";
                } else {
                    $error = "No se pudo crear el usuario (posiblemente el email ya existe).";
                }
                $action = 'list';
            }

            // --- Lógica para ACTUALIZAR usuario existente ---
            if (isset($_POST['update_user'])) {
                $id_edit = $_POST['id'];
                $new_email = trim($_POST['email']);
                $new_rol = $_POST['rol'];
                
                if ($this->modelo->actualizar($id_edit, $new_email, $new_rol)) {
                    $mensaje = "Los datos del usuario han sido actualizados.";
                } else {
                    $error = "Hubo un error al actualizar al usuario.";
                }
                $action = 'list';
            }
        }

        // 2. PROCESAR ACCIONES (GET) eliminar desde la lista de usuarios
        if ($action === 'delete' && isset($_GET['id'])) {
            $id_borrar = $_GET['id'];
            if ($id_borrar != $_SESSION['usuario_id']) { 
                $this->modelo->eliminar($id_borrar);
                $mensaje = "Usuario eliminado correctamente.";
            } else {
                $error = "Acción denegada: No puedes eliminar tu propia cuenta.";
            }
            $action = 'list';
        }

        // 3. PREPARA DATOS PARA LA VISTA
        $usuario_edit = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $usuario_edit = $this->modelo->obtenerPorId($_GET['id']);
        }

        $lista_usuarios = $this->modelo->obtenerTodos(); // Cargamos siempre la lista para que se vea tras el formulario

        // 4. CARGAR LA VISTA
        include "views/admin_usuarios.php";
    }
}
?>