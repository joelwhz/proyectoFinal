<?php
//PARA HACER LA CONEXION A MYSQL
//NOMBRE DEL HOST
$servername = "localhost";
//NOMBRE DE USUARIO
$username = "root";
//CONTRASEÑA
$password = "root";
//BASE DE DATOS
$dbname = "beewe2";

$conexion = mysqli_connect($servername, $username, $password, $dbname);

if (!$conexion) {
    die("Connection failed: " . mysqli_connect_error());
}