<?php
include("base.php");

if(isset($_POST['accion'])){
    switch($_POST['accion']){

 case 'eliminar':

    $email = htmlspecialchars(trim($_POST['email']));

    if(empty($email)){
        $mensaje = "Debes ingresar el correo para eliminar";
        break;
    }

    $sql = "DELETE FROM usuarios WHERE email=?";
    $sentencia = $db->prepare($sql);
    $sentencia->execute([$email]);

    if($sentencia->rowCount() > 0){
        $mensaje = "Usuario eliminado correctamente";
    } else{
        $mensaje = "Usuario no encontrado";
    }

    break;



case 'actualizar':

    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    if(empty($nombre) || empty($email) || empty($password)){
        $mensaje = "Todos los campos son obligatorios para actualizar";
        break;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios SET nombre=?, password=? WHERE email=?";
    $sentencia = $db->prepare($sql);
    $sentencia->execute([$nombre, $password, $email]);

    if($sentencia->rowCount() > 0){
        $mensaje = "Usuario actualizado correctamente";
    } else{
        $mensaje = "Usuario no encontrado";
    }

    break;
        
}
}


if($_SERVER["REQUEST_METHOD"]=="POST" && !isset($_POST['accion'])){
    $nombre=htmlspecialchars(trim($_POST['nombre']));
    $email=htmlspecialchars(trim($_POST['email']));
    $password=$_POST['password'];

    if(empty($nombre) || empty($email) || empty($password)){
        $mensaje = "Todos los campos son obligatorios";

    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $mensaje = "Correo no válido";

    } else {
        $password = password_hash($password,PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre,email,password) VALUES(?,?,?)";
        $sentencia = $db->prepare($sql);
        
        $nombre = htmlspecialchars(trim($_POST['nombre']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

        $sql = "SELECT * FROM usuarios WHERE email=?";
        $sentencia = $db->prepare($sql);
        $sentencia->execute([$email]);

        if($sentencia->fetch()){
            $mensaje = "este usuario ya existe";
        }
        else{
            $sql = "INSERT INTO usuarios (nombre,email,password)  VALUES (?,?,?)"; 
            $sentencia = $db->prepare($sql);
            $sentencia->execute([$nombre,$email,$password]);
           $mensaje = "usuario registrado correctamente";

        }
    }
    
      
}

$resultado = $db->prepare("SELECT * FROM usuarios");
$resultado->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<h2>Registro</h2>

<?php if(isset($mensaje)){ ?>
<p style="text-align:center; color:red;">
    <?= $mensaje ?>
</p>
<?php } ?>

<style>

h2{
    text-align:center;
}

body{
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

form{
    width: 300px;
    margin: 50px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}

input{
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button{
    width: 100%;
    padding: 10px;
    background: #007BFF;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover{
    background: #0056b3;
}

button[value="eliminar"]{
    background: #dc3545;
}

button[value="eliminar"]:hover{
    background: #a71d2a;
}

button[value="actualizar"]{
    background: #28a745; 
}

button[value="actualizar"]:hover{
    background: #1e7e34; 
}

table{
    margin: 20px auto;
    border-collapse: collapse;
    width: 80%;
}

table th, table td{
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

table th{
    background: #007BFF;
    color: white;
}

</style>
</head>

<body>

<form method="POST" autocomplete="off">

Nombre : <input type="text" name="nombre" require><br><br>
Correo : <input type="email" name="email" require><br><br>
Contraseña : <input type="password" name="password" require><br><br>

<button type="submit">Registrar</button>
<button type="submit" name="accion" value="eliminar" require>Eliminar</button>
<button type="submit" name="accion" value="actualizar" require>Actualizar</button>

</form>



</body>
</html>