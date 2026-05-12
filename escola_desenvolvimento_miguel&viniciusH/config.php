<?php

$hostName = "localhost";
$dataBase = "escola_desenvolvimento";
$user = "root";
$password = "";

$mysqli = new mysqli($hostName, $user, $password, $dataBase);

if ($mysqli->connect_errno)
{
    echo "Falha ao conectar";
}

?>