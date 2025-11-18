<?php
include("../../Controlador/conexion.php");

$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
    // Preparar la consulta con filtro de búsqueda
    $sqlConsultar = "SELECT u.id_usuario, u.nombre, u.email, r.nombre_rol 
                     FROM usuarios u 
                     INNER JOIN roles r ON u.id_rol = r.id_rol 
                     WHERE u.nombre LIKE '%$busqueda%' 
                        OR u.email LIKE '%$busqueda%' 
                        OR r.nombre_rol LIKE '%$busqueda%' 
                     ORDER BY u.id_usuario ASC";
} else {
    $sqlConsultar = "SELECT u.id_usuario, u.nombre, u.email, r.nombre_rol 
                     FROM usuarios u 
                     INNER JOIN roles r ON u.id_rol = r.id_rol 
                     ORDER BY u.id_usuario ASC";
}
$resultado = mysqli_query($conexion, $sqlConsultar);

if (mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $row['id_usuario'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['nombre_rol'] ?></td>
            <td>
                <a href="../../Db/Usuarios/ModificacionUsuario.php?idModificar=<?= $row['id_usuario'] ?>"
                    class=" btn btn-warning btn-md">
                    Modificar
                </a>
            </td>
            <td>
                <a onclick="return eliminar()" href="../../Db/Usuarios/EliminarUsuario.php?idEliminar=<?= $row['id_usuario'] ?>"
                    class=" btn btn-danger btn-md">
                    Eliminar
                </a>
            </td>
        </tr>
        <?php

    }


} else {
    echo "<tr>";
    echo "<td colspan = '7'><h3>NO HAY REGISTRO</h3></td>";
    echo "</tr>";
} ?>