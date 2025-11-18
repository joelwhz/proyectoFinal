<?php
session_start();
if (isset($_POST["cerrarSesion"])) {
    session_unset();
    session_destroy();
    echo "<script>window.location.href='../index.php';</script>";
}