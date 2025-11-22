<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>

<h2>Crear cuenta</h2>

<form method="POST" action="crear_usuario.php">
    Usuario: <input type="text" name="usuario" required><br><br>
    Email: <input type="email" name="mail" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Registrar</button>
</form>

<br>
<a href="login.php">Volver al login</a>

</body>
</html>
