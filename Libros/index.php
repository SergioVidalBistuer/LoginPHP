<?php
require "../config/seguridad.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CRUD Libros</title>
</head>
<body>

<h2>Gestión de libros</h2>

<form action="listar.php" method="GET">
    <button>Consultar libros</button>
</form>

<form action="agregar.php" method="GET">
    <button>Añadir libro</button>
</form>

<br>
<a href="../Validacion/logout.php">Cerrar sesión</a>

</body>
</html>
