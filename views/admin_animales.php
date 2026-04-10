<?php
// Protección admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="container mt-5 pb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 text-center text-md-start">
        <div>
            <h1 class="fw-bold mb-0">Gestión de <span class="text-warning">Animales</span></h1>
            <p class="text-muted">Administra el catálogo de peluditos disponibles.</p>
        </div>
        <div class="d-grid d-md-block gap-2 mt-3 mt-md-0">
            <a href="index.php?page=admin_animales&action=add" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa-solid fa-plus me-2"></i>Añadir Animal
            </a>
            <a href="index.php?page=admin" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>

    <?php if(!empty($mensaje)) echo "<div class='alert alert-success border-0 shadow-sm rounded-3'>$mensaje</div>"; ?>

    <?php if ($action === 'add' || $action === 'edit'): ?>
        <div class="card shadow border-0 rounded-4 mx-auto overflow-hidden" style="max-width: 700px;">
            <div class="card-header bg-dark text-white py-3 border-0">
                <h4 class="mb-0 text-center fw-bold">
                    <?php echo ($action === 'add') ? 'Registrar nuevo animal' : 'Editar a ' . htmlspecialchars($animal_edit['nombre']); ?>
                </h4>
            </div>
            <div class="card-body p-4 p-md-5 bg-light">
                <form method="POST" action="index.php?page=admin_animales" enctype="multipart/form-data">
                    <?php if($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $animal_edit['id']; ?>">
                        <input type="hidden" name="imagen_actual" value="<?php echo $animal_edit['imagen']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Nombre del animal</label>
                            <input type="text" name="nombre" class="form-control rounded-3 border-0 shadow-sm py-2" value="<?php echo $animal_edit['nombre'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Edad (Años)</label>
                            <input type="number" name="edad" class="form-control rounded-3 border-0 shadow-sm py-2" value="<?php echo $animal_edit['edad'] ?? ''; ?>" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Descripción</label>
                        <textarea name="descripcion" class="form-control rounded-3 border-0 shadow-sm" rows="4" required><?php echo $animal_edit['descripcion'] ?? ''; ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Nombre del archivo de imagen</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0 shadow-sm"><i class="fa-solid fa-image"></i></span>
                            <input type="text" name="imagen" class="form-control rounded-end-3 border-0 shadow-sm py-2" value="<?php echo $animal_edit['imagen'] ?? ''; ?>" placeholder="Ej: toby.jpg">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="<?php echo ($action === 'add') ? 'add_animal' : 'edit_animal'; ?>" class="btn <?php echo ($action === 'add') ? 'btn-success' : 'btn-warning'; ?> btn-lg rounded-pill fw-bold shadow">
                            <?php echo ($action === 'add') ? 'Guardar Animal' : 'Actualizar Datos'; ?>
                        </button>
                        <a href="index.php?page=admin_animales" class="btn btn-link text-secondary text-decoration-none fw-bold">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>

    <?php else: ?>
        <div class="table-responsive shadow-sm rounded-4 border-0">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="table-dark border-0">
                    <tr class="text-uppercase small">
                        <th class="text-center py-3">ID</th>
                        <th class="py-3">Animal</th>
                        <th class="text-center py-3">Edad</th>
                        <th class="py-3 d-none d-md-table-cell">Descripción</th>
                        <th class="text-center py-3">Imagen</th>
                        <th class="text-center py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lista_animales && $lista_animales->num_rows > 0): ?>
                        <?php while($row = $lista_animales->fetch_assoc()): ?>
                        <tr class="hover-up">
                            <td class="text-center fw-bold text-muted"><?php echo $row['id']; ?></td>
                            <td>
                                <span class="fw-bold text-dark fs-5"><?php echo htmlspecialchars($row['nombre']); ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-light text-info rounded-pill px-3"><?php echo $row['edad']; ?> años</span>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="text-muted small text-truncate" style="max-width: 250px;">
                                    <?php echo htmlspecialchars($row['descripcion']); ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <img src="assets/img/<?php echo htmlspecialchars($row['imagen'] ?? 'sin-foto.jpg'); ?>" 
                                        class="rounded-3 shadow-sm"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <a href="index.php?page=admin_animales&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm border-0 px-3">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="index.php?page=admin_animales&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm border-0 px-3" onclick="return confirm('¿Seguro que quieres borrar a este animal?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No hay peluditos registrados aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>