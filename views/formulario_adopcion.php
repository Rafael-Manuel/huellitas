<?php
require_once "models/Animal.php";
$modeloAnimal = new Animal($conn);
$animal = $modeloAnimal->obtenerPorId($_GET['id']);

if (!$animal) {
    echo "<div class='container mt-5 alert alert-danger rounded-4 shadow-sm'>Animal no encontrado.</div>";
    exit;
}
?>

<div class="container mt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                
                <div class="card-header bg-dark py-4 border-0">
                    <h4 class="mb-0 text-white text-center fw-bold italic">
                        <i class="fa-solid fa-heart text-warning me-2"></i>Formulario de Pre-Adopción
                    </h4>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="d-flex align-items-center mb-5 p-3 rounded-4 bg-warning-light shadow-sm border-0">
                        <div class="position-relative">
                            <img src="assets/img/<?php echo $animal['imagen']; ?>" 
                                style="width: 100px; height: 100px; object-fit: cover;" 
                                class="rounded-circle border border-4 border-white shadow-sm me-4">
                        </div>
                        <div>
                            <p class="text-muted small mb-0 text-uppercase fw-bold ls-1">Estás solicitando adoptar a:</p>
                            <h2 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($animal['nombre']); ?></h2>
                        </div>
                    </div>

                    <form action="index.php?page=procesar_adopcion" method="POST">
                        <input type="hidden" name="animal_id" value="<?php echo $animal['id']; ?>">
                        <input type="hidden" name="usuario_id" value="<?php echo $_SESSION['usuario_id']; ?>">

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">
                                <i class="fa-solid fa-house-user me-1 text-warning"></i> ¿Vives en piso o casa?
                            </label>
                            <select name="vivienda" class="form-select rounded-3 border-0 bg-light py-2 shadow-sm" required>
                                <option value="" disabled selected>Selecciona una opción...</option>
                                <option value="piso">Piso / Apartamento</option>
                                <option value="casa">Casa con jardín</option>
                                <option value="finca">Finca o Campo</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">
                                <i class="fa-solid fa-paw me-1 text-warning"></i> ¿Tienes otros animales actualmente?
                            </label>
                            <textarea name="otros_animales" class="form-control rounded-3 border-0 bg-light shadow-sm" rows="2" placeholder="Ej: Dos gatos de 3 años..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">
                                <i class="fa-solid fa-pen-fancy me-1 text-warning"></i> ¿Por qué quieres adoptar a <?php echo htmlspecialchars($animal['nombre']); ?>?
                            </label>
                            <textarea name="motivo" class="form-control rounded-3 border-0 bg-light shadow-sm" rows="4" placeholder="Cuéntanos un poco sobre ti y qué te ha enamorado de este peque..." required></textarea>
                        </div>

                        <div class="p-3 mb-4 rounded-3 border-0 bg-primary-light">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-info text-primary fa-lg me-3"></i>
                                <p class="mb-0 small text-primary fw-medium">
                                    Tu solicitud será revisada con mucho cariño por nuestros voluntarios. Te contactaremos vía email muy pronto.
                                </p>
                            </div>
                        </div>

                        <div class="d-grid pt-2">
                            <button type="submit" class="btn btn-warning btn-lg rounded-pill fw-bold shadow text-dark py-3">
                                Enviar solicitud de estudio
                            </button>
                            <a href="index.php?page=animales" class="btn btn-link text-muted mt-2 text-decoration-none small">
                                <i class="fa-solid fa-arrow-left me-1"></i> Volver al catálogo
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
