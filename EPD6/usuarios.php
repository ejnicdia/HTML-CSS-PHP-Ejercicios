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
    
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidos', FILTER_UNSAFE_RAW));

    if (empty($nombre)) {
        $errores[] = "Nombre vacío";
    }
    if (empty($apellidos)) {
        $errores[] = "Apellidos vacío";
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
            <form action="index.php" class="botonInicio">
                <input type="submit" value="Inicio">
            </form>
            <h1>Perfil</h1>
        </header>
            
        <?php
        if (!empty($mensaje)) {
            echo '<p style="color:green; font-weight:bold;">' . $mensaje . '</p>';
        }
        if (!empty($errores)) {
            foreach ($errores as $error) {
                mensajeError($error);
            }
        }
        ?>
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
                       value="<?php echo htmlspecialchars($nombre_form); ?>">
            </div>
            <br>
            <div>
                <label for="apellidos">Apellidos:</label>
                <input type="text" id="apellidos" name="apellidos" 
                       value="<?php echo htmlspecialchars($apellidos_form); ?>">
            </div>
            <br>
            <div>
                <button type="submit" name="actualizar">Actualizar</button>
            </div>

        </form>
        <a href="index.php">Volver al Menú</a>
    </body>
</html>
