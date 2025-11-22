<?php

//Constantes
define('ADMINISTRATIVO_ID', 1);
define('OPERARIO_ID', 2);
define('ADMINISTRADOR_ID', 3);

//Funcion para preprocesar cadena
function limpiar_cadena($cadena){
return trim($cadena);
}
function mensajeError($mensaje){
    echo '<p class="error">'.$mensaje.'</p>';
}

//Funcion para crear usuarios
function crearUsuario($con,$email,$password_hash, $nombre, $apellidos ){
    
   
    //preparo plantilla para consulta
    $sql = "INSERT INTO usuario (email, password, nombre, apellidos, id_rol)
            VALUES(?,?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con,$sql);
    
    if($stmt === false){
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
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

function selectUsuarioWhereEmail($con, $email){
    
    //anti Injeccion SQL, preparacion sentencia
    
    $sql= "SELECT id_usuario, email, password, nombre, apellidos, id_rol
           From usuario
           WHERE email=?";
    
    $stmt = mysqli_prepare($con, $sql);
    
    if( $stmt === false){
        return null;
    }
    
    mysqli_stmt_bind_param($stmt, "s", $email);
    
    if(mysqli_stmt_execute($stmt)){
        
        $res = mysqli_stmt_get_result($stmt);
        
        $usuario = mysqli_fetch_assoc($res);
        
        mysqli_stmt_close($stmt);
        
        return $usuario;
        
    }else{
        mysqli_stmt_close($stmt);
        return null;
    }
}

function actualizarUsuario($con, $id_usuario, $nombre, $apellidos){
    $sql = "UPDATE usuario SET nombre = ?, apellidos = ? WHERE id_usuario = ?";
    
    $stmt = mysqli_prepare($con, $sql);
    
    if ($stmt ===false){
        return false;
    }
    mysqli_stmt_bind_param($stmt, "ssi", $nombre,$apellidos,$id_usuario);
    
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return false;
    }
        
    
}

function crearOperario($con,$email,$password_hash, $nombre, $apellidos){
    
   
    //preparo plantilla para consulta
    $sql = "INSERT INTO usuario (email, password, nombre, apellidos, id_rol)
            VALUES(?,?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con,$sql);
    
    if($stmt === false){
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
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

function crearProducto($con, $descripcion, $numPasil, $numEstant, $cantidad){
    //preparo plantilla para consulta
    $sql = "INSERT INTO producto (descripcion, num_pasillo, num_estanteria, cantidad)
            VALUES(?,?,?,?)";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con,$sql);
    
    if($stmt === false){
        return "Error en la preparación de la consulta";
    }
    
    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "siii", 
            $descripcion, 
            $numPasil, 
            $numEstant, 
            $cantidad);
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return "Error al ejecutar la consulta";
    }
}

function modificarProducto($con, $id, $descripcion, $numPasil, $numEstant, $cantidad){
    //preparo plantilla para consulta
    $sql = "UPDATE producto SET descripcion = ?, num_pasillo = ?, num_estanteria = ?, cantidad = ? WHERE sku = ?";
    //comprobación de sintaxis y optimización
    $stmt = mysqli_prepare($con,$sql);
    
    if($stmt === false){
        return "Error en la preparación de la consulta";
    }
    
    //vinculacion de datos, rol operario por defecto
    mysqli_stmt_bind_param($stmt, "siiii", 
            $descripcion, 
            $numPasil, 
            $numEstant, 
            $cantidad,
            $id);
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return false;
    }
}

function listarProducto($con){
    
    $sql = mysqli_query($con, "SELECT * FROM producto");
    
    if($stmt === false){
        return "Error en la preparación de la consulta";
    }
    
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_close($stmt);
        return true;
    }else{
        mysqli_stmt_close($stmt);
        return false;
    }
}