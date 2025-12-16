<?php

    $server_name = "localhost";
    $user_name = 'root';
    $user_pass = '';
    $database_name = "music_user";

    $con = mysqli_connect($server_name, $user_name, $user_pass, $database_name);

    if (!$con) {
        die('Conexion Fallida' . mysqli_error());
    } 
    
    
    //else {
    //    echo('Base de Datos conectada Exitosamente');
    //}
    
?>