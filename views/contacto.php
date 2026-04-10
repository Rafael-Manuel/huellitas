<div class="container py-5 mt-4">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">¿Tienes dudas?</h1>
        <p class="text-muted fs-5">Estamos aquí para ayudarte a ti y a nuestros peluditos.</p>
        <div class="mx-auto bg-warning" style="height: 3px; width: 50px;"></div>
    </div>

    <div class="row g-5">
        <div class="col-lg-7">
            <h3 class="mb-4 fw-bold"><i class="fa-solid fa-circle-question text-warning me-2"></i>Preguntas Frecuentes</h3>
            
            <div class="accordion accordion-flush shadow-sm rounded border" id="accordionFAQ">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            ¿Cuáles son los requisitos para adoptar?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            Debes ser mayor de edad, presentar tu DNI y firmar un contrato de adopción responsable. Realizamos una pequeña entrevista para asegurar que el animal encaje con tu estilo de vida.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            ¿Tiene algún coste la adopción?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            No cobramos por el animal, pero solicitamos un donativo para cubrir los gastos veterinarios básicos (vacunas, chip y desparasitación) para poder seguir rescatando a otros.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            ¿Puedo ser voluntario si no tengo experiencia?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            ¡Por supuesto! Solo necesitas ganas de ayudar. Tenemos programas de formación para paseadores y cuidadores.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            ¿Qué pasa si el animal no se adapta a mi casa?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body text-muted">
                            Ofrecemos un periodo de seguimiento. Si hay problemas graves, el animal siempre puede volver a la protectora. Nuestra prioridad es su bienestar.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-lg p-4 rounded-4 bg-dark text-white">
                <h3 class="mb-3 fw-bold">Escríbenos</h3>
                <p class="small text-light-50 mb-4">Si tu duda no está en las FAQ, envíanos un mensaje directo.</p>
                
                <form id="formContacto" action="index.php?page=enviar_contacto" method="POST">
                    <div class="mb-3">
                        <label class="form-label small">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control bg-secondary border-0 text-white shadow-none" placeholder="Tu nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Correo electrónico</label>
                        <input type="email" id="email" name="email" class="form-control bg-secondary border-0 text-white shadow-none" placeholder="email@ejemplo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" class="form-control bg-secondary border-0 text-white shadow-none" rows="4" placeholder="¿En qué podemos ayudarte?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 mt-2">Enviar consulta</button>
                </form>

                <div class="mt-4 pt-3 border-top border-secondary">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-phone text-warning me-2"></i>
                        <span class="small">+34 600 000 000</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-location-dot text-warning me-2"></i>
                        <span class="small">C/ Josep Tarradell, 12 Barcelona</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>