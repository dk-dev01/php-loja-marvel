<?php
    $domain = "localhost";
    $user = "root";
    $password = "";
    $database = "neda";

    $mysqli = new mysqli($domain, $user, $password, $database);
    $mysqli->set_charset("utf8");

    if ($mysqli->connect_error){
        echo "<p style='color:red;'> Não foi possível conectar com banco de dados </p>";
    }
    else{
        echo "<p style='color:green;'> Conectado com sucesso! </p>";
    }
        echo $mysqli->connect_error;
?>