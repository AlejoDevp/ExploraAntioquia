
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
    <header class="bg-dark  mb-5">
        <div class="container">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder mt-2">Explora Antioquia</h1>
                <p class="lead fw-normal text-white-50 mb-0">Un nuevo viaje, un nuevo recuerdo</p>
            </div>
        </div>
    </header>
    <main>

        <div class="content_forms">
            <div id="div_addPlace" class="add_place">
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
            <div id="upload_place" class="upload_place">

            </div>
        </div>

        <section class="list_places mb-5">

            <div class="container mt-4">
                       <button class="btn btn-outline-success btn-sm" id="toggleButton">Agregar</button>
 <h2 class="mb-3">Listado de Lugares</h2> 
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script src="../js/generalities.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/ajax.js"></script>


</body>

</html>