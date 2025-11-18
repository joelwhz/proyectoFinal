<?php
session_start();
include("../../Controlador/conexion.php");
$id = $_GET['idModificar'];
$sqlModificar = "SELECT * FROM usuarios  where id_usuario = '$id'";
$resultado = mysqli_query($conexion, $sqlModificar);

if (isset($_POST['ModificarUsuario'])) {
    $nombreM = $_POST['Nombre'];
    $emailM = $_POST['EmailUsuario'];
    $contrasenaM = $_POST['ContrasenaUsuario'];
    $rolM = $_POST['rol'];
    $sqlModificarDatos = "UPDATE usuarios SET nombre = '$nombreM', email = '$emailM', contrasena = '$contrasenaM', id_rol = ' $rolM' where id_usuario = '$id' ";
    $resultado = mysqli_query($conexion, $sqlModificarDatos);
    if ($resultado == 1) {
        echo "<script>alert('Modificado correctamente');</script>";
        header("Location: ../../Vistas/Admin/VistaUsuarioAdmin.php ");
    }
} ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión usuario (administrador)</title>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/themes/bootstrap/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-2N+IHl7TflsBD/9pe1QB8uLoBoE7kIODejp9eye2tfbvhuO+EiyissU8aWDbzxjJ"
        crossorigin="anonymous">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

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
                <a class="btn btn-primary btn-lg " disable type=" button"
                    href="../../Vistas/Admin/VistaUsuarioAdmin.php">Usuario</a>
                <a class="btn btn-primary btn-lg" type="button"
                    href="../../Vistas/Admin/VistaClienteAdmin.php">Clientes</a>
                <a class="btn btn-primary btn-lg" type="button"
                    href="../../Vistas/Admin/VistaProveedoresAdmin.php">Proveedores</a>
                <a class="btn btn-primary btn-lg " type="button"
                    href="../../Vistas/Admin/VistaProdcutosAdmin.php">Productos</a>
            </div>
        </div>
        <form class="d-flex justify-content-center align-items-center" method="post"
            action="../../Controlador/cerrarSesion.php">
            <button class="btn btn-warning" type="submit" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                name="cerrarSesion" aria-controls="offcanvasExample">
                Cerrar sesion
            </button>
        </form><br>
    </div>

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
                    <form action="post" action=""></form>


                    <input src="descarga (1).png" class=" rounded-3 border border-1 float-end img-fluid" alt="..."
                        style="height: 100px; max-width: 100px;">
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid mx-auto my-auto" style="height: 100%; max-width: 400px;">
        <h1 class="text-center text-black mb-4">Modificar datos de usuario</h1>
        <form action="" method="post">
            <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🙎</span>
                    <input type="text" class="form-control" placeholder="Nombre" aria-label="Username"
                        aria-describedby="basic-addon1" name="Nombre" required value="<?= $row['nombre'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📧</span>
                    <input type="text" class="form-control" placeholder="Correo electronico" aria-label="Username"
                        aria-describedby="basic-addon1" name="EmailUsuario" required value="<?= $row['email'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🔑</span>
                    <input type="password" class="form-control" placeholder="Contrasena" aria-label="Username"
                        aria-describedby="basic-addon1" name="ContrasenaUsuario" required value="<?= $row['contrasena'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📇</span>
                    <select class="form-select" aria-label="Default select example" name="rol">
                        <option value="<?= $row['id_rol'] ?>" selected> - </option>
                        <?php include("../../Controlador/roles.php") ?>
                    </select>
                </div>
                <div class="modal-footer" bis_skin_checked="1">
                    <button type="submit" class="btn btn-primary" name="ModificarUsuario">Guardar</button>
                    <a href="../../Vistas/Admin/VistaUsuarioAdmin.php" class="btn btn-info mx-auto">Cancelar</a>
                </div>
            <?php } ?>
        </form>
    </div>
</body>

</html>