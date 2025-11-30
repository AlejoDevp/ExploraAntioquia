<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explora Antioquia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/zoom.js/0.0.2/zoom.min.css">

    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../img/logo_explora.png">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand fw-bold text-success" href="../controller/controller.php">Explora Antioquia</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../controller/controller.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" aria-current="page" href="../view/about_us.html">Sobre Nosotros</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <header class="bg-dark mb-5">
        <div class="container">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder">Viaja sin limites</h1>
                <p class="lead fw-normal text-white-50 mb-0">Un nuevo viaje, un nuevo recuerdo</p>
            </div>
        </div>
    </header>
    <div class="m-2 text-center">
        <img src="../img/programacion.jpeg" alt="Imagen"
            class="img-fluid rounded shadow"
            data-action="zoom">
    </div>


    <main>
        <section>
            <div class="viajes">
                <?php if (!empty($list_places)):
                    foreach ($list_places as $index => $places): ?>
                        <div class="card m-4" style="width: 18rem;">
                            <img src="../img/<?= htmlspecialchars($places['image_url']) ?>" class="img-thumbnail">
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <h5 class="fw-bolder"><?= htmlspecialchars($places['name']) ?></h5>
                                    <div class="d-flex flex-column justify-content-center small mb-2">
                                        <div class="text-danger">Grado de dificultad: <?= htmlspecialchars($places['dificult']) ?></div><br>
                                        <div>Ubicación: <?= htmlspecialchars($places['location']) ?></div>
                                    </div>
                                    <span>$<?= htmlspecialchars($places['price']) ?></span>
                                </div>
                                <div class="text-center">
                                    <!-- Botón que abre el modal único -->
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#modal<?= $index ?>">
                                        <span>Acerca de este viaje y recomendaciones</span>
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center">
                                    <a class="btn btn-outline-success mt-auto" target="_blank"
                                        href="https://wa.me/573024654655?text=Hola%20quiero%20reservar%20experiencia%20<?= htmlspecialchars($places['name']) ?>">
                                        Reservar
                                    </a>
                                </div>
                            </div>

                            <!-- Modal único por cada lugar -->
                            <div class="modal fade" id="modal<?= $index ?>" tabindex="-1" aria-labelledby="modalLabel<?= $index ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="modalLabel<?= $index ?>">
                                                <?= htmlspecialchars($places['name']) ?>
                                            </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div><?= htmlspecialchars($places['information']) ?></div><br>
                                            <div>
                                                <ul class="list-group list-group-flush">
                                                    <?php
                                                    // Convertir el string en array
                                                    $includes = explode(',', $places['includes']);

                                                    // Recorrer cada elemento
                                                    foreach ($includes as $item): ?>
                                                        <li class="list-group-item">✅<?= htmlspecialchars(trim($item)) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php endforeach;
                endif; ?>



            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">© 2025 Explora Antioquia | Naturaleza y Aventura</p>
    </footer>

    <!-- LIBRERIAS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/zoom.js/0.0.2/zoom.min.js"></script>




</body>

</html>