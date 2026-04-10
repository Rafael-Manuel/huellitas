<?php
require_once "models/Adopcion.php";

class AdopcionController {
    private $modelo;

    public function __construct($db_connection) {
        $this->modelo = new Adopcion($db_connection);
    }

    // 1. Procesa el envío del formulario del usuario (cuando pulsa "Enviar solicitud")
    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->registrarSolicitud(
                $_POST['usuario_id'], 
                $_POST['animal_id'], 
                $_POST['vivienda'], 
                $_POST['otros_animales'], 
                $_POST['motivo']
            );
            echo "<script>alert('Solicitud enviada con éxito.'); window.location.href='index.php?page=mis_solicitudes';</script>";
        }
    }

    // 2. Gestiona la vista del administrador para ver TODAS las solicitudes
    public function listarParaAdmin() {
    // Manejo de acciones
        if (isset($_GET['action']) && isset($_GET['id'])) {
            $id = $_GET['id'];
            $action = $_GET['action'];

            if ($action === 'eliminar') {
                $this->modelo->eliminar($id);
            } else {
                // Esto sirve para 'aprobada', 'rechazada' o 'pendiente'
                $this->modelo->actualizarEstado($id, $action);
            }
            // Redirigir para limpiar la URL
            header("Location: index.php?page=admin_adopciones");
            exit;
        }

        $solicitudes = $this->modelo->obtenerTodas();
        include "views/admin_adopciones.php";
    }

    // 3. NUEVA FUNCIÓN: Para que el usuario vea sus propias solicitudes
    public function misSolicitudes() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $id_usuario = $_SESSION['usuario_id'];
        $mis_solicitudes = $this->modelo->obtenerPorUsuario($id_usuario);
        
        include "views/mis_solicitudes.php";
    }

    
}
?>