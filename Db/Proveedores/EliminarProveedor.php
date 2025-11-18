<?php
include("../../Controlador/conexion.php");

if (isset($_GET['idEliminarP'])) {
    $id_eliminar = $_GET['idEliminarP'];
    $sqlEliminar = "DELETE FROM proveedores WHERE id_proveedor = '$id_eliminar'";
    $resultado = mysqli_query($conexion, $sqlEliminar);
    if ($resultado == 1) {
        echo "<script>window.location.href='../../Vistas/Admin/VistaProveedoresAdmin.php';</script>";
    }
}