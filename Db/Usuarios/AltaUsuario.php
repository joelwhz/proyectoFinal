<?php
session_start();

include("../../Controlador/conexion.php");

if (isset($_POST["SubmitUsuario"])) {

    $nombre = $_POST["Nombre"];
    $email = $_POST["EmailUsuario"];
    $contrasena = $_POST["ContrasenaUsuario"];
    $rol = $_POST["rol"];

    $sqlValidar = "SELECT COUNT(*) AS total FROM usuarios WHERE email = '$email' ";
    $resultadoV = mysqli_query($conexion, $sqlValidar);
    $fila = mysqli_fetch_assoc($resultadoV);

    if ($fila['total'] > 0) {
        echo "<script>alert('Correo ya en existencia');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaUsuarioAdmin.php';</script>";
    } else {
        $QueryInsertar = "INSERT INTO usuarios (nombre, email, contrasena, id_rol) VALUES ('$nombre', '$email', '$contrasena', '$rol')";
        $resultado = mysqli_query($conexion, $QueryInsertar);
        echo "<script>alert('Agregado correctamente');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaUsuarioAdmin.php';</script>";


    }
} ?>