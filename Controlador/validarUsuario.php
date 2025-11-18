<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("conexion.php");

if (isset($_POST['iniciarSesion'])) {

    $contrasenaInicio = $_POST['contrasena'];
    $UsuarioInicio = $_POST['usuario'];

    $sqlIngresar = "SELECT id_rol, nombre FROM usuarios WHERE id_usuario = '$UsuarioInicio' AND contrasena = '$contrasenaInicio'";
    $result = mysqli_query($conexion, $sqlIngresar);


    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $usuario = $row['nombre'];
        $id_rol = $row['id_rol'];

        $_SESSION['idUsuario'] = $id_rol;
        $_SESSION['usuarioInicio'] = $usuario;

        switch ($id_rol) {
            case '1':
                header('Location: ../Vistas/Admin/VistaAdmin.php');
                break;
            case '2':
                header('Location: ../Vistas/Recepcion/VistaRecepcion.php');
                break;
            case '3':
                header('Location: ../Vistas/Optometrista/VistaOptometistra.php');
                break;
            default:
        }
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
        echo "<script>window.location.href = '../index.php';</script>";
    }
}
mysqli_close($conexion);

