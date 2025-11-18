<?php
include('conexion.php');
$sqlproveedores = "SELECT id_proveedor, nombre_comercial FROM proveedores";
$result = mysqli_query($conexion, $sqlproveedores);
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id_proveedor'] . '">' . $row['nombre_comercial'] . '</option>';
} ?>