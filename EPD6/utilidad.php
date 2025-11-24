<?php

//Constantes
define('ADMINISTRATIVO_ID', 1);
define('OPERARIO_ID', 2);
define('ADMINISTRADOR_ID', 3);

//Funcion para preprocesar cadena
function limpiar_cadena($cadena) {
    return trim($cadena);
}

// Pone un mensaje como erroneo.
function mensajeError($mensaje) {
    echo '<p class="error">' . $mensaje . '</p>';
}

// Funcion para actualizar (independiente del rol) en la base de datos
function actualizar($con, $email, $nombre, $apellidos) {
    
    $sql = "UPDATE usuario SET nombre = ?, apellidos = ? WHERE email = ?";
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt === false) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sss", $nombre, $apellidos, $email);

    if (mysqli_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return false;
    }
}

//Funcion para crear usuarios
function crearUsuario($con, $email, $password_hash, $nombre, $apellidos) {


    //preparo plantilla para consulta
    $sql = "INSERT INTO usuario (email, password, nombre, apellidos, id_rol)
            VALUES(?,?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error en la preparación de la consulta";
    }

    $rol = ADMINISTRATIVO_ID;
    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "ssssi",
            $email,
            $password_hash,
            $nombre,
            $apellidos,
            $rol);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

// Funcion para recoger la informacion de un usuario dado su email.
function selectUsuarioWhereEmail($con, $email) {

    //anti Injeccion SQL, preparacion sentencia

    //Anti Injeccion SQL, preparacion sentencia
    $sql = "SELECT id_usuario, email, password, nombre, apellidos, id_rol
           From usuario
           WHERE email=?";

    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "s", $email);

    if (mysqli_stmt_execute($stmt)) {

        $res = mysqli_stmt_get_result($stmt);

        $usuario = mysqli_fetch_assoc($res);

        mysqli_stmt_close($stmt);

        return $usuario;
    } else {
        mysqli_stmt_close($stmt);
        return null;
    }
}

// Funcion para actualizar un usuario en la base de datos, dados sus nuevos
// datos.
function actualizarUsuario($con, $email, $nombre, $apellidos) {

    //Se comprueba que los parametros pertenencen a una cuenta con rol de operario
    $sql = "SELECT id_rol FROM usuario WHERE email=?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error al comprobar el rol de la cuenta";
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    if (mysqli_stmt_execute($stmt)) {

        $res = mysqli_stmt_get_result($stmt);

        $id_rol = mysqli_fetch_assoc($res);
        $id_rol = $id_rol["id_rol"];
        mysqli_stmt_close($stmt);

        
        // Si el rol de
        if ($id_rol == 1) {
            $sql = "UPDATE usuario SET nombre = ?, apellidos = ? WHERE email = ?";
            $stmt = mysqli_prepare($con, $sql);
            if ($stmt === false) {
                echo 'Falla';
                return "Error al eliminar la cuenta";
                return false;
            }

            mysqli_stmt_bind_param($stmt, "sss", $nombre, $apellidos, $email);

            if (mysqli_execute($stmt)) {
                mysqli_stmt_close($stmt);
                return true;
            } else {
                mysqli_stmt_close($stmt);
                return false;
            }
        } else {
            return "Este usuario no es operario";
            return false;
        }
    } else {
        mysqli_stmt_close($stmt);
        return null;
    }
}

function eliminarOtroUsuario($con, $email) {

    //Se comprueba que los parametros pertenencen a una cuenta con rol de operario
    $sql = "SELECT id_rol FROM usuario WHERE email=?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error al comprobar el rol de la cuenta";
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    if (mysqli_stmt_execute($stmt)) {

        $res = mysqli_stmt_get_result($stmt);

        $id_rol = mysqli_fetch_assoc($res);
        $id_rol = $id_rol["id_rol"];
        mysqli_stmt_close($stmt);

        if ($id_rol == 1) {

            $sql = "DELETE FROM usuario WHERE email = ?";

            $stmt = mysqli_prepare($con, $sql);

            if ($stmt === false) {
                return false;
            }
            mysqli_stmt_bind_param($stmt, "s", $email);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                return true;
            } else {
                mysqli_stmt_close($stmt);
                return false;
            }
        } else {
            return "Este usuario no es operario";
        }
    } else {
        mysqli_stmt_close($stmt);
        return null;
    }
}

