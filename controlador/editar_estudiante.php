<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';

$id=$_POST['id'];
$nombre= $_POST['nombre'];
$apellidos= $_POST['apellidos'];
$grupo= $_POST['grupo'];
$sexo= $_POST['sexo'];


$acceso = new modelo ();
$datos = $acceso->editar_estudiante($id,$nombre,$apellidos,$grupo,$sexo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó al estudiante: $nombre $apellidos (ID: $id)");
   }
   header("location: ../vistas/estudiantes.php?msg=editado");
   exit;
}
			


