<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';



$modulo= $_POST['modulo'];
$producto= $_POST['producto'];
$cantidad= $_POST['cantidad'];
$acceso = new modelo ();
$datos = $acceso->Guardarasignacion($modulo,$producto,$cantidad);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Realizó una nueva asignación de producto (ID: $producto) al módulo (ID: $modulo)");
   }
   header("location: ../vistas/asignacion.php?msg=ok");
   exit;
}
			


