<?php
require "../config/seguridad.php"; // Controla la sesion

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Añadir libro</title>
</head>
<body>

<h2>Añadir libro</h2>

<form method="POST" action="insertar.php">
    Título: <input type="text" name="titulo" required><br><br>
    Autor: <input type="text" name="autor" required><br><br>
    Año: <input type="number" name="anio" required><br><br>

    <button type="submit">Guardar</button>
</form>

<br><br>
<a href="index.php">Volver al menú</a>

</body>
</html>
