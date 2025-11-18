<?php
include("../../Controlador/conexion.php");
$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
    $sqlConsultar = "SELECT * FROM clientes
                     WHERE id_cliente LIKE '%$busqueda%' 
                        OR apellido_paterno LIKE '%$busqueda%' 
                        OR apellido_materno LIKE '%$busqueda%' 
                        OR nombre LIKE '%$busqueda%' 
                        OR email LIKE '%$busqueda%' 
                        OR telefono LIKE '%$busqueda%' 
                        OR direccion LIKE '%$busqueda%' 
                        OR genero LIKE '%$busqueda%'
                     ORDER BY id_cliente ASC";
} else {
    $sqlConsultar = "SELECT * FROM clientes ORDER BY id_cliente ASC;";
}
$resultado = mysqli_query($conexion, $sqlConsultar);

if (mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $row['id_cliente'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['apellido_paterno'] ?></td>
            <td><?= $row['apellido_materno'] ?></td>
            <td><?= $row['telefono'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['direccion'] ?></td>
            <td><?= $row['genero'] ?></td>
            <td>
                <a href="../../Db/Clientes/ModificacionCliente.php?idModificarC=<?= $row['id_cliente'] ?>"
                    class=" btn btn-warning btn-md">
                    Modificar
                </a>
            </td>
            <td>
                <a onclick="return eliminarC()"
                    href="../../Db/Clientes/EliminarCliente.php?idEliminarC=<?= $row['id_cliente'] ?>"
                    class=" btn btn-danger btn-md">
                    Eliminar
                </a>
            </td>
        </tr>
        <?php

    }


} else {
    echo "<tr>";
    echo "<td colspan = '10'><h3>NO HAY REGISTRO</h3></td>";
    echo "</tr>";
} ?>