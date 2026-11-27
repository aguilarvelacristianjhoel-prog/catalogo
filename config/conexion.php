<?php
$servidor = "localhost";
$puerto = "3017";
$bd = "catalogo_eav";
$usuario = "Jhoel";
$clave = "Nael#72245248";

if (is_file(__DIR__ . '/conexion.local.php')) {
    require __DIR__ . '/conexion.local.php';
}
$pdo = new PDO(
    "mysql:host=$servidor;port=$puerto;dbname=$bd;charset=utf8mb4",
    $usuario,
    $clave,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
