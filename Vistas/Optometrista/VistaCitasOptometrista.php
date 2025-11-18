<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas</title>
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
                        MODULOS
                    </a>
                </div>
                <div class="col-8 mt-3 mx-auto my-auto px-auto py-auto">
                    <h1 class="text-center text-white">BIENVENIDO
                        <?php echo ' { ' . $_SESSION['usuarioInicio'] . ' }'; ?>
                    </h1>
                    <h4 class=" text-white text-muted ">Optometrista</h4>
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
                <h4 class="text-left">Selecciona que es lo que vas a realizar</h4>
            </div>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a class="btn btn-primary btn-lg disabled" type="button" href="VistaUsuarioAdmin.php">Citas</a>
                <a class="btn btn-primary btn-lg" type="button" href="VistaHistrorialMedicoOptometrista.php">Historial y
                    Recetas</a>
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
    <h1 class="display-2 mb-5 text-center">CITAS DISPONIBLES </h1>
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="col-4">
                <button class="btn btn-success btn-lg" type="submit" name="Agregar" data-bs-toggle="modal"
                    data-bs-target="#AgregarCliente">
                    Agregar cita a cliente nuevo
                </button>
            </div>
            <div class="col-4">
                <button class="btn btn-info btn-lg" type="submit" name="Agregar" data-bs-toggle="modal"
                    data-bs-target="#ClienteExistente">
                    Agregar cita a cliente ya existente
                </button>
            </div>
            <div class="d-flex justify-content-end mb-3 col-4">
                <form method="get" action="" class="d-flex">
                    <input class="form-control me-2 border" type="search" placeholder="Buscar citas..."
                        aria-label="Search" name="busqueda">

                    <button class="btn btn-outline-success" type="submit">Buscar</button>

                    <button class="btn btn-info ms-2" type="submit" name="borrarFiltro">Borrar filtro</button>

                </form>
            </div>
        </div>
    </div>
    <div class="modal" bis_skin_checked="1" id="ClienteExistente">
        <div class="modal-dialog" role="document" bis_skin_checked="1">
            <div class="modal-content" bis_skin_checked="1">
                <div class="modal-header" bis_skin_checked="1">
                    <h5 class="modal-title">Ingresa los datos</h5>
                </div>
                <div class="modal-body" bis_skin_checked="1">
                    <form action="../../Db/Citas/AltaCita.php" method="post">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🛅</span>
                            <select class="form-select" aria-label="Default select example" name="clientes" required>
                                <option value="" selected disabled>Selecciona el Cliente</option>
                                <?php include('../../Controlador/Clientes.php') ?>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">📅</span>
                            <input type="date" class="form-control" placeholder="Dia" aria-label="Username"
                                aria-describedby="basic-addon1" name="diaCita" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🕧</span>
                            <input type="time" class="form-control" placeholder="Hora" aria-label="Username"
                                aria-describedby="basic-addon1" name="HoraCita" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🛅</span>
                            <select class="form-select" aria-label="Default select example" name="tipoCita" required>
                                <option selected>Selecciona el tipo de cita</option>
                                <?php include('../../Controlador/tiposCita.php') ?>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🛅</span>
                            <select class="form-select" aria-label="Default select example" name="optometrista"
                                required>
                                <option value=" <?= $_SESSION['idUsuario'] ?> " selected>
                                    <?= $_SESSION['usuarioInicio'] ?>
                                </option>
                            </select>
                        </div>

                        <div class="modal-footer" bis_skin_checked="1">
                            <button type="submit" class="btn btn-primary" name="AgregarCita">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" bis_skin_checked="1" id="AgregarCliente">
        <div class="modal-dialog" role="document" bis_skin_checked="1">
            <div class="modal-content" bis_skin_checked="1">
                <div class="modal-header" bis_skin_checked="1">
                    <h5 class="modal-title text-center">Ingresa los datos</h5>
                </div>
                <div class="modal-body" bis_skin_checked="1">
                    <form action="../../Db/Citas/AltaCita.php" method="post">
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
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">📅</span>
                            <input type="date" class="form-control" placeholder="Dia" aria-label="Username"
                                aria-describedby="basic-addon1" name="diaCita" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🕧</span>
                            <input type="time" class="form-control" placeholder="Hora" aria-label="Username"
                                aria-describedby="basic-addon1" name="HoraCita" required min="08:00" max="18:00">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🛅</span>
                            <select class="form-select" aria-label="Default select example" name="tipoCita">
                                <option selected>Selecciona el tipo de cita</option>
                                <?php include('../../Controlador/tiposCita.php') ?>
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">🛅</span>
                            <select class="form-select" aria-label="Default select example" name="optometrista">
                                <option value=" <?= $_SESSION['idUsuario'] ?> " selected>
                                    <?= $_SESSION['usuarioInicio'] ?>
                                </option>
                            </select>
                        </div>
                        <div class="modal-footer" bis_skin_checked="1">
                            <button type="submit" class="btn btn-primary" name="AgregarUsuarioCita">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <br><br><br>
    <div class="container-fluid">
        <table class="table table-striped table-hover table-light text-center">
            <thead>
                <tr>
                    <th scope="col">Nombre cliente</th>
                    <th scope="col">Apellido paterno</th>
                    <th scope="col">Apellido materno</th>
                    <th scope="col">Fecha de la cita</th>
                    <th scope="col">Hora de la cita</th>
                    <th scope="col">Tipo de servicio</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Receta </th>
                    <th scope="col">Accion</th>
                </tr>
            </thead>
            <tbody>
                <?php include("../../Db/Citas/ConsultaCita.php") ?>
            </tbody>
        </table>
    </div>

    <?php
    // Generar modales dinámicamente para cada cita
    include("../../Controlador/conexion.php");
    $sql_modales = "SELECT c.id_cita, c.id_cliente, cl.nombre, cl.apellido_paterno, cl.apellido_materno 
                    FROM citas c 
                    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente 
                    WHERE c.estado = 'Pendiente'";
    $result_modales = mysqli_query($conexion, $sql_modales);
    while ($row_modal = mysqli_fetch_assoc($result_modales)) {
        ?>
        <!-- Modal para Receta Oftalmológica -->
        <div class="modal fade" id="ModalReceta<?= $row_modal['id_cita'] ?>" tabindex="-1"
            aria-labelledby="ModalRecetaLabel<?= $row_modal['id_cita'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalRecetaLabel<?= $row_modal['id_cita'] ?>">
                            Receta Oftalmológica -
                            <?= $row_modal['nombre'] . ' ' . $row_modal['apellido_paterno'] . ' ' . $row_modal['apellido_materno'] ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../../Db/Recetas/AltaReceta.php" method="post">
                            <input type="hidden" name="id_cita" value="<?= $row_modal['id_cita'] ?>">
                            <input type="hidden" name="id_cliente" value="<?= $row_modal['id_cliente'] ?>">

                            <!-- Datos del Historial Clínico -->
                            <h6 class="mb-3">Historial Clínico</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="agudeza_visual" class="form-label">Agudeza Visual</label>
                                    <input type="text" class="form-control" id="agudeza_visual" name="agudeza_visual"
                                        placeholder="Ej: 20/20">
                                </div>
                                <div class="col-md-6">
                                    <label for="observaciones" class="form-label">Observaciones</label>
                                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2"
                                        placeholder="Observaciones generales"></textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Receta Ojo Derecho (OD) -->
                            <h6 class="mb-3">Ojo Derecho (OD)</h6>
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="esfera_od" class="form-label">Esfera</label>
                                    <input type="number" step="0.25" class="form-control" id="esfera_od" name="esfera_od"
                                        placeholder="Ej: -2.50">
                                </div>
                                <div class="col-md-3">
                                    <label for="cilindro_od" class="form-label">Cilindro</label>
                                    <input type="number" step="0.25" class="form-control" id="cilindro_od"
                                        name="cilindro_od" placeholder="Ej: -0.75">
                                </div>
                                <div class="col-md-3">
                                    <label for="adicion_od" class="form-label">Adición</label>
                                    <input type="number" step="0.25" class="form-control" id="adicion_od" name="adicion_od"
                                        placeholder="Ej: +2.00">
                                </div>
                                <div class="col-md-3">
                                    <label for="eje_od" class="form-label">Eje</label>
                                    <input type="number" min="0" max="180" class="form-control" id="eje_od" name="eje_od"
                                        placeholder="Ej: 90">
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Receta Ojo Izquierdo (OI) -->
                            <h6 class="mb-3">Ojo Izquierdo (OI)</h6>
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="esfera_oi" class="form-label">Esfera</label>
                                    <input type="number" step="0.25" class="form-control" id="esfera_oi" name="esfera_oi"
                                        placeholder="Ej: -2.50">
                                </div>
                                <div class="col-md-3">
                                    <label for="cilindro_oi" class="form-label">Cilindro</label>
                                    <input type="number" step="0.25" class="form-control" id="cilindro_oi"
                                        name="cilindro_oi" placeholder="Ej: -0.75">
                                </div>
                                <div class="col-md-3">
                                    <label for="adicion_oi" class="form-label">Adición</label>
                                    <input type="number" step="0.25" class="form-control" id="adicion_oi" name="adicion_oi"
                                        placeholder="Ej: +2.00">
                                </div>
                                <div class="col-md-3">
                                    <label for="eje_oi" class="form-label">Eje</label>
                                    <input type="number" min="0" max="180" class="form-control" id="eje_oi" name="eje_oi"
                                        placeholder="Ej: 90">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary" name="AgregarReceta">Guardar Receta</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</body>

</html>