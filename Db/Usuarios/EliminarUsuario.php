<?php
include("../../Controlador/conexion.php");

if (isset($_GET['idEliminar'])) {
    $id_eliminar = $_GET['idEliminar'];
    $sqlEliminar = "DELETE FROM usuarios WHERE id_usuario = '$id_eliminar'";
    $resultado = mysqli_query($conexion, $sqlEliminar);
    if ($resultado == 1) {
        echo "<script>window.location.href='../../Vistas/Admin/VistaUsuarioAdmin.php';</script>";
    }
}