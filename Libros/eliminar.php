<?php
require "../config/Db.php";
require "../config/seguridad.php";

$id = $_GET['id'];

$db->lanzar_consulta("DELETE FROM libros WHERE id=:id", ["id" => $id]);

echo "Libro eliminado. <a href='listar.php'>Volver</a>";
?>
