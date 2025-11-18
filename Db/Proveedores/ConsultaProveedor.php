<?php
include("../../Controlador/conexion.php");

$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];

    $sqlConsultar = "SELECT * FROM proveedores
                     WHERE id_proveedor LIKE '%$busqueda%' 
                        OR rfc LIKE '%$busqueda%' 
                        OR nombre_comercial LIKE '%$busqueda%' 
                        OR nombre_contacto LIKE '%$busqueda%' 
                        OR correo LIKE '%$busqueda%' 
                        OR telefono LIKE '%$busqueda%' 
                     ORDER BY id_proveedor ASC";
} else {
    $sqlConsultar = "SELECT * FROM proveedores ORDER BY id_proveedor ASC;";
}
$resultado = mysqli_query($conexion, $sqlConsultar);

if (mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $row['id_proveedor'] ?></td>
            <td><?= $row['rfc'] ?></td>
            <td><?= $row['nombre_comercial'] ?></td>
            <td><?= $row['nombre_contacto'] ?></td>
            <td><?= $row['correo'] ?></td>
            <td><?= $row['telefono'] ?></td>
            <td>
                <a href="../../Db/Proveedores/ModificarProveedor.php?idModificarP=<?= $row['id_proveedor'] ?>"
                    class=" btn btn-warning btn-md">
                    Modificar
                </a>
            </td>
            <td>
                <a onclick="return eliminarP()"
                    href="../../Db/Proveedores/EliminarProveedor.php?idEliminarP=<?= $row['id_proveedor'] ?>"
                    class=" btn btn-danger btn-md">
                    Eliminar
                </a>
            </td>
        </tr>
        <?php

    }
} else {
    echo "<tr>";
    echo "<td colspan = '8'><h3>NO HAY REGISTRO</h3></td>";
    echo "</tr>";
} ?>