async function listandoDatos() {
    try {
        const response = await fetch('../controller/controller.php?listar');

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        


        const datos = await response.json();

        const tabla = document.getElementById('all_places');
        tabla.innerHTML = '';
        datos.forEach(place => {
            const fila = `
                            <tr>
                                <td>
                                    <div>
                                        <form class="frmEliminar d-inline" method="POST">
                                            <input type="hidden" name="id_place" value="${place.id}">
                                            <button class="btn btn-danger btn-sm" type="submit">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                            </form>
                                
                                        <button type="button" class="btn btn-primary btn-sm" 
                                onclick="cargarLugarParaActualizar(${place.id})">
                            <i class="bi bi-cloud-upload-fill"></i>
                        </button>

                                            
                                        
                                    </div>
                                    ${place.name}
                                </td>
                                <td>${place.description}</td>
                                <td>${place.information}</td>
                                <td>${place.includes}</td>
                                <td>${place.location}</td>
                                <td>${place.category}</td>
                                <td>${place.dificult}</td>
                                <td>${place.price}</td>
                                <td>
                                    <img src="../img/${place.image_url}"
                                        class="img-thumbnail"
                                        style="max-width:150px;">
                                </td>
                            </tr>
                        `;
            tabla.innerHTML += fila;
        });


        asignarEventosEliminar();

    } catch (error) {
        console.error('Error al cargar los datos:', error);
        Swal.fire({
            title: "Error!",
            text: "No se pudieron cargar los datos: " + error.message,
            icon: "error"
        });
    }
}


async function cargarLugarParaActualizar(placeId) {
    try {
        // Traer datos del lugar desde el controlador
        const response = await fetch('../controller/controller.php?id_place=' + placeId);
        const resultado = await response.json();

        const contenidoAdd = document.getElementById('div_addPlace');
        const contenidoUpload = document.getElementById('upload_place');

        // Ocultar el de agregar
        contenidoAdd.style.display = 'none';
        // Mostrar el de actualizar
        contenidoUpload.style.display = 'block';


        if (resultado.estado === 'error') {
            throw new Error(resultado.mensaje);
        }

        const tabla = document.getElementById('upload_place');
        const lugar = resultado.datos;

        // Construir formulario dinámicamente
        tabla.innerHTML = `
        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Cerrar" onclick="cerrarForm()"></button>
            <form id="frmActualizar" method="POST" class="border border-success mb-5 p-4 rounded-3" enctype="multipart/form-data">
                
                <div class="text-center">
                    <h2>Actualizar Aventura</h2>
                    <hr>
                </div>

                <input type="hidden" name="id_place" value="${lugar.id}">

                <div class="mb-3">
                    <label for="name_place" class="form-label">Nombre del lugar</label>
                    <input type="text" class="form-control" id="name_place" name="name_place" value="${lugar.name}">
                </div>

                <div class="mb-3">
                    <label for="description_place" class="form-label">Descripción</label>
                    <textarea class="form-control" id="description_place" name="description_place" rows="6">${lugar.description}</textarea>
                </div>

                <div class="mb-3">
                    <label for="info_travel" class="form-label">Acerca del viaje</label>
                    <textarea class="form-control" id="info_travel" name="info_travel" rows="7">${lugar.information}</textarea>
                </div>

                <!-- Incluye -->
                <label class="form-label mt-3">Incluye</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Seguro de viaje" name="includes_travel[]" id="includes_seguro">
                    <label class="form-check-label" for="includes_seguro">Seguro de viaje</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Guia" name="includes_travel[]" id="includes_guide">
                    <label class="form-check-label" for="includes_guide">Guia de viaje</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Recordatorio" name="includes_travel[]" id="includes_recordatorio">
                    <label class="form-check-label" for="includes_recordatorio">Recordatorio</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Snack" name="includes_travel[]" id="includes_snack">
                    <label class="form-check-label" for="includes_snack">Snack</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Fotografia" name="includes_travel[]" id="includes_fotografia">
                    <label class="form-check-label" for="includes_fotografia">Fotografía</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Transporte" name="includes_travel[]" id="includes_transporte">
                    <label class="form-check-label" for="includes_transporte">Transporte</label>
                </div>

                <div class="mb-3">
                    <label for="location_place" class="form-label">Ubicación</label>
                    <input type="text" class="form-control" id="location_place" name="location_place" value="${lugar.location}">
                </div>

                <div class="mb-3">
                    <label for="dificult_place" class="form-label">Dificultad</label>
                    <input type="range" class="form-range" min="1" max="5" name="dificult_place" id="dificult_place" value="${lugar.dificult}">
                    <output id="rangeValue">${lugar.dificult}</output>
                </div>

                <div class="mb-3">
                    <label for="price_place" class="form-label">Valor</label>
                    <input type="text" class="form-control" id="price_place" name="price_place" value="${lugar.price}">
                </div>

                <!-- Categorías -->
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

                <div class="mb-3">
                    <label for="formFile" class="form-label">Imagen</label><br>
                    <img src="${lugar.image_url}" alt="Imagen actual" width="150"><br>
                    <input class="form-control mt-2" type="file" name="img_place" id="formFile">
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
            </form>
        `;


        // ✅ Listener para mostrar valor del rango en tiempo real
        const rangeInput = document.getElementById('dificult_place');
        const rangeOutput = document.getElementById('rangeValue');
        rangeInput.addEventListener('input', () => {
            rangeOutput.textContent = rangeInput.value;
        });

    } catch (error) {
        console.error('Error completo:', error);
        Swal.fire({
            title: "Error!",
            text: "No se pudieron cargar los datos: " + error.message,
            icon: "error"
        });
    }
}

