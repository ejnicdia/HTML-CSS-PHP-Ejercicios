<?php
//Roles con acceso
$roles_permitidos = [2, 3];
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
    header("Location : logout.php");
    exit;
}

if (isset($_POST['agregar']))
    
    ?>
<html>
    <head>
        <title>Carrito</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Carrito</h1>
        </header>
        <h2>Operaciones Pendientes</h2>
        <?php //foreach por cada operacion por confirmar
        
        ?>
        <input type="button" name="confirmar" value="Aceptar">
        
    </body>
</html>