<?php
class Contacto {
    private $conn;
    // Constructor para recibir la conexión a la base de datos
    public function __construct($db) {
        $this->conn = $db;
    }
    // Guardar un nuevo contacto en la base de datos
    public function guardar($nombre, $email, $mensaje) {
        $sql = "INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $email, $mensaje);
        return $stmt->execute();
    }
    // Obtener todos los contactos ordenados por fecha (más recientes primero)
    public function obtenerTodos() {
        return $this->conn->query("SELECT * FROM contactos ORDER BY fecha DESC");
    }
    // Eliminar un contacto por su ID
    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM contactos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}