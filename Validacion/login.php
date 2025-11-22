<?php
session_start();

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Biblioteca</title>
</head>
<body>

<h2>Iniciar sesión</h2>

<form method="POST" action="validar_login.php">
    Usuario: <input type="text" name="usuario" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Entrar</button>
</form>

<br>
¿No tienes cuenta? <a href="registro.php">Crear una cuenta</a>

</body>
</html>
