<?php

include("../../Controlador/conexion.php");

if (isset($_POST["AgregarUsuarioCita"])) {

    $nombre = $_POST["nombreCliente"];
    $apellido_pat = $_POST['apellidoPaterno'];
    $apellido_mat = $_POST['apellidoMaterno'];
    $telefono = $_POST['telefonoCliente'];
    $email = $_POST["emailCliente"];
    $direccion = $_POST["direccionCliente"];
    $genero = $_POST["genero"];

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
    // Excluir solo las citas canceladas
    $queryValidarHoras = "SELECT hora_cita FROM citas 
                          WHERE id_optometrista = '$optometrista' 
                          AND fecha_cita = '$fechaCita'
                          AND (estado IS NULL OR estado != 'Cancelada')";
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
    $QueryInsertar = "INSERT INTO clientes (apellido_paterno, apellido_materno, nombre, telefono, email, direccion, genero) VALUES ('$apellido_pat', '$apellido_mat', '$nombre', '$telefono','$email','$direccion','$genero')";
    $resultado = mysqli_query($conexion, $QueryInsertar);

    $QueryIdCliente = "SELECT MAX(id_cliente) ultimo_id FROM clientes;";
    $resultadoId = mysqli_query($conexion, $QueryIdCliente);

    $row = mysqli_fetch_assoc($resultadoId);
    $idNuevoCliente = $row['ultimo_id'];

    $queryInsertarCita = "INSERT INTO citas (id_cliente, fecha_cita, hora_cita,	tipo_servicio, id_optometrista) 
        VALUES ('$idNuevoCliente', '$fechaCita', '$horaCita', '$tipoCita', '$optometrista')";
    $resultadoCita = mysqli_query($conexion, $queryInsertarCita);

    echo "<script>alert('Agregado correctamente');</script>";
    echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
}
if (isset($_POST["AgregarCita"])) {

    $idCliente = $_POST["clientes"];
    $fechaCita = $_POST["diaCita"];
    $horaCita = $_POST["HoraCita"];
    $tipoCita = $_POST["tipoCita"];
    $optometrista = $_POST["optometrista"];

    // Validar que la fecha y hora de la cita no sea en el pasado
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
    // Excluir solo las citas completadas
    $queryValidarHoras = "SELECT hora_cita FROM citas 
                          WHERE id_optometrista = '$optometrista' 
                          AND fecha_cita = '$fechaCita'
                          AND (estado IS NULL OR estado != 'Completada' AND estado != 'Elimindada' )";
    $resultadoValidar = mysqli_query($conexion, $queryValidarHoras);

    $hayConflicto = false;
    while ($row = mysqli_fetch_assoc($resultadoValidar)) {
        $horaExistenteDateTime = new DateTime($fechaCita . ' ' . $row['hora_cita']);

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
        echo "<script>alert('Error: Ya existe una cita para este horario con ese optometrista. Por favor, seleccione otra hora.');</script>";
        echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";
        exit();
    }

    $queryInsertarCita = "INSERT INTO citas (id_cliente, fecha_cita, hora_cita,	tipo_servicio, id_optometrista) 
        VALUES ('$idCliente', '$fechaCita', '$horaCita', '$tipoCita', '$optometrista')";
    $resultadoCita = mysqli_query($conexion, $queryInsertarCita);

    echo "<script>alert('Agregado correctamente');</script>";
    echo "<script>window.location.href='../../Vistas/Recepcion/VistaCitasRecepcion.php';</script>";

}