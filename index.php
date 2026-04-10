<?php 
session_start(); 
require_once "config/database.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Protectora Huellitas</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body class="site-wrapper">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-aesthetic">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-paw text-warning me-2"></i>HUELLITAS
            </a>

            <button class="navbar-toggler border-0 shadow-none" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=animales">Animales</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=contacto">Contacto</a></li>

                    <?php if(!isset($_SESSION['usuario_id'])): ?>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" href="index.php?page=login">Login</a>
                        </li>
                    <?php else: ?>
                        <div class="vr d-none d-lg-block mx-3 text-white opacity-25" style="height: 20px;"></div>
                        
                        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-bold" href="index.php?page=admin">
                                    <i class="fa-solid fa-screwdriver-wrench me-1"></i> ADMIN
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if($_SESSION['rol'] == 'usuario'): ?>
                            <li class="nav-item">
                                <a class="nav-link text-info fw-bold" href="index.php?page=mis_solicitudes">
                                    <i class="fa-solid fa-file-invoice me-1"></i> MIS PROCESOS
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-danger btn-sm rounded-pill px-3" href="index.php?page=logout">Salir</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content container py-4">
        <?php
        $page = $_GET['page'] ?? 'home';
        switch($page){
            case 'contacto': include "views/contacto.php"; break;
            case 'animales':
                require_once "controllers/AnimalController.php";
                (new AnimalController($conn))->mostrarCatalogo();
                break;
            case 'solicitud_adopcion':
                if (!isset($_SESSION['usuario_id'])) {
                    echo "<script>alert('Inicia sesión para adoptar.'); window.location.href='index.php?page=login';</script>";
                    exit;
                }
                include "views/formulario_adopcion.php";
                break;
            case 'mis_solicitudes':
                require_once "controllers/AdopcionController.php";
                (new AdopcionController($conn))->misSolicitudes();
                break;
            case 'procesar_adopcion':
                require_once "controllers/AdopcionController.php";
                (new AdopcionController($conn))->procesar();
                break;
            case 'login': include "views/login.php"; break;
            case 'admin': include "views/admin.php"; break;
            case 'logout':
                session_destroy();
                echo "<script>window.location.href='index.php';</script>";
                exit;
            case 'registro': include "views/registro.php"; break;
            case 'admin_usuarios':
                require_once "controllers/UsuarioController.php";
                (new UsuarioController($conn))->gestionarUsuarios();
                break;
            case 'admin_animales':
                require_once "controllers/AnimalController.php";
                (new AnimalController($conn))->gestionar();
                break;
            case 'admin_adopciones':
                require_once "controllers/AdopcionController.php";
                (new AdopcionController($conn))->listarParaAdmin();
                break;
            case 'enviar_contacto':
                require_once "controllers/ContactoController.php";
                (new ContactoController($conn))->enviar();
                break;
            case 'admin_mensajes':
                require_once "controllers/ContactoController.php";
                (new ContactoController($conn))->listarMensajes();
                break;
            default: include "views/home.php"; break;
        }
        ?>
    </main>

    <footer class="footer-aesthetic text-white pt-5 pb-3">
        <div class="container">
            <div class="row g-4">    
                <div class="col-md-4">
                    <h5 class="text-uppercase fw-bold text-warning mb-4 ls-1">HUELLITAS</h5>
                    <p class="text-white-50 small">Cada huella cuenta una historia de superación. Gracias por ser parte del cambio.</p>
                </div>
                <div class="col-md-4 text-md-center">
                    <h5 class="text-uppercase fw-bold text-warning mb-4 ls-1">Explora</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php?page=home" class="footer-link">Inicio</a></li>
                        <li><a href="index.php?page=animales" class="footer-link">Adoptar</a></li>
                        <li><a href="index.php?page=contacto" class="footer-link">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="text-uppercase fw-bold text-warning mb-4 ls-1">Comunidad</h5>
                    <div class="d-flex justify-content-md-end gap-2">
                        <a href="#" class="btn btn-social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-social"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-social"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-10">
            <div class="row text-center">
                <div class="col">
                    <p class="text-white-50 small mb-0">© 2026 Protectora Huellitas</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/f81badb658.js" crossorigin="anonymous"></script>
    <script src="assets/js/validacion.js"></script> 
</body>
</html>