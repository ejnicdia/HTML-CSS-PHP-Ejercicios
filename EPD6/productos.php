<?php
//roles que tienen acceso
$roles_permitidos = [2, 3];

//DEPENDENCIAS
require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

$errores = [];
$mensaje = "";
$listadoVector = [];

$id_usuario = $_SESSION['id_usuario'];

$con = conDB();
$usuario = selectUsuarioWhereEmail($con, $_SESSION['email']);
disDB($con);

if ($usuario === null) {
    header("Location: logout.php");
    exit;
}
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_POST['crear'])) {

    $descripcion = limpiar_cadena(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING));
    $numPasil = limpiar_cadena(filter_input(INPUT_POST, 'numPasil', FILTER_SANITIZE_NUMBER_INT));
    $numEstant = limpiar_cadena(filter_input(INPUT_POST, 'numEstant', FILTER_SANITIZE_NUMBER_INT));
    $cantidad = limpiar_cadena(filter_input(INPUT_POST, 'cantidad', FILTER_SANITIZE_NUMBER_INT));

    if (empty($descripcion)) {
        $errores['descripcion'] = 'El campo "Descripci&oacute;n" no ha sido completado.';
    }

    if (empty($numPasil)) {
        $errores['numPasil'] = 'El campo "N&uacute;mero de pasillo" no ha sido completado.';
    }

    if (empty($numEstant)) {
        $errores['numEstant'] = 'El campo "N&uacute;mero de estanter&iacute;a" no ha sido completado.';
    }

    if (empty($cantidad)) {
        $errores['cantidad'] = 'El campo "Cantidad" no ha sido completado.';
    }

    if (empty($errores)) {

        $operacion = [
            'tipo' => 'alta',
            'datos' => [
                'descripcion' => $descripcion,
                'numPasil' => $numPasil,
                'numEstant' => $numEstant,
                'cantidad' => $cantidad
            ]
        ];

        $_SESSION['carrito'][] = $operacion;

        $mensaje = "Solicitud de creación añadida al carrito.";
    }
}

if (isset($_POST['modificar'])) {

    $idModif = limpiar_cadena(filter_input(INPUT_POST, 'idModif', FILTER_SANITIZE_STRING));
    $descripcionModif = limpiar_cadena(filter_input(INPUT_POST, 'descripcionModif', FILTER_SANITIZE_STRING));
    $numPasilModif = limpiar_cadena(filter_input(INPUT_POST, 'numPasilModif', FILTER_SANITIZE_NUMBER_INT));
    $numEstantModif = limpiar_cadena(filter_input(INPUT_POST, 'numEstantModif', FILTER_SANITIZE_NUMBER_INT));
    $cantidadModif = limpiar_cadena(filter_input(INPUT_POST, 'cantidadModif', FILTER_SANITIZE_NUMBER_INT));

    if (empty($idModif)) {
        $errores['idModif'] = 'El campo "Id producto" no ha sido completado.';
    }

    if (empty($descripcionModif)) {
        $errores['descripcionModif'] = 'El campo "Descripci&oacute;n" no ha sido completado.';
    }

    if (empty($numPasilModif)) {
        $errores['numPasilModif'] = 'El campo "N&uacute;mero de pasillo" no ha sido completado.';
    }

    if (empty($numEstantModif)) {
        $errores['numEstantModif'] = 'El campo "N&uacute;mero de estanter&iacute;a" no ha sido completado.';
    }

    if (empty($cantidadModif)) {
        $errores['cantidadModif'] = 'El campo "Cantidad" no ha sido completado.';
    }

    if (empty($errores)) {
        $operacion = [
            'tipo' => 'modificacion',
            'datos' => [
                'id' => $idModif,
                'descripcion' => $descripcionModif,
                'numPasil' => $numPasilModif,
                'numEstant' => $numEstantModif,
                'cantidad' => $cantidadModif
            ]
        ];

        $_SESSION['carrito'][] = $operacion;

        $mensaje = "Solicitud de modificación añadida al carrito.";
    }
}
//Listado
if (isset($_POST["listar"]) || isset($_POST["paginacion"])) {
    $con = conDB();
    $buscar = limpiar_cadena(filter_input(INPUT_POST, 'buscar', FILTER_SANITIZE_STRING));
    $listado = listarProducto($con, $buscar);
    //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
    $fechaYHora = date("Y-m-d H:i:s");
    $mensaje = "El usuario con id:".$id_usuario."ha realizado una lectura de la lista de productos en fecha:" . $fechaYHora;
    //Añadimos el log
    crearLog($con, $mensaje);

    disDB($con);
    $cabecera = "<thead>"
            . "<tr>"
            . "<th>Id Producto</th>"
            . "<th>Descripcion</th>"
            . "<th>Numero pasilla</th>"
            . "<th>Numero estanteria</th>"
            . "<th>Cantidad</td>"
            . "</tr>"
            . "</thead>";
    $listadoVector = [];
    $listadoCadena = "";
    $index = 0;
    foreach ($listado as $array) {
        $listadoCadena = "<tr>";
        foreach ($array as $value) {
            $listadoCadena .= "<td>";
            $listadoCadena .= $value;
            $listadoCadena .= "</td>";
        }
        $listadoCadena .= "</tr>";
        $listadoVector[$index] = $listadoCadena;
        $index++;
    }
    if (!isset($listadoVector[0])) {
        $listadoVector[0] = '<tr><td colspan = "5">No se han encontrado productos</td></tr>';
    }
}
//Borrado
if (isset($_POST['borrar'])) {

    $id_borrar = limpiar_cadena(filter_input(INPUT_POST, 'id_borrar', FILTER_SANITIZE_STRING));

    if (empty($errores)) {

        $operacion = [
            'tipo' => 'borrado',
            'datos' => [
                'id_borrar' => $id_borrar
            ]
        ];
        $_SESSION['carrito'][] = $operacion;

        $mensaje = "Solicitud de borrado añadida al carrito";
    }
}
?>




