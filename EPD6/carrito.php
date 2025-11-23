<?php
//Roles con acceso
$roles_permitidos = [2, 3];
//DEPENDENCIAS
require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

$errores = [];
$mensaje = "";
$borrado = false;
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
if (isset($_POST['cancelar'])) {
    $borrado = false;
}

if (isset($_POST['aceptar_fin'])) {
    $confirmacion = true;
}
if ($confirmacion) {
    $borrado = false;
    $con = conDB();
    foreach ($_SESSION['carrito'] as $operacion) {
        $problemas = 0;
        $resul = false;
        $tipo = $operacion['tipo'];
        $datos = $operacion['datos'];
        
        $fechaYHora = date("Y-m-d H:i:s");

        if ($tipo === 'alta') {
            $resul = crearProducto($con, $datos['descripcion'], $datos['numPasil'], $datos['numEstant'], $datos['cantidad']);
            $log = "Usuario con ID:" . $id_usuario . " ha realizado una operacion de ".$tipo." a un producto de descripcion:".$datos['descripcion']. " en fecha:" . $fechaYHora;
        }
        if ($tipo === 'modificacion') {
            $resul = modificarProducto($con, $datos['id'], $datos['descripcion'], $datos['numPasil'], $datos['numEstant'], $datos['cantidad']);
            $log = "Usuario con ID:" . $id_usuario . " ha realizado una operacion de ".$tipo." a un producto de descripcion:".$datos['descripcion']. " en fecha:" . $fechaYHora;
        }
        if ($tipo === 'borrado') {
            $resul = eliminarProducto($con, $datos["id_borrar"]);
            $log = "Usuario con ID:" . $id_usuario . " ha realizado una operacion de ".$tipo." a un producto de descripcion:".$datos['descripcion']. " en fecha:" . $fechaYHora;
        }
        if ($resul === false) {
            $problemas++;
            $errores[] = "Problemas en opercaión de $tipo";
        } else {
            $mensaje = "Se han realizado las operaciones correctamente";

            //Añadimos el log
            crearLog($con, $log);
        }
        $_SESSION['carrito'] = [];
    }
    disDB($con);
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

            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Carrito</h1>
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
        </header>
        <?php if ($borrado === true): ?>
            <h2>¿Está seguro que quiere realizar las operaciones de borrado?</h2>
            <form method="POST">
                <div>
                    <input type="submit" name="cancelar" value="Cancelar">
                </div>
                <div>
                    <input type="submit" name="aceptar_fin" value="Aceptar">
                </div>
            </form>
        <?php else: ?>
            <h2>Operaciones Pendientes</h2>
            <?php if (empty($_SESSION['carrito'])): ?>
                <p>No hay operaciones pendientes.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Tipo</th>
                            <th>Datos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['carrito'] as $i => $operacion): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo $operacion['tipo'] ?></td>
                                <td>
                                    <?php
                                    if ($operacion['tipo'] == 'borrado') {
                                        echo "ID: " . $operacion['datos']['id_borrar'];
                                    } else {
                                        echo 'Desc: "' . $operacion['datos']['descripcion'] . '". ';
                                        echo 'Cant: ' . $operacion['datos']['cantidad'] . '. ';
                                        if (isset($operacion['datos']['id'])) {
                                            echo " (ID: " . $operacion['datos']['id'] . "). ";
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
            <form method="POST">
                <div>
                    <input type="submit" name="aceptar_prov" value="Aceptar operaciones">
                </div>
                <br>
                <div>
                    <input type="submit" name="limpiar" value="Limpiar lista">
                </div>
            </form>
        <?php endif; ?>
    </body>
</html>