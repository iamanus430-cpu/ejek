<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';


$id= $_POST['id'];
$modulo= $_POST['modulo'];

$acceso = new modelo ();

$datos = $acceso->editar_modulo($id,$modulo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó el módulo: $modulo (ID: $id)");
   }
   header("location: ../vistas/modulo.php?msg=editado");
   exit;
}
