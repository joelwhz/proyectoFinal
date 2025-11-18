<?php session_start() ?>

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
    <script>
        function eliminarC() {
            var res = confirm('Confirmar eliminacion?');
            return res;
        }
    </script>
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
                <a class="btn btn-primary btn-lg " type=" button" href="VistaUsuarioAdmin.php">Usuario</a>
                <a class="btn btn-primary btn-lg disabled" type="button" href="VistaClienteAdmin.php">Clientes</a>
                <a class="btn btn-primary btn-lg" type="button" href="VistaProveedoresAdmin.php">Proveedores</a>
                <a class="btn btn-primary btn-lg" type="button" href="VistaProductosAdmin.php">Productos</a>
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
    <div class="modal" bis_skin_checked="1" id="AgregarCliente">
        <div class="modal-dialog" role="document" bis_skin_checked="1">
            <div class="modal-content" bis_skin_checked="1">
                <div class="modal-header" bis_skin_checked="1">
                    <h5 class="modal-title">Ingresa los datos</h5>
                </div>
                <div class="modal-body" bis_skin_checked="1">
                    <form action="../../Db/Clientes/AltaCliente.php" method="post">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🙎</span>
                            <input type="text" class="form-control" placeholder="Nombre" aria-label="Username"
                                aria-describedby="basic-addon1" name="nombreCliente" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🙎</span>
                            <input type="text" class="form-control" placeholder="Apellido paterno" aria-label="Username"
                                aria-describedby="basic-addon1" name="apellidoPaterno" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🙎</span>
                            <input type="text" class="form-control" placeholder="Apellido materno" aria-label="Username"
                                aria-describedby="basic-addon1" name="apellidoMaterno" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">📲</span>
                            <input type="number" class="form-control" placeholder="Telefono" aria-label="Username"
                                aria-describedby="basic-addon1" name="telefonoCliente" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">📧</span>
                            <input type="text" class="form-control" placeholder="Correo electronico"
                                aria-label="Username" aria-describedby="basic-addon1" name="emailCliente" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🏠</span>
                            <input type="text" class="form-control" placeholder="Direccion" aria-label="Username"
                                aria-describedby="basic-addon1" name="direccionCliente" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">📇</span>
                            <select class="form-select" aria-label="Default select example" name="genero">
                                <option selected>Selecciona el genero</option>
                                <option value="femenino">Femenino</option>
                                <option value="masculino">Masculino</option>
                            </select>
                        </div>
                        <div class="modal-footer" bis_skin_checked="1">
                            <button type="submit" class="btn btn-primary" name="AgregarUsuario">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid text-center" style="height: 100%; max-width: 100%;">
        <h1 class="display-2">CLIENTES</h1>
        <div class="position-absolute top-10 start-10">
            <button class="btn btn-info btn-lg" type="submit" name="Agregar" data-bs-toggle="modal"
                data-bs-target="#AgregarCliente">
                Agregar Cliente
            </button>
        </div>
        <div class="d-flex justify-content-end mb-3">
            <form method="get" action="" class="d-flex">
                <input class="form-control me-2 border" type="search" placeholder="Buscar usuario..."
                    aria-label="Search" name="busqueda">

                <button class="btn btn-outline-success" type="submit">Buscar</button>

                <button class="btn btn-info ms-2" type="submit" name="borrarFiltro">Borrar filtro</button>

            </form>
        </div>


        <br><br><br>

        <table class="table table-striped table-hover table-light">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido paterno</th>
                    <th scope="col">Apellido materno</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Email</th>
                    <th scope="col">Direccion</th>
                    <th scope="col">Genero</th>
                    <th scope="col">Accion</th>
                    <th scope="col">Accion</th>
                </tr>
            </thead>
            <tbody>
                <?php include("../../Db/Clientes/ConsultaCliente.php") ?>
            </tbody>
        </table>
    </div>

</body>


</html>