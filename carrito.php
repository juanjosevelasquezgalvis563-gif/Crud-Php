<?php

include("conexion.php");
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito</title>



<style>

body{
    font-family: Arial;
    background: #f4f6f9;
}


h2{
    text-align: center;
}


a{
    display: inline-block;
    margin: 10px;
    padding: 8px 15px;
    background: #ff0008;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}


.contenedor{
    width: 80%;
    margin: auto;
}


.item{
    display: flex;
    align-items: center;
    background: white;
    margin: 15px 0;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}

.item img{
    width: 120px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 15px;
}


.info{
    text-align: left;
}


.precio{
    color: green;
    font-weight: bold;
}

.resumen {
    width: 300px; 
    margin: 20px auto;
    text-align: center;
}


.total {
    background: #28a745;
    color: white;
    padding: 15px;
    border-radius: 8px;
    width: 20%; 
    margin-bottom: 15px; 
}


.total h2 {
    margin: 0;
    font-size: 18px;
}


.resumen form {
    width: 100%;
}





</style>

</head>
<body>

<h2>🛒 Mi Carrito</h2>

<div style="text-align:center;">
    <a href="productos.php">Volver</a>
</div>

<div class="contenedor">

<?php
$total = 0;
if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])){
    foreach($_SESSION['carrito'] as $id => $cantidad){
        $sql="SELECT * FROM productos WHERE id=?";
        $sentencia = $conexion->prepare($sql);
        $sentencia->execute([$id]);
        $producto = $sentencia->fetch(PDO::FETCH_ASSOC);

        if($producto){

        $subtotal = $producto['precio'] * $cantidad;
        $total += $subtotal;

    ?>
   

<div class="item">
    <img src="imagenes/<?php echo $producto['imagen']; ?>" alt="producto">

    <div class="info">
        <h3><?php echo $producto['nombre']; ?></h3>
        <p>Cantidad: <?php echo $cantidad; ?></p>
        <p class="precio">Precio: $<?php echo number_format($producto['precio']); ?></p>
        <p>Subtotal: $<?php echo number_format($subtotal); ?></p>
        <a href="eliminar_producto.php?id=<?php echo $id; ?>">Eliminar</a>
    </div>
</div>

<?php
        }
    }
?>


<div class="total">
    <h2>Total: $<?php echo number_format($total); ?></h2>
</div>



<?php
} else{
    echo "<p style='text-align:center;'>Carrito vacío</p>";
}
?>

</div>

</body>
</html>