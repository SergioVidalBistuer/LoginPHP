<?php
require "../config/Db.php";
require "../config/seguridad.php";

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$anio = $_POST['anio'];

$db->lanzar_consulta(
    "UPDATE libros SET titulo=:titulo, autor=:autor, anio=:anio WHERE id=:id",
    [
        "titulo" => $titulo,
        "autor" => $autor,
        "anio" => $anio,
        "id" => $id
    ]
);

echo "Libro actualizado. <a href='listar.php'>Volver al listado</a>";
?>
