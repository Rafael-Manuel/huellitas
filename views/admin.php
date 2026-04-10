<?php
// Protección para que solo entra el administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="container mt-5 pb-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Panel de <span class="text-warning">Control</span></h1>
        <p class="text-muted fs-5">Gestiona el corazón de la protectora desde un solo lugar.</p>
        <div class="mx-auto bg-warning" style="height: 3px; width: 60px; border-radius: 10px;"></div>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-up p-3 text-center rounded-4">
                <div class="card-body">
                    <div class="icon-shape bg-primary-light rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-paw fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Animales</h4>
                    <p class="text-muted small">Añade, edita o elimina los peluditos en adopción.</p>
                    <a href="index.php?page=admin_animales" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Gestionar</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-up p-3 text-center rounded-4">
                <div class="card-body">
                    <div class="icon-shape bg-info-light rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-users fa-2x text-info"></i>
                    </div>
                    <h4 class="fw-bold">Usuarios</h4>
                    <p class="text-muted small">Controla roles, accesos y nuevas cuentas de admin.</p>
                    <a href="index.php?page=admin_usuarios" class="btn btn-info text-white w-100 rounded-pill py-2 fw-bold">Gestionar</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-up p-3 text-center rounded-4">
                <div class="card-body">
                    <div class="icon-shape bg-warning-light rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-envelope fa-2x text-warning"></i>
                    </div>
                    <h4 class="fw-bold">Mensajes</h4>
                    <p class="text-muted small">Lee y gestiona las dudas de los visitantes.</p>
                    <a href="index.php?page=admin_mensajes" class="btn btn-warning w-100 rounded-pill py-2 fw-bold">Ver Buzón</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-up p-3 text-center rounded-4">
                <div class="card-body">
                    <div class="icon-shape bg-success-light rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-file-signature fa-2x text-success"></i>
                    </div>
                    <h4 class="fw-bold">Solicitudes</h4>
                    <p class="text-muted small">Aprueba o rechaza los estudios de adopción.</p>
                    <a href="index.php?page=admin_adopciones" class="btn btn-success w-100 rounded-pill py-2 fw-bold">Revisar</a>
                </div>
            </div>
        </div>
    </div>
</div>