<?php
session_start();
require "../config/Db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $resultado = $db->lanzar_consulta($sql, ["usuario" => $usuario])->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        if (password_verify($password, $resultado['password'])) {

            $_SESSION['usuario'] = $resultado['usuario'];

            header("Location: ../Libros/index.php");
            exit;

        } else {
            echo "Contraseña incorrecta";
        }
    } else {
        echo "El usuario no existe";
    }

} else {
    header("Location: login.php");
}
?>
