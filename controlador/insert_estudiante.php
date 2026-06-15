<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';


$nombre= $_POST['nombre'];
$apellidos= $_POST['apellidos'];
$grupo= $_POST['grupo'];
$sexo= $_POST['sexo'];


$acceso = new modelo ();
$datos = $acceso->GuardarEstudiante($nombre,$apellidos,$grupo,$sexo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Insertó un nuevo estudiante: $nombre $apellidos");
   }
   header("location: ../vistas/estudiantes.php?msg=ok");
   exit;
}