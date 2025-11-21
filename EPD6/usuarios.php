<?php
//SOLO ESTÁ HASTA EL 6.1  !!!
//DEPENDENCIAS

require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

$errores = [];
$mensaje = "";

$id_usuario = $_SESSION['id_usuario'];

$con = conDB();
$usuario = selectUsuarioWhereEmail($con, $_SESSION['email']);
disDB($con);

if ($usuario === null) {
    header("Location: logout.php");
    exit;
}


$nombre_form = $usuario['nombre'];
$apellidos_form = $usuario['apellidos'];
$email_form = $usuario['email'];

if (isset($_POST['actualizar'])) {

    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_STRING));
    
    /*  
    if (empty($email)) {
        $errores[''] = "El campo \"Email\" no ha sido completado.";
    }//*/
    if (empty($nombre)) {
        $errores['nombre'] = "Nombre vacío";
    }
    if (empty($apellidos)) {
        $errores['apellidos'] = "Apellidos vacío";
    }

    if (empty($errores)) {

        $con = conDB();
        $exito = actualizarUsuario($con, $id_usuario, $nombre, $apellidos);
        disDB($con);

        if ($exito) {
            $mensaje = "Perfil actualizado";
            $_SESSION['nombre'] = $nombre;

            $nombre_form = $nombre;
            $apellidos_form = $apellidos;
        } else {
            $errores[] = "Error actualizando el perfil";
        }
    }
    if (!empty($errores)) {
        $nombre_form = $nombre;
        $apellidos_form = $apellidos;
    }
}

if (isset($_POST['crearOperario'])) {

    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'newNombreOperario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'newApellidosOperario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'newEmailOperario', FILTER_SANITIZE_EMAIL));
    $pass = limpiar_cadena(filter_input(INPUT_POST, 'newPassOperario', FILTER_SANITIZE_STRING));
    $pass_verificacion = limpiar_cadena(filter_input(INPUT_POST, 'newPass_verificacionOperario', FILTER_SANITIZE_STRING));

    if (empty($nombre)) {
        $errores['newNombreOperario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['newApellidosOperario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['newEmailOperario'] = "El campo \"Email\" no ha sido completado.";
    } elseif (strpos($email, '@almacen.com') === false) {
        $errores['newEmailOperario'] = "El dominio deber ser @almacen.com para el campo \"Email\".";
    }
    
    if(empty($pass)){
        $errores['newPassOperario'] = 'El campo "Contrase&ntilde;a" no ha sido completado.';
    }
    
    if ($pass !== $pass_verificacion) {
        $errores['newPass_verificacionOperario'] = "Las contrase&ntilde;as no coinciden.";
    }

    if (empty($errores)) {
        $password_hash = password_hash($pass, PASSWORD_DEFAULT);
        $con = conDB();

        $validacion = crearOperario($con, $email, $password_hash, $nombre, $apellidos);

        disDB($con);

        if ($validacion === false) {
            $errores[] = $validacion;
        }
    }
}

if (isset($_POST['actualizarOperario'])) {

    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombreOperario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidosOperario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'emailOperario', FILTER_SANITIZE_STRING));

    if (empty($nombre)) {
        $errores['nombreOperario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['apellidosOperario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['emailOperario'] = "El campo \"Email\" no ha sido completado.";
    }

    if (empty($errores)) {

        $con = conDB();
        $exito = actualizarUsuario($con, $id_usuario, $nombre, $apellidos);
        disDB($con);

        if ($exito) {
            $mensaje = "Operador actualizado";
        } else {
            $errores[] = "Error actualizando el operador";
        }
    }
}
?>
<html>
    <head>
        <title>Perfil</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <!--<button type="button" onclick="header('Location: index.php')">Inicio</button>-->
        <header>
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Perfil</h1>
        </header>

        <?php
        if (!empty($mensaje)) {
            echo '<p class="correcto"">' . $mensaje . '</p>';
        }
        if (!empty($errores)) {
            foreach ($errores as $error) {
                mensajeError($error);
            }
        }
        ?>
        <h2>Tus datos</h2>
        <form action="usuarios.php" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($email_form); ?>" readonly>
            </div>
            <br>
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?php echo htmlspecialchars($nombre_form); ?>"
                       <?php 
                       if(isset($errores["nombre"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" 
                       value="<?php echo htmlspecialchars($apellidos_form); ?>"
                       <?php 
                       if(isset($errores["apellidos"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <button type="submit" name="actualizar">Actualizar</button>
            </div>

        </form>


        <?php if ($_SESSION['id_rol'] === 1) { ?>

            <h2>Crear operario</h2>
            <form action="usuarios.php" method="POST">
                <div>
                    <label for="newEmailOperario">Email:</label>
                    <input type="email" id="newEmailOperario" name="newEmailOperario"
                       <?php 
                       if(isset($errores["newEmailOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <label for="newNombreOperario">Nombre:</label>
                    <input type="text" id="newNombreOperario" name="newNombreOperario" 
                       <?php 
                       if(isset($errores["newNombreOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <label for="newApellidosOperario">Apellidos:</label>
                    <input type="text" id="newApellidosOperario" name="newApellidosOperario" 
                       <?php 
                       if(isset($errores["newApellidosOperario"])){
                           echo 'class="inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <label for="pass">Contraseña:</label>
                    <input type="password" id="newPassOperario" name="newPassOperario"
                       <?php 
                       if(isset($errores["newPassOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
                </div>
                <br>
                <div>
                    <label for="pass_verifacion">Repetir Contraseña:</label>
                    <input type="password" id="newPass_verificacionOperario" name="newPass_verificacionOperario"
                       <?php 
                       if(isset($errores["newPass_verificacionOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
                </div>
                <br>
                <div>
                    <button type="submit" name="crearOperario">Crear Operario</button>
                </div>

            </form>

        <?php } ?>


        <?php if ($_SESSION['id_rol'] === 1) { ?>

            <h2>Editar operario</h2>
            <form action="usuarios.php" method="POST">
                <div>
                    <label for="emailOperario">Email:</label>
                    <input type="email" id="emailOperario" name="emailOperario" 
                       <?php 
                       if(isset($errores["emailOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <label for="nombreOperario">Nombre:</label>
                    <input type="text" id="nombreOperario" name="nombreOperario" 
                       <?php 
                       if(isset($errores["nombreOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <label for="apellidosOperario">Apellidos:</label>
                    <input type="text" id="apellidosOperario" name="apellidosOperario" 
                       <?php 
                       if(isset($errores["apellidosOperario"])){
                           echo 'class = "inputError"';
                       }
                       ?>/>
                </div>
                <br>
                <div>
                    <button type="submit" name="actualizarOperario">Actualizar Operario</button>
                </div>

            </form>

        <?php } ?>

        <a href="index.php">Volver al Menú</a>
    </body>
</html>
