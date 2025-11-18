<?php
session_start();
include("../../Controlador/conexion.php");

if (isset($_POST["AgregarReceta"])) {
    $id_cita = $_POST["id_cita"];
    $id_cliente = $_POST["id_cliente"];
    
    // Obtener el id_optometrista de la cita
    $sql_cita = "SELECT id_optometrista FROM citas WHERE id_cita = '$id_cita'";
    $result_cita = mysqli_query($conexion, $sql_cita);
    
    if (mysqli_num_rows($result_cita) == 0) {
        echo "<script>alert('Error: No se encontró la cita');</script>";
        echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
        exit();
    }
    
    $row_cita = mysqli_fetch_assoc($result_cita);
    $id_optometrista = $row_cita['id_optometrista'];
    
    // Datos del historial clínico
    $fecha_registro = date('Y-m-d');
    $agudeza_visual = isset($_POST["agudeza_visual"]) && $_POST["agudeza_visual"] !== '' ? $_POST["agudeza_visual"] : null;
    $observaciones = isset($_POST["observaciones"]) && $_POST["observaciones"] !== '' ? $_POST["observaciones"] : null;
    
    // Datos de la receta Ojo Derecho (OD)
    $ojo_od = 'OD';
    $esfera_od = isset($_POST["esfera_od"]) && $_POST["esfera_od"] !== '' ? $_POST["esfera_od"] : null;
    $cilindro_od = isset($_POST["cilindro_od"]) && $_POST["cilindro_od"] !== '' ? $_POST["cilindro_od"] : null;
    $adicion_od = isset($_POST["adicion_od"]) && $_POST["adicion_od"] !== '' ? $_POST["adicion_od"] : null;
    $eje_od = isset($_POST["eje_od"]) && $_POST["eje_od"] !== '' ? $_POST["eje_od"] : null;
    
    // Datos de la receta Ojo Izquierdo (OI)
    $ojo_oi = 'OI';
    $esfera_oi = isset($_POST["esfera_oi"]) && $_POST["esfera_oi"] !== '' ? $_POST["esfera_oi"] : null;
    $cilindro_oi = isset($_POST["cilindro_oi"]) && $_POST["cilindro_oi"] !== '' ? $_POST["cilindro_oi"] : null;
    $adicion_oi = isset($_POST["adicion_oi"]) && $_POST["adicion_oi"] !== '' ? $_POST["adicion_oi"] : null;
    $eje_oi = isset($_POST["eje_oi"]) && $_POST["eje_oi"] !== '' ? $_POST["eje_oi"] : null;
    
    // Verificar si ya existe un historial para esta cita (usando la fecha de la cita)
    $sql_fecha_cita = "SELECT fecha_cita FROM citas WHERE id_cita = '$id_cita'";
    $result_fecha = mysqli_query($conexion, $sql_fecha_cita);
    $row_fecha = mysqli_fetch_assoc($result_fecha);
    $fecha_cita = $row_fecha['fecha_cita'];
    
    $sql_verificar_historial = "SELECT id_historial FROM historial_clinico 
                                WHERE id_cliente = '$id_cliente' 
                                AND fecha_registro = '$fecha_cita'
                                AND id_optometrista = '$id_optometrista'
                                LIMIT 1";
    $result_verificar = mysqli_query($conexion, $sql_verificar_historial);
    
    $id_historial = null;
    
    if (mysqli_num_rows($result_verificar) > 0) {
        // Ya existe un historial, usar ese
        $row_historial = mysqli_fetch_assoc($result_verificar);
        $id_historial = $row_historial['id_historial'];
        
        // Actualizar el historial existente
        $agudeza_sql = $agudeza_visual !== null ? "'" . mysqli_real_escape_string($conexion, $agudeza_visual) . "'" : "NULL";
        $observaciones_sql = $observaciones !== null ? "'" . mysqli_real_escape_string($conexion, $observaciones) . "'" : "NULL";
        
        $sql_actualizar_historial = "UPDATE historial_clinico 
                                     SET agudeza_visual = $agudeza_sql,
                                         observaciones = $observaciones_sql
                                     WHERE id_historial = '$id_historial'";
        mysqli_query($conexion, $sql_actualizar_historial);
    } else {
        // Crear nuevo historial clínico usando la fecha de la cita
        $agudeza_sql = $agudeza_visual !== null ? "'" . mysqli_real_escape_string($conexion, $agudeza_visual) . "'" : "NULL";
        $observaciones_sql = $observaciones !== null ? "'" . mysqli_real_escape_string($conexion, $observaciones) . "'" : "NULL";
        
        $sql_insertar_historial = "INSERT INTO historial_clinico (id_cliente, fecha_registro, agudeza_visual, observaciones, id_optometrista) 
                                   VALUES ('$id_cliente', '$fecha_cita', $agudeza_sql, $observaciones_sql, '$id_optometrista')";
        
        if (mysqli_query($conexion, $sql_insertar_historial)) {
            $id_historial = mysqli_insert_id($conexion);
        } else {
            echo "<script>alert('Error al crear el historial clínico: " . mysqli_error($conexion) . "');</script>";
            echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
            exit();
        }
    }
    
    // Eliminar recetas existentes para este historial (si las hay)
    $sql_eliminar_recetas = "DELETE FROM recetas_oftalmologicas WHERE id_historial = '$id_historial'";
    mysqli_query($conexion, $sql_eliminar_recetas);
    
    // Insertar receta para Ojo Derecho (OD) - solo si hay al menos esfera
    if ($esfera_od !== null && $esfera_od !== '') {
        $esfera_od_sql = mysqli_real_escape_string($conexion, $esfera_od);
        $cilindro_od_sql = $cilindro_od !== null && $cilindro_od !== '' ? "'" . mysqli_real_escape_string($conexion, $cilindro_od) . "'" : "NULL";
        $adicion_od_sql = $adicion_od !== null && $adicion_od !== '' ? "'" . mysqli_real_escape_string($conexion, $adicion_od) . "'" : "NULL";
        $eje_od_sql = $eje_od !== null && $eje_od !== '' ? "'" . mysqli_real_escape_string($conexion, $eje_od) . "'" : "NULL";
        
        $sql_insertar_receta_od = "INSERT INTO recetas_oftalmologicas (id_historial, ojo, esfera, cilindro, adicion, eje) 
                                   VALUES ('$id_historial', '$ojo_od', '$esfera_od_sql', $cilindro_od_sql, $adicion_od_sql, $eje_od_sql)";
        mysqli_query($conexion, $sql_insertar_receta_od);
    }
    
    // Insertar receta para Ojo Izquierdo (OI) - solo si hay al menos esfera
    if ($esfera_oi !== null && $esfera_oi !== '') {
        $esfera_oi_sql = mysqli_real_escape_string($conexion, $esfera_oi);
        $cilindro_oi_sql = $cilindro_oi !== null && $cilindro_oi !== '' ? "'" . mysqli_real_escape_string($conexion, $cilindro_oi) . "'" : "NULL";
        $adicion_oi_sql = $adicion_oi !== null && $adicion_oi !== '' ? "'" . mysqli_real_escape_string($conexion, $adicion_oi) . "'" : "NULL";
        $eje_oi_sql = $eje_oi !== null && $eje_oi !== '' ? "'" . mysqli_real_escape_string($conexion, $eje_oi) . "'" : "NULL";
        
        $sql_insertar_receta_oi = "INSERT INTO recetas_oftalmologicas (id_historial, ojo, esfera, cilindro, adicion, eje) 
                                   VALUES ('$id_historial', '$ojo_oi', '$esfera_oi_sql', $cilindro_oi_sql, $adicion_oi_sql, $eje_oi_sql)";
        mysqli_query($conexion, $sql_insertar_receta_oi);
    }
    
    // Actualizar el estado de la cita a "Completada"
    $sql_actualizar_cita = "UPDATE citas SET estado = 'Completada' WHERE id_cita = '$id_cita'";
    mysqli_query($conexion, $sql_actualizar_cita);
    
    echo "<script>alert('Receta oftalmológica guardada correctamente');</script>";
    echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
    
} else {
    echo "<script>alert('Error: No se recibieron los datos correctamente');</script>";
    echo "<script>window.location.href='../../Vistas/Optometrista/VistaCitasOptometrista.php';</script>";
}

mysqli_close($conexion);
?>

