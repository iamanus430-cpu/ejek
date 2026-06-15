<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';

$estudiante=$_POST['estudiante'];
$limite= $_POST['limite'];
$modulo= $_POST['modulo'];
$estado= $_POST['estado'];
$entrega= $_POST['entrega'];
$acceso = new modelo ();
$datos = $acceso->Guardarentrega($estudiante,$limite,$modulo,$estado,$entrega);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Registró una nueva entrega para el estudiante (ID: $estudiante) en el módulo (ID: $modulo)");
   }
   header("location: ../vistas/entregas.php?msg=ok");
   exit;
}
			

