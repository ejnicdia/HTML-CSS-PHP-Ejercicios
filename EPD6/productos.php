<?php


//roles que tienen acceso
$roles_permitidos=[2,3];
//DEPENDENCIAS
require_once 'seguridad.php';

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
        <form action="usuarios.php" method="POST">
            <div>
                <label for="descripcion">Descripcion:</label>
                <input type="email" id="descripcion" name="descripcion" 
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

    </body>
</html>