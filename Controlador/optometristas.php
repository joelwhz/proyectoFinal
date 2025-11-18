<?php
include('conexion.php');
$sqlOptometristas = "SELECT o.id_optometrista, u.nombre 
                     FROM optometristas o 
                     INNER JOIN usuarios u ON o.id_optometrista = u.id_usuario
                     ORDER BY u.nombre ASC";
$result = mysqli_query($conexion, $sqlOptometristas);

while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id_optometrista'] . '">' . $row['nombre'] . '</option>';
}
?>