document.addEventListener('submit', async function (event) {
    if (event.target && event.target.id === 'frmActualizar') {
        event.preventDefault();

        const datos = new FormData(event.target);

        try {
            const respuesta = await fetch("../controller/controller.php?actualizar", {
                method: 'POST',
                body: datos,
            });

            const mensaje = await respuesta.json();

            if (mensaje.estado === 'ok') {
                await Swal.fire({
                    title: "¡Actualizado!",
                    text: mensaje.mensaje,
                    icon: "success"
                });

                const contenedor = document.getElementById('upload_place');
                if (contenedor) {
                    contenedor.style.display = 'none'
                }
                listandoDatos();
            } else {
                Swal.fire({
                    title: "Error!",
                    text: mensaje.mensaje,
                    icon: "error"
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                title: "Error!",
                text: "Error inesperado: " + error.message,
                icon: "error"
            });
        }
    }
});


const registrar = document.getElementById("frmRegistrar");
if (registrar) {
    registrar.addEventListener('submit', async function (event) {
        event.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch("../controller/controller.php?ingresar", {
                method: 'POST',
                body: datos,
            })

            const mensaje = await respuesta.json();

            if (mensaje.estado === 'ok') {
                Swal.fire({
                    title: "Buen trabajo!",
                    text: mensaje.mensaje,
                    icon: "success"
                });
                this.reset();
                const contenidoAdd = document.getElementById('div_addPlace');
                contenidoAdd.style.display = 'none';


            } else {
                Swal.fire({
                    title: "Error!",
                    text: mensaje.mensaje,
                    icon: "error"
                });
            }
        } catch (error) {
            Swal.fire({
                title: "Error!",
                text: "Error inesperado " + error.message,
                icon: "error"
            });
        }
        listandoDatos();
    });
}

function asignarEventosEliminar() {
    const eliminar = document.querySelectorAll(".frmEliminar");
    eliminar.forEach(boton => {
        boton.addEventListener('submit', async function (event) {
            event.preventDefault();

            const confirmar = await Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esta acción",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });

            if (!confirmar.isConfirmed) {
                return;
            }

            const datos = new FormData(this);

            try {
                const respuesta = await fetch("../controller/controller.php?eliminar", {
                    method: 'POST',
                    body: datos,
                })

                const mensaje = await respuesta.json();

                if (mensaje.estado === 'ok') {
                    Swal.fire({
                        title: "Buen trabajo!",
                        text: mensaje.mensaje,
                        icon: "success"
                    });
                    this.closest('tr').remove();
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: mensaje.mensaje,
                        icon: "error"
                    });
                }
            } catch (error) {
                Swal.fire({
                    title: "Error!",
                    text: "Hubo un problema al eliminar el dato.",
                    icon: "error"
                });
            }
            listandoDatos();
        });
    });
}



listandoDatos();