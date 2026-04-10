<?php
require_once "models/Contacto.php";

class ContactoController {
    private $modelo;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->modelo = new Contacto($db);
    }

    // Para el usuario público
    public function enviar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $mensaje = $_POST['mensaje'];

            if ($this->modelo->guardar($nombre, $email, $mensaje)) {
                echo "<script>alert('Mensaje enviado con éxito'); window.location.href='index.php?page=contacto';</script>";
            }
        }
    }

    // Para el panel de admin
    public function listarMensajes() {
        if (isset($_GET['action']) && $_GET['action'] === 'eliminar') {
            $this->modelo->eliminar($_GET['id']);
            header("Location: index.php?page=admin_mensajes");
        }
        $mensajes = $this->modelo->obtenerTodos();
        include "views/admin_mensajes.php";
    }
}