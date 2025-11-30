<?php

include_once 'source/session.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explora Antioquia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="icon" href="../img/logo_explora.png">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="bg-dark mb-5">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <div class="text-end text-white">
                <h1 class="display-4 fw-bolder mb-1">Explora Antioquia</h1>
                <p class="lead fw-normal text-white-50 mb-0">Un nuevo viaje, un nuevo recuerdo</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php
                if (!isset($_SESSION['username'])):
                    header("location: logout.php");
                else:
                    echo "<h6 class='text-white mb-0'>Bienvenido " . $_SESSION['username'] . "</h6>";
                endif;
                ?>
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Agregar Usuario
                </button>
                <!-- <a href="../login2/logout.php" class="btn btn-outline-danger btn-sm">Logout</a> -->
                <a href="../controller/controller.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>

        </div>
    </header>

    <!--  <a href="logout.php">Logout</a>
     <div id="right-form" class="form form-hide">
        <h1>Alta de Usuario</h1>
        <form action="../login2/signup.php" method="post">
            <input type="text" name="user-name" class="input-box" placeholder="Usuario">
            <input type="email" name="user-email" class="input-box" placeholder="Correo">
            <input type="password" name="user-pass" class="input-box" placeholder="Contraseña">
            <input type="submit" name="signup-btn" class="btn" value="Alta">
        </form>
    </div>-->
    <!--<button class="btn btn-outline-primary btn-sm m-3" id="CloseAll">Cerrar Formularios</button>
     <button class="btn btn-outline-success btn-sm m-3" id="addButton">Agregar</button> -->

    <div class="content_forms">
        <div id="div_addPlace" class="add_place position-relative">

            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Cerrar" onclick="cerrarForm()"></button>

            <form id="frmRegistrar" class="border border-success mb-5 p-4 rounded-3" method="POST">
                <div class="text-center">
                    <h2>Agregar Aventura</h2>
                    <hr>
                </div>
                <div class="mb-3">
                    <label for="name_place" class="form-label">Nombre del lugar</label>
                    <input type="text" class="form-control" id="name_place" name="name_place">
                </div>
                <div class="mb-3">
                    <label for="description_place" class="form-label">Descripción</label>
                    <textarea type="text" class="form-control" id="description_place" name="description_place" rows="5" cols="70"></textarea>
                </div>
                <div class="mb-3">
                    <label for="info_travel" class="form-label">Acerca del viaje</label>
                    <textarea type="text" class="form-control" id="info_travel" name="info_travel" rows="5" cols="70"></textarea>

                    <label for="includes" class="form-label mt-3">Incluye</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Seguro de viaje" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Seguro de viaje</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Guia" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Guia de viaje</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Recordatorio" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Recordatorio</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Snack" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Snack</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Fotografia" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Fotografía</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Transporte" name="includes_travel[]" id="includes">
                        <label class="form-check-label" for="includes">Transporte</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="location_place" class="form-label">Ubicación</label>
                    <input type="text" class="form-control" id="location_place" name="location_place">
                </div>
                <div class="mb-3">
                    <label for="dificult_place" class="form-label">Dificultad</label>
                    <input type="range" class="form-range" min="1" max="5" value="1" name="dificult_place" id="dificult_place">
                    <output for="dificult_place" id="rangeValue" aria-hidden="true"></output>
                </div>
                <div class="mb-3">
                    <label for="price_place" class="form-label">Valor</label>
                    <input type="text" class="form-control" id="price_place" name="price_place">
                </div>
                <div class="mb-3">
                    <label class="form-label">Categorías</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="senderismo" name="category_place[]" id="category_senderismo">
                        <label class="form-check-label" for="category_senderismo">Senderismo</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="cascadas" name="category_place[]" id="category_cascadas">
                        <label class="form-check-label" for="category_cascadas">Cascadas</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="montaña" name="category_place[]" id="category_montaña">
                        <label class="form-check-label" for="category_montaña">Montaña</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="playa" name="category_place[]" id="category_playa">
                        <label class="form-check-label" for="category_playa">Playa</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="formFile" class="form-label">Imagen</label>
                    <input class="form-control" type="file" name="img_place" id="formFile">
                </div>

                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        </div>
        <div id="upload_place" class="upload_place position-relative">

        </div>
    </div>

    <section class="list_places mb-5">

        <div class="container ">

            <h2 class="mb-3">Listado de Lugares</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-responsive">
                    <thead class="table-dark">
                        <tr>
                            <th class="d-flex align-items-center justify-content-between">Nombre <button class="btn btn-success btn-sm ms-2" id="addButton" title="Agregar">
                                    <i class="bi bi-plus-lg"></i>
                                </button></th>
                            <th>Descripción</th>
                            <th>Informacion</th>
                            <th>Incluye</th>
                            <th>Ubicación</th>
                            <th>Categorías</th>
                            <th>Dificultad</th>
                            <th>Valor</th>
                            <th>Imagen</th>
                        </tr>
                    </thead>
                    <tbody id="all_places">
                        <!-- Aqui aparecen todos los lugares -->
                    </tbody>
                </table>
            </div>
        </div>

    </section>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">© 2025 Explora Antioquia | Naturaleza y Aventura</p>
    </footer>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Agregar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="right-form" class="card shadow-lg p-4" style="max-width: 500px; margin: 0 auto;">
                        <form action="../adminPanel/signup.php" method="post">
                            <div class="mb-3">
                                <label for="user-name" class="form-label">Usuario</label>
                                <input type="text" name="user-name" id="user-name" class="form-control" placeholder="Usuario" required>
                            </div>
                            <div class="mb-3">
                                <label for="user-email" class="form-label">Correo</label>
                                <input type="email" name="user-email" id="user-email" class="form-control" placeholder="Correo" required>
                            </div>
                            <div class="mb-3">
                                <label for="user-pass" class="form-label">Contraseña</label>
                                <input type="password" name="user-pass" id="user-pass" class="form-control" placeholder="Contraseña" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="signup-btn" class="btn btn-success">
                                    <i class="bi bi-check-circle-fill"></i> Registrar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="../js/generalities.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/ajax.js"></script>
</body>

</html>