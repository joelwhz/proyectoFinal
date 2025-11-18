<?php
session_start();
include("../../Controlador/conexion.php");
$idC = $_GET['idModificarC'];
$sqlModificar = "SELECT * FROM clientes where id_cliente = '$idC'";
$resultado = mysqli_query($conexion, $sqlModificar);

if (isset($_POST['modificarCliente'])) {

    $nombre = $_POST['nombreCliente'];
    $apellido_pat = $_POST['apellidoPaterno'];
    $apellido_mat = $_POST['apellidoMaterno'];
    $telefono = $_POST['telefonoCliente'];
    $email = $_POST['emailCliente'];
    $direccion = $_POST['direccionCliente'];
    $genero = $_POST['genero'];

    $QueryModificar = "UPDATE clientes SET apellido_paterno = '$apellido_pat', apellido_materno = '$apellido_mat', nombre = '$nombre', 
    telefono = '$telefono', email = '$email', direccion = '$direccion', genero = '$genero' WHERE id_cliente = '$idC'";

    $resultado = mysqli_query($conexion, $QueryModificar);

    if ($resultado == 1) {
        echo "<script>alert('Modificado correctamente');</script>";
        header("Location: ../../Vistas/Admin/VistaClienteAdmin.php ");
    }
} ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión cliente (administrador)</title>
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
                    href="../../Vistas/Admin/VistaUsuarioAdmin.php ">Usuario</a>
                <a class="btn btn-primary btn-lg " type="button"
                    href="../../Vistas/Admin/VistaClienteAdmin.php ">Clientes</a>
                <a class="btn btn-primary btn-lg" type="button"
                    href="../../Vistas/Admin/VistaProveedoresAdmin.php ">Proveedores</a>
                <a class="btn btn-primary btn-lg" type="button"
                    href="../../Vistas/Admin/VistaProductosAdmin.php ">Productos</a>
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
        <h1 class="text-center text-black mb-4">Modificar datos del cliente</h1>

        <form action="" method="post">
            <?php
            while ($row = mysqli_fetch_assoc($resultado)) { ?>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Nombre" aria-label="Username"
                        aria-describedby="basic-addon1" name="nombreCliente" required value="<?= $row['nombre'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Apellido paterno" aria-label="Username"
                        aria-describedby="basic-addon1" name="apellidoPaterno" required
                        value="<?= $row['apellido_paterno'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Apellido materno" aria-label="Username"
                        aria-describedby="basic-addon1" name="apellidoMaterno" required
                        value="<?= $row['apellido_materno'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📲</span>
                    <input type="number" class="form-control" placeholder="Telefono" aria-label="Username"
                        aria-describedby="basic-addon1" name="telefonoCliente" required value="<?= $row['telefono'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📧</span>
                    <input type="text" class="form-control" placeholder="Correo electronico" aria-label="Username"
                        aria-describedby="basic-addon1" name="emailCliente" required value="<?= $row['email'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🏠</span>
                    <input type="text" class="form-control" placeholder="Direccion" aria-label="Username"
                        aria-describedby="basic-addon1" name="direccionCliente" required value="<?= $row['direccion'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📇</span>
                    <select class="form-select" aria-label="Default select example" name="genero">
                        <option selected value="<?= $row['genero'] ?>">Selecciona el genero</option>
                        <option value="femenino">Femenino</option>
                        <option value="masculino">Masculino</option>
                    </select>
                </div>
                <div class="modal-footer" bis_skin_checked="1">
                    <button type="submit" class="btn btn-primary" name="modificarCliente">Guardar</button>
                    <a href="../../Vistas/Admin/VistaClienteAdmin.php" class="btn btn-info mx-auto">Cancelar</a>
                </div>
            <?php } ?>
        </form>
    </div>

</body>

</html>