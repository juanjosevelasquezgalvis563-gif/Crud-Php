<?php
include("conexion.php");


$conexion->exec("DELETE FROM productos");

$conexion->exec("
INSERT INTO productos(nombre, imagen, precio)
VALUES 
('YZ-125','yz.jpg',45000000),
('MT-09','mt.jpg',75000000),
('Urus','urus.jpg',4500000000),
('Cadillac','cadi.jpg',850000000),
('Crypton','cry.jpg',8000000),
('Mazda','maz.jpg',11000000),
('Szr','szr.jpg',13000000),
('Toyota','toy.jpg',850000000)
");

echo "Productos insertados correctamente";
?>