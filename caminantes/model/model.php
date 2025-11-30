<?php
include_once "../db/conn.php";

function insertDB($name, $description, $information, $include, $location, $category, $img, $dificult, $price)
{
    $conn = connect();
    $stmt = $conn->prepare("INSERT INTO places (`name`, `description`, `information`, `includes`, `location`, `category`, `image_url`, `dificult`, `price`) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssis", $name, $description, $information, $include, $location, $category, $img, $dificult, $price);
    $result = $stmt->execute();
    if (!$result) {
        echo "Error SQL: " . $stmt->error;
    }
    return $result;
}

function listarDB()
{
    $conn = connect();
    $sql = "SELECT * FROM places";
    $result = $conn->query($sql);

    $places = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $places[] = $row;
        }
    }
    return $places;
}

function delete_place($id)
{

    $conn = connect();

    $stmt = $conn->prepare("DELETE FROM `places` WHERE id = ?");

    $stmt->bind_param("i", $id);

    $resultado = $stmt->execute();

    return $resultado;
}

function actualizar($name, $description, $information, $include, $location, $category, $img, $dificult, $price,$id)
{
    $conn = connect();
    $stmt = $conn->prepare("UPDATE places SET name=?, description=?, information=?, includes=?, location=?, category=?, image_url=?, dificult=?, price=? WHERE id=?");

    $stmt->bind_param("sssssssisi", $name, $description, $information, $include, $location, $category, $img, $dificult, $price,$id);

    return $stmt->execute();

    $resultado = $stmt->execute();

    return $resultado;
}




function listar_id($id)
{
    $conn = connect();

    $stmt = $conn->prepare("SELECT * FROM places WHERE id = ?");

    $stmt->bind_param('i', $id);

    $stmt->execute();

    //obtengo el resultado $stmt->get_result();

    $resultado = $stmt->get_result();

    //convierto el resultado en una variable de tipo  array asociativo
    $dates_place = $resultado->fetch_assoc();

    return $dates_place;
}
