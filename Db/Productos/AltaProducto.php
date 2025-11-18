<?php
session_start();

include("../../Controlador/conexion.php");

if (isset($_POST["AgregarProducto"])) {

    $nombrep = $_POST["nombreProducto"];
    $categoria = $_POST['categoriaProducto'];
    $costo = $_POST['costoProducto'];
    $proveedor = $_POST['proveedor'];

    // Validar que el archivo se subió correctamente
    if (!isset($_FILES['imagenProducto']) || $_FILES['imagenProducto']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Error al subir el archivo');</script>";
        echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
        exit;
    }

    $archivo = $_FILES['imagenProducto']['tmp_name'];
    $nombre = $_FILES['imagenProducto']['name'];
    $tipo = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
    $tamano = $_FILES['imagenProducto']['size'];

    // Validar que el tipo de archivo sea una imagen permitida
    $tiposPermitidos = array('jpg', 'jpeg', 'png');

    if (!in_array($tipo, $tiposPermitidos)) {
        echo "<script>alert('Tipo de archivo no permitido. Solo se permiten archivos JPG, JPEG y PNG');</script>";
        echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
        exit;
    }

    // Construir la ruta del archivo asegurando que incluya la extensión correcta
    $carpeta = "../../Imagenes/ImagenesProductos/";

    // Verificar que la carpeta existe, si no existe crearla
    if (!file_exists($carpeta)) {
        mkdir($carpeta, 0755, true);
    }

    $fecha = date("Ymd_His");
    // Obtener el nombre base del archivo sin extensión
    $nombreBase = pathinfo($nombre, PATHINFO_FILENAME);
    // Construir el nuevo nombre con fecha, nombre base y extensión
    $nuevoNombre = $fecha . "_" . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $nombreBase) . "." . $tipo;
    $ruta = $carpeta . $nuevoNombre;

    // Mover el archivo subido a su destino final
    if (move_uploaded_file($archivo, $ruta)) {
        $sqInsertar = "INSERT INTO productos(nombre,categoria,precio_costo,id_proveedor_principal,ruta_imagen)
                VALUES ('$nombrep', '$categoria', '$costo', '$proveedor', '$ruta')
            ";
        $resultado = mysqli_query($conexion, $sqInsertar);
        if ($resultado) {
            echo "<script>alert('Producto agregado correctamente');</script>";
            echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
        } else {
            echo "<script>alert('Error al agregar el producto');</script>";
            echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
        }
    } else {
        echo "<script>alert('ERROR al subir la imagen. Verifique los permisos de la carpeta.');</script>";
        echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
    }
}
?>