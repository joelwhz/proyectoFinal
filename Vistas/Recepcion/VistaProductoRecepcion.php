<?php
include("../../Controlador/validarUsuario.php");
include("../../Controlador/conexion.php");

$busqueda = "";

if (isset($_GET['busquedaB']) && !empty($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];

    $sqlConsultar = "SELECT p.id_producto idp, p.nombre nombre, p.categoria categoria, p.precio_costo precio, p.ruta_imagen imagen,pr.nombre_comercial proveedor
                    FROM productos p
                    INNER JOIN proveedores pr ON p.id_proveedor_principal = pr.id_proveedor
                    WHERE p.id_producto LIKE '%$busqueda%'
                    OR  p.nombre LIKE '%$busqueda%'
                    OR  p.categoria LIKE '%$busqueda%'
                    OR  p.precio_costo LIKE '%$busqueda%'
                    OR pr.nombre_comercial  LIKE '%$busqueda%'
                    ORDER BY categoria ASC";
} else {
    $sqlConsultar =
        "SELECT p.id_producto idp, p.nombre nombre, p.categoria categoria, p.precio_costo precio, p.ruta_imagen imagen, pr.nombre_comercial proveedor
        FROM productos p 
        INNER JOIN proveedores pr ON P.id_proveedor_principal = pr.id_proveedor
        ORDER BY p.categoria ASC";
}
$resultado = mysqli_query($conexion, $sqlConsultar); ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos disponibles</title>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/themes/bootstrap/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-2N+IHl7TflsBD/9pe1QB8uLoBoE7kIODejp9eye2tfbvhuO+EiyissU8aWDbzxjJ"
        crossorigin="anonymous">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
    .product-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        background-color: #f8f9fa;
    }

    .card {
        height: 100%;
    }
</style>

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
                    <h4 class=" text-white text-muted ">Recepcion</h4>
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
                <a class="btn btn-primary btn-lg" type="button" href="VistaCitasRecepcion.php">Citas</a>
                <a class="btn btn-primary btn-lg disabled" type="button" href="VistaProductoRecepcion.php">Productos</a>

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
    <h1 class="display-2 mb-5 text-center">PRODUCTOS DISPONIBLES </h1>
    <div class="container-fluid text-center mt-3 mx-auto " style="height: 100%; max-width: 200%;">
        <div class="d-flex justify-content-center mb-2">
            <form method="get" action="" class="d-flex">
                <input class="form-control me-2 border" type="search" placeholder="Buscar producto..."
                    aria-label="Search" name="busqueda">

                <button class="btn btn-outline-success" type="submit" name="busquedaB">Buscar</button>

                <button class="btn btn-info ms-2" type="submit" name="borrarFiltro">Borrar filtro</button>

            </form>
        </div>
    </div><br>
    <div class="container mt-4">
        <?php
        if (mysqli_num_rows($resultado) > 0) {
            echo '<div class="row">';
            while ($row = mysqli_fetch_assoc($resultado)) {
                $imagen = !empty($row['imagen']) ? $row['imagen'] : 'https://placehold.co/300x200?text=Sia+Imagen';
                ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                    <div class="card h-100 text-center shadow-sm">
                        <img src="<?php echo $imagen; ?>" class="product-img" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Nombre: <?= $row['nombre']; ?></h5>
                            <p class="card-text mb-1">Categoría: <?= $row['categoria']; ?></p>
                            <p class="card-text mb-1">Precio: $<?= $row['precio']; ?></p>
                            <p class="card-text mb-1">Proveedor: <?= $row['proveedor']; ?></p>
                        </div>
                    </div>
                </div>
                <?php
            }
            echo '</div>';
        } else {
            echo '<div class="text-center"><h3>NO HAY REGISTRO</h3></div>';
        }
        ?>
    </div>
</body>

</html>