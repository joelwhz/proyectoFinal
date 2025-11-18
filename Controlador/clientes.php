<?php
include('conexion.php');
$queryClientes = "SELECT id_cliente, nombre, apellido_paterno, apellido_materno FROM clientes ORDER BY nombre asc";
$result = mysqli_query($conexion, $queryClientes);

while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id_cliente'] . '">' . $row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . $row['apellido_materno'] . '</option>';
} ?>