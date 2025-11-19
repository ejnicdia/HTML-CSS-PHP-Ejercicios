<?php
//DEPENDENCIAS
require_once 'seguridad.php';
?>


<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Página principal</title>
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <form action="index.php" class="botonInicio">
                <input type="submit" value="Inicio">
            </form>
            <h1>Página principal</h1>
        </header>
        
        <?php
        if (filter_has_var(INPUT_GET, 'error') &&
                $_GET['error'] == 'rolnopermitido') {
            echo '<p style="color:red, font-weight:bold;"> No puedes acceder con tus permisos actuales</p>';
        }
        ?>
        <h3>Menú</h3>
        <nav>
            <ul>
                <li><a href="usuarios.php">Perfil</a></li>
                <?php
                if ($_SESSION['id_rol'] == 2 || $_SESSION['id_rol'] == 3):
                    ?>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="carrito.php">Carrito</a></li>
                    <?php
                endif;
                ?>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </body>
</html>
