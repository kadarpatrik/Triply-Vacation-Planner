<?php
$server = "127.0.0.1";
$user = "root";
$password = "";
$database = "triply";
$port = 3306;
$connection = mysqli_connect($server, $user, $password, $database, $port);
if (!$connection) {
    die("Adatbázis-kapcsolati hiba.");
}