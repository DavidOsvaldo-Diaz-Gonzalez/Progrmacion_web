<?php
$host ="localhost";
$user = "root";
$passtword = "";
$database ="vulcanizadora";
$con =new mysqli ($host, $user, $passtword, $database);

if ($con-> connect_error){
    die("Conectado;". $con->connect_error);

}

$con->set_charset("utf8mb4");
 echo "Conectado ";
 ?>
 <br>
 
