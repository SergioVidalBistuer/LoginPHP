<?php
require_once 'config.php';

class Db
{
    private $conexion;

    function __construct() {
        $this->conectar();
    }

    private function conectar()
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->conexion = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    function desconectar() {
        $this->conexion = null;
    }

    function ultimo_id() {
        return $this->conexion->lastInsertId();
    }

    function lanzar_consulta($sql, $parametros = []) {
        try {
            $sentencia = $this->conexion->prepare($sql);
            $sentencia->execute($parametros);
            return $sentencia;

        } catch (PDOException $e) {
            echo "Error en consulta: " . $e->getMessage();
            return false;
        }
    }
}

$db = new Db();
