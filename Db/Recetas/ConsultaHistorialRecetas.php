<?php
include("../../Controlador/conexion.php");

$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = $_GET['busqueda'];
    $sqlConsultar = "SELECT DISTINCT hc.id_historial, hc.fecha_registro, hc.agudeza_visual, hc.observaciones,
                     cl.id_cliente, cl.nombre, cl.apellido_paterno, cl.apellido_materno,
                     o.nombre as nombre_optometrista, o.apellido as apellido_optometrista
                     FROM historial_clinico hc
                     INNER JOIN clientes cl ON hc.id_cliente = cl.id_cliente
                     INNER JOIN optometristas o ON hc.id_optometrista = o.id_optometrista
                     WHERE (cl.nombre LIKE '%$busqueda%' 
                            OR cl.apellido_paterno LIKE '%$busqueda%'
                            OR cl.apellido_materno LIKE '%$busqueda%'
                            OR hc.fecha_registro LIKE '%$busqueda%'
                            OR hc.agudeza_visual LIKE '%$busqueda%'
                            OR o.nombre LIKE '%$busqueda%')
                     ORDER BY hc.fecha_registro DESC, cl.apellido_paterno ASC";
} else {
    $sqlConsultar = "SELECT DISTINCT hc.id_historial, hc.fecha_registro, hc.agudeza_visual, hc.observaciones,
                     cl.id_cliente, cl.nombre, cl.apellido_paterno, cl.apellido_materno,
                     o.nombre as nombre_optometrista, o.apellido as apellido_optometrista
                     FROM historial_clinico hc
                     INNER JOIN clientes cl ON hc.id_cliente = cl.id_cliente
                     INNER JOIN optometristas o ON hc.id_optometrista = o.id_optometrista
                     ORDER BY hc.fecha_registro DESC, cl.apellido_paterno ASC";
}

// Variable para controlar si solo se muestran las filas de la tabla
$solo_tabla = isset($GLOBALS['solo_tabla_historial']) && $GLOBALS['solo_tabla_historial'] === true;

// Si no existe el array de datos, ejecutar la consulta y guardar los resultados
if (!isset($GLOBALS['historial_data_cache'])) {
    $resultado = mysqli_query($conexion, $sqlConsultar);
    $GLOBALS['historial_data_cache'] = array();

    if (mysqli_num_rows($resultado) > 0) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            $id_historial = $row['id_historial'];

            // Consultar recetas para este historial
            $sql_recetas = "SELECT ojo, esfera, cilindro, adicion, eje 
                            FROM recetas_oftalmologicas 
                            WHERE id_historial = '$id_historial' 
                            ORDER BY ojo ASC";
            $result_recetas = mysqli_query($conexion, $sql_recetas);

            $receta_od = null;
            $receta_oi = null;

            while ($receta = mysqli_fetch_assoc($result_recetas)) {
                if ($receta['ojo'] == 'OD') {
                    $receta_od = $receta;
                } else if ($receta['ojo'] == 'OI') {
                    $receta_oi = $receta;
                }
            }

            // Guardar todos los datos
            $GLOBALS['historial_data_cache'][] = array(
                'row' => $row,
                'id_historial' => $id_historial,
                'nombre_completo' => $row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . $row['apellido_materno'],
                'receta_od' => $receta_od,
                'receta_oi' => $receta_oi
            );
        }
    }
}

// Usar los datos del cache
$historial_data = $GLOBALS['historial_data_cache'];

if (!empty($historial_data)) {
    foreach ($historial_data as $data) {
        $row = $data['row'];
        $id_historial = $data['id_historial'];

        // Solo mostrar filas de tabla si estamos en modo solo tabla
        if ($solo_tabla) {
            ?>
            <tr>
                <td><?= $row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . $row['apellido_materno'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['fecha_registro'])) ?></td>
                <td><?= $row['agudeza_visual'] ?? 'N/A' ?></td>
                <td><?= $row['observaciones'] ?? 'Sin observaciones' ?></td>
                <td><?= $row['nombre_optometrista'] . ' ' . $row['apellido_optometrista'] ?></td>
                <td>
                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                        data-bs-target="#ModalRecetas<?= $id_historial ?>">
                        Ver Recetas
                    </button>
                </td>
            </tr>
            <?php
        }
    }
} else {
    if ($solo_tabla) {
        echo '<tr><td colspan="6" class="text-center"><div class="alert alert-info">No hay registros de historial clínico disponibles.</div></td></tr>';
    }
}

// Generar modales solo si no estamos en modo solo tabla
if (!$solo_tabla && !empty($historial_data)) {
    foreach ($historial_data as $modal) {
        $id_historial = $modal['id_historial'];
        $receta_od = $modal['receta_od'];
        $receta_oi = $modal['receta_oi'];
        ?>
        <!-- Modal para mostrar recetas -->
        <div class="modal fade" id="ModalRecetas<?= $id_historial ?>" tabindex="-1"
            aria-labelledby="ModalRecetasLabel<?= $id_historial ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalRecetasLabel<?= $id_historial ?>">
                            Recetas Oftalmológicas - <?= $modal['nombre_completo'] ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Ojo Derecho (OD) -->
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">Ojo Derecho (OD)</h6>
                                <?php if ($receta_od): ?>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Esfera</th>
                                            <td><?= $receta_od['esfera'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Cilindro</th>
                                            <td><?= $receta_od['cilindro'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Adición</th>
                                            <td><?= $receta_od['adicion'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Eje</th>
                                            <td><?= $receta_od['eje'] ?? 'N/A' ?></td>
                                        </tr>
                                    </table>
                                <?php else: ?>
                                    <div class="alert alert-warning">No hay receta registrada para este ojo</div>
                                <?php endif; ?>
                            </div>

                            <!-- Ojo Izquierdo (OI) -->
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">Ojo Izquierdo (OI)</h6>
                                <?php if ($receta_oi): ?>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Esfera</th>
                                            <td><?= $receta_oi['esfera'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Cilindro</th>
                                            <td><?= $receta_oi['cilindro'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Adición</th>
                                            <td><?= $receta_oi['adicion'] ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Eje</th>
                                            <td><?= $receta_oi['eje'] ?? 'N/A' ?></td>
                                        </tr>
                                    </table>
                                <?php else: ?>
                                    <div class="alert alert-warning">No hay receta registrada para este ojo</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
?>