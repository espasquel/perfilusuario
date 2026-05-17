<?php
$servidor_base_datos   = 'localhost';
$nombre_base_datos     = 'perfilusuario';
$usuario_base_datos    = 'root';
$contrasena_base_datos = '';

try {
    $conexion_base_datos = new PDO(
        "mysql:host={$servidor_base_datos};dbname={$nombre_base_datos};charset=utf8mb4",
        $usuario_base_datos,
        $contrasena_base_datos
    );
    $conexion_base_datos->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $conexion_base_datos->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexion_base_datos->setAttribute(PDO::ATTR_EMULATE_PREPARES,   false);
} catch (PDOException $excepcion_conexion) {
    die("Error al conectar con la base de datos: " . $excepcion_conexion->getMessage());
}
