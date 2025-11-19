<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

//DEPENDENCIAS

require_once 'config.php';
require_once 'utilidad.php';

//Iniciaciliazacion de variables

$nombre = "";
$apellidos = "";
$email = "";
$errores = [];

//Si existe un form con method=POST 
if (isset($_POST['enviar'])) {
        
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidos', FILTER_UNSAFE_RAW));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $pass = limpiar_cadena(filter_input(INPUT_POST, 'pass', FILTER_UNSAFE_RAW));
    $pass_verificacion = limpiar_cadena(filter_input(INPUT_POST, 'pass_verificacion', FILTER_UNSAFE_RAW));
    
    
    if (empty($nombre)) {
        $errores[] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores[] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores[] = "El campo \"Email\" no ha sido completado.";
    } elseif (strpos($email, '@almacen.com') === false) {
        $errores[] = "El dominio deber ser @almacen.com para el campo \"Email\".";
    }

    if ($pass !== $pass_verificacion) {
        $errores[] = "Las contraseñas no coinciden";
    }

    if (empty($errores)) {
        $password_hash = password_hash($pass, PASSWORD_DEFAULT);
        $con = conDB();

        $validacion = crearUsuario($con, $email, $password_hash, $nombre, $apellidos);

        disDB($con);

        if ($validacion === true) {
            header("Location: login.php?usuario_creado=1");
            exit;
        } else {
            $errores[] = $validacion;
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Registro Formulario</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <form action="index.php" class="botonInicio">
                <input type="submit" value="Inicio">
            </form>
            <h1>Regristro</h1>
        </header>
        
        <?php
        if (!empty($errores)) {
            foreach ($errores as $error) {
                mensajeError($error);
            }
        }
        ?>
        <form action="signup.php" method="POST">
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">
            </div>
            <div>
                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($apellidos); ?>">
            </div>
            <div>
                <label for="email">Email (@almacen.com):</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <div>
                <label for="pass">Contraseña:</label>
                <input type="password" id="pass" name="pass">
            </div>
            <div>
                <label for="pass_verifacion">Repetir Contraseña:</label>
                <input type="password" id="pass_verificacion" name="pass_verificacion">
            </div>
            <div>
                <button type="submit" name="enviar">Registrarse</button>
                <a href="login.php">Usuarios Registrados</a>
            </div>
        </form>
    </body>
</html>
