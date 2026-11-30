<?php
$servidor = 'localhost';
$base_datos = 'reporte_banos';
$usuario = 'root';
$password = '';
$codificacion_caracter = 'utf8mb4';

$controlador = "mysql:host=$servidor;dbname=$base_datos;charset=$codificacion_caracter";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE =>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try{
    $pdo = new PDO($controlador, $usuario, $password, $options);
} catch (PDOException $e){
    error_log ($e->getMessage());
    exit('Error al conectar con la base de datos');
}

?>