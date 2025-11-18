<?php
session_start();

include("../../Controlador/conexion.php");

if (isset($_POST['idEliminarCita']) && isset($_POST['motivo_cancelacion'])) {

    $id_cita = $_POST['idEliminarCita'];
    $motivo_cancelacion = mysqli_real_escape_string($conexion, $_POST['motivo_cancelacion']);

    // Validar que el motivo no esté vacío
    if (empty(trim($motivo_cancelacion))) {
        echo "<script>alert('El motivo de cancelación es obligatorio');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        exit;
    }

    $sqlEliminar = "UPDATE citas SET estado = 'Eliminada', motivo_cancelacion = '$motivo_cancelacion' WHERE id_cita = '$id_cita'";
    $resultado = mysqli_query($conexion, $sqlEliminar);

    if ($resultado) {
        echo "<script>alert('Cita eliminada correctamente');</script>";
        // Redirigir según el rol del usuario
        if (isset($_SESSION['idUsuario']) && $_SESSION['idUsuario'] == 3) {
            echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
        } else {
            echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        }
    } else {
        echo "<script>alert('Error al eliminar la cita');</script>";
        if (isset($_SESSION['idUsuario']) && $_SESSION['idUsuario'] == 3) {
            echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
        } else {
            echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        }
    }
} else {
    echo "<script>alert('ID de cita o motivo de cancelación no proporcionado');</script>";
    if (isset($_SESSION['idUsuario']) && $_SESSION['idUsuario'] == 3) {
        echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
    } else {
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
    }
} ?>