<?php


//roles que tienen acceso
$roles_permitidos=[2,3];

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

if (isset($_POST['crear'])) {

    $descripcion = limpiar_cadena(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING));
    $numPasil = limpiar_cadena(filter_input(INPUT_POST, 'numPasil', FILTER_SANITIZE_NUMBER_INT));
    $numEstant = limpiar_cadena(filter_input(INPUT_POST, 'numEstant', FILTER_SANITIZE_EMAIL));
    $cantidad = limpiar_cadena(filter_input(INPUT_POST, 'cantidad', FILTER_SANITIZE_NUMBER_INT));

    if (empty($descripcion)) {
        $errores['descripcion'] = 'El campo "Descripcion" no ha sido completado.';
    }

    if (empty($numPasil)) {
        $errores['numPasil'] = 'El campo "Numero de pasillo" no ha sido completado.';
    }

    if (empty($numEstant)) {
        $errores['numEstant'] = 'El campo "Numero de estanteria" no ha sido completado.';
    }
    
    if(empty($cantidad)){
        $errores['cantidad'] = 'El campo "Cantidad" no ha sido completado.';
    }

    if (empty($errores)) {
        
        $con = conDB();

        $validacion = crearProducto($con, $descripcion, $numPasil, $numEstant, $cantidad);
        disDB($con);
        
        if($validacion){
            $mensaje = "Producto creado con exito";
        }else{
            $errores[] = "Error actualizando el perfil";
        }
    }
}

?>
<html>
    <head>
        <title>Productos</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <!--<button type="button" onclick="header('Location: index.php')">Inicio</button>-->
        <header>
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Productos</h1>
        </header>
        
        <?php
        if (!empty($mensaje)) {
            echo '<p class="correcto">' . $mensaje . '</p>';
        }
        if (!empty($errores)) {
            foreach ($errores as $error) {
                mensajeError($error);
            }
        }
        ?>
        
        <h3>Crear producto</h3>
        <form method="POST">
            <div>
                <label for="descripcion">Descripcion:</label>
                <input type="text" id="descripcion" name="descripcion" 
                       <?php 
                       if(isset($errores["descripcion"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <label for="numPasil">Numero de pasillo:</label>
                <input type="number" id="numPasil" name="numPasil" 
                       <?php 
                       if(isset($errores["numPasil"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <label for="numEstant">Numero de estanteria:</label>
                <input type="number" id="numEstant" name="numEstant" 
                       <?php 
                       if(isset($errores["numEstant"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" 
                       <?php 
                       if(isset($errores["cantidad"])){
                           echo 'class = "inputError"';
                       }
                       ?>>
            </div>
            <br>
            <div>
                <button type="submit" name="crear">Crear</button>
            </div>
        </form>
    </body>
</html>