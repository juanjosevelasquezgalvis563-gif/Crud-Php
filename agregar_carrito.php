<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}
$id = $_POST['id'];

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}
if(!isset($_SESSION['carrito'][$id])){
    $_SESSION['carrito'][$id] = 1;
} else{
    $_SESSION['carrito'][$id]++;
}
header("Location: carrito.php");
exit();

