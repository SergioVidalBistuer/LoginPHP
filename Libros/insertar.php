<?php
require "../config/Db.php";
require "../config/seguridad.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $anio = $_POST['anio'];

    $resultado = $db->lanzar_consulta("INSERT INTO libros (titulo, autor, anio) VALUES (:titulo, :autor, :anio)", ["titulo" => $titulo, "autor" => $autor, "anio" => $anio]);
    if ($resultado) {
        echo "Libro añadido correctamente. <a href='listar.php'>Ver libros</a>";
    } else {
        echo "Error: " . $db->error;
    }
}
?>
