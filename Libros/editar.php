<?php
require "../config/Db.php";
require "../config/seguridad.php";

$id = $_GET['id']??'';
$sql = "SELECT * FROM libros WHERE id = :id";
$libro = $db->lanzar_consulta($sql, ["id" => $id])->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar libro</title>
</head>
<body>

<h2>Editar libro</h2>

<form method="POST" action="actualizar.php">
    <input type="hidden" name="id" value="<?= $libro[0]['id'] ?>">
    Título: <input type="text" name="titulo" value="<?= $libro[0]['titulo'] ?>" required><br><br>
    Autor: <input type="text" name="autor" value="<?= $libro[0]['autor'] ?>" required><br><br>
    Año: <input type="number" name="anio" value="<?= $libro[0]['anio'] ?>" required><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<br><br>
<a href="listar.php">Volver</a>

</body>
</html>
