<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';





$modulo= $_POST['modulo'];

$acceso = new modelo ();
$datos = $acceso->Guardarmodulo($modulo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Insertó un nuevo módulo: $modulo");
   }
   header("location: ../vistas/modulo.php?msg=ok");
   exit;
}
 

