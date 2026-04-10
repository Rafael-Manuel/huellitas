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
            <h1 class="fw-bold mb-0">Gestión de <span class="text-warning">Usuarios</span></h1>
            <p class="text-muted">Administra los accesos y roles de la plataforma.</p>
        </div>
        <div class="d-grid d-md-block gap-2 mt-3 mt-md-0">
            <button class="btn btn-success rounded-pill px-4 shadow-sm fw-bold me-md-2" type="button" data-bs-toggle="collapse" data-bs-target="#formNuevoUsuario">
                <i class="fa-solid fa-user-plus me-2"></i>Añadir Usuario
            </button>
            <a href="index.php?page=admin" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>

    <div class="collapse mb-5" id="formNuevoUsuario">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white py-3 border-0">
                <h5 class="mb-0 px-2 fw-bold"><i class="fa-solid fa-id-card me-2"></i>Registrar nuevo usuario</h5>
            </div>
            <div class="card-body p-4 bg-light">
                <form method="POST" action="index.php?page=admin_usuarios" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-uppercase">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control rounded-3 border-0 shadow-sm py-2" placeholder="ejemplo@correo.com" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-uppercase">Contraseña</label>
                        <div class="input-group">
                            <input type="password" name="password" id="passNuevoAdmin" class="form-control rounded-start-3 border-0 shadow-sm py-2" placeholder="Mínimo 6 caracteres" required>
                            <button class="btn btn-white border-0 shadow-sm toggle-password" type="button" data-target="passNuevoAdmin">
                                <i class="fa-solid fa-eye text-muted"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-uppercase">Rol</label>
                        <select name="rol" class="form-select rounded-3 border-0 shadow-sm py-2">
                            <option value="usuario">Usuario Normal</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="col-12 text-end mt-4">
                        <button type="submit" name="crear_usuario" class="btn btn-primary rounded-pill px-5 fw-bold shadow">Guardar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if(!empty($mensaje)) echo "<div class='alert alert-success border-0 shadow-sm rounded-3'>$mensaje</div>"; ?>
    <?php if(!empty($error)) echo "<div class='alert alert-danger border-0 shadow-sm rounded-3'>$error</div>"; ?>

    <?php if ($action === 'edit' && $usuario_edit): ?>
        <div class="card border-0 shadow-lg rounded-4 mx-auto overflow-hidden" style="max-width: 500px;">
            <div class="card-header bg-warning py-3 border-0 text-center">
                <h4 class="mb-0 fw-bold">Editar Usuario</h4>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="index.php?page=admin_usuarios">
                    <input type="hidden" name="id" value="<?php echo $usuario_edit['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($usuario_edit['email']); ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Rol del Usuario</label>
                        <select name="rol" class="form-select rounded-3 py-2">
                            <option value="usuario" <?php echo $usuario_edit['rol'] == 'usuario' ? 'selected' : ''; ?>>Usuario Normal</option>
                            <option value="admin" <?php echo $usuario_edit['rol'] == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                        </select>
                    </div>
                    <button type="submit" name="update_user" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow mb-3">Actualizar Datos</button>
                    <a href="index.php?page=admin_usuarios" class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-bold">Cancelar</a>
                </form>
            </div>
        </div>

    <?php else: ?>
        <div class="table-responsive shadow-sm rounded-4 border-0">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="table-dark border-0">
                    <tr class="text-uppercase small">
                        <th class="text-center py-3">ID</th>
                        <th class="py-3">Usuario</th>
                        <th class="text-center py-3">Rol</th>
                        <th class="text-center py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lista_usuarios && $lista_usuarios->num_rows > 0): ?>
                        <?php while($row = $lista_usuarios->fetch_assoc()): ?>
                        <tr class="hover-up">
                            <td class="text-center fw-bold text-muted"><?php echo $row['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-3 d-none d-sm-block">
                                        <i class="fa-solid fa-user text-secondary"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($row['email']); ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if($row['rol'] == 'admin'): ?>
                                    <span class="badge bg-danger-light text-danger rounded-pill px-3 py-2 small">
                                        <i class="fa-solid fa-user-shield me-1"></i> ADMIN
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-primary-light text-primary rounded-pill px-3 py-2 small">
                                        <i class="fa-solid fa-user me-1"></i> USUARIO
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <a href="index.php?page=admin_usuarios&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm border-0 px-3" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <?php if($row['id'] != $_SESSION['usuario_id']): ?>
                                        <a href="index.php?page=admin_usuarios&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm border-0 px-3" onclick="return confirm('¿Borrar esta cuenta?');" title="Eliminar">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-light btn-sm border-0 px-3" disabled title="Tú"><i class="fa-solid fa-lock"></i></button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No hay usuarios registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
