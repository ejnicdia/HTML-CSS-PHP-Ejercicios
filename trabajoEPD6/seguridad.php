<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
   session_start();
   
   //Si no hay datos de sesion volver al login
   if(!isset($_SESSION['id_usuario'])){
       header("Location: login.php?error=nologin");
   }
   
   if (isset($roles_permitidos)){
       
       $id_rol_u = $_SESSION['id_rol'];
       
       if(!in_array($id_rol_u, $roles_permitidos)){
           header("Location: index.php?error=rolnopermitido");
           exit;
       }
   }
