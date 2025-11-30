//RANGO DE DIFICULTAD
const rangeInput = document.getElementById('dificult_place');
const rangeOutput = document.getElementById('rangeValue');
rangeOutput.textContent = rangeInput.value;

rangeInput.addEventListener('input', function () {
    rangeOutput.textContent = this.value;
});


//OCULTAR EL FORM DE INGRESAR
// Botón Agregar
document.getElementById('addButton').addEventListener('click', function () {
    const contenidoAdd = document.getElementById('div_addPlace');
    const contenidoUpload = document.getElementById('upload_place');

    if (contenidoAdd.style.display === 'none' || contenidoAdd.style.display === '') {
        // Mostrar el de agregar
        contenidoAdd.style.display = 'block';
        // Ocultar siempre el de actualizar
        contenidoUpload.style.display = 'none';
    } else {
        // Ocultar el de agregar
        contenidoAdd.style.display = 'none';
    }
});

// Botón Cerrar Todo
document.getElementById('CloseAll').addEventListener('click', function () {
    const contenidoAdd = document.getElementById('div_addPlace');
    const contenidoUpload = document.getElementById('upload_place');

    contenidoAdd.style.display = 'none';
    contenidoUpload.style.display = 'none';
});

function cerrarForm() {
        document.getElementById("div_addPlace").style.display = "none";
        document.getElementById("upload_place").style.display = "none";
    }