<?php
require "../config/Db.php";

$usuario = $_POST['usuario'];
$mail = $_POST['mail'];
$password = $_POST['password'];

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
$resultado = $db->lanzar_consulta($sql, ["usuario" => $usuario])->fetchAll(PDO::FETCH_ASSOC);

if (count($resultado) > 0) {
    echo "El usuario ya existe. <a href='registro.php'>Volver</a>";
    exit;
}

$sql = "INSERT INTO usuarios (usuario, mail, password) VALUES (:usuario, :mail, :password)";
$db->lanzar_consulta($sql, [
    "usuario" => $usuario,
    "mail" => $mail,
    "password" => $passwordHash
]);

echo "Usuario registrado. <a href='login.php'>Iniciar sesión</a>";
?>
