<?php
// Tipos de servicios de citas
if ($_SESSION['idUsuario'] == 1) {
    $tiposCita = array(
        'Consulta general',
        'Examen de la vista',
        'Revisión de receta',
        'Adaptación de lentes',
        'Control de seguimiento',
        'Otro'
    );
} else {
    $tiposCita = array(
        'Examen de la vista',
        'Revisión de receta',
        'Adaptación de lentes',
        'Control de seguimiento',
    );
}
foreach ($tiposCita as $tipo) {
    echo '<option value="' . $tipo . '">' . $tipo . '</option>';
} ?>