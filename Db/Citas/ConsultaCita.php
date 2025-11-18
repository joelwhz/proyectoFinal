<?php
include("../../Controlador/conexion.php");

$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {

    $busqueda = $_GET['busqueda'];
    $sqlConsultar = "SELECT c.id_cita id_cita, c.id_cliente id_cliente, cl.nombre nombre , cl.apellido_paterno ap , cl.apellido_materno am, c.fecha_cita fecha , c.hora_cita hora, o.nombre nombre_optometrista, o.apellido apellido_optometrista, c.tipo_servicio servicio, c.estado estatus,
                     (SELECT COUNT(*) FROM historial_clinico hc 
                      INNER JOIN recetas_oftalmologicas ro ON hc.id_historial = ro.id_historial 
                      WHERE hc.id_cliente = c.id_cliente AND hc.fecha_registro = c.fecha_cita) as tiene_receta
                     FROM citas c
                     INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                     INNER JOIN optometristas o ON c.id_optometrista = o.id_optometrista
                     WHERE c.estado = 'Pendiente'
                     AND (cl.nombre LIKE '%$busqueda%' 
                            OR c.id_cita LIKE '%$busqueda%'
                            or cl.nombre LIKE '%$busqueda%'
                            OR cl.apellido_paterno LIKE '%$busqueda%'
                            OR cl.apellido_materno LIKE '%$busqueda%'
                            OR c.fecha_cita LIKE '%$busqueda%'
                            OR c.tipo_servicio LIKE '%$busqueda%'
                            OR c.estado LIKE '%$busqueda%'
                            OR c.tipo_servicio LIKE '%$busqueda%'
                            OR c.hora_cita LIKE '%$busqueda%')
                     ORDER BY c.fecha_cita ASC, c.hora_cita ASC";
} else {
    $sqlConsultar = "SELECT c.id_cita id_cita, c.id_cliente id_cliente, cl.nombre nombre , cl.apellido_paterno ap , cl.apellido_materno am, c.fecha_cita fecha , c.hora_cita hora, o.nombre nombre_optometrista, o.apellido apellido_optometrista, c.tipo_servicio servicio , c.estado estatus,
                     (SELECT COUNT(*) FROM historial_clinico hc 
                      INNER JOIN recetas_oftalmologicas ro ON hc.id_historial = ro.id_historial 
                      WHERE hc.id_cliente = c.id_cliente AND hc.fecha_registro = c.fecha_cita) as tiene_receta
                     FROM citas c
                     INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                     INNER JOIN optometristas o ON c.id_optometrista = o.id_optometrista
                     WHERE c.estado = 'Pendiente'
                     ORDER BY c.fecha_cita ASC, c.hora_cita ASC";
}
$resultado = mysqli_query($conexion, $sqlConsultar);

if (mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['ap'] ?></td>
            <td><?= $row['am'] ?></td>
            <td><?= $row['fecha'] ?></td>
            <td><?= $row['hora'] ?></td>
            <td><?= $row['servicio'] ?></td>
            <td><?= $row['estatus'] ?></td>
            <td>
                <?php if ($_SESSION['idUsuario'] == 3) {
                    if ($row['tiene_receta'] > 0) {
                        echo '<span class="badge bg-success">Con Receta</span>';
                        ?>
                    <?php } else {
                        echo '<span class="badge bg-warning">Sin Receta</span>';
                    }
                    echo '<button type="button" class="btn btn-primary btn-md mx-2" data-bs-toggle="modal"';
                    echo ' data-bs-target="#ModalReceta' . $row['id_cita'] . '" data-id-cita="' . $row['id_cita'] . '"';
                    echo ' data-id-cliente="' . $row['id_cliente'] . '">';
                    echo 'Realizar Consulta';
                    echo '</button>';
                } else
                    echo $row['nombre_optometrista'] . ' ' . $row['apellido_optometrista'] ?>
                </td>
                <td>
                    <a href="../../Db/Citas/ModificarCita.php?idModificarCita=<?= $row['id_cita'] ?>"
                    class=" btn btn-warning btn-md">
                    Modificar
                </a>
                <button type="button" class="btn btn-danger btn-md" data-bs-toggle="modal"
                    data-bs-target="#ModalEliminarCita<?= $row['id_cita'] ?>">
                    Eliminar
                </button>
            </td>
        </tr>

    <?php }
} else {
    echo '<div class="alert alert-danger mb-3 position-relative mx-auto text-uppercase text-center" style ="max-width: 600px">No hay citas pendientes disponibles.</div>';
}

// Generar modales dinámicamente para cada cita
$sqlModales = "SELECT c.id_cita id_cita, cl.nombre nombre, cl.apellido_paterno ap, cl.apellido_materno am, c.fecha_cita fecha, c.hora_cita hora
               FROM citas c
               INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
               WHERE c.estado = 'Pendiente'";
if (!empty($busqueda)) {
    $sqlModales .= " AND (cl.nombre LIKE '%$busqueda%' 
                        OR c.id_cita LIKE '%$busqueda%'
                        OR cl.apellido_paterno LIKE '%$busqueda%'
                        OR cl.apellido_materno LIKE '%$busqueda%'
                        OR c.fecha_cita LIKE '%$busqueda%'
                        OR c.tipo_servicio LIKE '%$busqueda%'
                        OR c.hora_cita LIKE '%$busqueda%')";
}
$sqlModales .= " ORDER BY c.fecha_cita ASC, c.hora_cita ASC";

$resultado_modales = mysqli_query($conexion, $sqlModales);
if (mysqli_num_rows($resultado_modales) > 0) {
    while ($row_modal = mysqli_fetch_assoc($resultado_modales)) {
        ?>
        <!-- Modal para Eliminar Cita -->
        <div class="modal fade" id="ModalEliminarCita<?= $row_modal['id_cita'] ?>" tabindex="-1"
            aria-labelledby="ModalEliminarCitaLabel<?= $row_modal['id_cita'] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalEliminarCitaLabel<?= $row_modal['id_cita'] ?>">
                            Cancelar Cita
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../../Db/Citas/EliminarCita.php" method="post"
                            id="formEliminarCita<?= $row_modal['id_cita'] ?>">
                            <input type="hidden" name="idEliminarCita" value="<?= $row_modal['id_cita'] ?>">

                            <div class="mb-3">
                                <p class="text-danger"><strong>¿Está seguro que desea cancelar esta cita?</strong></p>
                                <p><strong>Cliente:</strong>
                                    <?= $row_modal['nombre'] . ' ' . $row_modal['ap'] . ' ' . $row_modal['am'] ?></p>
                                <p><strong>Fecha:</strong> <?= $row_modal['fecha'] ?></p>
                                <p><strong>Hora:</strong> <?= $row_modal['hora'] ?></p>
                            </div>

                            <div class="mb-3">
                                <label for="motivo_cancelacion<?= $row_modal['id_cita'] ?>" class="form-label">
                                    <strong>Motivo de cancelación <span class="text-danger">*</span></strong>
                                </label>
                                <textarea class="form-control" id="motivo_cancelacion<?= $row_modal['id_cita'] ?>"
                                    name="motivo_cancelacion" rows="4"
                                    placeholder="Ingrese el motivo de cancelación de la cita..." required></textarea>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-danger">Confirmar Cancelación</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php }
} ?>