<div class="container mt-5">
    <h2 class="text-center mb-4">Animales en adopción</h2>

    <div class="row">
        <?php 
        // Verificamos si hay animales para mostrar
        if ($lista_animales && $lista_animales->num_rows > 0): 
            while($animal = $lista_animales->fetch_assoc()): 
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="assets/img/<?php echo htmlspecialchars($animal['imagen'] ?? 'sin-foto.jpg'); ?>" 
                            class="card-img-top" id="maximo" alt="Foto de <?php echo htmlspecialchars($animal['nombre']); ?>">
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($animal['nombre']); ?></h5>
                        <p class="card-text text-muted">Edad: <?php echo $animal['edad']; ?> años</p>
                        <p class="card-text">
                            <?php 
                                // Mostramos una descripción corta
                                echo htmlspecialchars($animal['descripcion']); 
                            ?>
                        </p>
                        <a href="index.php?page=solicitud_adopcion&id=<?php echo $animal['id']; ?>" class="btn btn-primary mt-auto">Adoptar a <?php echo htmlspecialchars($animal['nombre']); ?></a>
                    </div>
                </div>
            </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <div class="col-12">
                <p class="text-center">Actualmente no hay animalitos buscando hogar. ¡Vuelve pronto!</p>
            </div>
        <?php endif; ?>
    </div>
</div>