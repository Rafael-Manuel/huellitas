<?php
class Animal {
    private $conn;

    // Al instanciar la clase, le pasamos la conexión a la base de datos
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // Obtener todos los animales
    public function obtenerTodos() {
        $result = $this->conn->query("SELECT * FROM animales ORDER BY id DESC");
        return $result;
    }

    // Obtener un solo animal por su ID
    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM animales WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Añadir un nuevo animal
    public function crear($nombre, $edad, $descripcion, $imagen) {
        $sql = "INSERT INTO animales (nombre, edad, descripcion, imagen) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siss", $nombre, $edad, $descripcion, $imagen);
        return $stmt->execute();
    }

    // Actualizar un animal existente
    public function actualizar($id, $nombre, $edad, $descripcion, $imagen) {
        $sql = "UPDATE animales SET nombre = ?, edad = ?, descripcion = ?, imagen = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sissi", $nombre, $edad, $descripcion, $imagen, $id);
        return $stmt->execute();
    }
    // Borrar un animal
    public function eliminar($id) {
        $sql = "DELETE FROM animales WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>