<?php

$sname= "localhost";
$unmae= "root";
$password = "";
$db_name = "phpmyadmin";
$port = 9047;

$conn = mysqli_connect($sname, $unmae, $password, $db_name, $port);
if (!$conn) {
    echo "Connection failed!";
}
?>