<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';
$id=$_POST['id'];
$estudiante=$_POST['estudiante'];
$limite= $_POST['limite'];
$modulo= $_POST['modulo'];
$estado= $_POST['estado'];
$entrega= $_POST['entrega'];
$acceso = new modelo ();
$datos = $acceso->editar_entrega($id,$estudiante,$limite,$modulo,$estado,$entrega);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó la entrega (ID: $id) para el estudiante (ID: $estudiante)");
   }
   header("location: ../vistas/entregas.php?msg=editado");
   exit;
}
			

