<?php
include("conexion.php");
session_start();

$sql = "SELECT * FROM productos";
$sentencia = $conexion->prepare($sql);
$sentencia->execute();
$productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tienda</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
html, body {
    height: 100%;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body {
    display: flex;
    flex-direction: column;
    background: linear-gradient(135deg, #eef2f7, #dbe6f6);
    min-height: 100vh;
}


.navbar {
    background: #1a1a1a;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}
.nav-left, .nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
}
.navbar a {
    color: white;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 5px;
    transition: 0.3s;
}
.navbar a:hover {
    background: #333;
}
.logo {
    font-weight: bold;
    font-size: 18px;
}
.btn-logout {
    background: #dc3545;
}
.btn-logout:hover {
    background: #a71d2a;
}


h2 {
    text-align: center;
    margin: 20px 0;
    color: #2c3e50;
}


.contenedor {
    flex: 1; 
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    padding: 20px;
}


.card {
    background: white;
    width: 260px;
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
    padding: 20px;
    transition: transform 0.3s;
    text-align: center;
}
.card:hover {
    transform: translateY(-8px);
}
.card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
}
.card h3 {
    margin: 15px 0 10px;
    color: #2c3e50;
}
.precio {
    color: #27ae60;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
}


button {
    width: 100%;
    color: white;
    background: #4935dc;
    padding: 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}
button:hover {
    background: #3626a7;
}

.login-link {
    display: block;
    background: #dc3545;
    color: white;
    padding: 10px;
    border-radius: 6px;
    text-decoration: none;
}
.login-link:hover {
    background: #a71d2a;
}


.main-footer {
    background: #1a1a1a; 
    color: #fff;
    padding: 40px 20px;
    margin-top: auto;
}
.footer-container {
    max-width: 1200px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}
.footer-section {
    flex: 1;
}
.footer-section h3, .footer-section h4 {
    color: #f8c146;
}
.footer-bottom {
    text-align: center;
    margin-top: 20px;
    color: #7f8c8d;
}
</style>

</head>
<body>


<div class="navbar">

    <div class="nav-left">
        <span class="logo">🚗 Tienda</span>
        <a href="productos.php">Productos</a>
    </div>

    <div class="nav-right">
        <?php if(isset($_SESSION['id'])){ ?>
            
            <a href="carrito.php">🛒 Carrito</a>
            <span>👤 <?php echo $_SESSION['usuario']; ?></span>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>

        <?php } else { ?>

            <a href="login.php">Login</a>
           

        <?php } ?>
    </div>

</div>

<h2>Catálogo</h2>

<div class="contenedor">
    <?php foreach($productos as $p){ ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
            <img src="imagenes/<?php echo $p['imagen']; ?>" alt="producto">
            <p class="precio">$<?php echo number_format($p['precio']); ?></p>

            <?php if(isset($_SESSION['id'])){ ?>
                <form method="POST" action="agregar_carrito.php">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <button>Comprar</button>
                </form>
            <?php } else { ?>
                <a href="login.php" class="login-link">Inicia sesión para comprar</a>
            <?php } ?>

        </div>
    <?php } ?>
</div>

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3>Tienda de Vehículos</h3>
            <p>Venta de vehículos con calidad y garantía.</p>
        </div>
        <div class="footer-section">
            <h4>Contacto</h4>
            <p>📞 333 263 1659</p>
            <p>✉️ juanjosevelasquezgalvis563@gmail.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Tienda de Vehículos</p>
    </div>
</footer>

</body>
</html>