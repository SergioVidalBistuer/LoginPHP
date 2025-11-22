<?php
session_start();
// Si no existe la sesión, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Validacion/login.php");
    exit;
}
echo  "<p>Bienvenido, ". $_SESSION['usuario']. "</p>";