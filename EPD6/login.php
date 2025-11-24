<?php

// Inicio de sesion
session_start();

// DEPENDENCIAS.
require_once 'config.php';
require_once 'utilidad.php';

// Inicializacion de variables
$email = "";
$errores =[];

// Si se ha logeado:
if (isset($_POST["login"])) {
    
    // Se sanean los inputs
    $email = limpiar_cadena(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = limpiar_cadena(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));
    
    // Se validan
    if (empty($email)) {
        $errores[]="Campo \"Email\" debe rellenarse.";
    }

    if (empty($password)) {
        $errores[]= "Campo \"Password\" debe rellenarse.";
    }
    
    // Si no hay errores:
    if (empty($errores)) {
        
        // Se saca la informacion de la base de datos.
        $con = conDB();
        $usuario = selectUsuarioWhereEmail($con, $email);
        disDB($con);
        
        // Si no hay usuario, se indica el error.
        if ($usuario === null) {
            $errores[] = "Email incorrecto";
        } // Si la contraseña no es correcta, se indica el error.
        elseif (password_verify($password, $usuario['password']) === false) {
            $errores[] = 'Contraseña incorrecta';
        } // Si es correcto, se guarda en la sesion la informacion del usuario.
        else {
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['apellidos'] = $usuario['apellidos'];
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['id_rol'] = $usuario['id_rol'];
            
            // Se introduce una cookie en el usuario.
            setcookie("user_nombre", $_SESSION['nombre'], time() + 24 * 60 * 60);
            setcookie("user_email", $_SESSION['email'], time() + 24 * 60 * 60);
            
            // Redirigimos a index.php
            header("Location: index.php");

            exit;
        }
    }
}
?>

<!--Pagina principal-->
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
        
        // Si hay errores o algun mensaje se imprime.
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
            <input type="email" id="email" name="email" value="<?php 
                if(isset($errores[0])){
                    echo htmlspecialchars($email);
                }else if(isset($_COOKIE["user_email"])){
                    echo $_COOKIE["user_email"];
                }else{
                    echo "";
                }
                
                ?>" >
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