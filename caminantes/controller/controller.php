<?php
require_once "../model/model.php";


//INGRESAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['ingresar'])) {
    $name = $_POST['name_place'];
    $description = $_POST['description_place'];
    $information = $_POST['info_travel'];

    // incluye
    if (isset($_POST['includes_travel'])) {
        if (is_array($_POST['includes_travel'])) {
            $include = implode(', ', $_POST['includes_travel']);
        } else {
            $include = $_POST['includes_travel'];
        }
    } else {
        $include = '';
    }

    $location = $_POST['location_place'];
    $dificult = (int)$_POST['dificult_place'];
    $price = $_POST['price_place'];

    // categorías
    if (isset($_POST['category_place'])) {
        if (is_array($_POST['category_place'])) {
            $category = implode(', ', $_POST['category_place']);
        } else {
            $category = $_POST['category_place'];
        }
    } else {
        $category = '';
    }

    if (isset($_FILES['img_place']) && $_FILES['img_place']['error'] === UPLOAD_ERR_OK) {
        $carpeta = __DIR__ . "/../img/";
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $img = basename($_FILES['img_place']['name']);
        $tmp = $_FILES['img_place']['tmp_name'];
        $destino = $carpeta . $img;

        if (!move_uploaded_file($tmp, $destino)) {
            $img = ''; // si falla el movimiento, no guardamos nada
        }
    } else {
        $img = '';
    }

    // insertar
    $result = insertDB($name, $description, $information, $include, $location, $category, $img, $dificult, $price);

    if ($result) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Registro exitoso en la DB']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se inserto en la DB']);
        exit;
    }
}

//ELIMINAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['eliminar']) && $_POST['id_place']) {

    $id = $_POST['id_place'];

    $resultado = delete_place($id);

    if ($resultado) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Eliminacion exitosa']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se elimino correctamente']);
        exit;
    }
}

//LISTAR
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['listar'])) {
    $datos = listarDB();
    echo json_encode($datos);
    exit;
}

//ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['actualizar'])) {
    
    $id = (int)$_POST['id_place'];
    $name = $_POST['name_place'];
    $description = $_POST['description_place'];
    $information = $_POST['info_travel'];

    // incluye
    if (isset($_POST['includes_travel'])) {
        if (is_array($_POST['includes_travel'])) {
            $include = implode(', ', $_POST['includes_travel']);
        } else {
            $include = $_POST['includes_travel'];
        }
    } else {
        $include = '';
    }

    $location = $_POST['location_place'];
    $dificult = (int)$_POST['dificult_place'];
    $price = $_POST['price_place'];

    // categorías
    if (isset($_POST['category_place'])) {
        if (is_array($_POST['category_place'])) {
            $category = implode(', ', $_POST['category_place']);
        } else {
            $category = $_POST['category_place'];
        }
    } else {
        $category = '';
    }

    if (isset($_FILES['img_place']) && $_FILES['img_place']['error'] === UPLOAD_ERR_OK) {
        $carpeta = __DIR__ . "/../img/";
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $img = basename($_FILES['img_place']['name']);
        $tmp = $_FILES['img_place']['tmp_name'];
        $destino = $carpeta . $img;

        if (!move_uploaded_file($tmp, $destino)) {
            $img = ''; // si falla el movimiento, no guardamos nada
        }
    } else {
        $img = '';
    }

    $resultado = actualizar($name, $description, $information, $include, $location, $category, $img, $dificult, $price,$id);

    if ($resultado) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Actualizacion exitosa']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se actualizo correctamente']);
        exit;
    }
}

//LISTAR POR ID
/* if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_place'])) {
    $id = $_GET['id_place'];
    $dates_place = listar_id($id);
} */
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_place'])) {
    $id = (int)$_GET['id_place'];
    $dates_place = listar_id($id);

    if ($dates_place) {
        echo json_encode([
            'estado' => 'ok',
            'datos' => $dates_place
        ]);
    } else {
        echo json_encode([
            'estado' => 'error',
            'mensaje' => 'No se encontró el lugar'
        ]);
    }
    exit;
}

$list_places = listarDB();
require_once "../view/page_main.php";
