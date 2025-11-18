<?php
include("../../Controlador/conexion.php");

if (isset($_GET['idEliminarProducto'])) {
    $id_eliminar = $_GET['idEliminarProducto'];
    $sqlEliminar = "DELETE FROM productos WHERE id_producto = '$id_eliminar' ";
    $resultado = mysqli_query($conexion, $sqlEliminar);
    if ($resultado) {
        echo "<script>window.location.href='../../Vistas/Admin/VistaProductosAdmin.php';</script>";
    } else {
        echo "<script>alert('Error al eliminar el producto');</script>";
        echo "<script>window.location.href='../../Vistas/Admin/VistaProductosAdmin.php';</script>";
    }
}
?>1