<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';


$id= $_POST['id'];
$producto= $_POST['producto'];
$cantidad= $_POST['cantidad'];
$modulo= $_POST['modulo'];


$acceso = new modelo ();
$datos = $acceso->editar_asignacion($id,$modulo,$producto,$cantidad);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó la asignación (ID: $id) del producto (ID: $producto) al módulo (ID: $modulo)");
   }
   header("location: ../vistas/asignacion.php?msg=editado");
   exit;
}
			