function listarUsuarios($con) {
    $usuariosListados = "";

    $sql = "SELECT id_usuario, nombre, apellidos, email, id_rol FROM usuario";
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt == false) {
        return "Error en la consulta";
    }
    if (!mysqli_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
    $res = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_row($res);
    while ($fila !== NULL) {

        $usuariosListados .= "<tr>"
                . "<td>$fila[0]</td>"
                . "<td>$fila[1]</td>"
                . "<td>$fila[2]</td>"
                . "<td>$fila[3]</td>";
        if ($fila[4] == 1) {
            $usuariosListados .= "<td>Usuario</td>";
        } else if ($fila[4] == 2) {
            $usuariosListados .= "<td>Operario</td>";
        } else {
            $usuariosListados .= "<td>Administrador</td>";
        }

        $usuariosListados .= "</tr>";

        $fila = mysqli_fetch_row($res);
    }
    mysqli_stmt_close($stmt);
    return $usuariosListados;
}

function crearOperario($con, $email, $password_hash, $nombre, $apellidos) {


    //preparo plantilla para consulta
    $sql = "INSERT INTO usuario (email, password, nombre, apellidos, id_rol)
            VALUES(?,?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error en la preparación de la consulta";
    }

    $rol = OPERARIO_ID;
    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "ssssi",
            $email,
            $password_hash,
            $nombre,
            $apellidos,
            $rol);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

function actualizarOperario($con, $email, $nombre, $apellidos) {

    //Se comprueba que los parametros pertenencen a una cuenta con rol de operario
    $sql = "SELECT id_rol FROM usuario WHERE email=?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error al comprobar el rol de la cuenta";
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    if (mysqli_stmt_execute($stmt)) {

        $res = mysqli_stmt_get_result($stmt);

        $id_rol = mysqli_fetch_assoc($res);
        $id_rol = $id_rol["id_rol"];
        mysqli_stmt_close($stmt);

        if ($id_rol == 2) {
            $sql = "UPDATE usuario SET nombre = ?, apellidos = ? WHERE email = ?";
            $stmt = mysqli_prepare($con, $sql);
            if ($stmt === false) {
                echo 'Falla';
                return "Error al eliminar la cuenta";
            }

            mysqli_stmt_bind_param($stmt, "sss", $nombre, $apellidos, $email);

            if (mysqli_execute($stmt)) {
                mysqli_stmt_close($stmt);
                return true;
            } else {
                mysqli_stmt_close($stmt);
                return false;
            }
        } else {
            return "Este usuario no es operario";
        }
    } else {
        mysqli_stmt_close($stmt);
        return null;
    }
}

function crearProducto($con, $descripcion, $numPasil, $numEstant, $cantidad) {
    //preparo plantilla para consulta
    $sql = "INSERT INTO producto (descripcion, num_pasillo, num_estanteria, cantidad)
            VALUES(?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error en la preparación de la consulta";
    }

    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "siii",
            $descripcion,
            $numPasil,
            $numEstant,
            $cantidad);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

function modificarProducto($con, $id, $descripcion, $numPasil, $numEstant, $cantidad) {
    //preparo plantilla para consulta
    $sql = "UPDATE producto SET descripcion = ?, num_pasillo = ?, num_estanteria = ?, cantidad = ? WHERE sku = ?";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error en la preparación de la consulta";
    }

    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "siiii",
            $descripcion,
            $numPasil,
            $numEstant,
            $cantidad,
            $id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return false;
    }
}

function listarProducto($con, $buscar) {
    
    if(empty($buscar)){
        $salida = mysqli_query($con, "SELECT * FROM producto");
    }else{
        $salida = mysqli_query($con, "SELECT * FROM producto WHERE descripcion = '$buscar'");
    }
    
    return $salida;
}

function eliminarProducto($con, $sku) {

    //Se comprueba que los parametros pertenencen a una cuenta con rol de operario
    $sql = "DELETE FROM producto WHERE sku = ?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $sku);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return false;
    }
}

function crearLog($con, $mensaje) {
    //preparo plantilla para consulta
    $sql = "INSERT INTO logs (descripcion)
            VALUES(?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt === false) {
        return "Error en la preparación de la consulta (crear el log)";
    }

    //vinculacion de datos, descripcion del log
    mysqli_stmt_bind_param($stmt, "s",
            $mensaje);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta (crear el log)";
    }
}