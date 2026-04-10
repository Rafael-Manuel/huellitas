<?php
require_once "models/Animal.php";

class AnimalController {
    private $modelo;

    public function __construct($db_connection) {
        // Inicializamos el modelo de Animal
        $this->modelo = new Animal($db_connection);
    }

    // Esta función controlará todo el flujo de la página de animales
    public function gestionar() {
        $action = $_GET['action'] ?? 'list';
        $mensaje = "";

        // 1. PROCESAR FORMULARIOS (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Cogemos el nombre de la imagen, si está vacío le ponemos 'sin-foto.jpg'
            $imagen = !empty(trim($_POST['imagen'])) ? trim($_POST['imagen']) : 'sin-foto.jpg';

            if (isset($_POST['add_animal'])) {
                $this->modelo->crear(trim($_POST['nombre']), intval($_POST['edad']), trim($_POST['descripcion']), $imagen);
                $mensaje = "¡Nuevo animal añadido con éxito!";
            } elseif (isset($_POST['edit_animal'])) {
                $this->modelo->actualizar($_POST['id'], trim($_POST['nombre']), intval($_POST['edad']), trim($_POST['descripcion']), $imagen);
                $mensaje = "Datos del animal actualizados.";
            }
            $action = 'list'; 
        }

        // 2. PROCESAR ACCIONES DIRECTAS (GET)
        if ($action === 'delete' && isset($_GET['id'])) {
            $this->modelo->eliminar($_GET['id']);
            $mensaje = "Animal eliminado de la base de datos.";
            $action = 'list';
        }

        // 3. PREPARAR DATOS PARA LA VISTA
        // Si la acción es editar, buscamos los datos de ese animal concreto
        $animal_edit = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $animal_edit = $this->modelo->obtenerPorId($_GET['id']);
        }

        // Si la acción es listar, pedimos todos los animales al modelo
        $lista_animales = null;
        if ($action === 'list') {
            $lista_animales = $this->modelo->obtenerTodos();
        }

        // 4. CARGAR LA VISTA
        // Incluimos la vista y le "pasamos" las variables que acabamos de crear
        include "views/admin_animales.php";
    }
    
    public function mostrarCatalogo() {
        // Pedimos todos los animales al modelo
        $lista_animales = $this->modelo->obtenerTodos();
        
        // Cargamos la vista pública de animales
        include "views/animales.php";
    }
    
}
?>