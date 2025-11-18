<?php
include("../../Controlador/validarUsuario.php");
include("../../Controlador/conexion.php");

$busqueda = "";

if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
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

                    <div class="card-footer bg-transparent">
                        <a href="../../Db/Productos/ModificarProducto.php?idProducto=<?= $row['idp'] ?>"
                            class="btn btn-warning btn-sm me-2">Modificar</a>
                        <a onclick="return eliminarProducto()"
                            href="../../Db/Productos/EliminarProducto.php?idEliminarProducto=<?= $row['idp'] ?>"
                            class="btn btn-danger btn-sm">Eliminar</a>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div>'; // Cierra .row
    } else {
        echo '<div class="text-center"><h3>NO HAY REGISTRO</h3></div>';
    }
    ?>
</div>