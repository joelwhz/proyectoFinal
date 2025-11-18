<?php
include("../../Controlador/conexion.php");

if (isset($_GET['idEliminarC'])) {
    $id_eliminar = $_GET['idEliminarC'];
    $sqlEliminar = "DELETE FROM clientes WHERE id_cliente = '$id_eliminar'";
    $resultado = mysqli_query($conexion, $sqlEliminar);
    if ($resultado == 1) {
        echo "<script>window.location.href='../../Vistas/Admin/VistaClienteAdmin.php';</script>";
    }
}