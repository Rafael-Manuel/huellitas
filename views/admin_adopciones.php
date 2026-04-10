
<?php
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php"); exit;
}
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Solicitudes de Adopción</h2>
        <a href="index.php?page=admin" class="btn btn-secondary">Volver al Panel</a>
    </div>
    <div class="table-responsive shadow-sm">
        <table class="table table-hover table-bordered align-middle mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Animal</th>
                    <th>Vivienda</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($sol = $solicitudes->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($sol['fecha_solicitud'])); ?></td>
                    <td><?php echo htmlspecialchars($sol['user_email']); ?></td>
                    <td><?php echo htmlspecialchars($sol['animal_nombre']); ?></td>
                    <td><?php echo ucfirst($sol['vivienda']); ?></td>
                    <td>
                        <span class="badge <?php echo $sol['estado'] == 'pendiente' ? 'bg-warning' : ($sol['estado'] == 'aprobada' ? 'bg-success' : 'bg-danger'); ?>">
                            <?php echo strtoupper($sol['estado']); ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="index.php?page=admin_adopciones&action=aprobada&id=<?php echo $sol['id']; ?>" class="btn btn-sm btn-success" title="Aprobar"><i class="fa-solid fa-check"></i></a>
                            
                            <a href="index.php?page=admin_adopciones&action=rechazada&id=<?php echo $sol['id']; ?>" class="btn btn-sm btn-danger" title="Rechazar"><i class="fa-solid fa-xmark"></i></a>
                            
                            <a href="index.php?page=admin_adopciones&action=pendiente&id=<?php echo $sol['id']; ?>" class="btn btn-sm btn-warning" title="Poner en pendiente"><i class="fa-solid fa-undo"></i></a>
                            
                            <a href="index.php?page=admin_adopciones&action=eliminar&id=<?php echo $sol['id']; ?>" class="btn btn-sm btn-dark" onclick="return confirm('¿Eliminar esta solicitud permanentemente?')" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>