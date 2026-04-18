<?php
include( "base.php");
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(trim($email)!="" && trim($password)!=""){
        
        $sql = "SELECT * FROM usuarios WHERE email=?";
        $sentencia = $db->prepare($sql);
        $sentencia->execute([$email]);

        $datos = $sentencia->fetch(PDO::FETCH_OBJ);

        if($datos && password_verify($password,$datos->password)){
            $_SESSION['id'] = $datos->id;
            $_SESSION['usuario'] = $datos->nombre;
            $_SESSION['email'] = $datos->email;

            header("location:productos.php");
            exit();
        } else{
            $mensaje = "Usuario no encontrado";
        }

    } else{
        $mensaje = "Email o contraseña incorrectos";
    }
} else{
    $mensaje = "todos los campos son obligatorios";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

<style>

body{
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}


div{
    width: 320px;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}


h2{
    text-align: center;
    margin-bottom: 20px;
}


input{
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}


.btn-login {
    display: block;
    width: 100%;
    padding: 10px;
    background: #007BFF;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
}

.btn-login:hover {
    background: #0056b3;
}


.btn-register {
    display: block;
    width: 100%;
    text-align: center;
    padding: 10px;
    background: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 5px;
     cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
}

.btn-register:hover {
    background: #a71d2a;
}


p{
    text-align: center;
    color: red;
    margin-top: 10px;
}


</style>

</head>
<body>

<div>

<h2>Iniciar Sesión</h2>

<form method="POST" autocomplete="off">
    Email :
    <input type="email" name="email">

    Contraseña :
    <input type="password" name="password">

    <button type="submit" class="btn-login">
        Iniciar Sesión
    </button>
</form>

<a href="registro.php" class="btn-register">
    Registrarse
</a>

<p>
<?php echo isset($mensaje) ? $mensaje : ""; ?>
</p>

</div>

</body>
</html>