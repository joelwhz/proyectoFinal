<?php session_start() ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Médico y Recetas</title>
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
                        MÓDULOS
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
                <h2 class="text-center offcanvas-title" id="offcanvasExampleLabel">Módulos</h2>
            </div>
            <div class="col-2 mx-auto my-auto py-auto px-auto">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
        </div>

        <div class="offcanvas-body">
            <div class="mb-5">
                <h4 class="text-left">Selecciona el módulo</h4>
            </div>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a class="btn btn-primary btn-lg" type="button" href="VistaCitasOptometrista.php">Citas</a>
                <a class="btn btn-primary btn-lg active" type="button"
                    href="VistaHistrorialMedicoOptometrista.php">Historial y Recetas</a>
            </div>
        </div>
        <form class="d-flex justify-content-center align-items-center" method="post"
            action="../../Controlador/cerrarSesion.php">
            <button class="btn btn-warning" type="submit" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                name="cerrarSesion" aria-controls="offcanvasExample">
                Cerrar sesión
            </button>
        </form><br>
    </div>

    <h1 class="display-4 mb-5 text-center">HISTORIAL CLÍNICO Y RECETAS OFTALMOLÓGICAS</h1>

    <div class="container">
        <div class="row d-flex align-items-center justify-content-center mb-4">
            <div class="col-12">
                <form method="get" action="" class="d-flex justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input class="form-control me-2 border" type="search"
                            placeholder="Buscar por nombre, apellido, fecha o agudeza visual..." aria-label="Search"
                            name="busqueda" value="<?= isset($_GET['busqueda']) ? $_GET['busqueda'] : '' ?>">
                        <button class="btn btn-outline-success" type="submit">Buscar</button>
                        <?php if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) : ?>
                            <a href="VistaHistrorialMedicoOptometrista.php" class="btn btn-info ms-2">Borrar filtro</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <br><br>
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-light text-center">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Cliente</th>
                        <th scope="col">Fecha de Consulta</th>
                        <th scope="col">Agudeza Visual</th>
                        <th scope="col">Observaciones</th>
                        <th scope="col">Optometrista</th>
                        <th scope="col">Recetas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Establecer flag para solo generar filas de tabla
                    $GLOBALS['solo_tabla_historial'] = true;
                    include("../../Db/Recetas/ConsultaHistorialRecetas.php");
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Los modales se generan aquí, fuera de la tabla -->
    <?php
    // Generar modales fuera de la tabla
    $GLOBALS['solo_tabla_historial'] = false;
    include("../../Db/Recetas/ConsultaHistorialRecetas.php");
    ?>
</body>

</html>