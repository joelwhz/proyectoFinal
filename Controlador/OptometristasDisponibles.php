<?php
include('conexion.php');
$sqlOptometristas = "SELECT id_optometrista, nombre, apellido FROM optometristas";
$result = mysqli_query($conexion, $sqlOptometristas);
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id_optometrista'] . '">' . $row['nombre'] . ' ' . $row['apellido'] . '</option>';
} ?>