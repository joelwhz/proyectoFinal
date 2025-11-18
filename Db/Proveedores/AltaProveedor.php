<?php
session_start();

include("../../Controlador/conexion.php");

if (isset($_POST["AgregarProveedor"])) {

    $nombreComercial = $_POST["nombreComercial"];
    $nombreProveedor = $_POST['nombreProveedor'];
    $RFC = $_POST['RFC'];
    $telefono = $_POST['telefonoProveedor'];
    $email = $_POST["emailProveedor"];

    $sqlValidar = "SELECT COUNT(*) AS total FROM proveedores WHERE rfc = '$RFC'";
    $resultadoV = mysqli_query($conexion, $sqlValidar);
    $row = mysqli_fetch_assoc($resultadoV);

    if ($row['total'] > 0) {
        echo "<script>alert('Datos duplicados');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaClienteAdmin.php';</script>";
    } else {
        $QueryInsertar = "INSERT INTO proveedores (rfc, nombre_comercial, nombre_contacto, correo, telefono) VALUES ('$RFC', '$nombreComercial', '$nombreProveedor', '$email','$telefono')";
        $resultado = mysqli_query($conexion, $QueryInsertar);
        echo "<script>alert('Agregado correctamente');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaProveedoresAdmin.php';</script>";
    }
} ?>