<div class="container mt-5 pb-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Mis <span class="text-warning">Solicitudes</span></h1>
        <p class="text-muted fs-5">Sigue en tiempo real el estado de tus procesos de adopción.</p>
        <div class="mx-auto bg-warning" style="height: 3px; width: 60px; border-radius: 10px;"></div>
    </div>

    <div class="row g-4">
        <?php if ($mis_solicitudes && $mis_solicitudes->num_rows > 0): ?>
            <?php while($sol = $mis_solicitudes->fetch_assoc()): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-up">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="position-relative me-4">
                                    <img src="assets/img/<?php echo $sol['animal_foto']; ?>" 
                                        style="width: 90px; height: 90px; object-fit: cover;" 
                                        class="rounded-circle shadow-sm border border-3 border-white">
                                    <div class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1 shadow-sm">
                                        <i class="fa-solid fa-heart text-danger small"></i>
                                    </div>
                                </div>
                                
                                <div class="flex-grow-1">
                                    <h4 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($sol['animal_nombre']); ?></h4>
                                    <div class="d-flex align-items-center text-muted small mb-2">
                                        <i class="fa-solid fa-calendar-check me-2 text-warning"></i>
                                        Solicitado el <?php echo date('d/m/Y', strtotime($sol['fecha_solicitud'])); ?>
                                    </div>
                                    
                                    <?php 
                                        // Definición de estilos aesthetic por estado
                                        $status_config = [
                                            'pendiente' => ['bg' => 'bg-warning-light', 'text' => 'text-warning', 'icon' => 'fa-clock'],
                                            'aprobada'  => ['bg' => 'bg-success-light', 'text' => 'text-success', 'icon' => 'fa-check-circle'],
                                            'rechazada' => ['bg' => 'bg-danger-light', 'text' => 'text-danger', 'icon' => 'fa-times-circle']
                                        ];
                                        $curr = $status_config[$sol['estado']] ?? $status_config['pendiente'];
                                    ?>
                                    
                                    <span class="badge <?php echo $curr['bg'] . ' ' . $curr['text']; ?> rounded-pill px-3 py-2 border-0 fw-bold">
                                        <i class="fa-solid <?php echo $curr['icon']; ?> me-1"></i>
                                        <?php echo strtoupper($sol['estado']); ?>
                                    </span>
                                </div>
                            </div>

                            <div class="bg-light rounded-3 p-3 mt-3 d-flex justify-content-between align-items-center">
                                <div class="small">
                                    <i class="fa-solid fa-house-chimney text-muted me-2"></i>
                                    <span class="text-secondary fw-bold">Vivienda:</span> 
                                    <span class="text-muted"><?php echo ucfirst($sol['vivienda']); ?></span>
                                </div>
                                <a href="index.php?page=contacto" class="btn btn-link btn-sm text-decoration-none text-warning fw-bold p-0">
                                    ¿Dudas? Contactar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                    <i class="fa-solid fa-paw fa-4x text-muted opacity-25"></i>
                </div>
                <h3 class="fw-bold text-dark">¿Aún no te has enamorado?</h3>
                <p class="text-muted mx-auto mb-4" style="max-width: 400px;">
                    Parece que todavía no has enviado ninguna solicitud de adopción. Muchos peluditos están esperando conocerte.
                </p>
                <a href="index.php?page=animales" class="btn btn-warning rounded-pill px-5 py-2 fw-bold shadow-sm">
                    Explorar animales
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>