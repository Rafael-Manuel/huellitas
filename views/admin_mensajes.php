<div class="container mt-5 pb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 text-center text-md-start">
        <div>
            <h1 class="fw-bold mb-0">Buzón de <span class="text-warning">Consultas</span></h1>
            <p class="text-muted">Gestiona los mensajes enviados por los usuarios desde la web.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="index.php?page=admin" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel
            </a>
        </div>
    </div>

    <div class="table-responsive shadow-sm rounded-4 border-0">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-dark border-0">
                <tr class="text-uppercase small">
                    <th class="py-3 px-4">Fecha</th>
                    <th class="py-3">Remitente</th>
                    <th class="py-3" style="width: 40%;">Mensaje</th>
                    <th class="text-center py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($mensajes && $mensajes->num_rows > 0): ?>
                    <?php while($m = $mensajes->fetch_assoc()): ?>
                    <tr class="hover-up">
                        <td class="px-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning-light text-warning rounded-circle p-2 me-2 d-none d-sm-block">
                                    <i class="fa-solid fa-calendar-day small"></i>
                                </div>
                                <span class="small fw-bold text-muted"><?php echo date('d/m/y H:i', strtotime($m['fecha'])); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($m['nombre']); ?></div>
                            <div class="text-primary small">
                                <i class="fa-solid fa-envelope me-1" style="font-size: 0.8rem;"></i>
                                <?php echo htmlspecialchars($m['email']); ?>
                            </div>
                        </td>
                        <td>
                            <div class="p-3 bg-light rounded-3 border-start border-warning border-3 small text-muted italic">
                                "<?php echo nl2br(htmlspecialchars($m['mensaje'])); ?>"
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="index.php?page=admin_mensajes&action=eliminar&id=<?php echo $m['id']; ?>" 
                                class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm border-0" 
                                onclick="return confirm('¿Borrar mensaje?')">
                                <i class="fa-solid fa-trash-can me-1"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-comment-slash fa-3x mb-3 d-block opacity-25"></i>
                            No hay mensajes nuevos en el buzón.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>