<?php
require "../config/Db.php";
require "../config/seguridad.php";

$resultado = $db->lanzar_consulta("SELECT * FROM libros")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de libros</title>
</head>
<body>

<h2>Libros registrados</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Año</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($resultado as $fila): ?>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= $fila['titulo'] ?></td>
            <td><?= $fila['autor'] ?></td>
            <td><?= $fila['anio'] ?></td>
            <td>
                <a href="editar.php?id=<?= $fila['id'] ?>">Modificar</a>
                |
                <a href="eliminar.php?id=<?= $fila['id'] ?>">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br><br>
<a href="index.php">Volver</a>

</body>
</html>
