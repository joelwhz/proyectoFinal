<?php
session_start();
include("../../Controlador/conexion.php");

$id_modificar = $_GET['idProducto'];
// Corregir la consulta: agregar FROM
$sqlConsultar = "SELECT * FROM productos WHERE id_producto = '$id_modificar'";
$resultado = mysqli_query($conexion, $sqlConsultar);

if (isset($_POST["modificarProducto"])) {

    $nombre = $_POST["nombreProducto"];
    $categoria = $_POST['categoriaProducto'];
    $costo = $_POST['costoProducto'];
    $proveedor = $_POST['proveedor'];
    $ruta = '';

    if (!empty($_FILES['imagenProducto']['name'])) {
        $archivo = $_FILES['imagenProducto']['tmp_name'];
        $nombreI = $_FILES['imagenProducto']['name'];
        $tipo = strtolower(pathinfo($nombreI, PATHINFO_EXTENSION));
        $tamano = $_FILES['imagenProducto']['size'];

        $carpeta = "../../Imagenes/ImagenesProductos/";
        $fecha = date("Ymd_His");
        $ruta = $carpeta . $fecha . "_" . basename($nombreI);

        if ($tipo == "jpg" or $tipo == "png" or $tipo == "jpeg") {
            if (move_uploaded_file($archivo, $ruta)) {
            } else {
                echo "<script>alert('ERROR al subir la imagen');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Tipo de archivo no permitido');</script>";
            echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
            exit;
        }
    } else {
        $row = mysqli_fetch_assoc($resultado);
        $ruta = $row['ruta_imagen'];
        $resultado = mysqli_query($conexion, $sqlConsultar);
    }
    $sqInsertar = "UPDATE productos SET nombre='$nombre', categoria='$categoria', precio_costo='$costo', id_proveedor_principal='$proveedor', ruta_imagen='$ruta' WHERE id_producto='$id_modificar'";
    $resultado2 = mysqli_query($conexion, $sqInsertar);
    if ($resultado2) {
        echo "<script>window.location.href = '../../Vistas/Admin/VistaProductosAdmin.php';</script>";
    } else {
        echo "<script>alert('Error al modificar el producto');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión proveedores (administrador)</title>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/themes/bootstrap/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-2N+IHl7TflsBD/9pe1QB8uLoBoE7kIODejp9eye2tfbvhuO+EiyissU8aWDbzxjJ"
        crossorigin="anonymous">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-primary mb-5 text-center" data-bs-theme="dark">
        <div class="container-fluid justify-content-center align-items-center" bis_skin_checked="1">
            <div class="row container-fluid">
                <div class="col-2 mx-auto my-auto px-auto py-auto">
                    <a class="btn btn-success btn-lg" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                        aria-controls="offcanvasExample">
                        Acciones
                    </a>
                </div>
                <div class="col-8 mt-3 mx-auto my-auto px-auto py-auto">
                    <h1 class="text-center text-white">BIENVENIDO
                        <?php echo ' { ' . $_SESSION['usuarioInicio'] . ' }'; ?>

                    </h1>
                    <h4 class=" text-white text-muted ">administrador</h4>
                </div>
                <div class="col-2 mx-auto my-auto px-auto py-auto">
                    <img src="descarga (1).png" class=" rounded-3 border border-1 float-end img-fluid" alt="..."
                        style="height: 100px; max-width: 100px;">
                </div>
            </div>
        </div>
    </nav>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header row">
            <div class="col-10">
                <h2 class="text-center offcanvas-title" class=id="offcanvasExampleLabel">Modulos</h2>
            </div>
            <div class="col-2 mx-auto my-auto py-auto px-auto">
                <button type="button" class="btn-close " data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

        </div>
        <div class="offcanvas-body">
            <div class="mb-5">
                <h4 class="text-left">Selecciona que es lo que vas a modificar</h4>
            </div>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a class="btn btn-primary btn-lg " type=" button"
                    href="../../Vistas/Admin/VistaUsuarioAdmin.php">Usuario</a>
                <a class="btn btn-primary btn-lg " type="button"
                    href="../../Vistas/Admin/VistaClienteAdmin.php">Clientes</a>
                <a class="btn btn-primary btn-lg " type="button"
                    href="../../Vistas/Admin/VistaProveedoresAdmin.php">Proveedores</a>
                <a class="btn btn-primary btn-lg " type="button"
                    href="../../Vistas/Admin/VistaProductosAdmin.php">Productos</a>
            </div>
        </div>
        <form class="d-flex justify-content-center align-items-center" method="post"
            action="../../Controlador/cerrarSesion.php">
            <button class="btn btn-warning" type="submit" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                name="cerrarSesion" aria-controls="offcanvasExample">
                Cerrar sesion
            </button>
        </form><br>
        <div></div>
    </div>

    <div class="container-fluid mx-auto my-auto" style="height: 100%; max-width: 400px;">
        <h1 class="text-center text-black mb-4">Modificar datos del producto</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">👓</span>
                    <input type="text" class="form-control" placeholder="Nombre del producto" aria-label="Username"
                        aria-describedby="basic-addon1" name="nombreProducto" required value="<?= $row['nombre'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🎫</span>
                    <select class="form-select" aria-label="Default select example" name="categoriaProducto">
                        <option selected value="<?= $row['categoria'] ?>">Selecciona la categoria</option>
                        <option value="lente">Lentes</option>
                        <option value="panuelo"> Panuelos</option>
                        <option value="limpiador"> Limpiador</option>
                    </select>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">💲</span>
                    <input type="number" class="form-control" placeholder="Costo" aria-label="Username"
                        aria-describedby="basic-addon1" name="costoProducto" required value="<?= $row['precio_costo'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <select class="form-select" aria-label="Default select example" name="proveedor">
                        <option selected value="<?= $row['id_proveedor_principal'] ?>">Selecciona el proveedor</option>
                        <?php include("../../Controlador/proveedores.php") ?>
                    </select>
                </div>
                <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupFile01">📷 Subir Imagen</label>
                    <br>
                    <input type="file" class="form-control" id="inputGroupFile01" name="imagenProducto">
                </div>
                <div class="modal-footer" bis_skin_checked="1">
                    <button type="submit" class="btn btn-primary" name="modificarProducto">Guardar</button>
                    <a href="../../Vistas/Admin/VistaProductosAdmin.php" class="btn btn-info mx-auto">Cancelar</a>
                </div>
            <?php } ?>
        </form>
    </div>
</body>

</html>