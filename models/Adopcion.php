<?php
class Adopcion {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // Guardar solicitud de adopción
    public function registrarSolicitud($id_usuario, $id_animal, $vivienda, $otros, $motivo) {
        $sql = "INSERT INTO adopciones (id_usuario, id_animal, vivienda, otros_animales, motivo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisss", $id_usuario, $id_animal, $vivienda, $otros, $motivo);
        return $stmt->execute();
    }

    //obtiene todas las solicitudes con datos del usuario y del animal
    public function obtenerTodas() {
        $sql = "SELECT a.*, u.email as user_email, an.nombre as animal_nombre 
            FROM adopciones a
            JOIN usuarios u ON a.id_usuario = u.id
            JOIN animales an ON a.id_animal = an.id
            ORDER BY a.fecha_solicitud DESC";
        return $this->conn->query($sql);
    }

    //Cambiar el estado de una adopción
    public function actualizarEstado($id, $nuevo_estado) {
        $sql = "UPDATE adopciones SET estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $nuevo_estado, $id);
        return $stmt->execute();
    }
    // Obtener solicitudes de un usuario
    public function obtenerPorUsuario($id_usuario) {
        $sql = "SELECT a.*, an.nombre as animal_nombre, an.imagen as animal_foto 
            FROM adopciones a
            JOIN animales an ON a.id_animal = an.id
            WHERE a.id_usuario = ?
            ORDER BY a.fecha_solicitud DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        return $stmt->get_result();
    }
    // Eliminar una solicitud
    public function eliminar($id) {
        $sql = "DELETE FROM adopciones WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    }
?>