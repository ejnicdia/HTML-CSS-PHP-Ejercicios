<?php

// DEPENDENCIAS. En seguridad.php se asegura que hay una sesion activa.
require_once 'seguridad.php';
require_once 'config.php';
require_once 'utilidad.php';

// Inicialización de variables
$errores = [];
$mensaje = "";

// Se guarda el id del usuario actual.
$id_usuario = $_SESSION['id_usuario'];

// Se extrae la informacion de ese usuario.
$con = conDB();
$usuario = selectUsuarioWhereEmail($con, $_SESSION['email']);
disDB($con);

// Si ocurre un error, se redirige a login.
if ($usuario === null) {
    header("Location: logout.php");
    exit;
}

//Inicialización de variables del usuario que esta logeado
$nombre_form = $usuario['nombre'];
$apellidos_form = $usuario['apellidos'];
$email_form = $usuario['email'];

//Inicialización del string que guardará la tabla del listado de usuarios, con su respectivo registro en el log
$con = conDB();
$usuariosListados = listarUsuarios($con);
//Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
$fechaYHora = date("Y-m-d H:i:s");
$mensaje = "El usuario con id:" . $id_usuario . "ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:" . $fechaYHora;
//Añadimos el log
crearLog($con, $mensaje);
disDB($con);

// Si se ha pedido actualizar el usuario:
if (isset($_POST['actualizar'])) {
    
    $email = $_POST["email"];
     
    // Se sanean los inputs.
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_STRING));
    
    // Se validan.
    if (empty($nombre)) {
        $errores['nombre'] = "Nombre vacío";
    }
    if (empty($apellidos)) {
        $errores['apellidos'] = "Apellidos vacío";
    }
    
    // Si no hay errores:
    if (empty($errores)) {
        
        // Se actualiza el usuario en la base de datos.
        $con = conDB();
        $exito = actualizar($con, $email, $nombre, $apellidos);

        if ($exito) {
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha actualizado su usuario en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
            disDB($con);
            $mensaje = "Perfil actualizado";
            $_SESSION['nombre'] = $nombre;
        } else {
            disDB($con);
            $errores[] = "Error actualizando el perfil";
        }
    }
    if (!empty($errores)) {
        //Actualizacion de las variables que guardan la informacion del usuario logeado
        $nombre_form = $nombre;
        $apellidos_form = $apellidos;
    }
    header("Refresh:0");
}

//Si se ha pedido crear un operario
if (isset($_POST['crearOperario'])) {
    
    //Saneamiento de variables
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'newNombreOperario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'newApellidosOperario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'newEmailOperario', FILTER_SANITIZE_EMAIL));
    $pass = limpiar_cadena(filter_input(INPUT_POST, 'newPassOperario', FILTER_SANITIZE_STRING));
    $pass_verificacion = limpiar_cadena(filter_input(INPUT_POST, 'newPass_verificacionOperario', FILTER_SANITIZE_STRING));
    
    //Comrpobacion de que las variables esten rellenas y cumplan las condiciones necesarias
    if (empty($nombre)) {
        $errores['newNombreOperario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['newApellidosOperario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['newEmailOperario'] = "El campo \"Email\" no ha sido completado.";
    } elseif (strpos($email, '@almacen.com') === false) {
        $errores['newEmailOperario'] = "El dominio deber ser @almacen.com para el campo \"Email\".";
    }

    if (empty($pass)) {
        $errores['newPassOperario'] = 'El campo "Contrase&ntilde;a" no ha sido completado.';
    }

    if ($pass !== $pass_verificacion) {
        $errores['newPass_verificacionOperario'] = "Las contrase&ntilde;as no coinciden.";
    }
    
    //Cuando se ha comprobado, se ejecuta la creacion del operario y se registra en el log
    if (empty($errores)) {
        $password_hash = password_hash($pass, PASSWORD_DEFAULT);
        $con = conDB();

        $validacion = crearOperario($con, $email, $password_hash, $nombre, $apellidos);

        if ($validacion === false) {
            disDB($con);
            $errores[] = $validacion;
        } else {
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha creado un operario con email:" . $email . " en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
            disDB($con);
        }
    }
    header("Refresh:0");
}

