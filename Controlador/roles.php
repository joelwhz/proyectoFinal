<?php
include('conexion.php');
$sqlroles = "SELECT * FROM roles";
$result = mysqli_query($conexion, $sqlroles);
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id_rol'] . '">' . $row['nombre_rol'] . '</option>';
} ?>