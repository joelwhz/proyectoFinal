<?php session_start();
include('../../Controlador/conexion.php');

if (isset($_GET['idCompletarCita'])) {
    $idCompletarCita = $_GET['idCompletarCita'];
    $sqlCompletarCita = "UPDATE citas set estado = 'Completada' WHERE id_cita = '$idCompletarCita'";
    $resultCompletarCita = mysqli_query($conexion, $sqlCompletarCita);
    if ($resultCompletarCita) {
        echo "<script>alert('Alerta: Cita completada satisfactoriamente.');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
    }

}
if (isset($_POST["modificarCita"])) {

    $idModificarCita = $_POST["idCita"];
    $fechaCita = $_POST["diaCita"];
    $horaCita = $_POST["HoraCita"];
    $tipoCita = $_POST["tipoCita"];
    $optometrista = $_POST["optometrista"];

    // Validar que la fecha y hora de la cita no sea de dias anteriores
    $horaCitaDateTime = new DateTime($fechaCita . ' ' . $horaCita);
    $ahora = new DateTime();

    if ($horaCitaDateTime < $ahora) {
        echo "<script>alert('Error: No se pueden agendar citas en fechas u horas anteriores. Por favor, seleccione una fecha y hora válida.');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        exit();
    }

    // Validar que la cita esté en horario laboral (8:00 AM - 6:00 PM)
    $horaActual = (int) $horaCitaDateTime->format('H');
    $minutoActual = (int) $horaCitaDateTime->format('i');
    $horaEnMinutos = ($horaActual * 60) + $minutoActual;
    $horaInicioLaboral = 8 * 60; // 8:00 AM en minutos (480 minutos)
    $horaFinLaboral = 18 * 60; // 6:00 PM (18:00) en minutos (1080 minutos)

    // Validar que esté dentro del horario laboral (8:00 AM - 6:00 PM inclusive)
    if ($horaEnMinutos < $horaInicioLaboral || $horaEnMinutos > $horaFinLaboral) {
        echo "<script>alert('Error: Las citas solo pueden ser agendadas en horario laboral (8:00 AM - 6:00 PM). Por favor, seleccione otra hora.');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        exit();
    }

    // Validar que no haya citas con menos de 2 horas de diferencia

    // Consultar citas existentes del mismo optometrista en la misma fecha
    // Excluir la cita que se está modificando y las citas completadas
    $queryValidarHoras = "SELECT hora_cita FROM citas 
                          WHERE id_optometrista = '$optometrista' 
                          AND fecha_cita = '$fechaCita'
                          AND id_cita != '$idModificarCita'
                          AND (estado IS NULL OR estado != 'Completada')";
    $resultadoValidar = mysqli_query($conexion, $queryValidarHoras);

    $hayConflicto = false;
    while ($fila = mysqli_fetch_assoc($resultadoValidar)) {
        $horaExistenteDateTime = new DateTime($fechaCita . ' ' . $fila['hora_cita']);

        // Calcular la diferencia  en horas
        $diferencia = abs($horaCitaDateTime->getTimestamp() - $horaExistenteDateTime->getTimestamp());
        $diferenciaHoras = $diferencia / 3600; // Convertir segundos a horas

        // Verificar si la diferencia es menor a 2 horas
        if ($diferenciaHoras < 2) {
            $hayConflicto = true;
            break;
        }
    }

    if ($hayConflicto) {
        echo "<script>alert('Error: Ya existe una cita para este horario con este optometrista. Por favor, seleccione otra hora.');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        exit();
    }

    $queryModificarCita = "UPDATE citas SET fecha_cita = '$fechaCita', hora_cita = '$horaCita',	tipo_servicio = '$tipoCita', id_optometrista = '$optometrista' where id_cita = '$idModificarCita' ";
    $resultadoCita = mysqli_query($conexion, $queryModificarCita);

    echo "<script>alert('Agregado correctamente');</script>";
    echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas</title>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/themes/bootstrap/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-2N+IHl7TflsBD/9pe1QB8uLoBoE7kIODejp9eye2tfbvhuO+EiyissU8aWDbzxjJ"
        crossorigin="anonymous">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-primary mb-5 text-center" data-bs-theme="dark">
        <div class="container-fluid justify-content-center align-items-center" bis_skin_checked="1">
            <div class="row container-fluid">

                <div class="col-9 mt-3 mx-auto my-auto px-auto py-auto text-center">
                    <h1 class="text-center text-white">BIENVENIDO
                        <?php echo ' { ' . $_SESSION['usuarioInicio'] . ' }'; ?>
                    </h1>
                    <h4 class=" text-white text-muted ">Recepcion</h4>
                </div>
                <div class="col-2 mx-auto my-auto px-auto py-auto">
                    <div class="imagen">
                        <div class="imagen_perfil">
                            <?php if (!empty($foto_perfil_src) && $foto_perfil_src != "ruta/a/imagen_por_defecto.png") : ?>
                                <img src="<?php echo $foto_perfil_src; ?>" alt="Foto de Perfil" class="perfil-imagen">
                            <?php else : ?>
                                <span>No hay foto de perfil</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <?php if (isset($_GET['idModificarCita'])) {
        $idModificarCita = $_GET['idModificarCita'];
        $sqlConsultar = "SELECT c.fecha_cita fecha, c.hora_cita hora, c.tipo_servicio servicio, o.nombre nombre, o.apellido apellido, o.id_optometrista id_op
        FROM citas c
        INNER JOIN optometristas o ON c.id_optometrista = o.id_optometrista WHERE id_cita = '$idModificarCita' ";
        $resultConsultar = mysqli_query($conexion, $sqlConsultar);
        $row = mysqli_fetch_assoc($resultConsultar); ?>

        <div class="container-fluid mx-auto my-auto" style="height: 100%; max-width: 450px;">
            <h1 class="text-center text-black mb-4">Modificar datos de la cita</h1>
            <form action="" method="post">
                <input type="hidden" name="idCita" value="<?= $idModificarCita ?>">

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">📅</span>
                    <input type="date" class="form-control" placeholder="Dia" aria-label="Username"
                        aria-describedby="basic-addon1" name="diaCita" required value="<?= $row['fecha'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🕧</span>
                    <input type="time" class="form-control" placeholder="Hora" aria-label="Username"
                        aria-describedby="basic-addon1" name="HoraCita" required value="<?= $row['hora'] ?>">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🛅</span>
                    <select class="form-select" aria-label="Default select example" name="tipoCita">
                        <option selected value="<?= $row['servicio'] ?>"><?= $row['servicio'] ?></option>
                        <?php include('../../Controlador/tiposCita.php') ?>
                    </select>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">🛅</span>
                    <select class="form-select" aria-label="Default select example" name="optometrista">
                        <option value="<?= $row['id_op'] ?>" selected><?= $row['nombre'] . ' ' . $row['apellido'] ?>
                        </option>
                        <?php include('../../Controlador/OptometristasDisponibles.php') ?>
                    </select>
                </div>
                <div class="modal-footer" bis_skin_checked="1">
                    <button type="submit" class="btn btn-primary" name="modificarCita">Guardar</button>
                    <?php if ($_SESSION['idUsuario'] == 2) {
                        echo '<a href="../../Vistas/Recepcion/VistaCitasRecepcion.php" class="btn btn-info mx-auto">Cancelar</a>';
                    } else {
                        echo '<a href="../../Vistas/Recepcion/VistaCitasOptometrista.php" class="btn btn-info mx-auto">Cancelar</a>';
                    } ?>

                </div>
            </form>
        </div>
    <?php } ?>