//Si se pide actualizar a un operario
if (isset($_POST['actualizarOperario'])) {
    
    //Saneamiento de variables
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombreOperario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidosOperario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'emailOperario', FILTER_SANITIZE_STRING));

    //Se comrpueba que los campos esten rellenos
    if (empty($nombre)) {
        $errores['nombreOperario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['apellidosOperario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['emailOperario'] = "El campo \"Email\" no ha sido completado.";
    }

    //Si no hay errores, actualizamos al operario y lo registramos en el log
    if (empty($errores)) {

        $con = conDB();
        $exito = actualizarOperario($con, $email, $nombre, $apellidos);

        if ($exito) {
            $mensaje = "Operador actualizado";
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha actualizado un operario con email:" . $email . " en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
        } else {
            $errores[] = "Error actualizando el operador";
        }
        disDB($con);
    }
    header("Refresh:0");
}

//Si se pide crear a un usuario
if (isset($_POST['crearUsuario'])) {
    
    //Saneamiento de variables 
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'newNombreUsuario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'newApellidosUsuario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'newEmailUsuario', FILTER_SANITIZE_EMAIL));
    $pass = limpiar_cadena(filter_input(INPUT_POST, 'newPassUsuario', FILTER_SANITIZE_STRING));
    $pass_verificacion = limpiar_cadena(filter_input(INPUT_POST, 'newPass_verificacionUsuario', FILTER_SANITIZE_STRING));
    
    //Comrpobacion de que los campos no esten vacios y cumplan todas las condiciones
    if (empty($nombre)) {
        $errores['newNombreUsuario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['newApellidosUsuario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['newEmailUsuario'] = "El campo \"Email\" no ha sido completado.";
    } elseif (strpos($email, '@almacen.com') === false) {
        $errores['newEmailUsuario'] = "El dominio deber ser @almacen.com para el campo \"Email\".";
    }

    if (empty($pass)) {
        $errores['newPassUsuario'] = 'El campo "Contrase&ntilde;a" no ha sido completado.';
    }

    if ($pass !== $pass_verificacion) {
        $errores['newPass_verificacionUsuario'] = "Las contrase&ntilde;as no coinciden.";
    }

    //Si no hay errores, hasheamos la contraseña, creamos al usuario y guardamos la operacion en el log
    if (empty($errores)) {
        $password_hash = password_hash($pass, PASSWORD_DEFAULT);
        $con = conDB();

        $validacion = crearUsuario($con, $email, $password_hash, $nombre, $apellidos);

        if ($validacion === false) {
            $errores[] = $validacion;
        } else {
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha creado un usuario con email:" . $email . " en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
        }
        disDB($con);
    }
    header("Refresh:0");
}

//Si se pide actualizar a un usuario
if (isset($_POST['actualizarUsuario'])) {
    
    //Saneamiento de variables
    $nombre = limpiar_cadena(filter_input(INPUT_POST, 'nombreUsuario', FILTER_SANITIZE_STRING));
    $apellidos = limpiar_cadena(filter_input(INPUT_POST, 'apellidosUsuario', FILTER_SANITIZE_STRING));
    $email = limpiar_cadena(filter_input(INPUT_POST, 'emailUsuario', FILTER_SANITIZE_STRING));
    
    //Comprobamos que las variables esten rellenas
    if (empty($nombre)) {
        $errores['nombreUsuario'] = "El campo \"Nombre\" no ha sido completado.";
    }

    if (empty($apellidos)) {
        $errores['apellidosUsuario'] = "El campo \"Apellidos\" no ha sido completado.";
    }

    if (empty($email)) {
        $errores['emailUsuario'] = "El campo \"Email\" no ha sido completado.";
    }

    //Si no hay errores, actualizamos al usuario y guardamos la operacion en el log
    if (empty($errores)) {

        $con = conDB();
        $exito = actualizarUsuario($con, $email, $nombre, $apellidos);

        if ($exito) {
            $mensaje = "Usuario actualizado";
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha actualizado un usuario con email:" . $email . " en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
        } else {
            $errores[] = "Error actualizando el usuario";
        }
        disDB($con);
    }
    header("Refresh:0");
}

