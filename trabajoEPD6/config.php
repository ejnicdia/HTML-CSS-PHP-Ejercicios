<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'almacen_db');

function conDB() {
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$con) {
        die(' Error al conectar a la DB' . mysqli_error());
    }
    return $con;
}
function disDB($con){
    mysqli_close($con);
}

