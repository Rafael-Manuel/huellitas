<?php
class Usuario {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // Obtener todos los usuarios ordenados por ID
    public function obtenerTodos() {
        return $this->conn->query("SELECT id, email, rol FROM usuarios ORDER BY id DESC");
    }

    // Obtener un solo usuario por su ID
    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT id, email, rol FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Actualiza el correo o rol de un usuario
    public function actualizar($id, $email, $rol) {
        $sql = "UPDATE usuarios SET email = ?, rol = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $email, $rol, $id);
        return $stmt->execute();
    }

    // Eliminar un usuario de la base de datos
    public function eliminar($id) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    // Registrar un nuevo usuario con la contraseña encriptada
    public function registrar($email, $password, $rol) {
    // Comprobamos si el email ya existe para evitar duplicados
    $check = $this->conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) return false;

    // Si no existe, insertamos
    $sql = "INSERT INTO usuarios (email, password, rol) VALUES (?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sss", $email, $password, $rol);
    return $stmt->execute();
}
}
?>