//Si se pide eliminar a un usuario
if (isset($_POST['eliminarUsuario'])) {
    
    //Saneamiento de variables
    $email = limpiar_cadena(filter_input(INPUT_POST, 'emailUsuario', FILTER_SANITIZE_STRING));
    
    //Comprobamos si el email está vacio
    if (empty($email)) {
        $errores['emailUsuario'] = "El campo \"Email\" no ha sido completado.";
    }

    //Si no hay errores eliminamos al usuario y registramos la operaicon en el log
    if (empty($errores)) {

        $con = conDB();
        $exito = eliminarOtroUsuario($con, $email);

        if ($exito) {
            $mensaje = "Usuario eliminado";
            //Creamos el mensaje del log -- mensajes con estructura IdUsuario(Quien realiza la accion) ha realizado X a Y en fecha Z
            $fechaYHora = date("Y-m-d H:i:s");
            $log = "Usuario con ID:" . $id_usuario . " ha eliminado un usuario con email:" . $email . " en fecha:" . $fechaYHora;
            //Añadimos el log
            crearLog($con, $log);
        } else {
            $errores[] = "Error eliminando el usuario";
        }
        disDB($con);
    }
    header("Refresh:0");
}
?>

<!-- Representación de todos los form de cada operacion respectiva -->
<html>
    <head>
        
        <title>Perfil</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <!-- Cabecera -->
            <a href="index.php" class="botonInicio">Inicio</a>
            <h1>Perfil</h1>
        </header>
        
        <?php
        if(isset($errores[0])){
            foreach($errores as $error){
                echo mensajeError($error);
            }
        }
        if($mensaje != ""){
            echo '<p class="correcto">'.$mensaje.'</p>';
        }
        ?>
        
        <!-- Seccion con todos los form -->
        <main style="display: grid; grid-template-columns: 1fr 1fr 1fr;">
            <section>
                <!-- Seccion para editar tus propios datos -->
                <h2>Tus datos</h2>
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
                               value="<?php echo htmlspecialchars($nombre_form); ?>"
                               <?php
                               if (isset($errores["nombre"])) {
                                   echo 'class = "inputError"';
                               }
                               ?>>
                    </div>
                    <br>
                    <div>
                        <label for="apellidos">Apellidos:</label>
                        <input type="text" id="apellidos" name="apellidos" 
                               value="<?php echo htmlspecialchars($apellidos_form); ?>"
                               <?php
                               if (isset($errores["apellidos"])) {
                                   echo 'class = "inputError"';
                               }
                               ?>>
                    </div>
                    <br>
                    <div>
                        <button type="submit" name="actualizar">Actualizar</button>
                    </div>

                </form>
            </section>
            <!-- Form disponible para administradores: Crear Operario -->
            <?php if ($_SESSION['id_rol'] === 3) { ?>
                <section>
                    <h2>Crear operario</h2>
                    <form action="usuarios.php" method="POST">
                        <div>
                            <label for="newEmailOperario">Email:</label>
                            <input type="email" id="newEmailOperario" name="newEmailOperario"
                            <?php
                            if (isset($errores["newEmailOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="newNombreOperario">Nombre:</label>
                            <input type="text" id="newNombreOperario" name="newNombreOperario" 
                            <?php
                            if (isset($errores["newNombreOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="newApellidosOperario">Apellidos:</label>
                            <input type="text" id="newApellidosOperario" name="newApellidosOperario" 
                            <?php
                            if (isset($errores["newApellidosOperario"])) {
                                echo 'class="inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="pass">Contraseña:</label>
                            <input type="password" id="newPassOperario" name="newPassOperario"
                            <?php
                            if (isset($errores["newPassOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>>
                        </div>
                        <br>
                        <div>
                            <label for="pass_verifacion">Repetir Contraseña:</label>
                            <input type="password" id="newPass_verificacionOperario" name="newPass_verificacionOperario"
                            <?php
                            if (isset($errores["newPass_verificacionOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>>
                        </div>
                        <br>
                        <div>
                            <button type="submit" name="crearOperario">Crear Operario</button>
                        </div>

                    </form>
                </section>
            <?php } ?>
            
            <!-- Form disponible para administrador: Editar Operario -->
            <?php if ($_SESSION['id_rol'] === 3) { ?>
                <section>
                    <h2>Editar operario</h2>
                    <form action="usuarios.php" method="POST">
                        <div>
                            <label for="emailOperario">Email:</label>
                            <input type="email" id="emailOperario" name="emailOperario" 
                            <?php
                            if (isset($errores["emailOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="nombreOperario">Nombre:</label>
                            <input type="text" id="nombreOperario" name="nombreOperario" 
                            <?php
                            if (isset($errores["nombreOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="apellidosOperario">Apellidos:</label>
                            <input type="text" id="apellidosOperario" name="apellidosOperario" 
                            <?php
                            if (isset($errores["apellidosOperario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <button type="submit" name="actualizarOperario">Actualizar Operario</button>
                        </div>

                    </form>
                </section>

            <?php } ?>
            <!-- Forms disponibles para administradores y operarios: Crear, Editar,Eliminar y Listar Usuarios -->
            <?php if ($_SESSION['id_rol'] === 3 || $_SESSION['id_rol'] === 2) { ?>
                <section>
                    
                    <h2>Crear usuario</h2>
                    <form action="usuarios.php" method="POST">
                        <div>
                            <label for="newEmailUsuario">Email:</label>
                            <input type="email" id="newEmailUsuario" name="newEmailUsuario"
                            <?php
                            if (isset($errores["newEmailUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="newNombreUsuario">Nombre:</label>
                            <input type="text" id="newNombreUsuario" name="newNombreUsuario" 
                            <?php
                            if (isset($errores["newNombreUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="newApellidosUsuario">Apellidos:</label>
                            <input type="text" id="newApellidosUsuario" name="newApellidosUsuario" 
                            <?php
                            if (isset($errores["newApellidosUsuario"])) {
                                echo 'class="inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="pass">Contraseña:</label>
                            <input type="password" id="newPassUsuario" name="newPassUsuario"
                            <?php
                            if (isset($errores["newPassUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>>
                        </div>
                        <br>
                        <div>
                            <label for="pass_verifacion">Repetir Contraseña:</label>
                            <input type="password" id="newPass_verificacionUsuario" name="newPass_verificacionUsuario"
                            <?php
                            if (isset($errores["newPass_verificacionUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>>
                        </div>
                        <br>
                        <div>
                            <button type="submit" name="crearUsuario">Crear Usuario</button>
                        </div>

                    </form>
                </section>
                <section>
                    <h2>Editar usuario</h2>
                    <form action="usuarios.php" method="POST">
                        <div>
                            <label for="emailUsuario">Email:</label>
                            <input type="email" id="emailUsuario" name="emailUsuario" 
                            <?php
                            if (isset($errores["emailUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="nombreUsuario">Nombre:</label>
                            <input type="text" id="nombreUsuario" name="nombreUsuario" 
                            <?php
                            if (isset($errores["nombreUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <label for="apellidosUsuario">Apellidos:</label>
                            <input type="text" id="apellidosUsuario" name="apellidosUsuario" 
                            <?php
                            if (isset($errores["apellidosUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <button type="submit" name="actualizarUsuario">Actualizar Usuario</button>
                        </div>

                    </form>
                </section>
                <section>
                    <h2>Eliminar usuario</h2>
                    <form action="usuarios.php" method="POST">
                        <div>
                            <label for="emailUsuario">Email:</label>
                            <input type="email" id="emailUsuario" name="emailUsuario" 
                            <?php
                            if (isset($errores["emailUsuario"])) {
                                echo 'class = "inputError"';
                            }
                            ?>/>
                        </div>
                        <br>
                        <div>
                            <button type="submit" name="eliminarUsuario">Eliminar Usuario</button>
                        </div>

                    </form>
                </section>
            
                <!-- Listado de usuarios en una tabla a la que le concatenaremos con una variable PHP las filas de usuarios -->
                <section>
                    <table>
                        <thead>
                            <tr>
                                <th>ID de Usuario</th>
                                <th>Nombre</th>
                                <th>Apellidos</th>
                                <th>Email</th>
                                <th>Rol</th>
                            </tr>
                        <thead>
                        <tbody>
                            <?php echo $usuariosListados ?>
                        </tbody>
                    </table>
                </section>        

            <?php } ?>
        </main>

        <a href="index.php">Volver al Menú</a>
    </body>
</html>
