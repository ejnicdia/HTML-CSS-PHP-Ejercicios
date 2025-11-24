<?php
// Roles que tienen acceso a este archivo.
$roles_permitidos = [2, 3];

// DEPENDENCIAS. En seguridad.php se asegura que hay una sesion activa.
require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

// Inicializacion de variables
$errores = [];
$mensaje = "";
$listadoVector = [];

// Se carga el id del usuario activo
$id_usuario = $_SESSION['id_usuario'];

// Se hace una conexion con la base de datos para conseguir la informacion del usuario.
$con = conDB();
$usuario = selectUsuarioWhereEmail($con, $_SESSION['email']);
disDB($con);

// Si no existe dicho usuario (ocurre un error), se le envia a la pagina de login.
if ($usuario === null) {
    header("Location: logout.php");
    exit;
}

// Se crea un carrito si no hay ninguno en la sesion. En este se almacenaran las 
// operaciones que haga un usuario con respecto a productos.
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Si se pide que se cree un producto:
if (isset($_POST['crear'])) {
    
    // Se sanean los inputs
    $descripcion = limpiar_cadena(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING));
    $numPasil = limpiar_cadena(filter_input(INPUT_POST, 'numPasil', FILTER_SANITIZE_NUMBER_INT));
    $numEstant = limpiar_cadena(filter_input(INPUT_POST, 'numEstant', FILTER_SANITIZE_NUMBER_INT));
    $cantidad = limpiar_cadena(filter_input(INPUT_POST, 'cantidad', FILTER_SANITIZE_NUMBER_INT));
    
    // Se validan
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
    
    // Si no hay errores, se sigue adelante, guardando la operacion en el carrito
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

// Si se pide que se modifique un producto:
if (isset($_POST['modificar'])) {
    
    // Se sanean los inputs
    $idModif = limpiar_cadena(filter_input(INPUT_POST, 'idModif', FILTER_SANITIZE_STRING));
    $descripcionModif = limpiar_cadena(filter_input(INPUT_POST, 'descripcionModif', FILTER_SANITIZE_STRING));
    $numPasilModif = limpiar_cadena(filter_input(INPUT_POST, 'numPasilModif', FILTER_SANITIZE_NUMBER_INT));
    $numEstantModif = limpiar_cadena(filter_input(INPUT_POST, 'numEstantModif', FILTER_SANITIZE_NUMBER_INT));
    $cantidadModif = limpiar_cadena(filter_input(INPUT_POST, 'cantidadModif', FILTER_SANITIZE_NUMBER_INT));
    
    // Se validan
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
    
    // Si no hay errores, se guarda la operacion en el carrito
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

// Si se quiere listar los productos o se quiere cambiar de pagina en el listado:
if (isset($_POST["listar"]) || isset($_POST["paginacion"])) {
    
    // Se hace una conexion a la base de datos con la cadena a buscar. Si no hay
    // cadena para buscar, se sacaran todos los productos.
    $con = conDB();
    $buscar = limpiar_cadena(filter_input(INPUT_POST, 'buscar', FILTER_SANITIZE_STRING));
    $listado = listarProducto($con, $buscar);
    
    
    //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
    $fechaYHora = date("Y-m-d H:i:s");
    $mensaje = "El usuario con id:".$id_usuario."ha realizado una lectura de la lista de productos en fecha:" . $fechaYHora;
    //Añadimos el log
    crearLog($con, $mensaje);
    disDB($con);
    // Se crea una cabecera la cual será comun en todas las paginas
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
    
    // Se crea un array que contiene en cada posicion una linea de la tabla.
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
    
    // Si no hay productos para mostar, se muestra un mensaje.
    if (!isset($listadoVector[0])) {
        $listadoVector[0] = '<tr><td colspan = "5">No se han encontrado productos</td></tr>';
    }
}

// Si se indica borrar un producto:
if (isset($_POST['borrar'])) {
    
    // Se sanea el input.
    $id_borrar = limpiar_cadena(filter_input(INPUT_POST, 'id_borrar', FILTER_SANITIZE_STRING));
    
    // Se valida.
    if (empty($id_borrar)) {
        $errores['id_borrar'] = 'El campo "Id producto" no ha sido completado.';
    }
    
    // Si no hay errores, se guarda la operacion en el carrito.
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
        <header>
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Productos</h1>
        </header>

        <?php
        // Si hay mensaje, se muestra.
        if (!empty($mensaje)) {
            echo '<p class="correcto">' . $mensaje . '</p>';
        }
        // Si hay errores, se muestran.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
                // Se controla que el error venga de este input para indicarlo 
                // como erroneo.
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
        
        <!-- Si el rol es administrador, se pueden borrar productos. -->
        <?php if ($_SESSION['id_rol'] == 3): ?>
            <h3>Borrar Producto</h3>
            <form method="POST">
                <div>
                    <label for="id_borrar">Id producto:</label>
                    <input type="number" id="id_borrar" name="id_borrar" 
                    <?php
                    // Se controla que el error venga de este input para indicarlo 
                    // como erroneo.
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
        // Gestion del listado y la paginacion.
        $max = count($listadoVector);
        $numPag = $max / 5;
        
        // Si se ha pedido listar o se ha indicado una pagina:
        if (isset($_POST["listar"]) || isset($_POST["paginacion"])) {
            echo '<table>';
            echo $cabecera;
            
            // Si se indica listar:
            if (isset($_POST["listar"])) {
                if ($max > 5) { // Si el maximo es mayor al numero de filas de una pagina:
                    for ($index = 0; $index < 5; $index++) { // Imprime las 5 primeras.
                        echo $listadoVector[$index];
                    }
                } else { // Si no, imprime todas las que hay.
                    for ($index = 0; $index < $max; $index++) {
                        echo $listadoVector[$index];
                    }
                }
            } else { // Si se indica cambiar de pagina.
                
                // El numero de paginacion multiplicado por 5 mas 5 (el numero 
                // total de registros en una pagina) tiene que ser mayor o igual 
                // al maximo de valores si es la ultima pagina.
                if ($max <= ((int) $_POST["paginacion"] * 5) + 5) { 
                    for ($index = (int) $_POST["paginacion"] * 5; $index < $max; $index++) {
                        echo $listadoVector[$index];
                    }
                } else { // En cualquier otro caso será el numero maximo de registros por pagina.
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
            
            // Crea el numero de paginas y los botones para acceder a ellas.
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