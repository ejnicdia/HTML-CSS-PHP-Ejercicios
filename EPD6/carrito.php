<?php
//Roles con acceso
$roles_permitidos = [2, 3];
//DEPENDENCIAS
require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

$errores = [];
$mensaje = "";
$borrados = false;
$confirmacion = false;

$id_usuario = $_SESSION['id_usuario'];

$con = conDB();
$usuario = selectUsuarioWhereEmail($con, $_SESSION['email']);
disDB($con);

if ($usuario === null) {
    header("Location : logout.php");
    exit;
}
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
if (isset($_POST['limpiar'])) {
    $_SESSION['carrito'] = [];
    $mensajes[] = "Se vació el carrito de operaciones";
}

if (isset($_POST['aceptar_prov'])) {
    if (empty($_SESSION['carrito'])) {
        $errores = "El carrito está vacío";
    } else {
        foreach ($_SESSION['carrito'] as $operacion) {
            if ($operacion['tipo'] === 'borrado') {
                $borrado = true;
            }
        }
        if ($borrado === true) {
            $confirmacion = false;
        } else {
            $confirmacion = true;
        }
    }
}

if (isset($_POST['aceptar_fin'])) {
    $confirmacion = true;
  
}
if ($confirmacion) {
   
    
     foreach ($_SESSION['carrito'] as $operacion) {
           $problemas = 0;
           $resul = false;
           $tipo = $operacion['tipo'] ;
           $datos = $operacion['datos'];
            if($tipo === 'alta'){
                $resul = crearProducto($con, $datos['descripcion'], $datos['numPasil'], $datos['numEstant'], $datos['cantidad']);
            }
            if($tipo === 'modificacion'){
                $resul = modificarProducto($con, $datos['id'], $datos['descripcion'], $datos['numPasil'], $datos['numEstant'], $datos['cantidad']);
            }
            if ($tipo === 'borrado') {
                $resul = eliminarProducto($con,$datos["id_borrar"]);
            }
            if($resul === false ){
                $problemas++;
                $errores[]="Problemas en opercaión de $tipo";
                
            }
        }
        
    
}
?>
<!--La página empieza aquí -->
<html>
    <head>
        <title>Carrito</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>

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
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Carrito</h1>
        </header>
        <h2>Operaciones Pendientes</h2>
        <?php //foreach por cada operacion por confirmar
        ?>
        <form method="POST">
            <div>
                <input type="button" name="aceptar" value="Aceptar operaciones">
            </div>
            <br>
            <div>
                <input type="button" name="limpiar" value="Limpiar lista">
            </div>
        </form>
    </body>
</html>