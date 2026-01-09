<?php


//Inicio de sesion
session_start();
//Deslogearse
session_destroy();
setcookie("user_nombre", $_SESSION['nombre'], time() - 24 * 60 * 60);
setcookie("user_email", $_SESSION['email'], time() - 24 * 60 * 60);

//Vuelta al login
header("Location: login.php?sesion_cerrada=1");
exit;
