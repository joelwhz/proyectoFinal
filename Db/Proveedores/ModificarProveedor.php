<?php
session_start();
include("../../Controlador/conexion.php");
$id = $_GET['idModificarP'];
$sqlModificar = "SELECT * FROM proveedores where id_proveedor = '$id'";
$resultado = mysqli_query($conexion, $sqlModificar);

if (isset($_POST['ModificarProveedor'])) {
    $nombreComercial = $_POST["nombreComercial"];
    $nombreProveedor = $_POST['nombreProveedor'];
    $RFC = $_POST['RFC'];
    $telefono = $_POST['telefonoProveedor'];
    $email = $_POST["emailProveedor"];

    $sqlModificarDatos = "UPDATE proveedores SET rfc = '$RFC', nombre_comercial = '$nombreComercial', nombre_contacto = '$nombreProveedor', correo = '$email', telefono = '$telefono' where id_proveedor = '$id' ";
    $resultado = mysqli_query($conexion, $sqlModificarDatos);
    if ($resultado == 1) {
        echo "<script>alert('Modificado correctamente');</script>";
        header("Location: ../../Vistas/Admin/VistaProveedoresAdmin.php ");
    }
} ?>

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

                <a class="btn btn-primary btn-lg" type="button"
                    href="../../Vistas/Admin/VistaProveedoresAdmin.php">Proveedores</a>

                <a class="btn btn-primary btn-lg" type="button"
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
        <h1 class="text-center text-black mb-4">Modificar datos del proveedor</h1>
        <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
            <form action="" method="post">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1" max="13">🪪</span>
                    <input type="text" class="form-control" placeholder="RFC" aria-label="Username"
                        aria-describedby="basic-addon1" name="RFC" required value="<?= $row['rfc'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Nombre comercial" aria-label="Username"
                        aria-describedby="basic-addon1" name="nombreComercial" required
                        value="<?= $row['nombre_comercial'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Nombre del contacto" aria-label="Username"
                        aria-describedby="basic-addon1" name="nombreProveedor" required
                        value="<?= $row['nombre_contacto'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📲</span>
                    <input type="number" class="form-control" placeholder="Telefono" aria-label="Username"
                        aria-describedby="basic-addon1" name="telefonoProveedor" required value="<?= $row['telefono'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📧</span>
                    <input type="text" class="form-control" placeholder="Correo electronico" aria-label="Username"
                        aria-describedby="basic-addon1" name="emailProveedor" required value="<?= $row['correo'] ?>">
                </div>
                <div class="modal-footer" bis_skin_checked="1">
                    <button type="submit" class="btn btn-primary" name="ModificarProveedor">Guardar</button>
                    <a href="../../Vistas/Admin/VistaProveedoresAdmin.php" class="btn btn-info mx-auto">Cancelar</a>
                </div>
            <?php } ?>
        </form>
    </div>











</body>


</html>

</html>