<!--La página empieza aquí -->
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
                <label for="descripcion">Descripci&oacute;n:</label>
                <input type="text" id="descripcion" name="descripcion" 
                <?php
                if (isset($errores["descripcion"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="numPasil">N&uacute;mero de pasillo:</label>
                <input type="number" id="numPasil" name="numPasil" 
                <?php
                if (isset($errores["numPasil"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="numEstant">N&uacute;mero de estanter&iacute;a:</label>
                <input type="number" id="numEstant" name="numEstant" 
                <?php
                if (isset($errores["numEstant"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" 
                <?php
                if (isset($errores["cantidad"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <button type="submit" name="crear">Crear</button>
            </div>
        </form>

        <br>

        <h3>Modificar producto</h3>
        <form method="POST">
            <div>
                <label for="idModif">Id producto:</label>
                <input type="number" id="idModif" name="idModif" 
                <?php
                if (isset($errores["idModif"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="descripcionModif">Descripci&oacute;n:</label>
                <input type="text" id="descripcionModif" name="descripcionModif" 
                <?php
                if (isset($errores["descripcionModif"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="numPasilModif">N&uacute;mero de pasillo:</label>
                <input type="number" id="numPasilModif" name="numPasilModif" 
                <?php
                if (isset($errores["numPasilModif"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="numEstantModif">N&uacute;mero de estanter&iacute;a:</label>
                <input type="number" id="numEstantModif" name="numEstantModif" 
                <?php
                if (isset($errores["numEstantModif"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <label for="cantidadModif">Cantidad:</label>
                <input type="number" id="cantidadModif" name="cantidadModif" 
                <?php
                if (isset($errores["cantidadModif"])) {
                    echo 'class = "inputError"';
                }
                ?>>
            </div>
            <br>
            <div>
                <input type="submit" name="modificar" value="Modificar">
            </div>
        </form>

        <?php if ($_SESSION['id_rol'] == 3): ?>
            <h3>Borrar Producto</h3>
            <form method="POST">
                <div>
                    <label for="id_borrar">Id producto:</label>
                    <input type="number" id="id_borrar" name="id_borrar" 
                    <?php
                    if (isset($errores["id_borrar"])) {
                        echo 'class = "inputError"';
                    }
                    ?>>
                </div>
                <br>
                <div>
                    <input type="submit" name="borrar" value="Borrar">
                </div>
            </form>
            <br>
        <?php endif; ?>
        <h3>Listar Productos</h3>
        <form method="POST">
            <div>
                <label for="buscar">Buscar: </label>
                <input type="text" id="buscar" name="buscar">
            </div>
            <br>
            <div>
                <input type="submit" name="listar" value="Listar">
            </div>
        </form>
        <?php
        $max = count($listadoVector);
        $numPag = $max / 5;
        if (isset($_POST["listar"]) || isset($_POST["paginacion"])) {
            echo '<table>';
            echo $cabecera;
            if (isset($_POST["listar"])) {
                if ($max > 5) {
                    for ($index = 0; $index < 5; $index++) {
                        echo $listadoVector[$index];
                    }
                } else {
                    for ($index = 0; $index < $max; $index++) {
                        echo $listadoVector[$index];
                    }
                }
            } else {
                if ($max <= ((int) $_POST["paginacion"] * 5) + 5) { // El numero de paginacion multiplicado por 5 mas 5 (el numero total de registros en una pagina) tiene que ser mayor o igual al maximo de valores si es la ultima pagina
                    for ($index = (int) $_POST["paginacion"] * 5; $index < $max; $index++) {
                        echo $listadoVector[$index];
                    }
                } else { // En cualquier otro caso será el numero maximo de registros por pagina
                    for ($index = (int) $_POST["paginacion"] * 5; $index < (int) $_POST["paginacion"] * 5 + 5; $index++) {
                        echo $listadoVector[$index];
                    }
                }
            }
            echo '</table>';
            ?>
            <br>
            <form method="POST">
            <?php
            for ($index = 0; $index < $numPag; $index++) {
                echo '<input type="submit" name="paginacion" value="' . $index . '">';
            }
            ?>
            </form>
                <?php
            }
            ?>

    </body>
</html>