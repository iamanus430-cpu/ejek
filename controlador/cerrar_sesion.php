<?php
session_start();
include '../modelo/conexion.php';
include '../modelo/modelo.php';

if (isset($_SESSION['id_usuario'])) {
    $modelo = new modelo();
    $modelo->GuardarTraza($_SESSION['id_usuario'], "Cierre de sesión");
}

session_destroy();

header("Location: ../login.php");
exit();
