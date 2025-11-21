<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

// Inicio de sesion
session_start();
//DEPENDENCIAS
require_once 'config.php';
require_once 'utilidad.php';

//Inicializacion de variables
$email = "";
$errores =[];

if (isset($_POST["login"])) {

    $email = limpiar_cadena(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = limpiar_cadena(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));

    if (empty($email)) {
        $errores[]="Campo \"Email\" debe rellenarse.";
    }

    if (empty($password)) {
        $errores[]= "Campo \"Password\" debe rellenarse.";
    }

    if (empty($errores)) {
        $con = conDB();

        $usuario = selectUsuarioWhereEmail($con, $email);

        disDB($con);

        if ($usuario === null) {
            $errores[] = "Email incorrecto";
        } elseif (password_verify($password, $usuario['password']) === false) {
            $errores[] = 'Contraseña incorrecta';
        } else {
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['id_rol'] = $usuario['id_rol'];
            
            //setcookie("ultimoUsuario", $nombre_usuario, time() + 60 * 24 * 60 * 60);
            
            header("Location: index.php");

            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Iniciar Sesión</h1>
        </header>
        
        <?php 
        if(!empty($errores)){
            foreach ($errores as $error){
            mensajeError($error);
            }
        } 
        if(filter_has_var(INPUT_GET, 'usuario_creado')){
            echo '<p class="correcto"> Usuario creado </p>';
        }
        ?>
        <form action="#" method="POST"> 
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" >
            <br>
            <br>
            <label for="password">Contrase&ntilde;a:</label>
            <input type="password" id="password" name="password">
            <br>
            <br>
            <button type="submit" value="Iniciar sesi&oacute;n" name='login'>Enviar</button>
            <br>
        </form>
        <a href="signup.php">Crear una cuenta></a>
    </body>
</html>