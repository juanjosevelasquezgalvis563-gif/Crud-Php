<?php
$conexion = new PDO("sqlite:productos.db");
$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$SQL_CREATE_TABLE = "
CREATE TABLE IF NOT EXISTS productos(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    imagen TEXT,
    precio REAL
    
);
";

$conexion->exec($SQL_CREATE_TABLE);


?>

