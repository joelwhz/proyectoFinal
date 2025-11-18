<?php
session_start();

include("../../Controlador/conexion.php");

if (isset($_POST["AgregarUsuario"])) {
    $nombre = $_POST["nombreCliente"];
    $apellido_pat = $_POST['apellidoPaterno'];
    $apellido_mat = $_POST['apellidoMaterno'];
    $telefono = $_POST['telefonoCliente'];
    $email = $_POST["emailCliente"];
    $direccion = $_POST["direccionCliente"];
    $genero = $_POST["genero"];

    $sqlValidar = "SELECT COUNT(*) AS total FROM clientes WHERE email = '$email'";
    $resultadoV = mysqli_query($conexion, $sqlValidar);
    $row = mysqli_fetch_assoc($resultadoV);

    if ($row['total'] > 0) {
        echo "<script>alert('Datos duplicados');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaClienteAdmin.php';</script>";
    } else {
        $QueryInsertar = "INSERT INTO clientes (apellido_paterno, apellido_materno, nombre, telefono, email, direccion, genero) VALUES ('$apellido_pat', '$apellido_mat', '$nombre', '$telefono','$email','$direccion','$genero')";
        $resultado = mysqli_query($conexion, $QueryInsertar);
        echo "<script>alert('Agregado correctamente');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaClienteAdmin.php';</script>";

    }
}
if (isset($_POST['AgregarUsuarioCita'])) {
    $nombre = $_POST["nombreCliente"];
    $apellido_pat = $_POST['apellidoPaterno'];
    $apellido_mat = $_POST['apellidoMaterno'];
    $telefono = $_POST['telefonoCliente'];
    $email = $_POST["emailCliente"];
    $direccion = $_POST["direccionCliente"];
    $genero = $_POST["genero"];

    $sqlValidar = "SELECT COUNT(*) AS total FROM clientes WHERE email = '$email'";
    $resultadoV = mysqli_query($conexion, $sqlValidar);
    $row = mysqli_fetch_assoc($resultadoV);

    if ($row['total'] > 0) {
        echo "<script>alert('Datos duplicados');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaClienteAdmin.php';</script>";
    } else {
        $QueryInsertar = "INSERT INTO clientes (apellido_paterno, apellido_materno, nombre, telefono, email, direccion, genero) VALUES ('$apellido_pat', '$apellido_mat', '$nombre', '$telefono','$email','$direccion','$genero')";
        $resultado = mysqli_query($conexion, $QueryInsertar);
        echo "<script>alert('Agregado correctamente');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
    }
}
?>