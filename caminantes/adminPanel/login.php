<?php
require_once 'source/session.php';
require_once 'source/db_connect.php';

if(isset($_POST['login-btn'])) {

    $user = $_POST['user-name'];
    $password = $_POST['user-pass'];

    try {
        $SQLQuery = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $statement = $conn->prepare($SQLQuery);
        $statement->execute([':username' => $user]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $id = $row['id'];
            $hashed_password = $row['password'];
            $username = $row['username'];

            if(password_verify($password, $hashed_password)) {
                $_SESSION['id'] = $id;
                $_SESSION['username'] = $username;
                header('Location: ../adminPanel/dashboard.php');
                exit();
            } else {
                // Contraseña incorrecta
                header('Location: ../adminPanel/login_failed.php');
                exit();
            }
        } else {
            // Usuario no encontrado
            header('Location: ../adminPanel/login_failed.php');
            exit();
        }
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
